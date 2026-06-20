<?php
require_once 'config.php';
require_once 'classes/Property.php';
require_once 'classes/Contact.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $contactManager = new Contact();
    $result = $contactManager->submit($_POST);
    $formResult = $result;
}

$propertyManager = new Property();
$allProperties   = $propertyManager->getAll();
$tags            = $propertyManager->getTags();

// Short-let properties
$shortLetProperties = array_values(array_filter($allProperties, fn($p) => strtolower($p['tag']) === 'short let'));

// Team members from DB
try {
    $db = \Database::getInstance();
    $teamMembers = $db->query("SELECT * FROM team_members WHERE is_active=1 ORDER BY display_order ASC")->fetchAll();
} catch (Exception $e) {
    $teamMembers = [];
}

// Statistics
$statistics = [
    ['value' => '500+', 'label' => 'Premium Properties'],
    ['value' => '₦50B+', 'label' => 'Total Portfolio Value'],
    ['value' => '1,200+', 'label' => 'Happy Clients'],
    ['value' => '15+',   'label' => 'Years of Excellence'],
];

// Services
$services = [
    ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'title' => 'Luxury Sales', 'description' => 'Expert guidance on premium property acquisitions, from initial consultation to seamless transaction completion.'],
    ['icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7', 'title' => 'Property Management', 'description' => 'Comprehensive management services ensuring your investment performs at its peak while you enjoy peace of mind.'],
    ['icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'title' => 'Investment Advisory', 'description' => 'Data-driven investment strategies leveraging deep market insights to maximise your real estate portfolio returns.'],
    ['icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', 'title' => 'Legal & Documentation', 'description' => 'Full legal support for all property transactions, ensuring compliance and protecting your interests at every stage.'],
    ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Pan-African Reach', 'description' => 'Access to exclusive properties across 12+ African countries through our extensive network of partners.'],
    ['icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'title' => 'Short Let & Rentals', 'description' => 'Premium short-term rental management delivering exceptional experiences for guests and maximum returns for owners.'],
];

// Testimonials
$testimonials = [
    ['name' => 'Chief Emeka Okonkwo', 'role' => 'CEO, Zenith Holdings', 'rating' => 5, 'content' => 'DeonAfrik found us the perfect corporate headquarters. Their market knowledge and professionalism are unmatched across Africa.'],
    ['name' => 'Dr. Amara Diallo', 'role' => 'Investor, Paris/Lagos', 'rating' => 5, 'content' => 'As a diaspora investor, I needed someone I could trust. DeonAfrik managed every detail and delivered beyond expectations.'],
    ['name' => 'Mrs. Fatima Al-Hassan', 'role' => 'Board Director, TechVentures', 'rating' => 5, 'content' => 'Purchased three properties through DeonAfrik. Each transaction was seamless and the after-care service is truly world-class.'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="DeonAfrik – Africa's premier luxury real estate. Discover extraordinary properties across the continent.">
<title><?= SITE_NAME ?> | <?= SITE_TAGLINE ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{'brand-':{50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a',950:'#0f1d4a'},dark:{50:'#f8fafc',100:'#e2e8f0',200:'#cbd5e1',300:'#94a3b8',400:'#64748b',500:'#475569',600:'#334155',700:'#1e293b',800:'#0f172a',900:'#0a0f1e',950:'#050810'}},fontFamily:{display:['Sora','sans-serif'],body:['Inter','sans-serif'],mono:['Space Grotesk','monospace']}}}}</script>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<link rel="stylesheet" href="assets/css/styles.css">
<style>
  /* Tailwind class aliases for backwards-compat */
  .font-display{font-family:'Sora',sans-serif}
  .font-body{font-family:'Inter',sans-serif}
  .font-mono{font-family:'Inter',monospace}
</style>
</head>
<body>

<!-- Navigation -->
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <a href="index.php" class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-400 to-blue-700 flex items-center justify-center">
                    <span class="font-display text-dark-950 font-bold text-base">D</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-display text-lg font-bold text-white tracking-wide">Deon<span class="text-blue-400">Afrik</span></span>
                    <span class="text-[7px] font-mono uppercase tracking-[0.35em] text-white/30 -mt-0.5 hidden sm:block">Luxury Estates</span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-8">
                <?php foreach(['#home'=>'Home','#about'=>'About','#properties'=>'Properties','#services'=>'Services','#short-lets'=>'Short Lets','#team'=>'Team','#contact'=>'Contact'] as $href=>$label): ?>
                <a href="<?= $href ?>" class="nav-link relative text-white/60 hover:text-white text-sm font-body transition-colors duration-300"><?= $label ?></a>
                <?php endforeach; ?>
            </div>

            <button id="mobile-menu-btn" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-white/[0.05] border border-white/[0.08] text-white/60 hover:text-white transition-all" aria-label="Menu">
                <svg id="menu-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile nav -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-white/[0.06] bg-dark-950/95 backdrop-blur-xl">
        <div class="px-4 py-4 space-y-1">
            <?php foreach(['#home'=>'Home','#about'=>'About','#properties'=>'Properties','#services'=>'Services','#short-lets'=>'Short Lets','#team'=>'Team','#contact'=>'Contact'] as $href=>$label): ?>
            <a href="<?= $href ?>" class="block px-4 py-3 text-white/60 hover:text-white hover:bg-white/[0.05] rounded-xl text-sm font-body transition-all mobile-nav-link"><?= $label ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</nav>

<main>
<!-- ══════════════════════════════════════════════
     HERO – VIDEO BACKGROUND
══════════════════════════════════════════════ -->
<section id="home" style="position:relative;min-height:100vh;display:flex;align-items:center;justify-content:center;overflow:hidden;">

    <!-- Video background -->
    <video id="hero-video" autoplay muted loop playsinline
        poster="assets/images/hero-bg.jpg"
        class="hero-video-bg"
        style="position:absolute;inset:0;width:100%;height:120%;object-fit:cover;z-index:0;">
        <source src="assets/videos/hero-bg.mp4"  type="video/mp4">
        <source src="assets/videos/hero-bg.webm" type="video/webm">
    </video>

    <!-- Overlays -->
    <div style="position:absolute;inset:0;background:rgba(5,8,16,0.65);z-index:1;"></div>
    <div class="hero-gradient"  style="position:absolute;inset:0;z-index:2;"></div>
    <div class="hero-side-gradient" style="position:absolute;inset:0;z-index:2;"></div>

    <!-- Decorative corner lines -->
    <div style="position:absolute;inset:0;z-index:3;pointer-events:none;">
        <div style="position:absolute;top:7rem;left:2rem;width:1px;height:6rem;background:linear-gradient(to bottom,rgba(59,130,246,0.4),transparent);"></div>
        <div style="position:absolute;top:7rem;left:2rem;width:4rem;height:1px;background:linear-gradient(to right,rgba(59,130,246,0.4),transparent);"></div>
        <div style="position:absolute;bottom:8rem;right:2rem;width:1px;height:6rem;background:linear-gradient(to top,rgba(59,130,246,0.4),transparent);"></div>
        <div style="position:absolute;bottom:8rem;right:2rem;width:4rem;height:1px;background:linear-gradient(to left,rgba(59,130,246,0.4),transparent);"></div>
    </div>

    <!-- Content -->
    <div style="position:relative;z-index:10;width:100%;max-width:1280px;margin:auto;padding:6rem 1.5rem 4rem;" class="text-center">
        <div class="flex flex-col items-center max-w-4xl mx-auto">
            <div class="mb-6" data-aos="fade-up">
                <span class="inline-flex items-center gap-3 text-blue-400 text-xs font-mono uppercase tracking-[0.35em]">
                    <span style="width:2.5rem;height:1px;background:linear-gradient(to right,transparent,rgba(59,130,246,0.8));display:block;"></span>
                    Africa's Premier Luxury Real Estate
                    <span style="width:2.5rem;height:1px;background:linear-gradient(to left,transparent,rgba(59,130,246,0.8));display:block;"></span>
                </span>
            </div>

            <h1 class="font-display font-bold leading-[0.95] tracking-tight" style="font-size:clamp(2.8rem,9vw,7rem);color:#fff;" data-aos="fade-up" data-aos-delay="100">
                Discover <span class="text-gradient-brand-">Extraordinary</span><br>Living Spaces
            </h1>

            <p class="mt-8 text-white/50 font-body leading-relaxed max-w-2xl" style="font-size:clamp(1rem,2vw,1.2rem);" data-aos="fade-up" data-aos-delay="200">
                Curating exclusive properties across Africa's most prestigious locations. Where modern luxury meets timeless elegance.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row items-center gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="#properties" class="btn-primary">Explore Properties</a>
                <a href="#about" class="btn-outline">Our Story</a>
            </div>
        </div>

        <!-- Stats bar -->
        <div class="mt-20 sm:mt-28 max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="400">
            <div class="glass rounded-2xl p-6 sm:p-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                    <?php foreach ($statistics as $index => $stat): ?>
                    <div class="stat-item <?= $index < count($statistics)-1 ? 'lg:border-r lg:border-white/[0.06]' : '' ?>">
                        <div class="stat-value text-gradient-brand-"><?= $stat['value'] ?></div>
                        <div class="mt-1 text-white/40 text-xs font-mono uppercase tracking-wider"><?= $stat['label'] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div style="position:absolute;bottom:2rem;left:50%;transform:translateX(-50%);z-index:10;display:flex;flex-direction:column;align-items:center;gap:0.75rem;" data-aos="fade-up" data-aos-delay="600">
        <span class="text-white/30 text-[10px] font-mono uppercase tracking-[0.3em]">Scroll</span>
        <div class="animate-bounce"><svg class="w-4 h-4" style="color:rgba(59,130,246,0.5)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg></div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     ABOUT
══════════════════════════════════════════════ -->
<section id="about">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="section-label" data-aos="fade-up">Who We Are</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Redefining African Luxury</h2>
            <p class="text-white/50 font-body max-w-2xl leading-relaxed" data-aos="fade-up" data-aos-delay="200">DeonAfrik represents the pinnacle of luxury real estate across the African continent, connecting discerning investors with extraordinary properties.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20">
            <div class="relative" data-aos="fade-right">
                <div class="relative rounded-2xl overflow-hidden">
                    <img src="assets/images/about-bg.jpg" alt="DeonAfrik luxury estate" class="w-full h-96 sm:h-[500px] object-cover transition-transform duration-700 hover:scale-105" loading="lazy">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,8,16,0.6),transparent);"></div>
                </div>
                <div class="absolute -bottom-6 right-4 sm:right-6 glass-strong rounded-xl p-5 sm:p-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="text-center">
                        <div class="font-display font-bold text-gradient-brand-" style="font-size:2.5rem;">15+</div>
                        <div class="text-white/40 text-xs font-mono uppercase tracking-wider mt-1">Years of Excellence</div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col justify-center" data-aos="fade-left">
                <h3 class="font-display text-2xl sm:text-3xl font-bold text-white mb-6">A Legacy of <span class="text-gradient-brand-">Premium Living</span></h3>
                <p class="text-white/45 font-body leading-relaxed mb-4">For over 15 years, DeonAfrik has been at the forefront of luxury real estate development and brokerage across the African continent. We connect high-net-worth individuals with properties that transcend ordinary living.</p>
                <p class="text-white/45 font-body leading-relaxed mb-8">Our portfolio spans from beachfront villas in West Africa to contemporary penthouses in South Africa's urban centres, each carefully curated to meet the highest standards of luxury and investment potential.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <?php foreach([['title'=>'Verified Properties','desc'=>'Every listing undergoes rigorous verification ensuring authenticity.','icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],['title'=>'Pan-African Reach','desc'=>'Access premium properties across 12+ African countries.','icon'=>'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],['title'=>'Luxury Concierge','desc'=>'White-glove service with dedicated property advisors.','icon'=>'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],['title'=>'Investment Analytics','desc'=>'Data-driven insights on market trends and ROI projections.','icon'=>'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6']] as $feat): ?>
                    <div class="group p-5 rounded-xl bg-dark-900/40 border border-white/[0.05] hover:border-brand--500/15 transition-all duration-300 hover:-translate-y-1">
                        <div class="w-10 h-10 rounded-lg bg-blue-500/10 border border-blue-500/15 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $feat['icon'] ?>"/></svg>
                        </div>
                        <h4 class="font-display text-sm font-semibold text-white mb-1"><?= $feat['title'] ?></h4>
                        <p class="text-white/35 text-xs font-body leading-relaxed"><?= $feat['desc'] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     FEATURED PROPERTIES
