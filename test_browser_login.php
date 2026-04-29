<?php

$url = 'http://127.0.0.1:8000/admin/login';
$dashboardUrl = 'http://127.0.0.1:8000/admin/dashboard';

// Initialize cURL session
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
// We need cookies to handle the session and CSRF
$cookieFile = __DIR__ . '/cookie.txt';
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);

// Get the login page to retrieve CSRF token
$response = curl_exec($ch);
preg_match('/<meta name="csrf-token" content="(.*?)">/', $response, $matches);
$csrfToken = $matches[1] ?? '';

if (empty($csrfToken)) {
    echo "Could not find CSRF token on login page.\n";
    preg_match('/<input type="hidden" name="_token" value="(.*?)">/', $response, $matches);
    $csrfToken = $matches[1] ?? '';
}

echo "Found CSRF: " . substr($csrfToken, 0, 10) . "...\n";

// Now perform the POST request
$loginPostUrl = 'http://127.0.0.1:8000/login';
curl_setopt($ch, CURLOPT_URL, $loginPostUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    '_token' => $csrfToken,
    'email' => 'superadmin@saas.com',
    'password' => 'admin123'
]));
// Don't follow redirects automatically so we can see the status code
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);

$postResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "POST Login Status Code: $httpCode\n";

if ($httpCode === 302 || $httpCode === 301) {
    // Follow the redirect
    curl_setopt($ch, CURLOPT_URL, $dashboardUrl);
    curl_setopt($ch, CURLOPT_POST, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $dashboardResponse = curl_exec($ch);
    $dashHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    echo "Dashboard GET Status Code: $dashHttpCode\n";
    echo "Dashboard Content Length: " . strlen($dashboardResponse) . "\n";
    if ($dashHttpCode === 200) {
        if (strpos($dashboardResponse, 'Platform Overview') !== false) {
            echo "SUCCESS: Dashboard loaded perfectly and 'Platform Overview' text found!\n";
        } else {
            echo "WARNING: Dashboard loaded but expected text not found.\n";
        }
    } else {
        echo "ERROR: Dashboard failed to load.\n";
        echo substr(strip_tags($dashboardResponse), 0, 1000);
    }
} else {
    echo "ERROR: Login failed.\n";
    echo substr(strip_tags($postResponse), 0, 1000);
}

curl_close($ch);
