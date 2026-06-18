Add-Type -AssemblyName System.Drawing

$bmp = New-Object System.Drawing.Bitmap 320, 320
$g = [System.Drawing.Graphics]::FromImage($bmp)
$g.SmoothingMode = 'AntiAlias'
$g.Clear([System.Drawing.Color]::Transparent)

$green = [System.Drawing.Color]::FromArgb(255, 13, 107, 82)
$greenDark = [System.Drawing.Color]::FromArgb(255, 9, 71, 54)
$gold = [System.Drawing.Color]::FromArgb(255, 201, 162, 39)
$white = [System.Drawing.Color]::White

$g.FillEllipse((New-Object System.Drawing.SolidBrush $green), 60, 40, 200, 240)
$g.DrawEllipse((New-Object System.Drawing.Pen $gold, 3), 60, 40, 200, 240)
$g.FillEllipse((New-Object System.Drawing.SolidBrush $greenDark), 100, 100, 120, 120)
$g.DrawEllipse((New-Object System.Drawing.Pen $gold, 2), 100, 100, 120, 120)

$font = New-Object System.Drawing.Font 'Arial', 36, ([System.Drawing.FontStyle]::Bold)
$g.DrawString('HTU', $font, (New-Object System.Drawing.SolidBrush $white), 118, 130)

$path = Join-Path $PSScriptRoot '..\public\images\htu-logo.png'
$dir = Split-Path $path
if (-not (Test-Path $dir)) { New-Item -ItemType Directory -Force -Path $dir | Out-Null }
$bmp.Save($path, [System.Drawing.Imaging.ImageFormat]::Png)

$g.Dispose()
$bmp.Dispose()

Write-Host "Created: $path"
