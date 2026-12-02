<?php

// Allowed email frequencies; must match the ENUM on users.frequency.
const EMAIL_FREQUENCIES = [
    'daily'   => 'Daily',
    'weekly'  => 'Weekly',
    'monthly' => 'Monthly',
];

function getDb(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $config = require __DIR__ . '/db_config.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['dbname']
        );

        $pdo = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    return $pdo;
}

// Adds the email if it isn't already stored. Returns true on success.
function saveUserEmail(string $email): bool
{
    $email = strtolower(trim($email));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $stmt = getDb()->prepare('INSERT IGNORE INTO users (email) VALUES (?)');
    $stmt->execute([$email]);

    return true;
}

// Signs a user up. Returns 'created', 'exists' (email already signed up;
// frequency left unchanged so only a signed-in user can change it) or 'invalid'.
function saveUserSignup(string $email, string $frequency): string
{
    $email = strtolower(trim($email));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !isset(EMAIL_FREQUENCIES[$frequency])) {
        return 'invalid';
    }

    $stmt = getDb()->prepare('INSERT IGNORE INTO users (email, frequency) VALUES (?, ?)');
    $stmt->execute([$email, $frequency]);

    return $stmt->rowCount() === 1 ? 'created' : 'exists';
}

function findUserByEmail(string $email): ?array
{
    $stmt = getDb()->prepare('SELECT id, email, frequency FROM users WHERE email = ?');
    $stmt->execute([strtolower(trim($email))]);

    return $stmt->fetch() ?: null;
}

function findUserById(int $id): ?array
{
    $stmt = getDb()->prepare('SELECT id, email, frequency FROM users WHERE id = ?');
    $stmt->execute([$id]);

    return $stmt->fetch() ?: null;
}

function updateUserFrequency(int $userId, string $frequency): bool
{
    if (!isset(EMAIL_FREQUENCIES[$frequency])) {
        return false;
    }

    $stmt = getDb()->prepare('UPDATE users SET frequency = ? WHERE id = ?');
    $stmt->execute([$frequency, $userId]);

    return true;
}

// ---- Emailed sign-in links ----

const LOGIN_TOKEN_MINUTES = 15;

// Creates a one-time sign-in token and returns it. Only its SHA-256 hash is
// stored, so a leaked database can't be used to sign in. Returns null if a
// link was already sent to this user in the last minute (stops spamming).
function createLoginToken(int $userId): ?string
{
    $db = getDb();

    $recent = $db->prepare(
        'SELECT 1 FROM login_tokens
         WHERE user_id = ? AND created_at > NOW() - INTERVAL 1 MINUTE'
    );
    $recent->execute([$userId]);
    if ($recent->fetch()) {
        return null;
    }

    $token = bin2hex(random_bytes(32));

    $stmt = $db->prepare(
        'INSERT INTO login_tokens (user_id, token_hash, expires_at)
         VALUES (?, ?, NOW() + INTERVAL ' . LOGIN_TOKEN_MINUTES . ' MINUTE)'
    );
    $stmt->execute([$userId, hash('sha256', $token)]);

    return $token;
}

// Marks the token used and returns its user id, or null if the token is
// unknown, expired or already used.
function consumeLoginToken(string $token): ?int
{
    $db   = getDb();
    $hash = hash('sha256', $token);

    $stmt = $db->prepare(
        'UPDATE login_tokens SET used_at = NOW()
         WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()'
    );
    $stmt->execute([$hash]);

    if ($stmt->rowCount() !== 1) {
        return null;
    }

    $stmt = $db->prepare('SELECT user_id FROM login_tokens WHERE token_hash = ?');
    $stmt->execute([$hash]);

    return (int) $stmt->fetchColumn();
}

function getAllUserEmails(): array
{
    return getDb()
        ->query('SELECT email FROM users ORDER BY created_at')
        ->fetchAll(PDO::FETCH_COLUMN);
}
