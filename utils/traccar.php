<?php
/**
 * Returns Traccar connection info for the given user.
 * – serverUrl  : your Traccar base URL
 * – token      : any valid Traccar token (admin or user)
 * – deviceId   : INT deviceId that belongs to this driver
 */
function getTraccarVars(PDO $pdo, int $user_id): array
{
    // 🔸 You need ONE column in `users` to hold the Traccar deviceId.
    //     Run once in MySQL:   ALTER TABLE users ADD COLUMN traccar_device_id INT;
    $stmt = $pdo->prepare("SELECT traccar_device_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $deviceId = (int) $stmt->fetchColumn();   // ← NULL if not set

    return [
        'serverUrl' => 'https://track.example.com',  // ← change to your server
        'token'     => 'YOUR_TRACCAR_TOKEN',         // ← paste a valid token
        'deviceId'  => $deviceId
    ];
}
