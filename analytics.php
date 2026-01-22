<?php
require_once 'dbconnect2.php';  // same db.php from previous message

// ────────────────────────────────────────────────
// Time range (you can add filters later)
$month_start = date('Y-m-01');
$month_end   = date('Y-m-t');
$year_start  = date('Y-01-01');

// A. Total Appointments this month (from appointments table)
//    If you don't have appointments table yet → comment this and use invoices count below
$stmt = $pdo->prepare("
    SELECT COUNT(*) as total 
    FROM appointments 
    WHERE appointment_date BETWEEN ? AND ? 
      AND status IN ('Confirmed','Completed')
");
$stmt->execute([$month_start, $month_end]);
$total_appointments = $stmt->fetchColumn() ?: 0;

// Alternative: count invoices this month
// $stmt = $pdo->prepare("SELECT COUNT(*) FROM invoices WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 MONTH)");
// $stmt->execute([$month_start, $month_start]);
// $total_appointments = $stmt->fetchColumn() ?: 0;

// B. Total Sales this month
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(grand_total), 0) as total 
    FROM invoices 
    WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 MONTH)
");
$stmt->execute([$month_start, $month_start]);
$total_sales = number_format($stmt->fetchColumn() ?: 0);

// C. Most Popular Services (top 6 this month)
$stmt = $pdo->prepare("
    SELECT description, COUNT(*) as count, SUM(total) as revenue
    FROM invoice_items ii
    JOIN invoices i ON ii.invoice_id = i.id
    WHERE i.created_at >= ? AND i.created_at < DATE_ADD(?, INTERVAL 1 MONTH)
    GROUP BY description
    ORDER BY count DESC
    LIMIT 6
");
$stmt->execute([$month_start, $month_start]);
$popular_services = $stmt->fetchAll();

// Fill missing labels/data
$service_labels = [];
$service_counts = [];
foreach ($popular_services as $row) {
    $service_labels[] = $row['description'];
    $service_counts[] = $row['count'];
}
while (count($service_labels) < 6) {
    $service_labels[] = "Other";
    $service_counts[] = 0;
}

// D. Sales Trend – last 12 months
$sales_trend_labels = [];
$sales_trend_data   = [];
for ($i = 11; $i >= 0; $i--) {
    $m = date('Y-m-01', strtotime("-$i months"));
    $sales_trend_labels[] = date('M', strtotime($m));

    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(grand_total), 0) as total
        FROM invoices 
        WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 MONTH)
    ");
    $stmt->execute([$m, $m]);
    $sales_trend_data[] = round($stmt->fetchColumn() ?: 0);
}

