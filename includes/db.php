<?php
/**
 * SQLite Database Connection
 * The database file will be created automatically in the includes directory.
 */
$db_file = __DIR__ . '/adsmanager.db';

try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Auto-initialize the users table if it doesn't exist
    // Note: SQLite uses INTEGER PRIMARY KEY AUTOINCREMENT for auto-incrementing IDs.
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        password_hash TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        reset_token TEXT DEFAULT NULL,
        reset_expires DATETIME DEFAULT NULL
    )");

    // Create account_settings table
    $pdo->exec("CREATE TABLE IF NOT EXISTS account_settings (
        user_id INTEGER PRIMARY KEY,
        developer_token TEXT,
        client_id TEXT,
        client_secret TEXT,
        refresh_token TEXT,
        customer_id TEXT,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");

} catch (PDOException $e) {

    die("Error connecting to database: " . $e->getMessage());
}
