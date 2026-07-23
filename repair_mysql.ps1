
# Script to Repair XAMPP MySQL Data Corruption
# Run this script as Administrator

$mysqlPath = "C:\xampp\mysql"
$dataPath = "$mysqlPath\data"
$backupPath = "$mysqlPath\backup"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$dataBackupPath = "$mysqlPath\data_backup_$timestamp"

Write-Host "Starting MySQL Repair Process..." -ForegroundColor Cyan

# 1. Stop MySQL Service (Force Kill if needed)
Write-Host "Stopping mysqld.exe..."
taskkill /F /IM mysqld.exe 2>$null

# 2. Backup existing Data folder
Write-Host "Backing up current data folder to: $dataBackupPath"
if (Test-Path $dataPath) {
    Rename-Item -Path $dataPath -NewName "data_backup_$timestamp"
} else {
    Write-Error "Data folder not found at $dataPath!"
    exit
}

# 3. Create new Data folder and Copy Backup content
Write-Host "Restoring fresh data from backup..."
New-Item -ItemType Directory -Force -Path $dataPath | Out-Null
Copy-Item -Path "$backupPath\*" -Destination $dataPath -Recurse -Force

# 4. Restore User Data (ibdata1 + Database Folders)
Write-Host "Restoring user databases..."

# Restore ibdata1 (Crucial for InnoDB tables)
Copy-Item -Path "$dataBackupPath\ibdata1" -Destination "$dataPath\ibdata1" -Force

# List of system folders to IGNORE (don't overwrite new system files with old corrupt ones)
$systemFolders = @('mysql', 'performance_schema', 'phpmyadmin', 'test')

# Copy all other folders (User Databases)
$folders = Get-ChildItem -Path $dataBackupPath -Directory
foreach ($folder in $folders) {
    if ($systemFolders -notcontains $folder.Name) {
        Write-Host "Restoring Database: $($folder.Name)"
        Copy-Item -Path $folder.FullName -Destination "$dataPath\$($folder.Name)" -Recurse -Force
    }
}

Write-Host "Repair Complete!" -ForegroundColor Green
Write-Host "Please start MySQL from XAMPP Control Panel now." -ForegroundColor Yellow
