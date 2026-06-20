<?php require_once '../config.php';
require_once '../classes/Property.php';
require_once '../classes/Contact.php';
requireLogin();

$propertyManager = new Property();
$contactManager  = new Contact();
$properties  = $propertyManager->getAll();
$inquiries   = $contactManager->getAll();
$unreadCount = $contactManager->getUnreadCount();
$pageTitle   = 'Admin Dashboard';
$currentPage = 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete_property' && isset($_POST['id'])) {
        $propertyManager->delete($_POST['id']);
        header('Location: index.php?success=deleted'); exit;
    }
    if ($action === 'reset_properties') {
        $propertyManager->reset();
        header('Location: index.php?success=reset'); exit;
    }
}

$msgs = ['added'=>'Property added!','updated'=>'Property updated!','deleted'=>'Property deleted!','reset'=>'Properties reset to defaults!'];
$successMessage = $msgs[$_GET['success'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?> | <?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{'brand-':{50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a',950:'#0f1d4a'},dark:{50:'#f8fafc',100:'#e2e8f0',200:'#cbd5e1',300:'#94a3b8',400:'#64748b',500:'#475569',600:'#334155',700:'#1e293b',800:'#0f172a',900:'#0a0f1e',950:'#050810'}},fontFamily:{display:['Sora','sans-serif'],body:['Inter','sans-serif'],mono:['Space Grotesk','monospace']}}}}</script>
<link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="bg-dark-950 text-white min-h-screen">
<div class="flex">

<?php require_once 'includes/sidebar.php'; ?>

<!-- Main content -->
<main class="flex-1 admin-main-content lg:ml-64 p-4 pt-16 lg:pt-8 lg:p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-display text-2xl font-bold text-white">Dashboard</h1>
            <p class="text-white/40 text-sm font-body mt-1">Welcome back! Here's your overview.</p>
        </div>
        <a href="add-property.php" class="btn-primary flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Property
        </a>
    </div>

    <?php if ($successMessage): ?>
    <div class="alert alert-success mb-6"><?= $successMessage ?></div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <?php
        $stats = [
            ['label'=>'Properties','value'=>count($properties),'color'=>'brand--400','icon'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ['label'=>'Inquiries','value'=>count($inquiries),'color'=>'blue-400','icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ['label'=>'Responded','value'=>count($inquiries)-$unreadCount,'color'=>'green-400','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label'=>'Pending','value'=>$unreadCount,'color'=>'orange-400','icon'=>'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
        foreach ($stats as $s): ?>
        <div class="glass rounded-xl p-4 lg:p-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl bg-<?= $s['color'] ?>/10 border border-<?= $s['color'] ?>/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 lg:w-6 lg:h-6 text-<?= $s['color'] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $s['icon'] ?>"/>
                    </svg>
                </div>
                <div>
                    <div class="text-xl lg:text-2xl font-display font-bold text-<?= $s['color'] ?>"><?= $s['value'] ?></div>
                    <div class="text-white/40 text-[10px] lg:text-xs font-mono uppercase tracking-wider"><?= $s['label'] ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Recent Properties -->
    <div class="glass rounded-xl overflow-hidden">
        <div class="flex items-center justify-between p-4 lg:p-6 border-b border-white/[0.06]">
            <h2 class="font-display text-lg font-semibold text-white">Recent Properties</h2>
            <form method="POST" onsubmit="return confirm('Reset all properties to defaults?');">
                <input type="hidden" name="action" value="reset_properties">
                <button type="submit" class="text-xs text-white/40 hover:text-white/60 font-mono uppercase tracking-wider">Reset to Defaults</button>
            </form>
        </div>

        <div class="divide-y divide-white/[0.06] overflow-x-auto">
            <?php foreach (array_slice($properties, 0, 5) as $property): ?>
            <div class="flex items-center gap-3 p-4 hover:bg-white/[0.02] transition-colors min-w-0">
                <div class="w-14 h-10 rounded-lg overflow-hidden shrink-0">
                    <img src="../<?= htmlspecialchars($property['image']) ?>" alt="" class="w-full h-full object-cover">
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-display text-sm font-semibold text-white truncate"><?= htmlspecialchars($property['title']) ?></h3>
                    <p class="text-white/40 text-xs truncate"><?= htmlspecialchars($property['location']) ?></p>
                </div>
                <div class="text-brand--400 text-sm font-mono hidden sm:block shrink-0"><?= htmlspecialchars($property['price']) ?></div>
                <div class="flex gap-2 shrink-0">
                    <a href="edit-property.php?id=<?= $property['id'] ?>" class="w-8 h-8 rounded-lg bg-white/[0.05] flex items-center justify-center text-white/40 hover:text-brand--400 hover:bg-brand--500/10 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                    <form method="POST" onsubmit="return confirm('Delete this property?');" class="inline">
                        <input type="hidden" name="action" value="delete_property">
                        <input type="hidden" name="id" value="<?= $property['id'] ?>">
                        <button type="submit" class="w-8 h-8 rounded-lg bg-white/[0.05] flex items-center justify-center text-white/40 hover:text-red-400 hover:bg-red-500/10 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($properties) > 5): ?>
        <div class="p-4 text-center border-t border-white/[0.06]">
            <a href="properties.php" class="text-brand--400 text-sm hover:text-brand--300">View all properties →</a>
        </div>
        <?php endif; ?>
    </div>
</main>
</div>
</body>
</html>
