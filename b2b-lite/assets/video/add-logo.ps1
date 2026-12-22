# add-logo.ps1  -  put the Zoriko logo on the bottom-right of a video, nothing else changes.
#
# Usage (PowerShell, in the folder that holds hero.mp4 and your logo):
#   .\add-logo.ps1
#   .\add-logo.ps1 -Logo ".\zoriko-logo.png" -LogoWidth 100 -Crf 23
#
# What it does:
#   - Video is re-encoded once with the logo on top (an overlay always needs this).
#   - Audio is copied untouched. Resolution, frame rate and length stay the same.
#   - No cut, trim or resize.

param(
  [string]$Video     = ".\hero.mp4",
  [string]$Logo      = ".\zoriko-logo.png",
  [string]$Out       = ".\hero-zoriko.mp4",
  [int]   $LogoWidth = 90,     # logo width in pixels (video is 1280x720)
  [int]   $Crf       = 20,     # 18 = biggest/best, 20 = recommended, 23 = smallest
  [double]$CenterX   = 0.90625, # logo centre, as a fraction of video width  (1160 / 1280)
  [double]$CenterY   = 0.83333  # logo centre, as a fraction of video height (600 / 720)
)

if (-not (Get-Command ffmpeg -ErrorAction SilentlyContinue)) {
  Write-Host "ffmpeg was not found. Install it with:  winget install Gyan.FFmpeg" -ForegroundColor Yellow
  Write-Host "Then close and reopen PowerShell and run this script again."
  exit 1
}
if (-not (Test-Path $Video)) { Write-Host "Video not found: $Video" -ForegroundColor Red; exit 1 }
if (-not (Test-Path $Logo))  { Write-Host "Logo not found: $Logo"  -ForegroundColor Red; exit 1 }

$filter = "[1:v]scale=${LogoWidth}:-1:flags=lanczos[lg];" +
          "[0:v][lg]overlay=x=W*${CenterX}-w/2:y=H*${CenterY}-h/2:format=auto,format=yuv420p"

ffmpeg -y -i $Video -i $Logo `
  -filter_complex $filter `
  -c:v libx264 -preset slow -crf $Crf -profile:v high -pix_fmt yuv420p `
  -colorspace smpte170m -color_primaries bt709 -color_trc iec61966-2-1 `
  -c:a copy `
  -movflags +faststart -map_metadata 0 `
  $Out

if ($LASTEXITCODE -eq 0) {
  $a = [math]::Round((Get-Item $Video).Length / 1MB, 2)
  $b = [math]::Round((Get-Item $Out).Length / 1MB, 2)
  Write-Host "Done.  Original: $a MB   New: $b MB   File: $Out" -ForegroundColor Green
} else {
  Write-Host "ffmpeg failed. Scroll up for the error message." -ForegroundColor Red
}
