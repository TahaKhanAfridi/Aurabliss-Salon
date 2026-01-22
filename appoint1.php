<?php
include 'dbconnect.php';

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8");

// Helper function to check if a booking can be cancelled (more than 24 hours in advance)
function canCancelWithoutFee($appointment_date, $appointment_time) {
    $appointment_datetime = strtotime($appointment_date . ' ' . $appointment_time);
    $current_datetime = time();
    $hours_before = ($appointment_datetime - $current_datetime) / 3600;
    
    return $hours_before >= 24;
}

// Helper function to calculate cancellation fee
function calculateCancellationFee($total_price, $appointment_date, $appointment_time) {
    $appointment_datetime = strtotime($appointment_date . ' ' . $appointment_time);
    $current_datetime = time();
    $hours_before = ($appointment_datetime - $current_datetime) / 3600;
    
    if ($hours_before < 24) {
        return round($total_price * 0.10); // 10% cancellation fee
    }
    return 0;
}

// Helper function to create payment session data
function createPaymentSession($booking_id, $action, $amount, $fee = 0) {
    $_SESSION['payment_data'] = [
        'booking_id' => $booking_id,
        'action' => $action, // 'book', 'reschedule', 'cancel'
        'amount' => $amount,
        'fee' => $fee,
        'timestamp' => time()
    ];
}
?>