// E. Peak Hours (from appointments — if no table, skip or fake it)
$peak_hours_data = array_fill(0, 11, 0); // 9AM to 7PM
if (true) { // change to false if no appointments table
    $stmt = $pdo->prepare("
        SELECT HOUR(appointment_time) as hr, COUNT(*) as cnt
        FROM appointments
        WHERE appointment_date BETWEEN ? AND ?
          AND status IN ('Confirmed','Completed')
        GROUP BY hr
    ");
    $stmt->execute([$month_start, $month_end]);
    foreach ($stmt->fetchAll() as $row) {
        $idx = $row['hr'] - 9;
        if ($idx >= 0 && $idx < 11) $peak_hours_data[$idx] = $row['cnt'];
    }
}

// F. Staff Performance (appointments completed this month)
$stmt = $pdo->prepare("
    SELECT s.full_name AS name, COUNT(a.id) as appointments
    FROM staff s
    LEFT JOIN appointments a 
        ON s.id = a.staff_id
        AND a.appointment_date BETWEEN ? AND ?
        AND a.status = 'Completed'
    GROUP BY s.id, s.full_name
    ORDER BY appointments DESC
    LIMIT 6
");
$stmt->execute([$month_start, $month_end]);
$staff_data = $stmt->fetchAll();

// If no staff data → fallback to dummy or remove chart
$staff_names  = [];
$staff_counts = [];
foreach ($staff_data as $row) {
    $staff_names[]  = $row['name'];          // <-- using alias "name"
    $staff_counts[] = $row['appointments'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraBliss Salon Analytics Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>   
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        /* Your original styles — kept almost same */
        body {
            background-color: #E6D3B3;
            color: #d4af84;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          }
          
        .navbar {
            background-color: #f5f0e8;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .summary-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .summary-card.sales {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .summary-card.inventory {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .summary-card.staff {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        .chart-container {
            position: relative;
            height: 380px;
            padding: 20px;
        }
        h1, h5 {
            font-weight: 600;
        }
        .badge-trend {
            font-size: 0.9rem;
            padding: 0.5em 1em;
            border-radius: 50px;
        }
        .card { border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.3s; }
        .card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .summary-card { color: white; }
        .chart-container { position: relative; height: 360px; padding: 15px; }
        h1, h5 { font-weight: 600; color: #3c2a10; }
        .badge-trend { border-radius: 50px; font-weight: 500; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background: #fefefe #cfa678 #fefefe; box-shadow: 0 3px 15px rgba(0,0,0,0.08);">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-3" href="#">
            <i class="bi bi-scissors text-primary"></i> AuraBliss Analytics
        </a>
        <a href="adminpanel.php" class="btn btn-primary">
    ← Back to Dashboard
</a>

        <div class="d-flex align-items-center">
            <span class="me-3 text-muted">Last updated: <?= date('d M Y H:i') ?></span>
            <button class="btn btn-outline-primary rounded-pill"><i class="bi bi-download"></i> Export</button>
        </div>
    </div>
</nav>
    <div class="container-fluid py-5">
        <h1 class="text-center mb-5 text-dark">AuraBliss Performance Dashboard</h1>
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card summary-card h-100 text-white">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5><i class="bi bi-calendar-check"></i> Total Appointments</h5>
                            <h2 class="mb-0">1,245</h2>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark badge-trend"><i class="bi bi-arrow-up"></i> +12% vs last month</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card summary-card sales h-100 text-white">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5><i class="bi bi-currency-dollar"></i> Total Sales</h5>
                            <h2 class="mb-0">45,678</h2>
                        </div>
                        <div class="mt-3">
                            <span class="badge bg-light text-dark badge-trend"><i class="bi bi-arrow-up"></i> +8% vs last month</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card summary-card inventory h-100 text-white">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5><i class="bi bi-box-seam"></i> Inventory Level</h5>
                            <h2 class="mb-0">90%</h2>
                        </div>
                        <div class="mt-3">
                            <small><i class="bi bi-exclamation-triangle"></i> 10 items low in stock</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card summary-card staff h-100 text-white">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5><i class="bi bi-star"></i> Staff Performance</h5>
                            <h2 class="mb-0">92%</h2>
                        </div>
                        <div class="mt-3">
                            <small>Average client satisfaction rating</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="mb-1"><i class="bi bi-pie-chart text-primary"></i> Most Popular Services</h5>
                        <p class="text-muted">Top booked services this month</p>
                    </div>
                    <div class="card-body chart-container">
                        <canvas id="popularServicesChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="mb-1"><i class="bi bi-clock-history text-primary"></i> Peak Booking Hours</h5>
                        <p class="text-muted">Daily appointment distribution</p>
                    </div>
                    <div class="card-body chart-container">
                        <canvas id="peakHoursChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="mb-1"><i class="bi bi-graph-up text-primary"></i> Sales Trend (2025)</h5>
                        <p class="text-muted">Monthly revenue performance</p>
                    </div>
                    <div class="card-body chart-container">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="mb-1"><i class="bi bi-basket text-primary"></i> Inventory Usage Trends</h5>
                        <p class="text-muted">Top consumed products this month</p>
                    </div>
                    <div class="card-body chart-container">
                        <canvas id="inventoryUsageChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

       
        <div class="row g-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="mb-1"><i class="bi bi-people text-primary"></i> Staff Performance Ranking</h5>
                        <p class="text-muted">Appointments completed this month</p>
                    </div>
                    <div class="card-body chart-container">
                        <canvas id="staffPerformanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
Chart.defaults.font.family = "'Poppins', sans-serif";
        Chart.defaults.color = '#555';

        new Chart(document.getElementById('popularServicesChart'), {
            type: 'doughnut',
            data: {
                labels: ['Hair Cut', 'Manicure', 'Massage', 'Facial', 'Hair Coloring', 'Others'],
                datasets: [{
                    data: [350, 280, 220, 180, 150, 65],
                    backgroundColor: ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#feca57', '#d0d0d0'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20 } }
                }
            }
        });

        new Chart(document.getElementById('peakHoursChart'), {
            type: 'bar',
            data: {
                labels: ['9AM', '10AM', '11AM', '12PM', '1PM', '2PM', '3PM', '4PM', '5PM', '6PM', '7PM'],
                datasets: [{
                    label: 'Appointments',
                    data: [45, 80, 120, 90, 60, 110, 140, 130, 100, 85, 50],
                    backgroundColor: '#667eea',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });

            new Chart(document.getElementById('salesTrendChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [32000, 35000, 38000, 36000, 40000, 42000, 45000, 43000, 48000, 50000, 48000, 45678],
                    borderColor: '#f093fb',
                    backgroundColor: 'rgba(240, 147, 251, 0.2)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });

        new Chart(document.getElementById('inventoryUsageChart'), {
            type: 'bar',
            data: {
                labels: ['Shampoo', 'Conditioner', 'Hair Dye', 'Nail Polish', 'Essential Oil', 'Face Cream'],
                datasets: [{
                    label: 'Units Used',
                    data: [220, 180, 150, 120, 100, 80],
                    backgroundColor: '#4facfe',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } }
            }
        });

        new Chart(document.getElementById('staffPerformanceChart'), {
            type: 'bar',
            data: {
                labels: ['Maha', 'Zeenat', 'Arifa', 'Sara', 'Ayesha', 'Anaya'],
                datasets: [{
                    label: 'Appointments',
                    data: [280, 250, 220, 200, 180, 150],
                    backgroundColor: ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#feca57', '#a8e6cf'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>