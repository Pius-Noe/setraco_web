$ErrorActionPreference = 'Stop'

$workspaceRoot = Split-Path -Parent $PSScriptRoot
$port = 8000
$phpPath = $env:SETRACO_PHP

if ($phpPath -and -not (Test-Path -LiteralPath $phpPath -PathType Leaf)) {
    Write-Error "SETRACO_PHP pointe vers un fichier PHP absent : $phpPath"
    exit 1
}

if (-not $phpPath) {
    $xamppPhp = 'C:\xampp\php\php.exe'
    if (Test-Path -LiteralPath $xamppPhp -PathType Leaf) {
        $phpPath = $xamppPhp
    }
}

if (-not $phpPath) {
    $phpCommand = Get-Command php -ErrorAction SilentlyContinue
    if ($phpCommand) {
        $phpPath = $phpCommand.Source
    }
}

if (-not $phpPath) {
    Write-Error 'PHP est introuvable. Installe PHP ou definis la variable SETRACO_PHP vers php.exe.'
    exit 1
}

$requiredPaths = @(
    (Join-Path $workspaceRoot 'index.php'),
    (Join-Path $workspaceRoot '.vscode\router.php'),
    (Join-Path $workspaceRoot 'core\vendor\autoload.php'),
    (Join-Path $workspaceRoot 'core\.env')
)

foreach ($requiredPath in $requiredPaths) {
    if (-not (Test-Path -LiteralPath $requiredPath -PathType Leaf)) {
        Write-Error "Prerequis local absent : $requiredPath"
        exit 1
    }
}

try {
    & $phpPath -r 'exit(PHP_VERSION_ID >= 80002 ? 0 : 1);'
    if ($LASTEXITCODE -ne 0) {
        Write-Error 'SETRACO requiert PHP 8.0.2 ou plus recent.'
        exit 1
    }
} catch {
    Write-Error "Impossible d'executer PHP ($phpPath) : $($_.Exception.Message)"
    exit 1
}

$probe = [System.Net.Sockets.TcpClient]::new()
$portInUse = $false
try {
    $connect = $probe.BeginConnect('127.0.0.1', $port, $null, $null)
    if ($connect.AsyncWaitHandle.WaitOne(300)) {
        try {
            $probe.EndConnect($connect)
            $portInUse = $true
        } catch {
            # Aucun service n'ecoute sur le port.
        }
    }
} finally {
    $probe.Dispose()
}

if ($portInUse) {
    Write-Error "Le port $port est deja utilise. Arrete le serveur existant ou verifie http://127.0.0.1:$port/ avant de relancer la tache."
    exit 1
}

Write-Host "SETRACO : PHP $phpPath - demarrage sur http://127.0.0.1:$port/"
& $phpPath -S "127.0.0.1:$port" -t $workspaceRoot (Join-Path $PSScriptRoot 'router.php')
exit $LASTEXITCODE
