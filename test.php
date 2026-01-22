<?php
// Test script to verify database connection and functionality

echo "<h2>Testing Salon Management System</h2>";

// Include configuration
require_once 'dbconfig.php';

echo "<h3>Database Connection Test:</h3>";
try {
    $pdo->query("SELECT 1");
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    exit;
}

echo "<h3>Testing Functions:</h3>";

// Test getting total counts
$counts = getTotalCounts($pdo);
echo "<p>✓ Total clients: " . $counts['total_clients'] . "</p>";
echo "<p>✓ Active clients: " . $counts['active_clients'] . "</p>";
echo "<p>✓ VIP clients: " . $counts['vip_clients'] . "</p>";
echo "<p>✓ Total products: " . $counts['total_products'] . "</p>";
echo "<p>✓ Low stock items: " . $counts['low_stock'] . "</p>";

// Test getting recent clients
$recentClients = getRecentClients($pdo, 3);
echo "<p>✓ Retrieved " . count($recentClients) . " recent clients</p>";

// Test getting recent inventory
$recentInventory = getRecentInventory($pdo, 3);
echo "<p>✓ Retrieved " . count($recentInventory) . " recent inventory items</p>";

// Test getting top clients
$topClients = getTopClients($pdo, 3);
echo "<p>✓ Retrieved " . count($topClients) . " top clients</p>";

echo "<h3>System Ready!</h3>";
echo "<p>You can now access the following pages:</p>";
echo "<ul>";
echo "<li><a href='home.php'>Home Dashboard</a></li>";
echo "<li><a href='clients.php'>Clients Management</a></li>";
echo "<li><a href='inventory.php'>Inventory Management</a></li>";
echo "</ul>";

echo "<h3>To set up the database:</h3>";
echo "<ol>";
echo "<li>Start your MySQL server (e.g., via XAMPP Control Panel)</li>";
echo "<li>Import the database.sql file into your MySQL server:</li>";
echo "<ul>";
echo "<li>Option 1: Using phpMyAdmin - Create a new database 'salon_management' and import database.sql</li>";
echo "<li>Option 2: Using MySQL command line - Run: mysql -u root -p &lt; database.sql</li>";
echo "</ul>";
echo "<li>Update config.php if your MySQL credentials differ (default: root with no password)</li>";
echo "</ol>";

echo "<h3>Next Steps:</h3>";
echo "<p>After setting up the database, access these pages:</p>";
echo "<ul>";
echo "<li><a href='home.php'>Home Dashboard</a></li>";
echo "<li><a href='clients.php'>Clients Management</a></li>";
echo "<li><a href='inventory.php'>Inventory Management</a></li>";
echo "</ul>";
?>