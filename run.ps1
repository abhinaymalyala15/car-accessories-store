# Run Laravel dev server with correct PHP extensions (Scoop PHP)
$php = "C:\Users\USER\scoop\apps\php\current\php.exe"
$ini = Join-Path $PSScriptRoot "php-local.ini"
Set-Location $PSScriptRoot
Write-Host "Starting Laravel server at http://127.0.0.1:8000"
& $php -c $ini artisan serve
