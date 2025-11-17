<?php

function isPasswordHash(string $value): bool
{
    return password_get_info($value)['algo'] !== 0;
}

function fetchSignupUser(PDO $conn, string $username): ?array
{
    $stmt = $conn->prepare("SELECT id, username, email, password FROM signupdata WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function fetchLegacyUser(PDO $conn, string $username): ?array
{
    $stmt = $conn->prepare("SELECT id, username, password FROM logindata WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function generateFallbackEmail(string $username, ?int $suffix = null): string
{
    $safe = preg_replace('/[^a-z0-9_\-]/i', '', $username) ?: 'user';
    $suffix = $suffix ?? random_int(1000, 9999);
    return strtolower($safe) . '_' . $suffix . '@legacy.local';
}

function persistSignupCredentials(PDO $conn, string $username, string $hashedPassword, ?string $email = null): array
{
    $existing = fetchSignupUser($conn, $username);
    if ($existing) {
        $emailToUse = $existing['email'] !== '' ? $existing['email'] : ($email ?: generateFallbackEmail($username, (int) $existing['id']));
        $stmt = $conn->prepare("UPDATE signupdata SET password = ?, email = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $emailToUse, $existing['id']]);
        $existing['password'] = $hashedPassword;
        $existing['email'] = $emailToUse;
        return $existing;
    }

    $emailToUse = $email ?: generateFallbackEmail($username);
    $stmt = $conn->prepare("INSERT INTO signupdata (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $emailToUse, $hashedPassword]);

    return [
        'id' => (int) $conn->lastInsertId(),
        'username' => $username,
        'email' => $emailToUse,
        'password' => $hashedPassword,
    ];
}

function upgradeLegacyUser(PDO $conn, array $legacyUser, string $plainPassword): ?array
{
    $stored = $legacyUser['password'];
    $isHashed = isPasswordHash($stored);
    $isValid = $isHashed ? password_verify($plainPassword, $stored) : hash_equals($stored, $plainPassword);

    if (!$isValid) {
        return null;
    }

    $finalHash = $isHashed ? $stored : password_hash($plainPassword, PASSWORD_DEFAULT);
    $profile = persistSignupCredentials($conn, $legacyUser['username'], $finalHash);

    $stmt = $conn->prepare("UPDATE logindata SET password = ? WHERE id = ?");
    $stmt->execute([$finalHash, $legacyUser['id']]);

    return $profile;
}

function forceHashLegacyPassword(PDO $conn, array $legacyUser): array
{
    $stored = $legacyUser['password'];
    $finalHash = isPasswordHash($stored) ? $stored : password_hash($stored, PASSWORD_DEFAULT);
    $profile = persistSignupCredentials($conn, $legacyUser['username'], $finalHash);

    $stmt = $conn->prepare("UPDATE logindata SET password = ? WHERE id = ?");
    $stmt->execute([$finalHash, $legacyUser['id']]);

    return $profile;
}

