$url = "https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"
$output = "public/js/face-api.min.js"
Invoke-WebRequest -Uri $url -OutFile $output
Write-Host "Downloaded face-api.min.js"
