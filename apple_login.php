<?php

session_start();

$_SESSION['apple_music'] = [
    'display_name' => 'Conner Apple User',
    'developer_token' => 'fake',
    'music_user_token' => 'fake'
];

header('Location: apple_summary.php');
exit;