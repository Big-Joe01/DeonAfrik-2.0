<?php
/**
 * Book Inspection Page
 */

require_once 'config.php';
require_once 'classes/Property.php';

$propertyManager = new Property();
$propertyId = $_GET['property_id'] ?? '';
$property = $propertyManager->getById($propertyId);

if (!$property) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;
$bookingData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['phone']) || empty($_POST['preferred_date'])) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        // Store booking data in session for payment page
        session_start();
        $_SESSION['booking'] = [
            'property_id' => $propertyId,
            'property_title' => $property['title'],
            'name' => sanitize($_POST['name']),
            'email' => sanitize($_POST['email']),
            'phone' => sanitize($_POST['phone']),
            'preferred_date' => sanitize($_POST['preferred_date']),
            'special_requests' => sanitize($_POST['special_requests'] ?? ''),
            'inspection_fee' => 25000,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Redirect to checkout/payment page
        header('Location: checkout.php');
        exit;
    }
}

$pageTitle = 'Book Inspection - ' . htmlspecialchars($property['title']);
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
                    <a href="property-detail.php?id=<?php echo urlencode($propertyId); ?>" class="inline-flex items-center gap-2 text-brand--400 hover:text-brand--300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Property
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
                <!-- Form -->
                <div class="lg:col-span-2">
                    <div class="glass rounded-2xl p-8">
                        <h1 class="text-3xl font-display font-bold mb-2">Book an Inspection</h1>
                        <p class="text-white/60 mb-8">Fill in your details below to schedule a private viewing</p>

                        <?php if ($error): ?>
                        <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6 text-red-200">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                        <?php endif; ?>

                        <form method="POST" class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" id="name" name="name" required placeholder="John Doe" class="form-input" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" required placeholder="john@example.com" class="form-input" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required placeholder="+234 000 000 0000" class="form-input" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>

                            <!-- Preferred Date -->
                            <div>
                                <label for="preferred_date" class="form-label">Preferred Inspection Date *</label>
                                <input type="date" id="preferred_date" name="preferred_date" required class="form-input" value="<?php echo isset($_POST['preferred_date']) ? htmlspecialchars($_POST['preferred_date']) : ''; ?>" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                            </div>

                            <!-- Special Requests -->
                            <div>
                                <label for="special_requests" class="form-label">Special Requests (Optional)</label>
                                <textarea id="special_requests" name="special_requests" rows="4" placeholder="Any specific areas you'd like us to focus on? Any questions?" class="form-input resize-none"><?php echo isset($_POST['special_requests']) ? htmlspecialchars($_POST['special_requests']) : ''; ?></textarea>
                            </div>

                            <!-- Terms -->
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="terms" name="terms" required class="mt-1">
                                <label for="terms" class="text-sm text-white/70">
                                    I agree to the terms and conditions. An inspection fee of ₦25,000 will be charged.
                                </label>
                            </div>

                            <!-- Submit -->
                            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/10">
                                <a href="property-detail.php?id=<?php echo urlencode($propertyId); ?>" class="btn-ghost">Cancel</a>
                                <button type="submit" class="btn-primary">Proceed to Payment</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Property Summary -->
                <div class="lg:col-span-1">
                    <div class="glass rounded-2xl p-8 sticky top-32">
                        <h3 class="text-lg font-display font-bold mb-6">Booking Summary</h3>
                        
                        <!-- Property -->
                        <div class="mb-6 pb-6 border-b border-white/10">
                            <img src="<?php echo htmlspecialchars($property['image']); ?>" alt="<?php echo htmlspecialchars($property['title']); ?>" class="w-full h-32 object-cover rounded-lg mb-4">
                            <p class="text-sm text-white/60 mb-1">Property</p>
                            <p class="font-semibold"><?php echo htmlspecialchars($property['title']); ?></p>
                            <p class="text-sm text-brand--300"><?php echo htmlspecialchars($property['location']); ?></p>
                        </div>

                        <!-- Fee Breakdown -->
                        <div class="space-y-3 mb-6 pb-6 border-b border-white/10">
                            <div class="flex justify-between items-center">
                                <p class="text-white/70">Inspection Fee</p>
                                <p class="font-semibold">₦25,000</p>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between items-center mb-6">
                            <p class="text-lg font-bold">Total</p>
                            <p class="text-2xl font-display font-bold text-brand--400">₦25,000</p>
                        </div>

                        <p class="text-xs text-white/50 text-center">
                            You will be prompted to complete payment on the next page
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
