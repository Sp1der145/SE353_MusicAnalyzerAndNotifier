<?php

function appleRequest($endpoint)
{
    $rows = [];

    $csvPath = __DIR__ . '/apple_data.csv';

    if (($handle = fopen($csvPath, 'r')) !== false)
    {
        $header = fgetcsv($handle);
        while (($data = fgetcsv($handle)) !== false)
        {
            
            if (
                empty(array_filter($data))
            )
            {
                continue;
            }

            if (
                count($data) !== count($header)
            )
            {
                continue;
            }

            $rows[] = array_combine(
                $header,
                $data
            );
        }

        fclose($handle);
    }
    return $rows;
}
// What the real apple API would return 
// function appleRequest($endpoint)
// {
//     $config = require 'apple_config.php';

//     $ch = curl_init(
//         $config['api_base'] . ltrim($endpoint, '/')
//     );

//     curl_setopt_array($ch, [
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_HTTPHEADER => [
//             'Authorization: Bearer ' .
//             $_SESSION['apple_music']['developer_token'],

//             'Music-User-Token: ' .
//             $_SESSION['apple_music']['music_user_token']
//         ]
//     ]);

//     $response = curl_exec($ch);
//     curl_close($ch);

//     return json_decode($response, true);
// }

function getAppleTopSongs()
{
    $rows = appleRequest('');

    return array_filter(
        $rows,
        fn($row) => $row['type'] === 'song'
    );
}

function getAppleLibraryArtists()
{
    $rows = appleRequest('');

    return array_filter(
        $rows,
        fn($row) => $row['type'] === 'artist'
    );
}

function getAppleLibraryAlbums()
{
    $rows = appleRequest('');

    return array_filter(
        $rows,
        fn($row) => $row['type'] === 'album'
    );
}