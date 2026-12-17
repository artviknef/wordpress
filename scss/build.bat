@echo off
cd /d "%~dp0"
dart-sass\sass.bat main.scss:../assets/css/main.min.css --style=compressed --no-source-map
pause
