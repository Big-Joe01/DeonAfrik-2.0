<?php
require_once 'config.php';
require_once 'classes/Property.php';
require_once 'classes/Contact.php';

$propertyManager = new Property();
$id = $_GET['id'] ?? '';
if (!$id) { header('Location: index.php'); exit; }
$property = $propertyManager->getById($id);
if (!$property) { header('Location: index.php'); exit; }

// Similar properties (same tag, excluding current)
$allProps = $propertyManager->getAll();
$similar  = array_slice(array_filter($allProps, fn($p) => $p['id'] !== $id && $p['tag'] === $property['tag']), 0, 3);

/** Convert YouTube/Vimeo URL → embed URL */
function getEmbedUrl(string $url): ?string {
    // YouTube
    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m)) {
        return "https://www.youtube.com/embed/{$m[1]}?autoplay=0&rel=0";
    }
    // Vimeo
    if (preg_match('/vimeo\.com\/(\d+)/', $url, $m)) {
        return "https://player.vimeo.com/video/{$m[1]}";
    }
    return null;
}

function isUploadedVideo(string $url): bool {
    return strpos($url, 'uploads/videos/') !== false || preg_match('/\.(mp4|webm|mov|avi)$/i', $url);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($property['title']) ?> | <?= SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{'brand-':{50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a',950:'#0f1d4a'},dark:{50:'#f8fafc',100:'#e2e8f0',200:'#cbd5e1',300:'#94a3b8',400:'#64748b',500:'#475569',600:'#334155',700:'#1e293b',800:'#0f172a',900:'#0a0f1e',950:'#050810'}},fontFamily:{display:['Sora','sans-serif'],body:['Inter','sans-serif'],mono:['Space Grotesk','monospace']}}}}</script>
<link rel="stylesheet" href="assets/css/styles.css">
<style>
  .font-display{font-family:'Sora',sans-serif}.font-body{font-family:'Inter',sans-serif}.font-mono{font-family:'Inter',monospace}
  .video-player-wrap{position:relative;width:100%;padding-bottom:56.25%;border-radius:1rem;overflow:hidden;background:#000;}
  .video-player-wrap iframe,.video-player-wrap video{position:absolute;inset:0;width:100%;height:100%;border:none;}
</style>
</head>
<body>

<?php require_once 'includes/header.php'; ?>

<main>
<section class="py-20 lg:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-white/40 text-sm font-body mb-8">
            <a href="index.php" class="hover:text-white transition-colors">Home</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="hover:text-white transition-colors cursor-pointer" onclick="history.back()">Properties</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-white/70 truncate"><?= htmlspecialchars($property['title']) ?></span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-14">
            <!-- Left: main content -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Hero image -->
                <div class="relative rounded-2xl overflow-hidden" style="aspect-ratio:16/9;">
                    <img src="<?= htmlspecialchars($property['image']) ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="w-full h-full object-cover">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,8,16,0.5),transparent 60%);"></div>
                    <div style="position:absolute;top:1.25rem;left:1.25rem;">
                        <span class="property-tag"><?= htmlspecialchars($property['tag']) ?></span>
                    </div>
                </div>

                <!-- Title + Meta -->
                <div>
                    <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-3"><?= htmlspecialchars($property['title']) ?></h1>
                    <div class="flex items-center gap-2 text-white/50">
                        <svg class="w-4 h-4 text-blue-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span class="font-body text-sm"><?= htmlspecialchars($property['location']) ?></span>
                    </div>
                </div>

                <!-- Stats -->
                <div class="glass rounded-xl p-5 grid grid-cols-3 gap-4 text-center">
                    <?php foreach([[$property['bedrooms'],'Bedrooms'],[$property['bathrooms'],'Bathrooms'],[$property['area'] ?? '—','Area']] as [$val,$lbl]): ?>
                    <div>
                        <div class="font-display font-bold text-white text-xl"><?= htmlspecialchars((string)$val) ?></div>
                        <div class="text-white/40 text-xs font-mono uppercase tracking-wider mt-1"><?= $lbl ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Description -->
                <?php if ($property['description']): ?>
                <div class="glass rounded-xl p-6">
                    <h2 class="font-display font-semibold text-white mb-4">About This Property</h2>
                    <p class="text-white/60 font-body leading-relaxed"><?= nl2br(htmlspecialchars($property['description'])) ?></p>
                </div>
                <?php endif; ?>

                <!-- ── VIDEOS ─────────────────────────── -->
                <?php if (!empty($property['videos'])): ?>
                <div>
                    <h2 class="font-display font-semibold text-white mb-5 flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zm12.553 1.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg>
                        Property Videos
                    </h2>
                    <div class="space-y-6">
                        <?php foreach ($property['videos'] as $i => $video): ?>
                        <?php
                            $embedUrl = getEmbedUrl($video);
                            $isFile   = isUploadedVideo($video);
                        ?>
                        <div>
                            <p class="text-white/30 text-xs font-mono uppercase tracking-wider mb-2">Video <?= $i + 1 ?></p>
                            <?php if ($embedUrl): ?>
                            <div class="video-player-wrap">
                                <iframe src="<?= $embedUrl ?>" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                            </div>
                            <?php elseif ($isFile): ?>
                            <div class="video-player-wrap">
                                <video controls preload="metadata" playsinline>
                                    <source src="<?= htmlspecialchars($video) ?>" type="video/<?= strtolower(pathinfo($video, PATHINFO_EXTENSION)) ?>">
                                    Your browser does not support video playback.
                                </video>
                            </div>
                            <?php else: ?>
                            <div class="glass rounded-xl p-4 flex items-center gap-3">
                                <svg class="w-5 h-5 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                <a href="<?= htmlspecialchars($video) ?>" target="_blank" rel="noopener" class="text-blue-400 hover:text-blue-300 text-sm font-body transition-colors"><?= htmlspecialchars($video) ?></a>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right: sidebar -->
            <div class="space-y-6">
                <!-- Price card -->
                <div class="glass-strong rounded-2xl p-6 sticky top-24">
                    <div class="text-3xl font-display font-bold text-gradient-brand- mb-2"><?= htmlspecialchars($property['price']) ?></div>
                    <p class="text-white/40 text-xs font-mono uppercase tracking-wider mb-6">Listed Price</p>

                    <a href="book-inspection.php?id=<?= urlencode($property['id']) ?>" class="btn-primary w-full mb-3">
                        Book Inspection
                    </a>
                    <a href="checkout.php?id=<?= urlencode($property['id']) ?>" class="btn-outline w-full">
                        Make an Offer
                    </a>

                    <div class="mt-6 pt-6 border-t border-white/[0.06] space-y-3 text-sm">
                        <div class="flex items-center gap-3 text-white/50">
                            <svg class="w-4 h-4 text-blue-500/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:<?= SITE_PHONE ?>" class="hover:text-white transition-colors font-body"><?= SITE_PHONE ?></a>
                        </div>
                        <div class="flex items-center gap-3 text-white/50">
                            <svg class="w-4 h-4 text-blue-500/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:<?= SITE_EMAIL ?>" class="hover:text-white transition-colors font-body"><?= SITE_EMAIL ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar properties -->
        <?php if (!empty($similar)): ?>
        <div class="mt-20">
            <h2 class="font-display text-2xl font-bold text-white mb-8">Similar Properties</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($similar as $p): ?>
                <div class="property-card">
                    <div class="image-container">
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="w-full h-full object-cover" loading="lazy">
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,8,16,0.9),transparent);"></div>
                        <div style="position:absolute;top:0.75rem;left:0.75rem;"><span class="property-tag"><?= htmlspecialchars($p['tag']) ?></span></div>
                        <div style="position:absolute;bottom:0.75rem;left:0.75rem;"><span class="font-display font-bold text-white text-lg"><?= htmlspecialchars($p['price']) ?></span></div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-display font-semibold text-white mb-1 text-sm"><?= htmlspecialchars($p['title']) ?></h3>
                        <p class="text-white/40 text-xs mb-3 font-body"><?= htmlspecialchars($p['location']) ?></p>
                        <a href="property-detail.php?id=<?= urlencode($p['id']) ?>" class="btn-outline w-full text-sm py-2">View Property</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
</main>

<?php require_once 'includes/footer.php'; ?>
</body>
</html>
