# 🚀 How to Start Your Symfony Project

This guide shows you how to start your Symfony project each time you open your PC.

## Quick Start (3 Steps)

### Step 1: Start PostgreSQL Service

Open PowerShell or Command Prompt and run:

```powershell
Start-Service postgresql-x64-18
```

**Or manually:**
- Press `Win + R`
- Type `services.msc` and press Enter
- Find "postgresql-x64-18" service
- Right-click → Start

### Step 2: Navigate to Project Directory

```powershell
cd C:\Users\ayoub\Desktop\sf7
```

### Step 3: Start the Server

**Option A: Using the batch file (Easiest)**
```batch
.\start-server-xampp.bat
```

**Option B: Using PHP directly**
```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public
```

### Step 4: Open in Browser

Open your browser and go to:
**http://localhost:8000**

---

## Complete Step-by-Step Guide

### 1. Check PostgreSQL is Running

```powershell
Get-Service -Name "*postgres*"
```

If it shows "Stopped", start it:
```powershell
Start-Service postgresql-x64-18
```

### 2. Open Project Folder

```powershell
cd C:\Users\ayoub\Desktop\sf7
```

### 3. Start Symfony Server

**Easiest way - Use the batch file:**
```batch
start-server-xampp.bat
```

**Or use PHP directly:**
```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public
```

### 4. Access Your Application

Open your browser and navigate to:
```
http://localhost:8000
```

---

## Troubleshooting

### If PostgreSQL Won't Start

```powershell
# Check if service exists
Get-Service -Name "*postgres*"

# Start it
Start-Service postgresql-x64-18

# If you get permission errors, run PowerShell as Administrator
```

### If Port 8000 is Already in Use

The server will show an error. You can:
1. Stop the existing server (close the terminal window)
2. Or use a different port:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8001 -t public
   ```
   Then access: http://localhost:8001

### If You See Database Connection Errors

1. Make sure PostgreSQL is running (Step 1)
2. Check the `.env` file has correct credentials:
   ```
   DATABASE_URL="postgresql://postgres:sf7_postgres_2024@127.0.0.1:5430/sf7_db?serverVersion=15&charset=utf8"
   ```

### If You See Cache Errors

Clear the cache:
```powershell
C:\xampp\php\php.exe bin\console cache:clear
```

---

## Quick Reference Commands

### Start Everything
```powershell
# 1. Start PostgreSQL
Start-Service postgresql-x64-18

# 2. Navigate to project
cd C:\Users\ayoub\Desktop\sf7

# 3. Start server
.\start-server-xampp.bat
```

### Stop the Server
- Press `Ctrl + C` in the terminal where the server is running
- Or close the terminal window
- Or run:
  ```powershell
  Get-Process -Name php | Where-Object {$_.Path -like '*xampp*'} | Stop-Process
  ```

### Check Server Status
```powershell
Get-NetTCPConnection -LocalPort 8000
```

---

## Database Credentials (for reference)

- **Host:** 127.0.0.1
- **Port:** 5430
- **Database:** sf7_db
- **Username:** postgres
- **Password:** sf7_postgres_2024

---

## One-Line Quick Start

Copy and paste this into PowerShell:

```powershell
Start-Service postgresql-x64-18; cd C:\Users\ayoub\Desktop\sf7; .\start-server-xampp.bat
```

---

## Notes

- The server runs in the foreground (you'll see output in the terminal)
- Keep the terminal window open while using the application
- To stop the server, press `Ctrl + C` or close the terminal
- PostgreSQL must be running before starting the Symfony server

---

## Need Help?

If something doesn't work:
1. Check PostgreSQL is running
2. Check you're in the correct directory
3. Check port 8000 is not already in use
4. Clear cache: `C:\xampp\php\php.exe bin\console cache:clear`


