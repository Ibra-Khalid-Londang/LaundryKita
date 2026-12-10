param([ValidateRange(1024,65535)][int]$Port = 8095, [switch]$SetupOnly)
$ErrorActionPreference = 'Stop'
$project = Split-Path -Parent $PSScriptRoot
Push-Location $project
$settings = @('DB_CONNECTION', 'DB_DATABASE', 'APP_ENV', 'APP_DEBUG', 'LAUNDRY_DEMO', 'SESSION_COOKIE', 'APP_URL')
$previous = @{}
foreach ($setting in $settings) { $previous[$setting] = [Environment]::GetEnvironmentVariable($setting) }
try {
    $env:DB_CONNECTION = 'sqlite'
    $env:DB_DATABASE = Join-Path $project 'database/laundry-portfolio.sqlite'
    $env:APP_ENV = 'local'
    $env:APP_DEBUG = 'false'
    $env:LAUNDRY_DEMO = 'true'
    $env:SESSION_COOKIE = 'laundry_portfolio_session'
    $env:APP_URL = "http://127.0.0.1:$Port"
    if (!(Test-Path -LiteralPath $env:DB_DATABASE)) {
        New-Item -ItemType File -Path $env:DB_DATABASE | Out-Null
    }
    if (Test-Path 'bootstrap/cache/config.php') {
        throw 'Konfigurasi Laravel sedang di-cache. Jalankan php artisan config:clear sebelum membuka demo.'
    }
    php artisan migrate --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Migrasi demo gagal.' }
    php artisan db:seed --class=PortfolioSeeder --no-interaction
    if ($LASTEXITCODE -ne 0) { throw 'Pengisian data demo gagal.' }
    if (!$SetupOnly) {
        php artisan laundry:operator --if-empty
        if ($LASTEXITCODE -ne 0) { throw 'Pembuatan petugas demo gagal.' }
        php artisan serve --host=127.0.0.1 --port=$Port --no-reload
    }
} finally {
    foreach ($setting in $settings) { [Environment]::SetEnvironmentVariable($setting, $previous[$setting]) }
    Pop-Location
}
