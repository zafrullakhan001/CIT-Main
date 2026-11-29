# Inject shared header/footer chrome into all public HTML pages.
# Usage: powershell -ExecutionPolicy Bypass -File tools\inject-chrome.ps1
$ErrorActionPreference = 'Stop'
$root = Split-Path $PSScriptRoot -Parent
$utf8NoBom = New-Object System.Text.UTF8Encoding($false)
$header = [System.IO.File]::ReadAllText((Join-Path $root 'partials\header.snippet.html'), $utf8NoBom)
$footer = [System.IO.File]::ReadAllText((Join-Path $root 'partials\footer.snippet.html'), $utf8NoBom)
$assetVersion = '20261129b'

$pages = Get-ChildItem -Path $root -Filter '*.html' -File |
  Where-Object { $_.Name -notlike '.tmp*' }

foreach ($page in $pages) {
  $html = [System.IO.File]::ReadAllText($page.FullName, $utf8NoBom)
  if ($html -notmatch '(?s)<header class="header">.*?</header>') {
    Write-Host "SKIP (no header): $($page.Name)"
    continue
  }

  $activeHeader = $header
  $name = $page.Name
  if ($name -eq 'index.html') {
    $activeHeader = $activeHeader -replace 'href="index.html" class="nav__link"', 'href="index.html" class="nav__link is-active"'
  } elseif ($name -eq 'solutions.html') {
    $activeHeader = $activeHeader -replace 'href="solutions.html" class="nav__link nav__trigger"', 'href="solutions.html" class="nav__link nav__trigger is-active"'
  } elseif ($name -eq 'products.html') {
    $activeHeader = $activeHeader -replace 'button type="button" class="nav__link nav__trigger"', 'button type="button" class="nav__link nav__trigger is-active"'
  } elseif ($name -eq 'industries.html') {
    $activeHeader = $activeHeader -replace 'href="industries.html" class="nav__link"', 'href="industries.html" class="nav__link is-active"'
  } elseif ($name -eq 'about.html') {
    $activeHeader = $activeHeader -replace 'href="about.html" class="nav__link"', 'href="about.html" class="nav__link is-active"'
  } elseif ($name -eq 'contact.html') {
    $activeHeader = $activeHeader -replace 'href="contact.html" class="nav__link"', 'href="contact.html" class="nav__link is-active"'
  } elseif ($name -match 'cmms|mercury|linknest|browser-launcher|ssl-forge') {
    $activeHeader = $activeHeader -replace 'button type="button" class="nav__link nav__trigger"', 'button type="button" class="nav__link nav__trigger is-active"'
  }

  $html = [regex]::Replace($html, '(?s)<a class="skip-link".*?</header>|<header class="header">.*?</header>', $activeHeader.Trim(), 1)

  if ($html -match '(?s)<footer class="footer">.*?</html>') {
    $html = [regex]::Replace($html, '(?s)<footer class="footer">.*</html>\s*$', ($footer.Trim() + "`r`n</body>`r`n</html>`r`n"), 1)
  }

  # Ensure cache-busted stylesheet reference
  $html = [regex]::Replace($html, 'href="css/styles\.css(?:\?v=[^"]*)?"', "href=`"css/styles.css?v=$assetVersion`"")

  # Ensure JetBrains Mono in font link
  if ($html -notmatch 'JetBrains') {
    $html = $html -replace 'family=Sora:wght@600;700;800&display=swap', 'family=Sora:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap'
  }

  # Ensure theme color updated
  $html = $html -replace 'content="#050b1f"', 'content="#040814"'

  [System.IO.File]::WriteAllText($page.FullName, $html, $utf8NoBom)
  Write-Host "Updated $($page.Name)"
}

Write-Host 'Done.'
