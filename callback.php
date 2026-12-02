<?php
session_start();
$config = require 'config.php';

// User clicked Cancel on Spotify
if (isset($_GET['error'])) {
    header('Location: index.php?error=access_denied');
    exit;
}

// State must match the one saved in login.php
$expected = $_SESSION['oauth_state'] ?? '';
unset($_SESSION['oauth_state']);
if ($expected === '' || !hash_equals($expected, $_GET['state'] ?? '')) {
    header('Location: index.php?error=state_mismatch');
    exit;
}

// Trade the code for an access token
$ch = curl_init('https://accounts.spotify.com/api/token');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'grant_type'   => 'authorization_code',
        'code'         => $_GET['code'] ?? '',
        'redirect_uri' => $config['redirect_uri'],
    ]),
    CURLOPT_HTTPHEADER => [
        'Authorization: Basic ' . base64_encode($config['client_id'] . ':' . $config['client_secret']),
        'Content-Type: application/x-www-form-urlencoded',
    ],
]);
$tokens = json_decode(curl_exec($ch), true);
curl_close($ch);

if (empty($tokens['access_token'])) {
    header('Location: index.php?error=token_failed');
    exit;
}

// Test the token: get the user's name
$ch = curl_init('https://api.spotify.com/v1/me');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $tokens['access_token']
    ],
]);

$me = json_decode(curl_exec($ch), true);
curl_close($ch);

// Save the user's email (requires the user-read-email scope)
if (!empty($me['email'])) {
    require_once 'db.php';
    try {
        saveUserEmail($me['email']);
    } catch (PDOException $e) {
        error_log('Could not save user email: ' . $e->getMessage());
    }
}

// Keep tokens in the session only 
// MAYBE A PROBLEM: If the user logs out, the access token will be lost and they will have to log in again.
$_SESSION['spotify'] = [
    'access_token' => $tokens['access_token'],
    'refresh_token' => $tokens['refresh_token'] ?? null,
    'expires_at' => time() + $tokens['expires_in'],
    'display_name' => $me['display_name']
];

// TEMP COMMENTED OUT UNTIL APPLE MUSIC IS IMPLEMENTED
// $_SESSION['apple_music'] = [
//     'developer_token' => $developerToken,
//     'music_user_token' => $musicUserToken,
//     'display_name' => $appleUserName
// ];

$_SESSION['display_name'] = $me['display_name'] ?? 'Spotify user';

header('Location: spotify_summary.php');
exit;