══════════════════════════════════════════════ -->
<section id="properties">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="section-label" data-aos="fade-up">Our Collection</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Featured Properties</h2>
            <p class="text-white/50 font-body max-w-2xl leading-relaxed" data-aos="fade-up" data-aos-delay="200">Explore our handpicked selection of premium properties across Africa's most desirable locations.</p>
        </div>

        <!-- Filters -->
        <div class="flex items-center justify-center gap-2 sm:gap-3 flex-wrap mb-12" data-aos="fade-up" data-aos-delay="300">
            <?php foreach ($tags as $tag): ?>
            <button class="filter-btn <?= $tag === 'All' ? 'active' : '' ?>" data-filter="<?= htmlspecialchars($tag) ?>"><?= htmlspecialchars($tag) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" id="properties-grid">
            <?php foreach ($allProperties as $index => $property): ?>
            <div class="property-card" data-tag="<?= htmlspecialchars($property['tag']) ?>" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">
                <div class="image-container">
                    <img src="<?= htmlspecialchars($property['image']) ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="w-full h-full object-cover" loading="lazy">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,8,16,1) 0%,rgba(5,8,16,0.2) 50%,transparent 100%);"></div>
                    <div style="position:absolute;top:1rem;left:1rem;"><span class="property-tag"><?= htmlspecialchars($property['tag']) ?></span></div>
                    <div style="position:absolute;bottom:1rem;left:1rem;"><span class="font-display font-bold text-white" style="font-size:clamp(1.4rem,3vw,1.8rem);"><?= htmlspecialchars($property['price']) ?></span></div>
                </div>
                <div class="p-5 sm:p-6 space-y-4">
                    <div>
                        <h3 class="font-display text-xl font-semibold text-white"><?= htmlspecialchars($property['title']) ?></h3>
                        <div class="flex items-center gap-1.5 mt-1.5 text-white/40">
                            <svg class="w-3.5 h-3.5 text-blue-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-xs font-body"><?= htmlspecialchars($property['location']) ?></span>
                        </div>
                    </div>
                    <p class="text-white/35 text-sm font-body leading-relaxed" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= htmlspecialchars($property['description']) ?></p>
                    <div class="flex items-center justify-between text-white/40 text-xs font-mono border-t border-white/[0.06] pt-4">
                        <span><?= $property['bedrooms'] ?> Beds</span>
                        <span class="w-px h-3 bg-white/[0.08]"></span>
                        <span><?= $property['bathrooms'] ?> Baths</span>
                        <span class="w-px h-3 bg-white/[0.08]"></span>
                        <span><?= htmlspecialchars($property['area'] ?? '—') ?></span>
                        <?php if (!empty($property['videos'])): ?>
                        <span class="w-px h-3 bg-white/[0.08]"></span>
                        <span class="flex items-center gap-1"><svg class="w-3 h-3 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zm12.553 1.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/></svg><?= count($property['videos']) ?> vid</span>
                        <?php endif; ?>
                    </div>
                    <a href="property-detail.php?id=<?= urlencode($property['id']) ?>" class="btn-primary w-full">View Property</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     SHORT LETS
