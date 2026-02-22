# Fix: 'php' is not recognized

You see this when PHP is not in your system PATH. Use one of these:

---

## Option 1: Use the install script (easiest)

1. **Double-click `install.bat`** in the project folder (`D:\WebProj`).
2. It looks for PHP in common locations (XAMPP, Laragon, WAMP, etc.) and runs Composer with that PHP.
3. If you get "PHP was not found", do **Option 2** or **Option 3**.

---

## Option 2: Tell the script where PHP is

1. Install PHP 8.2+ if you don’t have it:
   - **XAMPP:** https://www.apachefriends.org/ (PHP is in `C:\xampp\php\`)
   - **Laragon:** https://laragon.org/ (PHP is in `C:\laragon\bin\php\php-8.x-...\`)
2. Open **`install.bat`** in Notepad.
3. Near the top you’ll see lines like:
   ```bat
   REM set PHP_BIN=C:\xampp\php\php.exe
   ```
4. **Uncomment and fix** the line that matches your PHP path (remove `REM ` and use your real path), for example:
   ```bat
   set PHP_BIN=C:\xampp\php\php.exe
   ```
5. Save and double-click **`install.bat`** again.

Same idea for **`run.bat`**: if PHP isn’t found when you run the app, set `PHP_BIN` the same way at the top of `run.bat`.

---

## Option 3: Add PHP to PATH (permanent fix)

1. Find your PHP folder, e.g. `C:\xampp\php` (must contain `php.exe`).
2. In Windows search, type **“environment variables”** → open **Edit the system environment variables**.
3. Click **Environment Variables**.
4. Under **System variables** or **User variables**, select **Path** → **Edit** → **New**.
5. Add the PHP folder path (e.g. `C:\xampp\php`) → OK → OK.
6. **Close and reopen** PowerShell/Command Prompt.
7. Run:
   ```cmd
   cd D:\WebProj
   composer install
   ```

After that, `composer` and `php` will work in that terminal.
