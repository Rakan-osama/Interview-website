@echo off
setlocal
powershell.exe -NoProfile -File "%~dp0tools\runtime\BackendLab.ps1" -Action Start -Notify
exit /b %ERRORLEVEL%
