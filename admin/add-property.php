<?php
require_once '../config.php';
require_once '../classes/Property.php';
requireLogin();

$propertyManager = new Property();
$error       = '';
$pageTitle   = 'Add Property';
$currentPage = 'add-property';

$propertyTags = ['Featured','Exclusive','New Listing','Premium','Investment','Beachfront','Short Let','Luxury','Penthouse'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['title']) || empty($_POST['location']) || empty($_POST['price']))
            throw new Exception('Please fill in all required fields');

        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK)
            throw new Exception('Please upload a property image');

        $imagePath = $propertyManager->uploadImage($_FILES['image']);

        // Handle video uploads (multiple files)
        $videos = [];

        // Uploaded video files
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

        // Video URLs entered manually
        if (!empty($_POST['video_urls'])) {
            foreach ($_POST['video_urls'] as $url) {
                $url = trim($url);
                if ($url !== '') $videos[] = $url;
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

        $propertyManager->add($data);
        header('Location: index.php?success=added'); exit;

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
            <a href="index.php" class="w-10 h-10 rounded-lg bg-white/[0.05] border border-white/[0.08] flex items-center justify-center text-white/40 hover:text-white hover:border-white/[0.15] transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="font-display text-2xl font-bold text-white">Add New Property</h1>
                <p class="text-white/40 text-sm mt-1">Fill in the property details below</p>
            </div>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error mb-6"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="glass rounded-2xl p-6 lg:p-8 space-y-6">

            <!-- Image Upload -->
            <div>
                <label class="form-label">Property Image *</label>
                <div class="upload-zone" id="image-zone" onclick="document.getElementById('property-image').click()">
                    <div class="w-12 h-12 rounded-xl bg-white/[0.05] flex items-center justify-center">
                        <svg class="w-6 h-6 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="text-center pointer-events-none">
                        <p class="text-white/50 text-sm">Drag & drop or click to upload</p>
                        <p class="text-white/30 text-xs mt-1">PNG, JPG, WebP – max 5 MB</p>
                    </div>
                </div>
                <input type="file" id="property-image" name="image" accept="image/*" class="hidden" required>
            </div>

            <!-- Title -->
            <div>
                <label for="title" class="form-label">Property Title *</label>
                <input type="text" id="title" name="title" required placeholder="e.g., The Meridian Penthouse" class="form-input" value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
            </div>

            <!-- Location & Price -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="location" class="form-label">Location *</label>
                    <input type="text" id="location" name="location" required placeholder="e.g., Victoria Island, Lagos" class="form-input" value="<?= isset($_POST['location']) ? htmlspecialchars($_POST['location']) : '' ?>">
                </div>
                <div>
                    <label for="price" class="form-label">Price *</label>
                    <input type="text" id="price" name="price" required placeholder="e.g., $2,450,000" class="form-input" value="<?= isset($_POST['price']) ? htmlspecialchars($_POST['price']) : '' ?>">
                </div>
            </div>

            <!-- Beds, Baths, Area -->
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label for="bedrooms" class="form-label">Bedrooms</label>
                    <input type="number" id="bedrooms" name="bedrooms" min="0" max="50" class="form-input" value="<?= (int)($_POST['bedrooms'] ?? 3) ?>">
                </div>
                <div>
                    <label for="bathrooms" class="form-label">Bathrooms</label>
                    <input type="number" id="bathrooms" name="bathrooms" min="0" max="50" class="form-input" value="<?= (int)($_POST['bathrooms'] ?? 2) ?>">
                </div>
                <div>
                    <label for="area" class="form-label">Area</label>
                    <input type="text" id="area" name="area" placeholder="e.g., 4,200 sq ft" class="form-input" value="<?= isset($_POST['area']) ? htmlspecialchars($_POST['area']) : '' ?>">
                </div>
            </div>

            <!-- Tag -->
            <div>
                <label for="tag" class="form-label">Property Tag</label>
                <select id="tag" name="tag" class="form-input">
                    <?php foreach ($propertyTags as $tag): ?>
                    <option value="<?= $tag ?>" <?= (isset($_POST['tag']) && $_POST['tag'] === $tag) ? 'selected' : '' ?>><?= $tag ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe the property features, amenities, and unique selling points..." class="form-input resize-none"><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>
            </div>

            <!-- ── Video Section ───────────────────────────── -->
            <div>
                <label class="form-label">Property Videos (optional)</label>

                <!-- Upload video files -->
                <div class="mb-4">
                    <p class="text-white/40 text-xs mb-2">Upload video files (MP4, WebM – max 200 MB each)</p>
                    <label class="flex items-center gap-3 px-4 py-3 rounded-xl border-2 border-dashed border-white/15 hover:border-brand--500/40 cursor-pointer transition-colors">
                        <svg class="w-5 h-5 text-brand--400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.82v6.36a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-white/50 text-sm">Click to select video file(s)</span>
                        <input type="file" name="videos[]" accept="video/mp4,video/webm,video/quicktime,video/*" multiple class="hidden" id="video-file-input">
                    </label>
                    <div id="video-file-list" class="mt-2 space-y-1"></div>
                </div>

                <!-- YouTube / Vimeo URLs -->
                <div>
                    <p class="text-white/40 text-xs mb-2">Or add YouTube / Vimeo links</p>
                    <div id="video-url-list" class="space-y-2">
                        <div class="flex gap-2">
                            <input type="url" name="video_urls[]" placeholder="https://youtube.com/watch?v=..." class="video-url-input flex-1">
                            <button type="button" onclick="addVideoUrl()" class="px-3 py-2 rounded-lg bg-brand--500/20 border border-brand--500/30 text-brand--400 hover:bg-brand--500/30 transition-colors text-sm">+ Add</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/[0.06]">
                <a href="index.php" class="btn-ghost">Cancel</a>
                <button type="submit" class="btn-primary">Add Property</button>
            </div>
        </form>
    </div>
</main>
</div>

<script>
// Image preview
const imageZone  = document.getElementById('image-zone');
const imageInput = document.getElementById('property-image');

imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        imageZone.innerHTML = `
            <img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover rounded-xl">
            <button type="button" onclick="clearImage(event)"
                class="absolute top-2 right-2 w-8 h-8 rounded-full bg-red-500/80 flex items-center justify-center text-white hover:bg-red-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>`;
        imageZone.classList.add('has-image');
    };
    reader.readAsDataURL(file);
});

