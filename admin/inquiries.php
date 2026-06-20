<?php
require_once '../config.php';
require_once '../classes/Contact.php';
requireLogin();

$contactManager = new Contact();
$currentPage    = 'inquiries';
$pageTitle      = 'Inquiries';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = $_POST['id']     ?? '';
    if ($action === 'mark_read' && $id)   { $contactManager->markAsRead($id); header('Location: inquiries.php'); exit; }
    if ($action === 'delete'    && $id)   { $contactManager->delete($id);     header('Location: inquiries.php'); exit; }
}

$inquiries = $contactManager->getAll();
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
    <div class="mb-8">
        <h1 class="font-display text-2xl font-bold text-white">Inquiries</h1>
        <p class="text-white/40 text-sm mt-1"><?= count($inquiries) ?> total inquiries</p>
    </div>

    <?php if (empty($inquiries)): ?>
    <div class="glass rounded-xl p-12 text-center text-white/40">No inquiries yet.</div>
    <?php else: ?>
    <div class="space-y-4">
        <?php foreach ($inquiries as $inquiry): ?>
        <div class="glass rounded-xl p-4 lg:p-6 <?= !$inquiry['is_read'] ? 'border-l-4 border-brand--500' : '' ?>">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 flex-wrap">
                        <h3 class="font-display font-semibold text-white"><?= htmlspecialchars($inquiry['name']) ?></h3>
                        <?php if (!$inquiry['is_read']): ?>
                        <span class="text-[10px] font-mono uppercase tracking-wider bg-brand--500/20 text-brand--400 px-2 py-0.5 rounded-full">New</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-white/40 text-xs">
                        <span><?= htmlspecialchars($inquiry['email']) ?></span>
                        <?php if ($inquiry['phone']): ?><span><?= htmlspecialchars($inquiry['phone']) ?></span><?php endif; ?>
                        <?php if ($inquiry['property_interest']): ?><span class="text-brand--400/60"><?= htmlspecialchars($inquiry['property_interest']) ?></span><?php endif; ?>
                    </div>
                    <p class="mt-3 text-white/60 text-sm leading-relaxed"><?= nl2br(htmlspecialchars($inquiry['message'])) ?></p>
                    <p class="mt-2 text-white/25 text-xs"><?= date('M j, Y g:i A', strtotime($inquiry['created_at'])) ?></p>
                </div>
                <div class="flex gap-2">
                    <?php if (!$inquiry['is_read']): ?>
                    <form method="POST">
                        <input type="hidden" name="action" value="mark_read">
                        <input type="hidden" name="id" value="<?= $inquiry['id'] ?>">
                        <button type="submit" title="Mark as read"
                            class="w-9 h-9 rounded-lg bg-brand--500/10 border border-brand--500/20 flex items-center justify-center text-brand--400 hover:bg-brand--500/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </button>
                    </form>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($inquiry['email']) ?>"
                        class="w-9 h-9 rounded-lg bg-white/[0.05] border border-white/[0.08] flex items-center justify-center text-white/40 hover:text-brand--400 hover:border-brand--500/20 transition-all" title="Reply">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    </a>
                    <form method="POST" onsubmit="return confirm('Delete this inquiry?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $inquiry['id'] ?>">
                        <button type="submit" title="Delete"
                            class="w-9 h-9 rounded-lg bg-white/[0.05] border border-white/[0.08] flex items-center justify-center text-white/40 hover:text-red-400 hover:bg-red-500/10 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
</div>
</body>
</html>
