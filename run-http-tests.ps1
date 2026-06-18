$base = "http://127.0.0.1:8888"
$results = @()

function Add-Result($name, $status, $detail = "") {
    script:results += [pscustomobject]@{ Test = $name; Status = $status; Detail = $detail }
}

function Get-CsrfToken($html) {
    if ($html -match 'name="_token"\s+value="([^"]+)"') { return $Matches[1] }
    if ($html -match 'name=._token.\s+value=.([^"]+).') { return $Matches[1] }
    return $null
}

function New-Session {
    $s = New-Object Microsoft.PowerShell.Commands.WebRequestSession
    $null = Invoke-WebRequest -Uri "$base/login" -WebSession $s -UseBasicParsing -TimeoutSec 30
    return $s
}

function Login-User($email, $password = "password") {
    $s = New-Session
    $loginPage = Invoke-WebRequest -Uri "$base/login" -WebSession $s -UseBasicParsing -TimeoutSec 30
    $token = Get-CsrfToken $loginPage.Content
    if (-not $token) { return @{ Session = $s; Ok = $false; Detail = "no csrf" } }
    $body = @{ email = $email; password = $password; _token = $token }
    try {
        $resp = Invoke-WebRequest -Uri "$base/login" -Method POST -WebSession $s -Body $body -UseBasicParsing -TimeoutSec 30 -MaximumRedirection 0 -ErrorAction Stop
    } catch {
        $resp = $_.Exception.Response
        if ($resp -and $resp.StatusCode -eq 302) {
            return @{ Session = $s; Ok = $true; Detail = "302" }
        }
        return @{ Session = $s; Ok = $false; Detail = $_.Exception.Message }
    }
    return @{ Session = $s; Ok = ($resp.StatusCode -eq 302); Detail = "$($resp.StatusCode)" }
}

function Get-Status($uri, $session, [switch]$AllowRedirect) {
    try {
        if ($AllowRedirect) {
            $r = Invoke-WebRequest -Uri "$base$uri" -WebSession $session -UseBasicParsing -TimeoutSec 30
            return @{ Code = [int]$r.StatusCode; Final = $r.BaseResponse.ResponseUri.AbsolutePath }
        } else {
            $r = Invoke-WebRequest -Uri "$base$uri" -WebSession $session -UseBasicParsing -TimeoutSec 30 -MaximumRedirection 0 -ErrorAction Stop
            return @{ Code = [int]$r.StatusCode; Final = $uri }
        }
    } catch {
        $resp = $_.Exception.Response
        if ($resp) {
            $code = [int]$resp.StatusCode
            return @{ Code = $code; Final = "" }
        }
        return @{ Code = 0; Final = $_.Exception.Message }
    }
}

# Public pages
foreach ($path in @("/", "/login", "/register")) {
    try {
        $c = (Invoke-WebRequest -Uri "$base$path" -UseBasicParsing -TimeoutSec 15).StatusCode
        Add-Result "HTTP GET $path" ($(if($c -eq 200){"PASS"}else{"FAIL"})) "status $c"
    } catch { Add-Result "HTTP GET $path" "FAIL" $_.Exception.Message }
}

try {
    $fp = (Invoke-WebRequest -Uri "$base/forgot-password" -UseBasicParsing -TimeoutSec 15).StatusCode
    Add-Result "HTTP GET /forgot-password" ($(if($fp -eq 200){"PASS"}else{"FAIL"})) "status $fp"
} catch { Add-Result "HTTP GET /forgot-password" "FAIL" $_.Exception.Message }

# Logins
foreach ($role in @("admin@htu.edu.gh","alumni@htu.edu.gh","0325060001@htu.edu.gh")) {
    $L = Login-User $role
    Add-Result "Login $role" ($(if($L.Ok){"PASS"}else{"FAIL"})) $L.Detail
}

# Pending user
$P = Login-User "pending@htu.edu.gh"
Add-Result "Login pending@htu.edu.gh" ($(if($P.Ok){"PASS"}else{"FAIL"})) $L.Detail
if ($P.Ok) {
    $st = Get-Status "/admin/dashboard" $P.Session
    $st2 = Get-Status "/awaiting-approval" $P.Session -AllowRedirect
    $blocked = ($st.Code -in 302,403,404) -or ($st2.Code -eq 200)
    Add-Result "Pending blocked from admin / awaiting-approval" ($(if($blocked){"PASS"}else{"FAIL"})) "admin=$($st.Code) awaiting=$($st2.Code) final=$($st2.Final)"
}

