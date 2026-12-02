<?php
require_once __DIR__ . '/auth.php';

$error = null;
$email = '';
$frequency = 'weekly';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email     = trim($_POST['email'] ?? '');
    $frequency = $_POST['frequency'] ?? '';

    if (!csrfValid()) {
        $error = 'Your session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!isset(EMAIL_FREQUENCIES[$frequency])) {
        $error = 'Please choose how often you want emails.';
    } else {
        try {
            if (saveUserSignup($email, $frequency) === 'exists') {
                $error = 'That email is already signed up. Sign in to change your frequency.';
            } else {
                header('Location: index.php?signed_up=' . urlencode($frequency));
                exit;
            }
        } catch (PDOException $e) {
            error_log('Signup failed: ' . $e->getMessage());
            $error = 'Could not save your signup. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Music Analyzer – Sign Up</title>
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
            <a href="signup.php" aria-current="page">Sign Up</a>
            <a href="account.php">My Account</a>
        </nav>
    </header>

    <main>
        <section class="panel">
            <div class="title">
                <h1>Sign Up for Emails</h1>
                <p>Get a summary of your listening habits delivered to your inbox.</p>
            </div>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form class="signup-form" method="post" action="signup.php">
                <?= csrfField() ?>

                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required maxlength="254"
                           value="<?= htmlspecialchars($email) ?>">
                </div>

                <div>
                    <label for="frequency">Email frequency</label>
                    <select id="frequency" name="frequency" required>
                        <?php foreach (EMAIL_FREQUENCIES as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $value === $frequency ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit">Sign Up</button>
            </form>

            <p class="notice">
                Already signed up? <a href="signin.php">Sign in</a> to change your frequency.
            </p>
        </section>
    </main>

    <footer>
        <span>SE 353 01 : Software Engineering</span>
        <span>Group : Sego, Upton, Fisher</span>
    </footer>
</body>

</html>
