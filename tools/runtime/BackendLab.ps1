param(
    [ValidateSet('Start','Stop','Status')] [string]$Action = 'Start',
    [switch]$NoBrowser, [switch]$Notify, [switch]$Trial
)
$ErrorActionPreference='Stop'
$root = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent
$homeDir = Join-Path $env:LOCALAPPDATA 'BackendLab'
$phpDir = Join-Path $homeDir 'php-8.6.1'
$apache = 'C:\xampp\apache\bin\httpd.exe'
$poolSize = 4
$port = if ($Trial) {18181} else {8181}
$runDir = Join-Path $homeDir "run-$port"
$config = Join-Path $runDir 'httpd.conf'
$pidFile = Join-Path $runDir 'httpd.pid'
$url = "http://127.0.0.1:$port"
$utf8 = New-Object Text.UTF8Encoding($false)

function Get-LabServer {
    if (!(Test-Path -LiteralPath $pidFile)) { return }
    $ownerId = [int](Get-Content -LiteralPath $pidFile -First 1)
    $server = Get-CimInstance Win32_Process -Filter "ProcessId=$ownerId"
    if ($server -and $server.ExecutablePath -eq $apache -and
        $server.CommandLine.Replace('/','\').Contains($config)) { return $server }
}

function Test-LabPort {
    return [bool]([Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners() |
        Where-Object { $_.Port -eq $port })
}

function Stop-LabServer {
    $server = Get-LabServer
    if (!$server) {
        if (Test-LabPort) { throw "Port $port belongs to another process. Nothing was stopped." }
        return
    }
    $parent = Get-Process -Id $server.ProcessId
    $event = [Threading.EventWaitHandle]::OpenExisting("ap$($server.ProcessId)_shutdown")
    try { [void]$event.Set() } finally { $event.Dispose() }
    if (!$parent.WaitForExit(30000) -or (Test-LabPort)) {
        throw "Shutdown incomplete. See $runDir\error.log."
    }
}

function Write-LabConfig {
    New-Item -ItemType Directory -Force -Path "$runDir\startup" | Out-Null
    Copy-Item "$PSScriptRoot\ready.php" "$runDir\startup\ready.php"
    $text = Get-Content -Raw "$PSScriptRoot\apache.conf.in"
    $tokens = @{APP=$root;PHP=$phpDir;MODULE="$homeDir\mod_fcgid.so";RUN=$runDir;PORT="$port";WORKERS="$poolSize"}
    foreach ($name in $tokens.Keys) {
        $text = $text.Replace("@$name@", $tokens[$name].Replace('\','/'))
    }
    [IO.File]::WriteAllText($config,$text,$utf8)
    $test = Start-Process $apache -ArgumentList ('-t -f "' + $config + '"') -WindowStyle Hidden -Wait -PassThru -RedirectStandardError "$runDir\syntax.log"
    if ($test.ExitCode) { throw (Get-Content -Raw "$runDir\syntax.log") }
}
function Initialize-LabWorkers($runDir, $url) {
    Add-Type -AssemblyName System.Net.Http
    $handler=New-Object System.Net.Http.HttpClientHandler
    $handler.UseProxy=$false
    $handler.AllowAutoRedirect=$false
    [Net.ServicePointManager]::DefaultConnectionLimit=16
    $client=New-Object System.Net.Http.HttpClient($handler)
    $client.Timeout=[TimeSpan]::FromSeconds(22)
    $key=[Guid]::NewGuid().ToString('N')
    $client.DefaultRequestHeaders.Add('X-Lab-Start',$key)
    $marker=Join-Path $runDir 'starting'
    try {
        [IO.File]::WriteAllText($marker,$key)
        $tasks=foreach($i in 1..$poolSize){$client.GetStringAsync("$url/__lab_ready.php")}
        $ids=foreach($t in $tasks){$t.GetAwaiter().GetResult()}
        if ($ids | Where-Object { $_ -notmatch '^\d+$' }) { throw 'Unexpected worker health response.' }
        $ids
    } finally {
        $client.Dispose()
        Remove-Item -LiteralPath $marker -ErrorAction SilentlyContinue
        Get-ChildItem -LiteralPath $runDir -Filter "ready-$key-*" -File | Remove-Item -ErrorAction SilentlyContinue
    }
}

function Test-LabHealth {
    $client = New-Object Net.WebClient
    $client.Proxy = $null
    try { [void]$client.DownloadString("$url/up") } finally { $client.Dispose() }
}

function Start-LabServer {
    if (Get-LabServer) { Test-LabHealth; return }
    if (Test-LabPort) { throw "Port $port is already occupied. No process was changed." }
    if (!(Test-Path "$root\vendor\autoload.php")) { throw 'Install the Backend Lab Composer lock file first.' }
    if (!$Trial) {
        $test = Start-Process "$phpDir\php.exe" -WindowStyle Hidden -WorkingDirectory $root -ArgumentList ('"' + $PSScriptRoot + '\check-db.php"') -Wait -PassThru
        if ($test.ExitCode) { throw 'Check XAMPP MariaDB and the Backend Lab database settings.' }
    }
    Write-LabConfig
    $child = Start-Process $apache -WindowStyle Hidden -ArgumentList ('-f "' + $config + '"') -PassThru
    try {
        $ready = $false
        for ($i=0; $i -lt 100 -and !$child.HasExited; $i++) {
            if ((Test-LabPort) -and (Test-Path $pidFile) -and (Get-LabServer).ProcessId -eq $child.Id) {
                $ready = $true
                break
            }
            Start-Sleep -Milliseconds 100
        }
        if (!$ready) {
            throw "Apache did not start. See $runDir\error.log."
        }
        $workers = @(Initialize-LabWorkers $runDir $url | Sort-Object -Unique)
        if ($workers.Count -lt $poolSize) { throw "Only $($workers.Count) PHP workers started." }
        Test-LabHealth
    } catch {
        if ((Get-LabServer).ProcessId -eq $child.Id) { Stop-LabServer }
        throw
    }
}

$mutex = New-Object Threading.Mutex($false,"Local\BackendLab-$port")
$locked = $false
try {
    try { $locked = $mutex.WaitOne(0) } catch [Threading.AbandonedMutexException] { $locked = $true }
    if (!$locked) { throw 'Another Backend Lab action is running.' }
    switch ($Action) {
        'Start' {
            Start-LabServer
            if (!$NoBrowser) { Start-Process "$url/" }
            "Backend Lab ready at $url/"
        }
        'Stop' { Stop-LabServer; 'Backend Lab stopped.' }
        'Status' {
            $msg = if (Get-LabServer) { Test-LabHealth; "Backend Lab is running at $url/" }
                elseif (Test-LabPort) { "Port $port is occupied by another process." }
                else { 'Backend Lab is stopped.' }
            if ($Notify) { [void](New-Object -ComObject WScript.Shell).Popup($msg,0,'Backend Lab',64) }
            $msg
        }
    }
} catch {
    if ($Notify) { [void](New-Object -ComObject WScript.Shell).Popup($_.Exception.Message,0,'Backend Lab',16) }
    [Console]::Error.WriteLine($_.Exception.Message)
    exit 1
} finally {
    if ($locked) { $mutex.ReleaseMutex() }
    $mutex.Dispose()
}

