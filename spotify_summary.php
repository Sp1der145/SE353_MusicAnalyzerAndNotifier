<?php
session_start();
require_once 'spotify_api.php';

if (empty($_SESSION['spotify']['access_token']))
{
    header('Location: index.php?error=session_expired');
    exit;
}

$period = $_GET['period'] ?? '1month';
$theme = $_GET['theme'] ?? 'classic';

$spotifyRange = match ($period)
{
    '1week'   => 'short_term',
    '1month'  => 'short_term',
    '3months' => 'medium_term',
    '6months' => 'medium_term',
    'alltime' => 'long_term',
    default   => 'short_term'
};

$topSongs =
    getSpotifyTopSongs($spotifyRange);

$topArtists =
    getSpotifyTopArtists($spotifyRange);

$topAlbums =
    getSpotifyTopAlbums($spotifyRange);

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

        form select
        {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-left: 10px;
        }

        form label
        {
            font-weight: bold;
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

        form button
        {
            margin-left: 15px;
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            background: #1DB954;
            color: white;
            cursor: pointer;
        }

        .dark
        {
            background: #121212;
            color: white;
        }

        .dark .panel
        {
            background: #181818;
            border-color: #333;
        }

        .dark .summary-card
        {
            background: #202020;
            border-color: #444;
        }

        .dark .summary-list li
        {
            border-color: #444;
        }

        .dark .item-detail
        {
            color: #bbb;
        }

        .dark footer
        {
            background: #181818;
            color: #ccc;
        }

        .receipt
        {
            background: #f4ecd8;
            color: #222;
            font-family: "Courier New", monospace;
        }

        .receipt .panel
        {
            background: #fff8e8;
            border: 2px dashed #888;
        }

        .receipt .summary-card
        {
            background: #fff8e8;
            border: none;
            box-shadow: none;
        }

        .receipt .summary-card h2
        {
            color: black;
            border-bottom: 2px solid black;
            padding-bottom: 6px;
        }

        .receipt .summary-list li
        {
            border-bottom: 1px dotted #999;
        }

        .receipt .item-detail
        {
            color: #666;
        }

        .wrapped
{
    background:
        linear-gradient(
            135deg,
            #1DB954,
            #7b2ff7,
            #ff0055
        );
    color: white;
}

.wrapped .panel
{
    background: rgba(0,0,0,.35);
    backdrop-filter: blur(10px);
    border: none;
}

.wrapped .summary-card
{
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,.2);
}

.wrapped .summary-card h2
{
    color: #fff;
    font-size: 1.6rem;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.wrapped .item-detail
{
    color: #ddd;
}

.wrapped .summary-list li
{
    border-color: rgba(255,255,255,.2);
}

.wrapped .title h1
{
    font-size: 3rem;
    text-transform: uppercase;
}

.wrapped footer
{
    background: rgba(0,0,0,.3);
    color: white;
}
    </style>
</head>

<body class="<?= htmlspecialchars($theme) ?>">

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

<form method="get" style="margin-bottom:30px;text-align:center;">

    <label for="period">
        Time Period:
    </label>

    <select name="period" id="period">

        <option value="1week"
            <?= $period === '1week' ? 'selected' : '' ?>>
            1 Week
        </option>

        <option value="1month"
            <?= $period === '1month' ? 'selected' : '' ?>>
            1 Month
        </option>

        <option value="3months"
            <?= $period === '3months' ? 'selected' : '' ?>>
            3 Months
        </option>

        <option value="6months"
            <?= $period === '6months' ? 'selected' : '' ?>>
            6 Months
        </option>

        <option value="alltime"
            <?= $period === 'alltime' ? 'selected' : '' ?>>
            All Time
        </option>

    </select>

    <label for="theme" style="margin-left:20px;">
        Theme:
    </label>

    <select name="theme" id="theme">

        <option value="classic"
            <?= $theme === 'classic' ? 'selected' : '' ?>>
            Spotify Classic
        </option>

        <option value="dark"
            <?= $theme === 'dark' ? 'selected' : '' ?>>
            Dark Mode
        </option>

        <option value="receipt"
            <?= $theme === 'receipt' ? 'selected' : '' ?>>
            Receipt Mode
        </option>

        <option value="wrapped"
            <?= $theme === 'wrapped' ? 'selected' : '' ?>>
            Spotify Wrapped
        </option>

    </select>

    <button type="submit">
        Update
    </button>

</form>

<div class="summary-container">

<!-- TOP SONGS -->

<div class="summary-card">

<h2>
Top Songs
</h2>

<ul class="summary-list">

<?php foreach (($topSongs['items'] ?? []) as $index => $song): ?>

<li>

<div class="item-title">

    <?php if ($theme === 'wrapped' || $theme === 'receipt'): ?>
        <span style="margin-right:8px;">
            #<?= $index + 1 ?>
        </span>
    <?php endif; ?>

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

<?php foreach (($topArtists['items'] ?? []) as $index => $artist): ?>

<li>

<div class="item-title">

    <?php if ($theme === 'wrapped' || $theme === 'receipt'): ?>
        <span style="margin-right:8px;">
            #<?= $index + 1 ?>
        </span>
    <?php endif; ?>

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