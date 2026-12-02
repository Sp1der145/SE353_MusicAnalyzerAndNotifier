<?php
require_once __DIR__ . '/auth.php';

try {
    $user = currentUser();
} catch (PDOException $e) {
    error_log('Account lookup failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Something went wrong. Please try again later.');
}

if ($user === null) {
    header('Location: signin.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $error = 'Your session expired. Please try again.';
    } elseif (($_POST['action'] ?? '') === 'signout') {
        signOut();
        header('Location: signin.php?signed_out=1');
        exit;
    } elseif (!updateUserFrequency((int) $user['id'], $_POST['frequency'] ?? '')) {
        $error = 'Please choose how often you want emails.';
    } else {
        header('Location: account.php?saved=1');
        exit;
    }
}

$saved = isset($_GET['saved']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Music Analyzer – My Account</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="topbar">
        <span class="brand">Music Analyzer</span>
        <nav>
            <a href="index.php">Home</a>
            <a href="information.html">Information</a>
            <a href="contact.html">Contact</a>
            <a href="signup.php">Sign Up</a>
            <a href="account.php" aria-current="page">My Account</a>
        </nav>
    </header>

    <main>
        <section class="panel">
            <div class="title">
                <h1>My Account</h1>
                <p>Signed in as <strong><?= htmlspecialchars($user['email']) ?></strong></p>
            </div>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <?php if ($saved): ?>
                <p class="success">
                    Saved. We'll email you <?= htmlspecialchars(strtolower(EMAIL_FREQUENCIES[$user['frequency']])) ?>.
                </p>
            <?php endif; ?>

            <form class="signup-form" method="post" action="account.php">
                <?= csrfField() ?>

                <div>
                    <label for="frequency">Email frequency</label>
                    <select id="frequency" name="frequency" required>
                        <?php foreach (EMAIL_FREQUENCIES as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $value === $user['frequency'] ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit">Save</button>
            </form>

            <form class="signup-form signout-form" method="post" action="account.php">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="signout">
                <button type="submit" class="secondary">Sign Out</button>
            </form>
        </section>
    </main>

    <footer>
        <span>SE 353 01 : Software Engineering</span>
        <span>Group : Sego, Upton, Fisher</span>
    </footer>
</body>

</html>
