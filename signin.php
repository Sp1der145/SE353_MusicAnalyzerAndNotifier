<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/mailer.php';

if (currentUser()) {
    header('Location: account.php');
    exit;
}

$errors = [
    'invalid_link' => 'That sign-in link is invalid, expired or already used. Request a new one below.',
];

$error     = $errors[$_GET['error'] ?? ''] ?? null;
$sent      = isset($_GET['sent']);
$signedOut = isset($_GET['signed_out']);
$email     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!csrfValid()) {
        $error = 'Your session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $user = findUserByEmail($email);
            $token = $user ? createLoginToken((int) $user['id']) : null;

            if ($token !== null && !sendLoginLinkEmail($user['email'], $token)) {
                $error = 'We could not send the email. Please try again later.';
            } else {
                // Same message whether or not the email is signed up, so this
                // form can't be used to find out who has an account.
                header('Location: signin.php?sent=1');
                exit;
            }
        } catch (PDOException $e) {
            error_log('Sign-in failed: ' . $e->getMessage());
            $error = 'Something went wrong. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Music Analyzer – Sign In</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="topbar">
        <span class="brand">Music Analyzer</span>
        <nav>
            <a href="index.php">Home</a>
            <a href="spotify_summary.php">My Summary</a>
            <a href="information.php">Information</a>
            <a href="contact.html">Contact</a>
            <a href="signup.php">Sign Up</a>
            <a href="account.php" aria-current="page">My Account</a>
        </nav>
    </header>

    <main>
        <section class="panel">
            <div class="title">
                <h1>Sign In</h1>
                <p>Enter the email you signed up with and we'll send you a sign-in link.</p>
            </div>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <?php if ($sent): ?>
                <p class="success">
                    If that email is signed up, a sign-in link is on its way.
                    It expires in <?= LOGIN_TOKEN_MINUTES ?> minutes.
                </p>
            <?php endif; ?>

            <?php if ($signedOut): ?>
                <p class="success">You've been signed out.</p>
            <?php endif; ?>

            <form class="signup-form" method="post" action="signin.php">
                <?= csrfField() ?>

                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required maxlength="254"
                           value="<?= htmlspecialchars($email) ?>">
                </div>

                <button type="submit">Email Me a Sign-In Link</button>
            </form>

            <p class="notice">
                Not signed up yet? <a href="signup.php">Sign up for emails</a>.
            </p>
        </section>
    </main>

    <footer>
        <span>SE 353 01 : Software Engineering</span>
        <span>Group : Sego, Upton, Fisher</span>
    </footer>
</body>

</html>
