# Download official HTU images and save as PNG in public/images/
$ErrorActionPreference = 'Stop'
$dir = Join-Path $PSScriptRoot '..\public\images'
New-Item -ItemType Directory -Force -Path $dir | Out-Null

Add-Type -AssemblyName System.Drawing

function Save-CoverCropPng {
    param(
        [string]$SourcePath,
        [string]$DestPath,
        [int]$TargetW,
        [int]$TargetH
    )
    $src = [System.Drawing.Image]::FromFile($SourcePath)
    try {
        $scale = [Math]::Max($TargetW / $src.Width, $TargetH / $src.Height)
        $cropW = [int][Math]::Round($TargetW / $scale)
        $cropH = [int][Math]::Round($TargetH / $scale)
        $srcX = [int][Math]::Max(0, ($src.Width - $cropW) / 2)
        $srcY = [int][Math]::Max(0, ($src.Height - $cropH) / 2)

        $bmp = New-Object System.Drawing.Bitmap $TargetW, $TargetH
        $g = [System.Drawing.Graphics]::FromImage($bmp)
        $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
        $destRect = New-Object System.Drawing.Rectangle 0, 0, $TargetW, $TargetH
        $srcRect = New-Object System.Drawing.Rectangle $srcX, $srcY, $cropW, $cropH
        $g.DrawImage($src, $destRect, $srcRect, [System.Drawing.GraphicsUnit]::Pixel)
        $g.Dispose()
        $bmp.Save($DestPath, [System.Drawing.Imaging.ImageFormat]::Png)
        $bmp.Dispose()
    } finally {
        $src.Dispose()
    }
}

function Download-Url {
    param([string]$Url, [string]$Dest)
    curl.exe -sL $Url -o $Dest
    if (-not (Test-Path $Dest) -or (Get-Item $Dest).Length -lt 1000) {
        throw "Download failed: $Url"
    }
}

$results = @{}

# Campus 1
$campus1Url = 'https://htu.edu.gh/wp-content/uploads/2022/06/HEAD-PHOTOS-02-2048x978.jpg'
$campus1Tmp = Join-Path $env:TEMP 'htu-campus-1.jpg'
$campus1Out = Join-Path $dir 'htu-campus-1.png'
try {
    Download-Url $campus1Url $campus1Tmp
    Save-CoverCropPng $campus1Tmp $campus1Out 1920 1080
    $results['htu-campus-1.png'] = 'real (htu.edu.gh gallery)'
} catch {
    $results['htu-campus-1.png'] = "FAILED: $_"
} finally { Remove-Item $campus1Tmp -ErrorAction SilentlyContinue }

# Campus 2
$campus2Url = 'https://htu.edu.gh/wp-content/uploads/2022/06/HEAD-PHOTOS-03-2048x978.jpg'
$campus2Tmp = Join-Path $env:TEMP 'htu-campus-2.jpg'
$campus2Out = Join-Path $dir 'htu-campus-2.png'
try {
    Download-Url $campus2Url $campus2Tmp
    Save-CoverCropPng $campus2Tmp $campus2Out 1920 1080
    $results['htu-campus-2.png'] = 'real (htu.edu.gh gallery)'
} catch {
    $results['htu-campus-2.png'] = "FAILED: $_"
} finally { Remove-Item $campus2Tmp -ErrorAction SilentlyContinue }

# Alumni portrait
$alumniOut = Join-Path $dir 'htu-alumni-man.png'
$alumniCandidates = @(
    'https://htu.edu.gh/wp-content/uploads/2026/06/IMG-20260602-WA0009-1500x1000.jpg',
    'https://htu.edu.gh/wp-content/uploads/2022/06/MG_0153.jpg',
    'https://htu.edu.gh/wp-content/uploads/2025/01/media-01.png'
)
$alumniDone = $false
foreach ($url in $alumniCandidates) {
    $ext = [IO.Path]::GetExtension(($url -split '/')[-1])
    $tmp = Join-Path $env:TEMP ("htu-alumni-" + [guid]::NewGuid().ToString() + $ext)
    try {
        Download-Url $url $tmp
        Save-CoverCropPng $tmp $alumniOut 600 750
        $name = ($url -split '/')[-1]
        $results['htu-alumni-man.png'] = "derived from htu.edu.gh ($name)"
        $alumniDone = $true
        break
    } catch {
        continue
    } finally {
        Remove-Item $tmp -ErrorAction SilentlyContinue
    }
}

if (-not $alumniDone -and (Test-Path $campus2Out)) {
    Save-CoverCropPng $campus2Out $alumniOut 600 750
    $results['htu-alumni-man.png'] = 'derived from campus-2 crop (fallback)'
    $alumniDone = $true
}

if (-not $alumniDone) {
    $results['htu-alumni-man.png'] = 'FAILED: no alumni source'
}

Write-Host 'HTU image fetch complete:'
foreach ($file in @('htu-campus-1.png', 'htu-campus-2.png', 'htu-alumni-man.png')) {
    $path = Join-Path $dir $file
    if (Test-Path $path) {
        $bytes = (Get-Item $path).Length
        $kb = [Math]::Round($bytes / 1024, 1)
        $img = [System.Drawing.Image]::FromFile($path)
        $dims = "$($img.Width)x$($img.Height)"
        $img.Dispose()
        $type = $results[$file]
        Write-Host "  ${file}: $type - ${kb} KB (valid PNG $dims)"
    } else {
        Write-Host "  ${file}: MISSING - $($results[$file])"
    }
}
