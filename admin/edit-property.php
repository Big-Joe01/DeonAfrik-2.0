<?php
require_once '../config.php';
require_once '../classes/Property.php';
requireLogin();

$propertyManager = new Property();
$currentPage     = 'properties';
$pageTitle       = 'Edit Property';
$error           = '';
$propertyTags    = ['Featured','Exclusive','New Listing','Premium','Investment','Beachfront','Short Let','Luxury','Penthouse'];

$id = $_GET['id'] ?? '';
if (!$id) { header('Location: properties.php'); exit; }
$property = $propertyManager->getById($id);
if (!$property) { header('Location: properties.php?error=notfound'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['title']) || empty($_POST['location']) || empty($_POST['price']))
            throw new Exception('Please fill in all required fields.');

        $imagePath = $property['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            // Remove old image
            if ($imagePath && strpos($imagePath,'uploads/') !== false && file_exists(ROOT_PATH.'/'.$imagePath)) {
                unlink(ROOT_PATH.'/'.$imagePath);
            }
            $imagePath = $propertyManager->uploadImage($_FILES['image']);
        }

        $videos = $property['videos'] ?? [];

        // New uploaded video files
        if (!empty($_FILES['videos']['name'][0])) {
            foreach ($_FILES['videos']['error'] as $i => $err) {
                if ($err === UPLOAD_ERR_OK) {
                    $singleFile = [
                        'name'     => $_FILES['videos']['name'][$i],
                        'type'     => $_FILES['videos']['type'][$i],
                        'tmp_name' => $_FILES['videos']['tmp_name'][$i],
                        'error'    => $err,
                        'size'     => $_FILES['videos']['size'][$i],
                    ];
                    $videos[] = $propertyManager->uploadVideo($singleFile);
                }
            }
        }

        // New URL inputs
        if (!empty($_POST['video_urls'])) {
            foreach ($_POST['video_urls'] as $url) {
                $url = trim($url);
                if ($url !== '') $videos[] = $url;
            }
        }

        // Remove videos flagged for deletion
        $removeVideos = $_POST['remove_videos'] ?? [];
        $videos = array_values(array_filter($videos, fn($v) => !in_array($v, $removeVideos)));

        // Also delete removed uploaded files
        foreach ($removeVideos as $v) {
            if (strpos($v,'uploads/videos/') !== false) {
                $path = ROOT_PATH.'/'.$v;
                if (file_exists($path)) unlink($path);
            }
        }

        $data = [
            'title'       => sanitize($_POST['title']),
            'location'    => sanitize($_POST['location']),
            'price'       => sanitize($_POST['price']),
            'bedrooms'    => (int)($_POST['bedrooms'] ?? 1),
            'bathrooms'   => (int)($_POST['bathrooms'] ?? 1),
            'area'        => sanitize($_POST['area'] ?? ''),
            'tag'         => sanitize($_POST['tag'] ?? 'New Listing'),
            'description' => sanitize($_POST['description'] ?? ''),
            'image'       => $imagePath,
            'videos'      => $videos,
        ];

        $propertyManager->update($id, $data);
        header('Location: index.php?success=updated'); exit;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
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
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="properties.php" class="w-10 h-10 rounded-lg bg-white/[0.05] border border-white/[0.08] flex items-center justify-center text-white/40 hover:text-white transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="font-display text-2xl font-bold text-white">Edit Property</h1>
                <p class="text-white/40 text-sm mt-1"><?= htmlspecialchars($property['title']) ?></p>
            </div>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="glass rounded-2xl p-6 lg:p-8 space-y-6">

            <!-- Current Image + Upload new -->
            <div>
                <label class="form-label">Property Image</label>
                <?php if ($property['image']): ?>
                <div class="mb-3 rounded-xl overflow-hidden h-40">
                    <img src="../<?= htmlspecialchars($property['image']) ?>" alt="Current image" class="w-full h-full object-cover">
                </div>
                <p class="text-white/30 text-xs mb-2">Upload a new image to replace the current one</p>
                <?php endif; ?>
                <label class="flex items-center gap-3 px-4 py-3 rounded-xl border-2 border-dashed border-white/15 hover:border-brand--500/40 cursor-pointer transition-colors">
                    <svg class="w-5 h-5 text-brand--400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-white/50 text-sm" id="img-label">Choose new image</span>
                    <input type="file" name="image" accept="image/*" class="hidden" id="img-input">
                </label>
            </div>

            <div>
                <label for="title" class="form-label">Property Title *</label>
                <input type="text" id="title" name="title" required class="form-input" value="<?= htmlspecialchars($property['title']) ?>">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="location" class="form-label">Location *</label>
                    <input type="text" id="location" name="location" required class="form-input" value="<?= htmlspecialchars($property['location']) ?>">
                </div>
                <div>
                    <label for="price" class="form-label">Price *</label>
                    <input type="text" id="price" name="price" required class="form-input" value="<?= htmlspecialchars($property['price']) ?>">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label for="bedrooms" class="form-label">Bedrooms</label>
                    <input type="number" id="bedrooms" name="bedrooms" min="0" max="50" class="form-input" value="<?= (int)$property['bedrooms'] ?>">
                </div>
                <div>
                    <label for="bathrooms" class="form-label">Bathrooms</label>
                    <input type="number" id="bathrooms" name="bathrooms" min="0" max="50" class="form-input" value="<?= (int)$property['bathrooms'] ?>">
                </div>
                <div>
                    <label for="area" class="form-label">Area</label>
                    <input type="text" id="area" name="area" class="form-input" value="<?= htmlspecialchars($property['area'] ?? '') ?>">
                </div>
            </div>

            <div>
                <label for="tag" class="form-label">Property Tag</label>
                <select id="tag" name="tag" class="form-input">
                    <?php foreach ($propertyTags as $tag): ?>
                    <option value="<?= $tag ?>" <?= $property['tag'] === $tag ? 'selected' : '' ?>><?= $tag ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="4" class="form-input resize-none"><?= htmlspecialchars($property['description'] ?? '') ?></textarea>
            </div>

            <!-- ── Videos ───────────────────────────────── -->
            <div>
                <label class="form-label">Property Videos</label>

                <!-- Existing videos -->
                <?php if (!empty($property['videos'])): ?>
                <div class="mb-4 space-y-2">
                    <p class="text-white/30 text-xs">Existing videos – tick to remove:</p>
                    <?php foreach ($property['videos'] as $v): ?>
                    <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/[0.03] border border-white/[0.08]">
                        <input type="checkbox" name="remove_videos[]" value="<?= htmlspecialchars($v) ?>"
                               id="rmv-<?= md5($v) ?>" class="w-4 h-4 accent-red-400">
                        <label for="rmv-<?= md5($v) ?>" class="text-white/50 text-xs truncate flex-1 cursor-pointer">
                            <?= htmlspecialchars(basename($v)) ?>
                        </label>
                        <?php if (strpos($v,'youtube.com') !== false || strpos($v,'youtu.be') !== false): ?>
                        <span class="text-red-400 text-[10px] font-mono uppercase">YT</span>
                        <?php elseif (strpos($v,'vimeo.com') !== false): ?>
                        <span class="text-blue-400 text-[10px] font-mono uppercase">VM</span>
                        <?php else: ?>
                        <span class="text-brand--400 text-[10px] font-mono uppercase">File</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Upload new -->
                <div class="mb-4">
                    <p class="text-white/40 text-xs mb-2">Upload new video files (MP4, WebM – max 200 MB)</p>
                    <label class="flex items-center gap-3 px-4 py-3 rounded-xl border-2 border-dashed border-white/15 hover:border-brand--500/40 cursor-pointer transition-colors">
                        <svg class="w-5 h-5 text-brand--400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-white/50 text-sm">Select video file(s)</span>
                        <input type="file" name="videos[]" accept="video/mp4,video/webm,video/quicktime,video/*" multiple class="hidden" id="video-file-input">
                    </label>
                    <div id="video-file-list" class="mt-2 space-y-1"></div>
                </div>

                <!-- New URLs -->
                <div>
                    <p class="text-white/40 text-xs mb-2">Or add new YouTube / Vimeo links</p>
                    <div id="video-url-list" class="space-y-2">
                        <div class="flex gap-2">
                            <input type="url" name="video_urls[]" placeholder="https://youtube.com/watch?v=..." class="video-url-input flex-1">
                            <button type="button" onclick="addVideoUrl()" class="px-3 py-2 rounded-lg bg-brand--500/20 border border-brand--500/30 text-brand--400 hover:bg-brand--500/30 transition-colors text-sm">+ Add</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.06]">
                <a href="properties.php" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</main>
</div>
<script>
document.getElementById('img-input')?.addEventListener('change', function () {
    document.getElementById('img-label').textContent = this.files[0]?.name ?? 'Choose new image';
});
document.getElementById('video-file-input')?.addEventListener('change', function () {
    const list = document.getElementById('video-file-list');
    list.innerHTML = '';
    Array.from(this.files).forEach(f => {
        const div = document.createElement('div');
        div.className = 'flex items-center gap-2 text-xs text-white/50 bg-white/[0.03] rounded-lg px-3 py-2';
        div.innerHTML = `<svg class="w-4 h-4 text-brand--400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
        </svg><span class="truncate">${f.name}</span>`;
        list.appendChild(div);
    });
});
function addVideoUrl() {
    const list = document.getElementById('video-url-list');
    const div  = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `<input type="url" name="video_urls[]" placeholder="https://youtube.com/watch?v=..." class="video-url-input flex-1">
        <button type="button" onclick="this.parentElement.remove()"
            class="px-3 py-2 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 hover:bg-red-500/30 transition-colors text-sm">✕</button>`;
    list.appendChild(div);
}
</script>
</body>
</html>