══════════════════════════════════════════════ -->
<?php if (!empty($shortLetProperties)): ?>
<section id="short-lets" style="background:linear-gradient(135deg,rgba(15,29,74,0.4) 0%,rgba(5,8,16,0) 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="short-let-badge" data-aos="fade-up">Available Now</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Short Let Properties</h2>
            <p class="text-white/50 font-body max-w-2xl leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                Flexible luxury living for days, weeks, or months. Every short-let property is fully furnished and serviced to the highest standard.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($shortLetProperties as $i => $property): ?>
            <div class="property-card" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="image-container">
                    <img src="<?= htmlspecialchars($property['image']) ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="w-full h-full object-cover" loading="lazy">
                    <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(5,8,16,1) 0%,rgba(5,8,16,0.2) 50%,transparent);"></div>
                    <div style="position:absolute;top:1rem;left:1rem;"><span class="short-let-badge">Short Let</span></div>
                    <div style="position:absolute;bottom:1rem;left:1rem;"><span class="font-display font-bold text-white" style="font-size:1.4rem;"><?= htmlspecialchars($property['price']) ?></span></div>
                </div>
                <div class="p-5 sm:p-6 space-y-4">
                    <div>
                        <h3 class="font-display text-xl font-semibold text-white"><?= htmlspecialchars($property['title']) ?></h3>
                        <div class="flex items-center gap-1.5 mt-1 text-white/40">
                            <svg class="w-3.5 h-3.5 text-green-500/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span class="text-xs font-body"><?= htmlspecialchars($property['location']) ?></span>
                        </div>
                    </div>
                    <p class="text-white/35 text-sm font-body leading-relaxed" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= htmlspecialchars($property['description']) ?></p>
                    <div class="flex items-center justify-between text-white/40 text-xs font-mono border-t border-white/[0.06] pt-4">
                        <span><?= $property['bedrooms'] ?> Beds</span>
                        <span class="w-px h-3 bg-white/[0.08]"></span>
                        <span><?= $property['bathrooms'] ?> Baths</span>
                        <span class="w-px h-3 bg-white/[0.08]"></span>
                        <span><?= htmlspecialchars($property['area'] ?? '—') ?></span>
                    </div>
                    <a href="property-detail.php?id=<?= urlencode($property['id']) ?>" class="btn-primary w-full" style="background:linear-gradient(135deg,#059669,#047857);">Book Short Let</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══════════════════════════════════════════════
     SERVICES
