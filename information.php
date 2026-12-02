<?php
session_start();

$spotifyConnected = !empty($_SESSION['spotify']);
$appleConnected   = !empty($_SESSION['apple_music']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About MAaN</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .info-content {
            display: flex;
            flex-direction: column;
            gap: 24px;
            text-align: left;
        }

        .info-section h2 {
            margin-bottom: 10px;
            color: #1f2430;
        }

        .info-section p,
        .info-section li {
            color: #5b6475;
            line-height: 1.7;
        }

        .info-section ul {
            margin-top: 10px;
            padding-left: 20px;
        }

        .status-container {
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

    <header class="topbar">
        <span class="brand">Music Analyzer</span>
        <nav>
            <a href="index.php">Home</a>
            <a href="spotify_summary.php">My Summary</a>
            <a href="information.php" aria-current="page">Information</a>
            <a href="contact.html">Contact</a>
            <a href="signup.php">Sign Up</a>
            <a href="account.php">My Account</a>
        </nav>
    </header>

    <main>
        <section class="panel">

            <div class="title">
                <h1>About Music Analyzer and Notifier</h1>
                <p>
                    Learn more about the purpose, features, and goals of the MAaN platform.
                </p>
            </div>

            <div class="status-container">

                <?php if ($spotifyConnected): ?>
                    <p class="success">
                        ✓ Spotify Successfully Connected
                    </p>
                <?php endif; ?>

                <?php if ($appleConnected): ?>
                    <p class="success">
                        ✓ Apple Music Successfully Connected
                    </p>
                <?php endif; ?>

            </div>

            <div class="info-content">

                <div class="info-section">
                    <h2>What is MAaN?</h2>

                    <p>
                        Music Analyzer and Notifier (MAaN) is a web application that
                        connects to music streaming platforms and provides insights
                        into user listening habits and preferences.
                    </p>
                </div>

                <div class="info-section">
                    <h2>Project Purpose</h2>

                    <p>
                        The goal of MAaN is to help users better understand their
                        music tastes through analytics built from streaming data.
                        By integrating directly with music services, the platform
                        can generate summaries of favorite artists, songs, albums,
                        and listening trends.
                    </p>
                </div>

                <div class="info-section">
                    <h2>Current Features</h2>

                    <ul>
                        <li>Spotify account authentication</li>
                        <li>Apple Music integration framework</li>
                        <li>Top song analysis</li>
                        <li>Top artist analysis</li>
                        <li>Top album summaries</li>
                        <li>User listening dashboards</li>
                    </ul>
                </div>

                <div class="info-section">
                    <h2>Future Enhancements</h2>

                    <ul>
                        <li>Full Apple Music account support</li>
                        <li>Cross-platform music comparisons</li>
                        <li>Listening trend visualizations</li>
                        <li>Music recommendation notifications</li>
                        <li>Custom user reports and analytics</li>
                    </ul>
                </div>

                <div class="info-section">
                    <h2>Privacy and Security</h2>

                    <p>
                        MAaN uses official streaming-service APIs for authentication.
                        User passwords are never stored by the application. Access
                        is granted through secure authorization tokens provided by
                        Spotify and Apple Music.
                    </p>
                </div>

                <div class="info-section">
                    <h2>Development Team</h2>

                    <p>
                        This project was created for SE 353 Software Engineering by:
                    </p>

                    <ul>
                        <li>Connor Upton</li>
                        <li>Griffin Sego</li>
                        <li>Josh Fisher</li>
                    </ul>
                </div>

            </div>

        </section>
    </main>

    <footer>
        <span>SE 353 01 : Software Engineering</span>
        <span>Group : Sego, Upton, Fisher</span>
    </footer>

</body>

</html>