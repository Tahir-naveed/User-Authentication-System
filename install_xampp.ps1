$Url='https://www.apachefriends.org/xampp-files/8.2.12/xampp-windows-x64-8.2.12-0-VS16-installer.exe'
$out = Join-Path $env:TEMP 'xampp_installer.exe'
try {
    Invoke-WebRequest -Uri $Url -OutFile $out -UseBasicParsing -ErrorAction Stop
    Write-Host "Downloaded to $out"
    Start-Process -FilePath $out -Verb RunAs
} catch {
    Write-Host "Download or launch failed: $_"
}
