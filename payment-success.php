<?php
/**
 * Payment Success Page
 */

require_once 'config.php';

$bookingId = $_GET['booking_id'] ?? '';

// Load booking from file
$bookingFile = DATA_PATH . 'bookings.json';
if (!file_exists($bookingFile) || empty($bookingId)) {
    header('Location: index.php');
    exit;
}

$bookings = json_decode(file_get_contents($bookingFile), true);
$booking = null;

foreach ($bookings as $b) {
    if ($b['id'] === $bookingId) {
        $booking = $b;
        break;
    }
}

if (!$booking) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Payment Successful';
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
            <div class="max-w-2xl mx-auto">
                <!-- Success Message -->
                <div class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 mb-6 mx-auto">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-display font-bold mb-4">Payment Successful!</h1>
                    <p class="text-xl text-white/70">Your inspection booking has been confirmed</p>
                </div>

                <!-- Booking Confirmation -->
                <div class="glass rounded-2xl p-8 mb-8">
                    <h2 class="text-2xl font-display font-bold mb-6">Booking Confirmation</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Booking Details -->
                        <div class="space-y-6">
                            <div>
                                <p class="text-white/60 text-sm mb-2">Booking ID</p>
                                <p class="font-mono text-brand--400 font-semibold"><?php echo htmlspecialchars($booking['id']); ?></p>
                            </div>

                            <div>
                                <p class="text-white/60 text-sm mb-2">Guest Name</p>
                                <p class="text-lg font-semibold"><?php echo htmlspecialchars($booking['name']); ?></p>
                            </div>

                            <div>
                                <p class="text-white/60 text-sm mb-2">Email Address</p>
                                <p class="text-lg font-semibold"><?php echo htmlspecialchars($booking['email']); ?></p>
                            </div>

                            <div>
                                <p class="text-white/60 text-sm mb-2">Phone Number</p>
                                <p class="text-lg font-semibold"><?php echo htmlspecialchars($booking['phone']); ?></p>
                            </div>
                        </div>

                        <!-- Inspection Details -->
                        <div class="space-y-6">
                            <div>
                                <p class="text-white/60 text-sm mb-2">Inspection Date</p>
                                <p class="text-lg font-semibold"><?php echo date('Monday, F j, Y', strtotime($booking['preferred_date'])); ?></p>
                            </div>

                            <div>
                                <p class="text-white/60 text-sm mb-2">Property</p>
                                <p class="text-lg font-semibold"><?php echo htmlspecialchars($booking['property_title']); ?></p>
                            </div>

                            <div>
                                <p class="text-white/60 text-sm mb-2">Transaction ID</p>
                                <p class="font-mono text-brand--400 font-semibold"><?php echo htmlspecialchars($booking['transaction_id']); ?></p>
                            </div>

                            <div>
                                <p class="text-white/60 text-sm mb-2">Payment Method</p>
                                <p class="text-lg font-semibold">Card ending in <?php echo htmlspecialchars($booking['card_last_four']); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Special Requests -->
                    <?php if (!empty($booking['special_requests'])): ?>
                    <div class="mt-8 pt-8 border-t border-white/10">
                        <p class="text-white/60 text-sm mb-2">Special Requests</p>
                        <p class="text-white/80"><?php echo htmlspecialchars($booking['special_requests']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Payment Summary -->
                <div class="glass rounded-2xl p-8 mb-8">
                    <h3 class="text-xl font-display font-bold mb-4">Payment Summary</h3>
                    
                    <div class="space-y-3 pb-6 border-b border-white/10">
                        <div class="flex justify-between items-center">
                            <p class="text-white/70">Inspection Fee</p>
                            <p class="font-semibold">₦<?php echo number_format($booking['inspection_fee']); ?></p>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-4">
                        <p class="text-lg font-bold">Total Paid</p>
                        <p class="text-2xl font-display font-bold text-brand--400">₦<?php echo number_format($booking['inspection_fee']); ?></p>
                    </div>
                </div>

                <!-- Next Steps -->
                <div class="bg-blue-500/10 border border-blue-500/30 rounded-2xl p-8 mb-8">
                    <h3 class="text-xl font-display font-bold mb-4 text-blue-300">What Happens Next?</h3>
                    <ol class="space-y-4">
                        <li class="flex gap-4">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-500/30 flex items-center justify-center font-bold text-blue-300">1</span>
                            <div>
                                <p class="font-semibold">Confirmation Email</p>
                                <p class="text-white/60 text-sm">A confirmation email will be sent to <strong><?php echo htmlspecialchars($booking['email']); ?></strong> shortly.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-500/30 flex items-center justify-center font-bold text-blue-300">2</span>
                            <div>
                                <p class="font-semibold">Inspection Preparation</p>
                                <p class="text-white/60 text-sm">Our team will prepare the property for your inspection on <?php echo date('F j, Y', strtotime($booking['preferred_date'])); ?>.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-500/30 flex items-center justify-center font-bold text-blue-300">3</span>
                            <div>
                                <p class="font-semibold">Pre-Inspection Call</p>
                                <p class="text-white/60 text-sm">We will call you on <?php echo htmlspecialchars($booking['phone']); ?> to confirm the inspection time.</p>
                            </div>
                        </li>
                        <li class="flex gap-4">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-500/30 flex items-center justify-center font-bold text-blue-300">4</span>
                            <div>
                                <p class="font-semibold">Schedule Your Inspection</p>
                                <p class="text-white/60 text-sm">Visit the property at the confirmed time for your private viewing.</p>
                            </div>
                        </li>
                    </ol>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="index.php" class="px-8 py-3 rounded-lg bg-white/10 hover:bg-white/20 transition-colors text-center font-semibold">
                        Back to Home
                    </a>
                    <a href="index.php#properties" class="px-8 py-3 rounded-lg bg-gradient-to-r from-brand--500 to-cyan-400 text-dark-950 hover:opacity-90 transition-all text-center font-semibold">
                        View More Properties
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