══════════════════════════════════════════════ -->
<section id="services">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="section-label" data-aos="fade-up">What We Offer</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Our Services</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($services as $i => $service): ?>
            <div class="service-card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="service-icon">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $service['icon'] ?>"/></svg>
                </div>
                <h3 class="font-display text-lg font-semibold text-white mb-3"><?= $service['title'] ?></h3>
                <p class="text-white/40 font-body text-sm leading-relaxed"><?= $service['description'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════════ -->
<section>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="section-label" data-aos="fade-up">Client Stories</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Trusted by the Elite</h2>
        </div>
        <div class="max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="300">
            <div class="testimonial-container relative glass rounded-2xl p-8 sm:p-12 testimonial-card" style="min-height:280px;display:flex;align-items:center;">
                <?php foreach ($testimonials as $i => $t): ?>
                <div class="testimonial-item w-full text-center <?= $i !== 0 ? 'hidden opacity-0' : '' ?> transition-opacity duration-400">
                    <div class="flex items-center justify-center gap-1 mb-6">
                        <?php for ($s = 0; $s < $t['rating']; $s++): ?>
                        <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <?php endfor; ?>
                    </div>
                    <p class="font-body leading-relaxed mb-8 italic" style="font-size:clamp(1rem,2vw,1.2rem);color:rgba(255,255,255,0.7);">"<?= htmlspecialchars($t['content']) ?>"</p>
                    <div>
                        <div class="font-display font-semibold text-white"><?= htmlspecialchars($t['name']) ?></div>
                        <div class="text-blue-400/60 text-sm font-body mt-1"><?= htmlspecialchars($t['role']) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="flex items-center justify-center gap-4 mt-8">
                <button id="testimonial-prev" class="w-11 h-11 rounded-full bg-white/[0.03] border border-white/[0.08] flex items-center justify-center text-white/40 hover:text-blue-400 hover:border-blue-500/20 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="flex items-center gap-2" id="testimonial-dots">
                    <?php foreach ($testimonials as $i => $t): ?>
                    <button class="testimonial-dot transition-all duration-300 rounded-full <?= $i === 0 ? 'bg-blue-400 w-6 h-2' : 'bg-white/20 w-2 h-2' ?>"></button>
                    <?php endforeach; ?>
                </div>
                <button id="testimonial-next" class="w-11 h-11 rounded-full bg-white/[0.03] border border-white/[0.08] flex items-center justify-center text-white/40 hover:text-blue-400 hover:border-blue-500/20 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     TEAM SECTION
══════════════════════════════════════════════ -->
<?php if (!empty($teamMembers)): ?>
<section id="team">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="section-label" data-aos="fade-up">The People Behind It</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Meet Our Team</h2>
            <p class="text-white/50 font-body max-w-2xl leading-relaxed" data-aos="fade-up" data-aos-delay="200">
                A handpicked team of real estate professionals, investment advisors, and luxury specialists dedicated to delivering world-class service.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            <?php foreach ($teamMembers as $i => $member): ?>
            <div class="team-card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="team-image-wrap">
                    <img src="<?= htmlspecialchars($member['image'] ?? 'assets/images/team-placeholder.jpg') ?>" 
                         alt="<?= htmlspecialchars($member['name']) ?>"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($member['name']) ?>&background=1e3a8a&color=93c5fd&size=300'"
                         loading="lazy">
                    <div class="team-overlay"></div>
                </div>
                <div class="team-card-body">
                    <div class="team-name"><?= htmlspecialchars($member['name']) ?></div>
                    <div class="team-role"><?= htmlspecialchars($member['role'] ?? '') ?></div>
                    <?php if (!empty($member['bio'])): ?>
                    <p class="team-bio"><?= htmlspecialchars($member['bio']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══════════════════════════════════════════════
     CTA
══════════════════════════════════════════════ -->
<section style="background:linear-gradient(135deg,rgba(15,23,42,1),rgba(5,8,16,1));">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="section-label mb-6 inline-flex" data-aos="fade-up">Start Your Journey</span>
        <h2 class="font-display font-bold text-white leading-tight mb-6" data-aos="fade-up" data-aos-delay="100">Ready to Find Your <span class="text-gradient-brand-">Dream Property?</span></h2>
        <p class="text-white/45 font-body leading-relaxed mb-10 max-w-xl mx-auto" data-aos="fade-up" data-aos-delay="200">Connect with our expert advisors today and discover exclusive properties tailored to your lifestyle.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4" data-aos="fade-up" data-aos-delay="300">
            <a href="#contact" class="btn-primary flex items-center gap-2">
                Schedule a Consultation
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <a href="tel:<?= SITE_PHONE ?>" class="btn-ghost">Call <?= SITE_PHONE ?></a>
        </div>
        <div class="mt-16 flex items-center justify-center gap-8 sm:gap-12" data-aos="fade-up" data-aos-delay="400">
            <?php foreach (['Licensed', 'Insured', 'Award-Winning', 'Trusted'] as $badge): ?>
            <div class="flex flex-col items-center gap-2">
                <div class="w-2 h-2 rounded-full" style="background:rgba(59,130,246,0.4);"></div>
                <span class="text-white/25 text-[10px] font-mono uppercase tracking-widest"><?= $badge ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════════════
     CONTACT
══════════════════════════════════════════════ -->
<section id="contact">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 mb-16 text-center items-center">
            <span class="section-label" data-aos="fade-up">Get in Touch</span>
            <h2 class="font-display font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="100">Contact Us</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16">
            <div class="lg:col-span-2 space-y-8" data-aos="fade-right">
                <p class="text-white/45 font-body leading-relaxed">Whether you're looking to invest, purchase your dream home, or explore our collection, our dedicated team is here to guide you.</p>
                <div class="space-y-5">
                    <?php foreach([['svg'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z','label'=>'Visit Us','value'=>SITE_ADDRESS],['svg'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','label'=>'Email Us','value'=>SITE_EMAIL],['svg'=>'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z','label'=>'Call Us','value'=>SITE_PHONE]] as $ci): ?>
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-xl bg-blue-500/10 border border-blue-500/15 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?php foreach(explode(' M',$ci['svg']) as $k=>$d) echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="'.($k?'M':'').$d.'"/>'; ?></svg>
                        </div>
                        <div><div class="text-white/30 text-xs font-mono uppercase tracking-wider mb-1"><?= $ci['label'] ?></div><div class="text-white/70 text-sm font-body"><?= $ci['value'] ?></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="lg:col-span-3" data-aos="fade-left">
                <?php if (isset($formResult)): ?>
                <div class="alert <?= $formResult['success'] ? 'alert-success' : 'alert-error' ?> mb-6">
                    <?= $formResult['success'] ? $formResult['message'] : implode(', ', $formResult['errors'] ?? ['Something went wrong.']) ?>
                </div>
                <?php endif; ?>
                <form id="contact-form" method="POST" class="glass rounded-2xl p-6 sm:p-8 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div><label class="form-label">Full Name *</label><input type="text" name="name" required placeholder="Your full name" class="form-input"></div>
                        <div><label class="form-label">Email *</label><input type="email" name="email" required placeholder="your@email.com" class="form-input"></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div><label class="form-label">Phone</label><input type="tel" name="phone" placeholder="+234 000 000 0000" class="form-input"></div>
                        <div><label class="form-label">Property Interest</label>
                            <select name="property_interest" class="form-input">
                                <option value="">Select interest...</option>
                                <option value="Luxury Villa">Luxury Villa</option>
                                <option value="Penthouse">Penthouse</option>
                                <option value="Short Let">Short Let</option>
                                <option value="Commercial">Commercial Property</option>
                                <option value="Investment">Investment</option>
                            </select>
                        </div>
                    </div>
                    <div><label class="form-label">Message *</label><textarea name="message" rows="4" required placeholder="Tell us about your ideal property..." class="form-input resize-none"></textarea></div>
                    <button type="submit" class="btn-primary w-full">Send Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</section>
</main>

<?php include 'includes/footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
// AOS
AOS.init({ once: true, duration: 700, offset: 80 });

// Hero video slow play
const heroVideo = document.getElementById('hero-video');
if (heroVideo) {
    heroVideo.playbackRate = 0.5;
    heroVideo.addEventListener('play', () => { heroVideo.playbackRate = 0.5; });
    heroVideo.addEventListener('canplay', () => { heroVideo.playbackRate = 0.5; });
}

// Navbar scroll
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('nav-scrolled', window.scrollY > 50);
}, { passive: true });

