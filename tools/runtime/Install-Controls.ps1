$ErrorActionPreference = 'Stop'
$dir = Join-Path ([Environment]::GetFolderPath('Programs')) 'Backend Lab'
$script = Join-Path $PSScriptRoot 'BackendLab.ps1'
$shell = New-Object -ComObject WScript.Shell
New-Item -ItemType Directory -Force -Path $dir | Out-Null
foreach ($action in 'Start','Stop','Status') {
    $label = if ($action -eq 'Status') {'Backend Lab Status'} else {"$action Backend Lab"}
    $file = Join-Path $dir "$label.lnk"
    $link = $shell.CreateShortcut($file)
    if ((Test-Path $file) -and !$link.Arguments.Contains($script)) {
        throw "Existing shortcut belongs to another installation: $file"
    }
    $link.TargetPath = "$PSHOME\powershell.exe"
    $link.Arguments = '-NoProfile -WindowStyle Hidden -File "' + $script + '" -Action ' + $action + ' -Notify'
    $link.WorkingDirectory = $PSScriptRoot
    $link.Description = "$label on 127.0.0.1:8181"
    $link.WindowStyle = 7
    $link.Save()
}
"Start menu controls installed in $dir"
