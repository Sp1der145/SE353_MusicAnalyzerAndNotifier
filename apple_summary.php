<?php

session_start();
require_once 'apple_api.php';

if (empty($_SESSION['apple_music']))
{
    header('Location: index.php');
    exit;
}

$topSongs = getAppleTopSongs();
$topArtists = getAppleLibraryArtists();
$topAlbums = getAppleLibraryAlbums();

$displayName =
    $_SESSION['apple_music']['display_name']
    ?? 'Apple Music User';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        Apple Music Summary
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

            color: #FA243C;
        }

        .summary-list
        {
            list-style: none;
            margin: 0;
            padding: 0;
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
            color: #FA243C;
            text-decoration: none;
            font-weight: bold;
        }

    </style>

</head>

<body>

<header class="topbar">

    <span class="brand">
        Music Analyzer
    </span>

    <nav>
        <a href="index.php">
            Home
        </a>

        <a href="apple_summary.php"
           aria-current="page">
            My Apple Summary
        </a>

        <a href="information.php">
            Information
        </a>

        <a href="contact.html">
            Contact
        </a>

        <a href="signup.php">
            Sign Up
        </a>

        <a href="account.php">
            My Account
        </a>
    </nav>

</header>

<main>

<section class="panel">

<div class="title">

    <h1>
        <?= htmlspecialchars($displayName) ?>
    </h1>

    <p>
        Apple Music Listening Summary
    </p>

</div>

<div class="summary-container">

<!-- SONGS -->

<div class="summary-card">

<h2>
Top Songs
</h2>

<ul class="summary-list">

<?php foreach ($topSongs as $song): ?>

<li>

<div class="item-title">

    <?= htmlspecialchars($song['name']) ?>

</div>

<div class="item-detail">

    <?= htmlspecialchars($song['artist']) ?>

</div>

</li>

<?php endforeach; ?>

</ul>

</div>

<!-- ARTISTS -->

<div class="summary-card">

<h2>
Top Artists
</h2>

<ul class="summary-list">

<?php foreach ($topArtists as $artist): ?>

<li>

<div class="item-title">

    <?= htmlspecialchars($artist['name']) ?>

</div>

</li>

<?php endforeach; ?>

</ul>

</div>

<!-- ALBUMS -->

<div class="summary-card">

<h2>
Top Albums
</h2>

<ul class="summary-list">

<?php foreach ($topAlbums as $album): ?>

<li>

<div class="item-title">

    <?= htmlspecialchars($album['name']) ?>

</div>

</li>

<?php endforeach; ?>

</ul>

</div>

</div>

<div class="actions">

<a href="logout.php">
    Disconnect Apple Music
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