// Mobile menu
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu    = document.getElementById('mobile-menu');
mobileMenuBtn?.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
});
document.querySelectorAll('.mobile-nav-link').forEach(link => {
    link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#') return;
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            const offset = 80;
            const y = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top: y, behavior: 'smooth' });
        }
    });
});

// Property filter
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('.property-card').forEach(card => {
            const tag = card.dataset.tag;
            card.style.display = (filter === 'All' || tag === filter) ? '' : 'none';
        });
    });
});

// Testimonial carousel
const items = document.querySelectorAll('.testimonial-item');
const dots  = document.querySelectorAll('.testimonial-dot');
let current = 0;
function showTestimonial(n) {
    items[current].classList.add('hidden', 'opacity-0');
    dots[current].classList.remove('bg-blue-400', 'w-6', 'h-2');
    dots[current].classList.add('bg-white/20', 'w-2', 'h-2');
    current = (n + items.length) % items.length;
    items[current].classList.remove('hidden', 'opacity-0');
    dots[current].classList.add('bg-blue-400', 'w-6', 'h-2');
    dots[current].classList.remove('bg-white/20', 'w-2', 'h-2');
}
document.getElementById('testimonial-prev')?.addEventListener('click', () => showTestimonial(current - 1));
document.getElementById('testimonial-next')?.addEventListener('click', () => showTestimonial(current + 1));
dots.forEach((d, i) => d.addEventListener('click', () => showTestimonial(i)));
setInterval(() => showTestimonial(current + 1), 6000);
</script>
</body>
</html>
