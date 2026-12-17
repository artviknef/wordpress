@echo off
cd /d "%~dp0"
dart-sass\sass.bat --watch main.scss:../assets/css/main.css
pause

