<?php
// Session helpers for email sign-in. Include at the top of a page.

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/db.php';

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfValid(): bool
{
    return hash_equals(csrfToken(), $_POST['csrf_token'] ?? '');
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

function signIn(int $userId): void
{
    session_regenerate_id(true); // new session id so an old one can't be reused
    $_SESSION['user_id'] = $userId;
}

function signOut(): void
{
    unset($_SESSION['user_id']); // keeps any Spotify/Apple session data
    session_regenerate_id(true);
}

// Returns the signed-in user, or null.
function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $user = findUserById((int) $_SESSION['user_id']);
    if ($user === null) {
        unset($_SESSION['user_id']); // account was deleted
    }

    return $user;
}