# Admin routes
$A = Login-User "admin@htu.edu.gh"
$adminPaths = @(
    "/admin/dashboard","/admin/users/pending","/admin/users","/admin/alumni",
    "/admin/announcements","/admin/announcements/create","/admin/events","/admin/events/create",
    "/admin/jobs","/admin/mentorship","/admin/donations","/admin/donations/create",
    "/admin/reports","/admin/audit-logs"
)
foreach ($p in $adminPaths) {
    $st = Get-Status $p $A.Session -AllowRedirect
    Add-Result "Admin GET $p" ($(if($st.Code -eq 200){"PASS"}else{"FAIL"})) "status $($st.Code)"
}

# Admin exports
foreach ($p in @("/admin/donations/export","/admin/reports/export/alumni","/admin/reports/export/donations")) {
    $st = Get-Status $p $A.Session -AllowRedirect
    $ok = $st.Code -eq 200
    Add-Result "Admin GET $p" ($(if($ok){"PASS"}else{"FAIL"})) "status $($st.Code)"
}

# Alumni routes
$Al = Login-User "alumni@htu.edu.gh"
$alumniPaths = @("/alumni/dashboard","/alumni/profile","/alumni/jobs","/alumni/jobs/create","/alumni/mentorship","/alumni/donations/create")
foreach ($p in $alumniPaths) {
    $st = Get-Status $p $Al.Session -AllowRedirect
    Add-Result "Alumni GET $p" ($(if($st.Code -eq 200){"PASS"}else{"FAIL"})) "status $($st.Code)"
}

# Student routes
$St = Login-User "0325060001@htu.edu.gh"
foreach ($p in @("/student/dashboard","/student/profile","/student/mentorship")) {
    $st = Get-Status $p $St.Session -AllowRedirect
    Add-Result "Student GET $p" ($(if($st.Code -eq 200){"PASS"}else{"FAIL"})) "status $($st.Code)"
}

# Shared approved
foreach ($p in @("/announcements","/events","/jobs")) {
    $st = Get-Status $p $Al.Session -AllowRedirect
    Add-Result "Shared GET $p" ($(if($st.Code -eq 200){"PASS"}else{"FAIL"})) "status $($st.Code)"
}

# Security: student -> admin
$st = Get-Status "/admin/dashboard" $St.Session
Add-Result "Student cannot access /admin/dashboard" ($(if($st.Code -in 403,302){"PASS"}else{"FAIL"})) "status $($st.Code)"

# Alumni job scope: edit job owned by admin (id=1)
$st = Get-Status "/alumni/jobs/1/edit" $Al.Session
Add-Result "Alumni scoped job binding (other user job)" ($(if($st.Code -eq 404){"PASS"}else{"FAIL"})) "status $($st.Code)"

# Logout
$s = $Al.Session
$logoutPage = Invoke-WebRequest -Uri "$base/profile" -WebSession $s -UseBasicParsing -TimeoutSec 30
$token = Get-CsrfToken $logoutPage.Content
if ($token) {
    try {
        Invoke-WebRequest -Uri "$base/logout" -Method POST -WebSession $s -Body @{ _token = $token } -UseBasicParsing -TimeoutSec 30 -MaximumRedirection 0 -ErrorAction SilentlyContinue | Out-Null
    } catch {}
    $after = Get-Status "/alumni/dashboard" $s
    Add-Result "Logout redirects unauthenticated" ($(if($after.Code -eq 302){"PASS"}else{"FAIL"})) "status $($after.Code)"
} else {
    Add-Result "Logout" "SKIP" "no csrf on profile"
}

# Email verification routes exist (guest gets redirect)
try {
    $vr = Invoke-WebRequest -Uri "$base/verify-email" -UseBasicParsing -TimeoutSec 15 -MaximumRedirection 0 -ErrorAction SilentlyContinue
} catch {
    $code = [int]$_.Exception.Response.StatusCode
    Add-Result "Verify-email route (auth required)" ($(if($code -eq 302){"PASS"}else{"FAIL"})) "status $code"
}

# Notification files
$notifOk = (Test-Path "c:\Users\Luc-Marvin\Downloads\AMS\app\Notifications\UserRegistrationApproved.php") -and (Test-Path "c:\Users\Luc-Marvin\Downloads\AMS\app\Notifications\DonationSubmitted.php")
Add-Result "Notification classes exist" ($(if($notifOk){"PASS"}else{"FAIL"})) ""

$rej = Test-Path "c:\Users\Luc-Marvin\Downloads\AMS\app\Notifications\UserRegistrationRejected.php"
Add-Result "UserRegistrationRejected notification" ($(if($rej){"PASS"}else{"FAIL"})) ""

$results | Format-Table -AutoSize
$pass = ($results | Where-Object Status -eq "PASS").Count
$fail = ($results | Where-Object Status -eq "FAIL").Count
$skip = ($results | Where-Object Status -eq "SKIP").Count
Write-Host "SUMMARY: $pass passed, $fail failed, $skip skipped"
