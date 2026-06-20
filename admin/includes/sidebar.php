<?php
/**
 * Admin Sidebar – shared across all admin pages.
 * Set $currentPage before including: 'dashboard','properties','inquiries','add-property'
 */
$currentPage = $currentPage ?? '';

require_once dirname(__DIR__) . '/../classes/Contact.php';
$_contactMgr    = new Contact();
$_unreadCount   = $_contactMgr->getUnreadCount();
?>

<!-- Mobile hamburger -->
<button id="sidebar-toggle"
    class="lg:hidden fixed top-4 left-4 z-[70] w-10 h-10 flex items-center justify-center bg-dark-800 border border-white/10 rounded-lg text-white/70 hover:text-white transition-colors shadow-lg"
    aria-label="Open menu">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

<!-- Overlay -->
<div id="sidebar-overlay" class="sidebar-overlay"></div>

<!-- Sidebar -->
<aside id="admin-sidebar" class="admin-sidebar fixed left-0 top-0 bottom-0 w-64 p-6 flex flex-col overflow-y-auto">
    <a href="../index.php" class="flex items-center gap-2 mb-8">
        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-brand--400 to-brand--700 flex items-center justify-center shrink-0">
            <span class="font-display text-dark-950 font-bold text-lg">D</span>
        </div>
        <div class="flex flex-col">
            <span class="font-display text-lg font-bold text-white">Deon<span class="text-brand--400">Afrik</span></span>
            <span class="text-[8px] font-mono uppercase tracking-[0.2em] text-white/30">Admin Panel</span>
        </div>
    </a>

    <nav class="flex-1 space-y-1">
        <a href="index.php" class="admin-nav-item <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
        <a href="properties.php" class="admin-nav-item <?= $currentPage === 'properties' ? 'active' : '' ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Properties
        </a>
        <a href="inquiries.php" class="admin-nav-item <?= $currentPage === 'inquiries' ? 'active' : '' ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Inquiries
            <?php if ($_unreadCount > 0): ?>
            <span class="ml-auto text-xs bg-red-500/20 text-red-400 px-2 py-0.5 rounded-full"><?= $_unreadCount ?></span>
            <?php endif; ?>
        </a>
        <a href="add-property.php" class="admin-nav-item <?= $currentPage === 'add-property' ? 'active' : '' ?>">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Add Property
        </a>
    </nav>

    <div class="pt-6 border-t border-white/[0.06]">
        <a href="logout.php" class="admin-nav-item text-red-400/70 hover:text-red-400">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Logout
        </a>
    </div>
</aside>

<script>
(function () {
    const toggle  = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    function open() {
        sidebar.classList.add('sidebar-open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function close() {
        sidebar.classList.remove('sidebar-open');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    toggle?.addEventListener('click', open);
    overlay?.addEventListener('click', close);

    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
})();
</script>
