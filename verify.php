<?php
// Landing page for emailed sign-in links.
// The link only shows a button; the token is used when the button is clicked.
// That stops email scanners that pre-open links from using up the token.
require_once __DIR__ . '/auth.php';

$token = $_POST['token'] ?? $_GET['token'] ?? '';

if (!preg_match('/^[0-9a-f]{64}$/', $token)) {
    header('Location: signin.php?error=invalid_link');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfValid()) {
    try {
        $userId = consumeLoginToken($token);
    } catch (PDOException $e) {
        error_log('Sign-in link check failed: ' . $e->getMessage());
        $userId = null;
    }

    if ($userId === null) {
        header('Location: signin.php?error=invalid_link');
        exit;
    }

    signIn($userId);
    header('Location: account.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Music Analyzer – Sign In</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="topbar">
        <span class="brand">Music Analyzer</span>
    </header>

    <main>
        <section class="panel">
            <div class="title">
                <h1>Finish Signing In</h1>
                <p>Click below to sign in to Music Analyzer.</p>
            </div>

            <form class="signup-form" method="post" action="verify.php">
                <?= csrfField() ?>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                <button type="submit">Sign In</button>
            </form>
        </section>
    </main>

    <footer>
        <span>SE 353 01 : Software Engineering</span>
        <span>Group : Sego, Upton, Fisher</span>
    </footer>
</body>

</html>
