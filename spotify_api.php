<?php

function spotifyRequest($endpoint)
{
    $ch = curl_init(
        'https://api.spotify.com/v1/' .
        ltrim($endpoint, '/')
    );

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' .
            $_SESSION['spotify']['access_token']
        ]
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    if (isset($data['error']))
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        exit;
    }

    return $data;
}

function getSpotifyTopSongs(
    $range = 'short_term'
)
{
    return spotifyRequest(
        'me/top/tracks?limit=10&time_range=' .
        $range
    );
}

function getSpotifyTopArtists(
    $range = 'short_term'
)
{
    return spotifyRequest(
        'me/top/artists?limit=10&time_range=' .
        $range
    );
}

function getSpotifyTopAlbums(
    $range = 'short_term'
)
{
    $tracks = getSpotifyTopSongs($range);

    $albums = [];

    foreach (($tracks['items'] ?? []) as $track)
    {
        $albums[] = $track['album']['name'];
    }

    return array_unique($albums);
}