// Drag & drop for image
imageZone.addEventListener('dragover', e => { e.preventDefault(); imageZone.classList.add('dragover'); });
imageZone.addEventListener('dragleave', () => imageZone.classList.remove('dragover'));
imageZone.addEventListener('drop', e => {
    e.preventDefault();
    imageZone.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        imageInput.files = e.dataTransfer.files;
        imageInput.dispatchEvent(new Event('change'));
    }
});

function clearImage(e) {
    e.stopPropagation();
    imageInput.value = '';
    imageZone.classList.remove('has-image');
    imageZone.innerHTML = `
        <div class="w-12 h-12 rounded-xl bg-white/[0.05] flex items-center justify-center">
            <svg class="w-6 h-6 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div class="text-center"><p class="text-white/50 text-sm">Drag & drop or click to upload</p>
        <p class="text-white/30 text-xs mt-1">PNG, JPG, WebP – max 5 MB</p></div>`;
}

// Video file list display
document.getElementById('video-file-input').addEventListener('change', function () {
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

// YouTube/Vimeo URL rows
function addVideoUrl() {
    const list = document.getElementById('video-url-list');
    const div  = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="url" name="video_urls[]" placeholder="https://youtube.com/watch?v=..." class="video-url-input flex-1">
        <button type="button" onclick="this.parentElement.remove()"
            class="px-3 py-2 rounded-lg bg-red-500/20 border border-red-500/30 text-red-400 hover:bg-red-500/30 transition-colors text-sm">✕</button>`;
    list.appendChild(div);
}
</script>
</body>
</html>
