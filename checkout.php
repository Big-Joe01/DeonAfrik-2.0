<?php
/**
 * Checkout / Payment Page
 */

require_once 'config.php';

session_start();

// Check if booking session exists
if (!isset($_SESSION['booking'])) {
    header('Location: index.php');
    exit;
}

$booking = $_SESSION['booking'];
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate payment details
    if (empty($_POST['card_name']) || empty($_POST['card_number']) || empty($_POST['card_expiry']) || empty($_POST['card_cvv'])) {
        $error = 'Please fill in all payment details';
    } elseif (strlen(preg_replace('/\D/', '', $_POST['card_number'])) !== 16) {
        $error = 'Please enter a valid 16-digit card number';
    } elseif (!preg_match('/^\d{2}\/\d{2}$/', $_POST['card_expiry'])) {
        $error = 'Please enter expiry in MM/YY format';
    } elseif (strlen(preg_replace('/\D/', '', $_POST['card_cvv'])) !== 3) {
        $error = 'Please enter a valid 3-digit CVV';
    } else {
        // Process payment (mock)
        // In production, this would integrate with Flutterwave API
        
        // Create booking record
        $bookingFile = DATA_PATH . 'bookings.json';
        $bookings = file_exists($bookingFile) ? json_decode(file_get_contents($bookingFile), true) : [];
        
        $booking['id'] = generateId();
        $booking['status'] = 'confirmed';
        $booking['payment_method'] = 'Card';
        $booking['card_last_four'] = substr(preg_replace('/\D/', '', $_POST['card_number']), -4);
        $booking['transaction_id'] = 'TXN-' . strtoupper(bin2hex(random_bytes(6)));
        $booking['paid_at'] = date('Y-m-d H:i:s');
        
        array_unshift($bookings, $booking);
        file_put_contents($bookingFile, json_encode($bookings, JSON_PRETTY_PRINT));
        
        // Clear session
        unset($_SESSION['booking']);
        
        // Redirect to success page
        header('Location: payment-success.php?booking_id=' . urlencode($booking['id']));
        exit;
    }
}

