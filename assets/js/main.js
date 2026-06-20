/**
 * DeonAfrik - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50
    });

    // Navigation scroll effect
    initNavigation();
    
    // Mobile menu
    initMobileMenu();
    
    // Scroll to top button
    initScrollToTop();
    
    // Smooth scroll for anchor links
    initSmoothScroll();
    
    // Property filters
    initPropertyFilters();
    
    // Testimonial carousel
    initTestimonialCarousel();
    
    // Contact form
    initContactForm();
    
    // Parallax effect for hero
    initParallax();
});

/**
 * Navigation scroll effect
 */
function initNavigation() {
    const navbar = document.getElementById('navbar');
    
    function updateNavbar() {
        if (window.scrollY > 50) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
    }
    
    window.addEventListener('scroll', updateNavbar, { passive: true });
    updateNavbar();
}

/**
 * Mobile menu toggle
 */
function initMobileMenu() {
    const menuBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('mobile-menu-close');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');
    
    if (!menuBtn || !mobileMenu) return;
    
    function openMenu() {
        mobileMenu.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenu() {
        mobileMenu.classList.add('hidden');
        document.body.style.overflow = '';
    }
    
    menuBtn.addEventListener('click', openMenu);
    closeBtn?.addEventListener('click', closeMenu);
    
    mobileLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });
    
    // Close on backdrop click
    mobileMenu.addEventListener('click', function(e) {
        if (e.target === mobileMenu.querySelector('.absolute')) {
            closeMenu();
        }
    });
}

/**
 * Scroll to top button
 */
function initScrollToTop() {
    const btn = document.getElementById('scroll-to-top');
    if (!btn) return;
    
    function updateButton() {
        if (window.scrollY > 500) {
            btn.classList.remove('opacity-0', 'invisible');
            btn.classList.add('opacity-100', 'visible');
        } else {
            btn.classList.add('opacity-0', 'invisible');
            btn.classList.remove('opacity-100', 'visible');
        }
    }
    
    window.addEventListener('scroll', updateButton, { passive: true });
    
    btn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/**
 * Smooth scroll for anchor links
 */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const offset = 80; // Account for fixed navbar
                const targetPosition = target.getBoundingClientRect().top + window.scrollY - offset;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * Property filter functionality
 */
function initPropertyFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const propertyCards = document.querySelectorAll('.property-card');
    
    if (!filterBtns.length || !propertyCards.length) return;
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active state
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter properties
            propertyCards.forEach(card => {
                const tag = card.dataset.tag;
                
                if (filter === 'All' || tag === filter) {
                    card.style.display = '';
                    card.classList.remove('opacity-0', 'scale-95');
                    card.classList.add('opacity-100', 'scale-100');
                } else {
                    card.classList.add('opacity-0', 'scale-95');
                    setTimeout(() => {
                        if (card.classList.contains('opacity-0')) {
                            card.style.display = 'none';
                        }
                    }, 300);
                }
            });
        });
    });
}

/**
 * Testimonial carousel
 */
function initTestimonialCarousel() {
    const container = document.querySelector('.testimonial-container');
    const prevBtn = document.getElementById('testimonial-prev');
    const nextBtn = document.getElementById('testimonial-next');
    const dots = document.querySelectorAll('.testimonial-dot');
    const testimonials = document.querySelectorAll('.testimonial-item');
    
    if (!container || !testimonials.length) return;
    
    let currentIndex = 0;
    const total = testimonials.length;
    
    function showTestimonial(index) {
        currentIndex = (index + total) % total;
        
        testimonials.forEach((item, i) => {
            if (i === currentIndex) {
                item.classList.remove('hidden', 'opacity-0');
                item.classList.add('opacity-100');
            } else {
                item.classList.add('hidden', 'opacity-0');
                item.classList.remove('opacity-100');
            }
        });
        
        dots.forEach((dot, i) => {
            if (i === currentIndex) {
                dot.classList.add('bg-brand--400', 'w-6');
                dot.classList.remove('bg-white/20');
            } else {
                dot.classList.remove('bg-brand--400', 'w-6');
                dot.classList.add('bg-white/20');
            }
        });
    }
    
    prevBtn?.addEventListener('click', () => showTestimonial(currentIndex - 1));
    nextBtn?.addEventListener('click', () => showTestimonial(currentIndex + 1));
    
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => showTestimonial(i));
    });
    
    // Auto-advance
    setInterval(() => showTestimonial(currentIndex + 1), 6000);
    
    // Initialize
    showTestimonial(0);
}

