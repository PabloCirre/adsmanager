# Deployment script for adsmanager.cloud

$FTP_USER = "adsmanager.cloud@adsmanager.cloud"
$FTP_PASS = "adsmanager.cloudadsmanager.cloud"
$FTP_HOST = "ftp://ftp.servidor3000.lucusvirtual.es"

function Upload-File {
    param($localPath, $remotePath)
    Write-Host "Uploading $localPath to $remotePath..."
    curl.exe -k -u "$($FTP_USER):$($FTP_PASS)" --ssl-reqd -T $localPath "$FTP_HOST/$remotePath"
}

function Create-Dir {
    param($dir)
    Write-Host "Creating directory $dir..."
    curl.exe -k -u "$($FTP_USER):$($FTP_PASS)" --ssl-reqd -X "MKD $dir" $FTP_HOST/
}

# Create directories
Create-Dir "assets"
Create-Dir "assets/css"
Create-Dir "assets/js"
Create-Dir "includes"

# Upload files
Upload-File "index.php" "index.php"
Upload-File "dashboard.php" "dashboard.php"
Upload-File "login.php" "login.php"
Upload-File "register.php" "register.php"
Upload-File "forgot.php" "forgot.php"
Upload-File "logout.php" "logout.php"
Upload-File "schema.sql" "schema.sql"
Upload-File "assets/css/main.css" "assets/css/main.css"
Upload-File "assets/js/main.js" "assets/js/main.js"
Upload-File "includes/header.php" "includes/header.php"
Upload-File "includes/footer.php" "includes/footer.php"
Upload-File "includes/db.php" "includes/db.php"
Upload-File "includes/auth.php" "includes/auth.php"

Upload-File "create_demo.php" "create_demo.php"
Upload-File "seed_data.php" "seed_data.php"
Upload-File "dashboard.php" "dashboard.php"
Write-Host "Deployment Complete!"