$pageTitle = 'Payment - Inspection Booking';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | <?php echo SITE_NAME; ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-': { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a', 950: '#0f1d4a' },
                        dark: { 50: '#f8fafc', 100: '#e2e8f0', 200: '#cbd5e1', 300: '#94a3b8', 400: '#64748b', 500: '#475569', 600: '#334155', 700: '#1e293b', 800: '#0f172a', 900: '#0a0f1e', 950: '#050810' }
                    },
                    fontFamily: { display: ['Sora', 'sans-serif'], body: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-dark-950 text-white min-h-screen">
    <!-- Header -->
    <?php require_once 'includes/header.php'; ?>

    <main class="pt-32 pb-20">
        <div class="container">
            <!-- Navigation Breadcrumb -->
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-6">
                    <a href="book-inspection.php?property_id=<?php echo urlencode($booking['property_id']); ?>" class="inline-flex items-center gap-2 text-brand--400 hover:text-brand--300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Booking Form
                    </a>
                </div>
                <a href="index.php#properties" class="inline-flex items-center gap-2 text-brand--400 hover:text-brand--300 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Back to Home
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Payment Form -->
                <div class="lg:col-span-2">
                    <div class="glass rounded-2xl p-8">
                        <h1 class="text-3xl font-display font-bold mb-2">Payment Details</h1>
                        <p class="text-white/60 mb-8">Complete your inspection booking by entering your payment information</p>

                        <?php if ($error): ?>
                        <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6 text-red-200">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" class="space-y-6">
                            <!-- Cardholder Name -->
                            <div>
                                <label for="card_name" class="form-label">Cardholder Name *</label>
                                <input type="text" id="card_name" name="card_name" required placeholder="John Doe" class="form-input" value="<?php echo isset($_POST['card_name']) ? htmlspecialchars($_POST['card_name']) : $booking['name']; ?>">
                            </div>

                            <!-- Card Number -->
                            <div>
                                <label for="card_number" class="form-label">Card Number *</label>
                                <input type="text" id="card_number" name="card_number" required placeholder="4532 1488 0343 6467" maxlength="19" class="form-input" inputmode="numeric" value="<?php echo isset($_POST['card_number']) ? htmlspecialchars($_POST['card_number']) : ''; ?>">
                                <p class="text-white/40 text-xs mt-2">Test card: 4532 1488 0343 6467</p>
                            </div>

                            <!-- Expiry & CVV Row -->
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="card_expiry" class="form-label">Expiry Date *</label>
                                    <input type="text" id="card_expiry" name="card_expiry" required placeholder="MM/YY" maxlength="5" class="form-input" value="<?php echo isset($_POST['card_expiry']) ? htmlspecialchars($_POST['card_expiry']) : ''; ?>">
                                </div>
                                <div>
                                    <label for="card_cvv" class="form-label">CVV *</label>
                                    <input type="text" id="card_cvv" name="card_cvv" required placeholder="123" maxlength="3" class="form-input" inputmode="numeric" value="<?php echo isset($_POST['card_cvv']) ? htmlspecialchars($_POST['card_cvv']) : ''; ?>">
                                </div>
                            </div>

                            <!-- Security Notice -->
                            <div class="bg-blue-500/10 border border-blue-500/30 rounded-lg p-4">
                                <div class="flex gap-3">
                                    <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-blue-300">Secure Payment</p>
                                        <p class="text-xs text-blue-200/70">Your payment information is encrypted and secure. This is a demo environment.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="agree" name="agree" required class="mt-1">
                                <label for="agree" class="text-sm text-white/70">
                                    I confirm that I have read and agree to the terms and conditions for the inspection booking.
                                </label>
                            </div>

                            <!-- Submit -->
                            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/10">
                                <a href="book-inspection.php?property_id=<?php echo urlencode($booking['property_id']); ?>" class="btn-ghost">Cancel</a>
                                <button type="submit" class="btn-primary">Pay ₦25,000</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="glass rounded-2xl p-8 sticky top-32">
                        <h3 class="text-lg font-display font-bold mb-6">Order Summary</h3>
                        
                        <!-- Booking Details -->
                        <div class="space-y-4 mb-6 pb-6 border-b border-white/10">
                            <div>
                                <p class="text-white/60 text-sm mb-1">Guest Name</p>
                                <p class="font-semibold"><?php echo htmlspecialchars($booking['name']); ?></p>
                            </div>
                            <div>
                                <p class="text-white/60 text-sm mb-1">Email</p>
                                <p class="font-semibold"><?php echo htmlspecialchars($booking['email']); ?></p>
                            </div>
                            <div>
                                <p class="text-white/60 text-sm mb-1">Inspection Date</p>
                                <p class="font-semibold"><?php echo date('M d, Y', strtotime($booking['preferred_date'])); ?></p>
                            </div>
                        </div>

                        <!-- Property -->
                        <div class="mb-6 pb-6 border-b border-white/10">
                            <p class="text-white/60 text-sm mb-2">Property</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($booking['property_title']); ?></p>
                        </div>

                        <!-- Fee Breakdown -->
                        <div class="space-y-3 mb-6 pb-6 border-b border-white/10">
                            <div class="flex justify-between items-center">
                                <p class="text-white/70">Inspection Fee</p>
                                <p class="font-semibold">₦<?php echo number_format($booking['inspection_fee']); ?></p>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between items-center">
                            <p class="text-lg font-bold">Total Amount</p>
                            <p class="text-2xl font-display font-bold text-brand--400">₦<?php echo number_format($booking['inspection_fee']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php require_once 'includes/footer.php'; ?>

    <script>
        // Format card number input
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formatted;
        });

        // Format expiry input
        document.getElementById('card_expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Limit CVV to numbers
        document.getElementById('card_cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
</body>
</html>
