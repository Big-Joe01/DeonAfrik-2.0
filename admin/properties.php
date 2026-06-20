<?php
require_once '../config.php';
require_once '../classes/Property.php';
requireLogin();

$propertyManager = new Property();
$currentPage     = 'properties';
$pageTitle       = 'All Properties';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && isset($_POST['id'])) {
        $propertyManager->delete($_POST['id']);
        header('Location: properties.php?success=deleted'); exit;
    }
}

$successMessage = ($_GET['success'] ?? '') === 'deleted' ? 'Property deleted successfully.' : '';
$properties = $propertyManager->getAll();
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
<main class="flex-1 admin-main-content lg:ml-64 p-4 pt-16 lg:pt-8 lg:p-8">
    <div class="flex items-center justify-between mb-8 flex-wrap gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-white">All Properties</h1>
            <p class="text-white/40 text-sm mt-1"><?= count($properties) ?> total properties</p>
        </div>
        <a href="add-property.php" class="btn-primary flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Property
        </a>
    </div>

    <?php if ($successMessage): ?>
    <div class="alert alert-success mb-6"><?= $successMessage ?></div>
    <?php endif; ?>

    <?php if (empty($properties)): ?>
    <div class="glass rounded-xl p-12 text-center">
        <p class="text-white/40 mb-4">No properties yet.</p>
        <a href="add-property.php" class="btn-primary">Add Your First Property</a>
    </div>
    <?php else: ?>
    <div class="glass rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px]">
                <thead class="border-b border-white/[0.06]">
                    <tr>
                        <th class="text-left text-xs font-mono uppercase tracking-wider text-white/30 p-4">Property</th>
                        <th class="text-left text-xs font-mono uppercase tracking-wider text-white/30 p-4 hidden sm:table-cell">Location</th>
                        <th class="text-left text-xs font-mono uppercase tracking-wider text-white/30 p-4 hidden md:table-cell">Tag</th>
                        <th class="text-left text-xs font-mono uppercase tracking-wider text-white/30 p-4 hidden lg:table-cell">Videos</th>
                        <th class="text-left text-xs font-mono uppercase tracking-wider text-white/30 p-4">Price</th>
                        <th class="text-right text-xs font-mono uppercase tracking-wider text-white/30 p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.04]">
                    <?php foreach ($properties as $property): ?>
                    <tr class="hover:bg-white/[0.02] transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-10 rounded-lg overflow-hidden shrink-0 bg-white/[0.05]">
                                    <img src="../<?= htmlspecialchars($property['image']) ?>" alt="" class="w-full h-full object-cover">
                                </div>
                                <span class="font-display text-sm font-semibold text-white line-clamp-1"><?= htmlspecialchars($property['title']) ?></span>
                            </div>
                        </td>
                        <td class="p-4 text-white/50 text-sm hidden sm:table-cell"><?= htmlspecialchars($property['location']) ?></td>
                        <td class="p-4 hidden md:table-cell">
                            <span class="property-tag text-xs"><?= htmlspecialchars($property['tag']) ?></span>
                        </td>
                        <td class="p-4 text-white/40 text-sm hidden lg:table-cell">
                            <?= count($property['videos']) ?> video<?= count($property['videos']) !== 1 ? 's' : '' ?>
                        </td>
                        <td class="p-4 text-brand--400 text-sm font-mono"><?= htmlspecialchars($property['price']) ?></td>
                        <td class="p-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="../property-detail.php?id=<?= $property['id'] ?>" target="_blank"
                                    class="w-8 h-8 rounded-lg bg-white/[0.05] flex items-center justify-center text-white/40 hover:text-green-400 hover:bg-green-500/10 transition-all" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <a href="edit-property.php?id=<?= $property['id'] ?>"
                                    class="w-8 h-8 rounded-lg bg-white/[0.05] flex items-center justify-center text-white/40 hover:text-brand--400 hover:bg-brand--500/10 transition-all" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" onsubmit="return confirm('Delete this property?');" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $property['id'] ?>">
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-white/[0.05] flex items-center justify-center text-white/40 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</main>
</div>
</body>
</html>
