@echo off
setlocal

set "ROOT=c:\Users\mikan\OneDrive\Desktop\Ono-Taisei_STEP9"
set "TARGET=%ROOT%\laravel"

echo [1/3] Remove existing laravel folder (if any)...
if exist "%TARGET%" rmdir /s /q "%TARGET%"

echo [2/3] Ensure 7-Zip is on PATH for this session...
set "PATH=C:\Program Files\7-Zip;%PATH%"

echo [3/3] Create Laravel project into %TARGET% ...
composer create-project laravel/laravel --prefer-dist --no-interaction "%TARGET%"

echo Done.
endlocal
