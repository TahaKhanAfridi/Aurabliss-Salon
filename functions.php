<?php
require_once 'dbconfig.php';

// CLIENTS FUNCTIONS

// Get all clients with optional filtering and sorting
function getAllClients($pdo, $search = '', $status = 'all', $sort = 'recent') {
    $sql = "SELECT * FROM clientss WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
        $searchTerm = "%{$search}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if ($status !== 'all') {
        $sql .= " AND status = ?";
        $params[] = $status;
    }

    switch ($sort) {
        case 'name':
            $sql .= " ORDER BY first_name ASC, last_name ASC";
            break;
        case 'visits':
            $sql .= " ORDER BY total_visits DESC";
            break;
        case 'recent':
        default:
            $sql .= " ORDER BY last_visit DESC";
            break;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get client by ID
function getClientById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM clientss WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Add new client
function addClient($pdo, $data) {
    $sql = "INSERT INTO clientss (first_name, last_name, email, phone, birthday, status, preferred_services, referred_by, notes, total_visits, last_visit) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['first_name'],
        $data['last_name'], 
        $data['email'],
        $data['phone'],
        $data['birthday'] ?: null,
        $data['status'] ?? 'active',
        $data['preferred_services'] ?? '',
        $data['referred_by'] ?? '',
        $data['notes'] ?? '',
        $data['total_visits'] ?? 0,
        $data['last_visit'] ?? null
    ]);
}

// Update client
function updateClient($pdo, $id, $data) {
    $sql = "UPDATE clientss SET first_name=?, last_name=?, email=?, phone=?, birthday=?, status=?, preferred_services=?, referred_by=?, notes=?, total_visits=?, last_visit=? WHERE id=?";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['first_name'],
        $data['last_name'], 
        $data['email'],
        $data['phone'],
        $data['birthday'] ?: null,
        $data['status'],
        $data['preferred_services'] ?? '',
        $data['referred_by'] ?? '',
        $data['notes'] ?? '',
        $data['total_visits'] ?? 0,
        $data['last_visit'] ?? null,
        $id
    ]);
}

// Delete client
function deleteClient($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM clientss WHERE id = ?");
    return $stmt->execute([$id]);
}


// INVENTORY FUNCTIONS

// Get all inventory items with optional filtering
function getAllInventory($pdo, $search = '', $category = 'all', $status = 'all') {
    $sql = "SELECT * FROM inventory WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND (product_name LIKE ? OR sku LIKE ? OR category LIKE ?)";
        $searchTerm = "%{$search}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if ($category !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }

    if ($status === 'instock') {
        $sql .= " AND current_stock > min_stock_level";
    } elseif ($status === 'lowstock') {
        $sql .= " AND current_stock <= min_stock_level";
    }

    $sql .= " ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Get inventory item by ID
function getInventoryById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM inventory WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Add new inventory item
function addInventory($pdo, $data) {
    $sql = "INSERT INTO inventory (product_name, sku, category, brand, selling_price, cost_price, current_stock, min_stock_level, expiry_date, supplier, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['product_name'],
        $data['sku'] ?? null,
        $data['category'],
        $data['brand'] ?? '',
        $data['selling_price'],
        $data['cost_price'] ?? null,
        $data['current_stock'],
        $data['min_stock_level'] ?? 10,
        $data['expiry_date'] ?? null,
        $data['supplier'] ?? '',
        $data['description'] ?? ''
    ]);
}

// Update inventory item
function updateInventory($pdo, $id, $data) {
    $sql = "UPDATE inventory SET product_name=?, sku=?, category=?, brand=?, selling_price=?, cost_price=?, current_stock=?, min_stock_level=?, expiry_date=?, supplier=?, description=? WHERE id=?";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['product_name'],
        $data['sku'] ?? null,
        $data['category'],
        $data['brand'] ?? '',
        $data['selling_price'],
        $data['cost_price'] ?? null,
        $data['current_stock'],
        $data['min_stock_level'] ?? 10,
        $data['expiry_date'] ?? null,
        $data['supplier'] ?? '',
        $data['description'] ?? '',
        $id
    ]);
}

// Delete inventory item
function deleteInventory($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM inventory WHERE id = ?");
    return $stmt->execute([$id]);
}

// Get inventory categories
function getInventoryCategories($pdo) {
    $stmt = $pdo->query("SELECT DISTINCT category FROM inventory WHERE category IS NOT NULL AND category != '' ORDER BY category");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Get recent activities (for dashboard)
function getRecentActivities($pdo) {
    $activities = [];

    // Get recent clients added
    $stmt = $pdo->query("SELECT CONCAT(first_name, ' ', last_name) as name, created_at FROM clientss ORDER BY created_at DESC LIMIT 3");
    $recent_clients = $stmt->fetchAll();

    foreach ($recent_clients as $client) {
        $activities[] = [
            'type' => 'client_added',
            'message' => 'New client registered',
            'name' => $client['name'],
            'time' => $client['created_at']
        ];
    }

    // Get low stock alerts
    $stmt = $pdo->query("SELECT product_name, current_stock, min_stock_level FROM inventory WHERE current_stock <= min_stock_level ORDER BY current_stock ASC LIMIT 3");
    $low_stock_items = $stmt->fetchAll();

    foreach ($low_stock_items as $item) {
        $activities[] = [
            'type' => 'low_stock',
            'message' => 'Stock Alert',
            'name' => $item['product_name'],
            'time' => date('Y-m-d H:i:s')
        ];
    }

    // Sort activities by time (most recent first)
    usort($activities, function($a, $b) {
        return strtotime($b['time']) - strtotime($a['time']);
    });

    return array_slice($activities, 0, 5); // Return only top 5
}
?>
