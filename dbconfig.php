<?php
require_once 'utils.php';

/* ─────────────────────────────────────────
   DATABASE CONFIG
───────────────────────────────────────── */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aurabliss_salon');

/* ─────────────────────────────────────────
   CONNECT PDO
───────────────────────────────────────── */
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

/* ─────────────────────────────────────────
   TOTAL COUNTS (FIXED)
───────────────────────────────────────── */
function getTotalCounts($pdo) {
    $counts = [];

    // ✅ Total clients
    $counts['total_clients'] =
        $pdo->query("SELECT COUNT(*) FROM clientss")->fetchColumn();

    // ❌ status column REMOVED (was causing error)
    // Using total clients as active clients
    $counts['active_clients'] = $counts['total_clients'];

    // ❌ vip / status REMOVED (safe default)
    $counts['vip_clients'] = 0;

    // ✅ Total products
    $counts['total_products'] =
        $pdo->query("SELECT COUNT(*) FROM inventory_items")->fetchColumn();

    // ❌ min_stock_level REMOVED (safe fixed threshold)
    $counts['low_stock'] =
        $pdo->query("SELECT COUNT(*) FROM inventory_items WHERE current_stock <= 5")
            ->fetchColumn();

    return $counts;
}

/* ─────────────────────────────────────────
   RECENT CLIENTS (FIXED)
───────────────────────────────────────── */
function getRecentClients($pdo, $limit = 5) {
    // ❌ created_at REMOVED → using id
    $stmt = $pdo->prepare(
        "SELECT * FROM clientss ORDER BY id DESC LIMIT $limit"
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

/* ─────────────────────────────────────────
   RECENT INVENTORY (FIXED)
───────────────────────────────────────── */
function getRecentInventory($pdo, $limit = 5) {
    // ❌ created_at REMOVED → using id
    $stmt = $pdo->prepare(
        "SELECT * FROM inventory_items ORDER BY id DESC LIMIT $limit"
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

/* ─────────────────────────────────────────
   TOP CLIENTS (SAFE)
───────────────────────────────────────── */
function getTopClients($pdo, $limit = 3) {
    $stmt = $pdo->prepare(
        "SELECT * FROM clientss ORDER BY total_visits DESC LIMIT $limit"
    );
    $stmt->execute();
    return $stmt->fetchAll();
}
