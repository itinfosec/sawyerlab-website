param(
  [Parameter(Mandatory=$true)][string]$Username
)
$ErrorActionPreference = 'Stop'
New-Item -ItemType Directory -Force -Path (Join-Path $PSScriptRoot '..\secrets') | Out-Null
$password = Read-Host 'Private portal password' -AsSecureString
$plain = [System.Net.NetworkCredential]::new('', $password).Password
$line = $plain | docker run --rm -i --entrypoint htpasswd httpd:2.4-alpine -niB $Username
if ($LASTEXITCODE -ne 0) { throw 'Could not generate the password file. Is Docker running?' }
[System.IO.File]::WriteAllText((Join-Path $PSScriptRoot '..\secrets\.htpasswd'), $line + [Environment]::NewLine)
Write-Host 'Created secrets/.htpasswd'
