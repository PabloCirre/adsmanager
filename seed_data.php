<?php
require_once __DIR__ . '/includes/db.php';

// Get demo user ID
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = 'demo@adsmanager.cloud'");
$stmt->execute();
$user = $stmt->fetch();

if (!$user) {
    die("Error: Demo user not found. Run create_demo.php first.");
}

$userId = $user['id'];

$campaigns = [
    ['Google Search - Europe Alpha', 'Active', 1450.50, 240, 4.5],
    ['Sitemap Scan: /blog/tech', 'Processing', 0, 0, 0],
    ['Remarketing - US West', 'Paused', 890.20, 110, 3.2],
    ['AI Creatives: Summer 2026', 'Active', 2100.00, 560, 5.8]
];

try {
    // Create campaigns table if it doesn't exist (though it should be in db.php)
    $pdo->exec("CREATE TABLE IF NOT EXISTS campaigns (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        name TEXT,
        status TEXT,
        spend REAL,
        conversions INTEGER,
        roi REAL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Clear old demo data
    $stmt = $pdo->prepare("DELETE FROM campaigns WHERE user_id = ?");
    $stmt->execute([$userId]);

    $stmt = $pdo->prepare("INSERT INTO campaigns (user_id, name, status, spend, conversions, roi) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($campaigns as $c) {
        $stmt->execute([$userId, $c[0], $c[1], $c[2], $c[3], $c[4]]);
    }

    echo "SUCCESS: Seeded 4 demo campaigns for account ID $userId";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