/**
 * Contact form handling
 */
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Sending...';
        
        try {
            const formData = new FormData(form);
            const response = await fetch('api/contact.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('success', result.message);
                form.reset();
            } else {
                const errorMsg = result.errors ? Object.values(result.errors).join(', ') : 'An error occurred';
                showAlert('error', errorMsg);
            }
        } catch (error) {
            showAlert('error', 'Failed to send message. Please try again.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
}

/**
 * Show alert message
 */
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `fixed top-24 right-4 z-50 alert alert-${type} max-w-sm transform transition-all duration-300 translate-x-full`;
    alertDiv.innerHTML = `
        <div class="flex items-center gap-3">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-auto hover:opacity-70">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Animate in
    setTimeout(() => {
        alertDiv.classList.remove('translate-x-full');
    }, 10);
    
    // Auto remove
    setTimeout(() => {
        alertDiv.classList.add('translate-x-full');
        setTimeout(() => alertDiv.remove(), 300);
    }, 5000);
}

/**
 * Parallax effect for hero section
 */
function initParallax() {
    const heroImage = document.querySelector('.hero-parallax');
    const heroContent = document.querySelector('.hero-content');
    
    if (!heroImage) return;
    
    window.addEventListener('scroll', function() {
        const scrollY = window.scrollY;
        const heroHeight = heroImage.parentElement?.offsetHeight || 800;
        
        if (scrollY < heroHeight) {
            heroImage.style.transform = `translateY(${scrollY * 0.3}px)`;
            if (heroContent) {
                heroContent.style.transform = `translateY(${scrollY * 0.15}px)`;
                heroContent.style.opacity = 1 - (scrollY / heroHeight);
            }
        }
    }, { passive: true });
}

/**
 * Image upload preview (for admin)
 */
function initImageUpload() {
    const uploadZone = document.querySelector('.upload-zone');
    const fileInput = document.getElementById('property-image');
    const previewContainer = document.getElementById('image-preview');
    
    if (!uploadZone || !fileInput) return;
    
    // Click to upload
    uploadZone.addEventListener('click', () => fileInput.click());
    
    // Drag and drop
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });
    
    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });
    
    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('dragover');
        
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            handleImagePreview(file);
        }
    });
    
    // File input change
    fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];
        if (file) {
            handleImagePreview(file);
        }
    });
    
    function handleImagePreview(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            uploadZone.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">
                <button type="button" onclick="clearImagePreview()" class="absolute top-2 right-2 w-8 h-8 rounded-full bg-red-500/80 flex items-center justify-center text-white hover:bg-red-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            `;
            uploadZone.classList.add('has-image');
        };
        reader.readAsDataURL(file);
    }
}

/**
 * Clear image preview
 */
function clearImagePreview() {
    const uploadZone = document.querySelector('.upload-zone');
    const fileInput = document.getElementById('property-image');
    
    if (uploadZone && fileInput) {
        uploadZone.innerHTML = `
            <div class="w-12 h-12 rounded-xl bg-white/[0.05] flex items-center justify-center">
                <svg class="w-6 h-6 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="text-center">
                <p class="text-white/50 text-sm">Drag & drop or click to upload</p>
                <p class="text-white/30 text-xs mt-1">PNG, JPG up to 5MB</p>
            </div>
        `;
        uploadZone.classList.remove('has-image');
        fileInput.value = '';
    }
}

// Make functions globally available
window.showAlert = showAlert;
window.clearImagePreview = clearImagePreview;
