<?php

session_start();
require_once 'spotify_api.php';

if (empty($_SESSION['spotify']['access_token']))
{
    header('Location: index.php?error=session_expired');
    exit;
}

$topSongs = getSpotifyTopSongs();
$topArtists = getSpotifyTopArtists();
$topAlbums = getSpotifyTopAlbums();

$displayName =
    $_SESSION['spotify']['display_name']
    ?? 'Spotify User';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        Spotify Summary
    </title>

    <link rel="stylesheet"
          href="css/style.css">

    <style>

        .summary-container
        {
            width: 100%;
            max-width: 1200px;
            display: grid;
            grid-template-columns:
                repeat(auto-fit,
                minmax(300px, 1fr));
            gap: 24px;
        }

        .summary-card
        {
            background: white;
            padding: 24px;
            border-radius: 10px;
            border: 1px solid #dde1e8;
            box-shadow: 0 2px 6px rgba(0,0,0,.06);
        }

        .summary-card h2
        {
            margin-top: 0;
            margin-bottom: 20px;
            color: #1DB954;
        }

        .summary-list
        {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .summary-list li
        {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .item-title
        {
            font-weight: bold;
        }

        .item-title a
        {
            color: inherit;
            text-decoration: none;
        }

        .item-title a:hover
        {
            color: #1DB954;
            text-decoration: underline;
        }

        .item-detail
        {
            color: #666;
            font-size: .9rem;
        }

        .actions
        {
            text-align: center;
            margin-top: 30px;
        }

        .actions a
        {
            text-decoration: none;
            color: #1DB954;
            font-weight: bold;
        }

    </style>
</head>

<body>

<header class="topbar">
    <span class="brand">Music Analyzer</span>
        <nav>
            <a href="index.php">Home</a>
            <a href="spotify_summary.php" aria-current="page">My Summary</a>
            <a href="information.php">Information</a>
            <a href="contact.html">Contact</a>
            <a href="signup.php">Sign Up</a>
            <a href="account.php">My Account</a>
        </nav>
</header>

<main>

<section class="panel">

<div class="title">
    <h1>
        <?= htmlspecialchars($displayName) ?>
    </h1>

    <p>
        Spotify Listening Summary
    </p>
</div>

<div class="summary-container">

<!-- TOP SONGS -->

<div class="summary-card">

<h2>
Top Songs
</h2>

<ul class="summary-list">

<?php foreach (($topSongs['items'] ?? []) as $song): ?>

<li>

<div class="item-title">
    <a href="<?= htmlspecialchars($song['external_urls']['spotify']) ?>"
       target="_blank"
       rel="noopener noreferrer">
        <?= htmlspecialchars($song['name']) ?>
    </a>
</div>

<div class="item-detail">
    <?= htmlspecialchars($song['artists'][0]['name']) ?>
</div>

</li>

<?php endforeach; ?>

</ul>

</div>

<!-- TOP ARTISTS -->

<div class="summary-card">

<h2>
Top Artists
</h2>

<ul class="summary-list">

<?php foreach (($topArtists['items'] ?? []) as $artist): ?>

<li>

<div class="item-title">
    <a href="<?= htmlspecialchars($artist['external_urls']['spotify']) ?>"
       target="_blank"
       rel="noopener noreferrer">
        <?= htmlspecialchars($artist['name']) ?>
    </a>
</div>

</li>

<?php endforeach; ?>

</ul>

</div>

<!-- TOP ALBUMS -->

<div class="summary-card">

<h2>
Top Albums
</h2>

<ul class="summary-list">

<?php foreach ($topAlbums as $album): ?>

<li>

<div class="item-title">
    <?= htmlspecialchars($album) ?>
</div>

</li>

<?php endforeach; ?>

</ul>

</div>

</div>

<div class="actions">

<a href="logout.php">
    Disconnect Spotify
</a>

</div>

</section>

</main>

<footer>
    <span>
        SE 353 01 : Software Engineering
    </span>

    <span>
        Group : Sego, Upton, Fisher
    </span>
</footer>

</body>

</html>