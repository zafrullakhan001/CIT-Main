# Deploy the CIT static site to https://cit.198-251-72-41.nip.io/
# Usage: powershell -ExecutionPolicy Bypass -File C:\xampp\htdocs\CIT\deploy-cit.ps1
# Requires the "tunnel-vm" host alias in ~/.ssh/config (root@198.251.72.41).
# Docroot: /var/www/cit  |  Nginx site: /etc/nginx/sites-available/cit

$ErrorActionPreference = 'Stop'
$src  = $PSScriptRoot
$zip  = Join-Path (Split-Path $src -Parent) "cit-site-$(Get-Date -Format yyyyMMdd-HHmm).zip"
$name = Split-Path $zip -Leaf
$url  = 'https://cit.198-251-72-41.nip.io/'

Write-Host "1/4 Building $zip"
$html = Get-ChildItem -Path $src -File -Filter *.html | Where-Object Name -notlike '.tmp*' | ForEach-Object Name
$extraFiles = @(
    'robots.txt',
    'sitemap.xml',
    'llms.txt',
    'llms-full.txt',
    'site.webmanifest',
    '.htaccess'
) | Where-Object { Test-Path (Join-Path $src $_) }

$dirs = @('css', 'js', 'assets', 'api', 'llms', '.well-known') |
    Where-Object { Test-Path (Join-Path $src $_) }

tar -a -c -f $zip -C $src @html @extraFiles @dirs
if ($LASTEXITCODE) { throw 'Building the zip failed' }

Write-Host '2/4 Uploading to VPS'
scp $zip "tunnel-vm:/tmp/$name"
if ($LASTEXITCODE) { throw 'Upload failed' }

Write-Host '3/4 Extracting on VPS (previous version kept in /var/www/cit.old)'
$remote = @(
    'set -e'
    'rm -rf /var/www/cit.new'
    'mkdir /var/www/cit.new'
    "unzip -q /tmp/$name -d /var/www/cit.new"
    "rm /tmp/$name"
    'mkdir -p /var/www/cit.new/acme'
    'chown -R www-data:www-data /var/www/cit.new'
    'find /var/www/cit.new -type d -exec chmod 755 {} +'
    'find /var/www/cit.new -type f -exec chmod 644 {} +'
    'rm -rf /var/www/cit.old'
    'if [ -d /var/www/cit ]; then mv /var/www/cit /var/www/cit.old; fi'
    'mv /var/www/cit.new /var/www/cit'
) -join '; '
ssh tunnel-vm $remote
if ($LASTEXITCODE) { throw 'Remote extract failed' }

Write-Host '4/4 Checking live site'
$code = curl.exe -s -o NUL -w '%{http_code}' $url
if ($code -ne '200') { throw "Site returned HTTP $code at $url" }
Write-Host "Done: $url is live (HTTP 200)"
