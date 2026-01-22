<?php
require_once 'dbconnect2.php';

// Generate next invoice number (INV-20260116-0001 format)
function getNextInvoiceNumber($pdo) {
    $today = date('Ymd');
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM invoices WHERE invoice_number LIKE ?");
    $stmt->execute(["INV-$today%"]);
    $count = $stmt->fetch()['cnt'] + 1;
    return "INV-$today-" . str_pad($count, 4, '0', STR_PAD_LEFT);
}

$invoice_number = getNextInvoiceNumber($pdo);
$today = date('d/m/Y');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_invoice') {
    $client_name  = trim($_POST['client_name'] ?? '');
    $client_phone = trim($_POST['client_phone'] ?? '');
    $client_email = trim($_POST['client_email'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'Cash';

    $items = json_decode($_POST['items_json'] ?? '[]', true);

    if (empty($client_name) || empty($items)) {
        $error = "Client name and at least one item required.";
    } else {
        try {
            $pdo->beginTransaction();

            // Save / get client
            $stmt = $pdo->prepare("SELECT id FROM clients WHERE phone = ? LIMIT 1");
            $stmt->execute([$client_phone]);
            $client = $stmt->fetch();

            if ($client) {
                $client_id = $client['id'];
            } else {
                $stmt = $pdo->prepare("INSERT INTO clients (name, phone, email) VALUES (?,?,?)");
                $stmt->execute([$client_name, $client_phone, $client_email]);
                $client_id = $pdo->lastInsertId();
            }

            // Calculate totals
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['qty'] * $item['price'];
            }
            $grand_total = $subtotal; // add discount/tax logic here later if needed

            // Save invoice
            $stmt = $pdo->prepare("
                INSERT INTO invoices 
                (invoice_number, client_id, subtotal, grand_total, payment_method, payment_status)
                VALUES (?,?,?,?,?, 'Paid')
            ");
            $stmt->execute([$invoice_number, $client_id, $subtotal, $grand_total, $payment_method]);
            $invoice_id = $pdo->lastInsertId();

            // Save items
            $stmt = $pdo->prepare("
                INSERT INTO invoice_items 
                (invoice_id, description, quantity, unit_price, total)
                VALUES (?,?,?,?,?)
            ");
            foreach ($items as $item) {
                $total = $item['qty'] * $item['price'];
                $stmt->execute([
                    $invoice_id,
                    $item['desc'],
                    $item['qty'],
                    $item['price'],
                    $total
                ]);
            }

            $pdo->commit();
            $success = "Invoice #$invoice_number saved successfully!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error saving invoice: " . $e->getMessage();
        }
    
    }
    header(location:'home.php');
    exit();
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <!-- your original head content remains here -->
    <title>AuraBliss Salon - Invoice System</title>
     <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Animate.css for animations -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- keep all your CSS, fonts, bootstrap etc -->
</head>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #fefefe #cfa678 #fefefe;
            color:  #d4af84;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
/* Header Styles */
        header {
            background-color: #f5f0e8;
            box-shadow: 0 4px 20px rgba(230, 211, 179);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 5%;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            color: #d4af84;
            font-size: 2.2rem;
            margin-right: 15px;
        }
        
        .brand-name {
            font-family: 'Dancing Script', cursive;
            font-size: 2.8rem;
            font-weight: 700;
            color: #8a6d46;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
            letter-spacing: 0.5px;
        }
        
        .brand-tagline {
            font-family: 'Playfair Display', serif;
            font-size: 0.9rem;
            color: #a08662;
            letter-spacing: 2px;
            margin-top: -5px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 30px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: #5d5d5d;
            font-weight: 500;
            font-size: 1.05rem;
            transition: color 0.3s;
            position: relative;
            padding: 5px 0;
        }
        
        nav ul li a:hover {
            color: #d4af84;
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #d4af84;
            left: 0;
            bottom: 0;
            transition: width 0.3s;
        }
        
        nav ul li a:hover::after {
            width: 100%;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
        }
        
        .book-btn {
            background-color: #d4af84;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(212, 175, 132, 0.3);
        }
        
        .book-btn:hover {
            background-color: #c19a6b;
            transform: translateY(-2px);
            box-shadow: white
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.8rem;
            color: #8a6d46;
            cursor: pointer;
        }

        .invoice-box {
            max-width: 900px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .btn-animate {
            transition: all 0.3s ease;
        }

        .btn-animate:hover {
            transform: scale(1.05);
        }

        .item-row {
            transition: all 0.3s ease;
        }

        .item-row:hover {
            background-color: #f1f1f1;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                background: white;
            }
}

        /* Footer Styles */
        footer {
            background-color: #2a2a2a;
            color: #e0e0e0;
            padding: 60px 5% 30px;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2.5rem;
            color: #d4af84;
            margin-bottom: 15px;
            display: block;
        }

        .footer-tagline {
            font-family: 'Playfair Display', serif;
            color: #a08662;
            letter-spacing: 1.5px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .footer-about {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #b0b0b0;
            margin-bottom: 25px;
        }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            color: #d4af84;
            font-size: 1.3rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background: #d4af84;
            left: 0;
            bottom: 0;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links ul li {
            margin-bottom: 12px;
        }

        .footer-links ul li a {
            color: #b0b0b0;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links ul li a:hover {
            color: #d4af84;
            padding-left: 5px;
        }

        .contact-info p {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }

        .contact-info i {
            color: #d4af84;
            margin-right: 12px;
            margin-top: 3px;
        }

        .social-icons {
            display: flex;
            margin-top: 20px;
        }

        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #3a3a3a;
            color: #d4af84;
            border-radius: 50%;
            margin-right: 15px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background-color: #d4af84;
            color: #2a2a2a;
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #3a3a3a;
            color: #b0b0b0;
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .header-container {
                flex-wrap: wrap;
            }

            nav {
                order: 3;
                width: 100%;
                margin-top: 20px;
                display: none;
            }

            nav.active {
                display: block;
            }

            nav ul {
                flex-direction: column;
            }

            nav ul li {
                margin: 0 0 15px 0;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .brand-name {
                font-size: 2.2rem;
            }

            .hero-title {
                font-size: 2rem;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
<body>
    <header>
        <div class="header-container">
            <div class="logo-container">
                <div>
                    <div class="brand-name">AuraBliss Salon</div>
                    <div class="brand-tagline">ELEGANCE & BEAUTY</div>
                </div>
            </div>
            
            <div class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </div>
            
            <nav id="mainNav">
                <ul>
                    <li><a href="home.php"><i class=></i> Home</a></li>
                    <li><a href="inventory.php"><i class=></i> Inventory</a></li>
                    <li><a href="clients.php"><i class=></i> Clients</a></li>
                    <li><a href="staff.php"><i class=></i> Staff</a></li>
                    <li><a href="contact.php"><i class=></i> Contact Us</a></li>
                    <li><a href="login.php"><i class=></i> Login</a></li>
                     <li><a href="signup.php"><i class=></i> Sign in</a></li>
                </ul>
            </nav>
            
<div class="header-actions">
    <a href="appointments.php" class="book-btn">
        <i class="fas fa-calendar-check"></i> Book Now
    </a>
</div>
</div>
    </header>

<div class="container my-5">
    <div class="invoice-box">

        <?php if(isset($success)) { ?>     
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>
        <?php if(isset($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <h3>AuraBliss Salon</h3>
                <p>123 Beauty Street, Karachi, Pakistan<br>
                   Phone: +92 300 1234567<br>
                   Email: info@aurabliss.salon.pk</p>
            </div>
            <div class="col-md-6 text-end">
                <h4>Invoice</h4>
                <p>Invoice #: <strong><?php echo $invoice_number; ?></strong><br>
                   Date: <strong><?php echo $today; ?></strong></p>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Client Details</h5>
                <input type="text" class="form-control mb-2" id="clientName" placeholder="Client Name" required>
                <input type="text" class="form-control mb-2" id="clientPhone" placeholder="Phone Number">
                <input type="email" class="form-control" id="clientEmail" placeholder="Email (optional)">
            </div>
        </div>

        <h5>Add Services</h5>
        <div class="row mb-3 no-print">
            <div class="col-md-5">
                <select class="form-select" id="serviceSelect">
                    <option value="" data-price="0">Select a Service</option>
                    <option value="Hair styling & Hair Coloring" data-price="3500">Hair styling & Hair Coloring (PKR 3500)</option>
                    <option value="Manicure & Pedicure" data-price="6000">Manicure & Pedicure (PKR 6000)</option>
                    <option value="Spa Treatment (Facial + Massage)" data-price="7000">Spa Treatment (Facial + Massage) (PKR 7000)</option>
                    <option value="Keratin Treatment" data-price="12000">Keratin Treatment (PKR 12000)</option>
                    <option value="Nail Technician" data-price="5000">Nail Technician (PKR 5000)</option>
                    <option value="Wax" data-price="2500">Wax (PKR 2500)</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control" id="customQty" value="1" min="1">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary" id="addServiceBtn">Add to Invoice</button>
            </div>
        </div>

        <table class="table table-bordered" id="invoiceTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Description</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th class="no-print">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <button class="btn btn-outline-secondary mb-3 no-print" id="addCustomRow">+ Custom Item</button>

        <div class="row">
            <div class="col-md-6 offset-md-6">
                <table class="table table-bordered">
                    <tr><th>Subtotal</th><td id="subtotal">0</td></tr>
                    <tr class="table-info"><th>Grand Total (PKR)</th><td id="grandTotal">0</td></tr>
                </table>
            </div>
        </div>

        <hr>

        <h5>Payment Method</h5>
        <div class="row">
            <div class="col-md-8">
                <!-- your radio buttons remain the same -->
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="cash" value="Cash" checked>
                    <label class="form-check-label" for="cash">Cash</label>
                </div>
                <!-- ... other options ... -->
            </div>
        </div>

        <div class="mt-4 no-print">
            <button class="btn btn-success btn-lg me-3" id="saveInvoiceBtn">Save & Record Payment</button>
            <button class="btn btn-info btn-lg" onclick="window.print()">Print Invoice</button>
        </div>

    </div>
</div>

 <footer>
        <div class="footer-container">
            <div class="footer-about">
                <span class="footer-logo">AuraBliss Salon</span>
                <div class="footer-tagline">ELEGANCE & BEAUTY</div>
                <p>AuraBliss Salon offers premium beauty services in a luxurious and relaxing environment. Our experienced professionals are dedicated to enhancing your natural beauty and providing an exceptional experience.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h3 class="footer-heading">Quick Links</h3>
                <ul>
                    <li><a href="home.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="appointments.php"><i class="fas fa-chevron-right"></i> Appointments</a></li>
                    <li><a href="feedback.php"><i class="fas fa-chevron-right"></i> Feedback</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                    <li><a href="notification.php"><i class="fas fa-chevron-right"></i> Notification</a></li>
                    <li><a href="calander.php"><i class="fas fa-chevron-right"></i> Calendar</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h3 class="footer-heading">Our Services</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Hair Styling</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Hair Coloring</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Facials & Skincare</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Manicure & Pedicure</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Makeup Artistry</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Spa Treatments</a></li>
                </ul>
            </div>
            
            <div class="contact-info">
                <h3 class="footer-heading">Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 123 Beauty Street, Elegance City, EC 10001</p>
                <p><i class="fas fa-phone"></i> (123) 456-7890</p>
                <p><i class="fas fa-envelope"></i> info@AuraBlisssalon.com</p>
                <p><i class="fas fa-clock"></i> Mon-Fri: 9am-7pm, Sat: 9am-5pm, Sun: 10am-4pm</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2023 AuraBliss Salon. All Rights Reserved. | Designed with <i class="fas fa-heart" style="color: #d4af84;"></i> for beauty enthusiasts</p>
        </div>
    </footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ────────────────────────────────────────────────
let items = [];

function renumberRows() {
    $('#invoiceTable tbody tr').each(function(i) {
        $(this).find('td:first').text(i+1);
    });
}

function calculateTotal() {
    let subtotal = 0;
    $('.item-row').each(function() {
        let total = parseFloat($(this).find('.total').text()) || 0;
        subtotal += total;
    });
    $('#subtotal, #grandTotal').text(subtotal.toFixed(0));
}

function calculateRow(row) {
    let qty = parseFloat(row.find('.qty').val()) || 0;
    let price = parseFloat(row.find('.price').val()) || 0;
    let total = qty * price;
    row.find('.total').text(total.toFixed(0));
    calculateTotal();
}

// Add preset service
$('#addServiceBtn').click(function() {
    let opt = $('#serviceSelect option:selected');
    let desc = opt.val();
    let price = parseFloat(opt.data('price')) || 0;
    let qty = parseInt($('#customQty').val()) || 1;

    if (!desc) return alert("Please select a service");

    addRow(desc, qty, price);
    $('#serviceSelect').val('').change();
    $('#customQty').val(1);
});

// Add custom row
$('#addCustomRow').click(function() {
    addRow('', 1, 0);
});

function addRow(desc, qty, price) {
    let total = qty * price;
    let row = $(`
        <tr class="item-row">
            <td></td>
            <td><input type="text" class="form-control description" value="${desc}"></td>
            <td><input type="number" class="form-control qty" value="${qty}" min="1"></td>
            <td><input type="number" class="form-control price" value="${price}" min="0" step="1"></td>
            <td class="total">${total.toFixed(0)}</td>
            <td class="no-print"><button class="btn btn-sm btn-danger delete">×</button></td>
        </tr>
    `);
    $('#invoiceTable tbody').append(row);
    renumberRows();
    calculateTotal();
}

// Events
$(document).on('click', '.delete', function() {
    $(this).closest('tr').remove();
    renumberRows();
    calculateTotal();
});

$(document).on('input', '.qty, .price, .description', function() {
    calculateRow($(this).closest('tr'));
});

// SAVE INVOICE
$('#saveInvoiceBtn').click(function() {

    let name  = $('#clientName').val().trim();
    let phone = $('#clientPhone').val().trim();
    let email = $('#clientEmail').val().trim();

    if (!name) return alert("Client name is required!");

    let rows = [];
    $('.item-row').each(function() {
        let desc  = $(this).find('.description').val().trim();
        let qty   = parseInt($(this).find('.qty').val()) || 1;
        let price = parseFloat($(this).find('.price').val()) || 0;

        if (desc && qty > 0 && price >= 0) {
            rows.push({desc, qty, price});
        }
    });

    if (rows.length === 0) return alert("Add at least one service/item!");

    if (!confirm("Save invoice #<?php echo $invoice_number; ?> ?")) return;

    $.ajax({
        url: '',
        method: 'POST',
        data: {
            action: 'save_invoice',
            client_name: name,
            client_phone: phone,
            client_email: email,
            payment_method: $('input[name="paymentMethod"]:checked').val(),
            items_json: JSON.stringify(rows)
        },
        success: function(response) {
            alert("Invoice saved successfully!");
            location.reload(); // refresh to get new invoice number
        },
        error: function() {
            alert("Error while saving. Check console.");
        }
    });
});
</script>
</body>
</html>