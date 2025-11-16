// Main JavaScript for Maithili Thakur Website
// Initialize GSAP and ScrollTrigger
gsap.registerPlugin(ScrollTrigger);

// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const navLinks = document.getElementById('nav-links');
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
    
    // Close mobile menu when clicking on a link
    const navLinkItems = document.querySelectorAll('.nav-link');
    navLinkItems.forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
            if (mobileToggle) {
                mobileToggle.classList.remove('active');
            }
        });
    });
    
    // Header scroll effect
    const header = document.getElementById('main-header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
    
    // Animated elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all cards and sections
    const animatedElements = document.querySelectorAll('.card, .section, .news-card');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// GSAP Animations for Hero Section
if (document.querySelector('.hero-section')) {
    gsap.from('.hero-title', {
        duration: 1,
        y: 50,
        opacity: 0,
        ease: 'power3.out',
        delay: 0.2
    });
    
    gsap.from('.hero-subtitle', {
        duration: 1,
        y: 30,
        opacity: 0,
        ease: 'power3.out',
        delay: 0.4
    });
    
    gsap.from('.hero-cta .btn', {
        duration: 0.8,
        y: 20,
        opacity: 0,
        stagger: 0.2,
        ease: 'power3.out',
        delay: 0.6
    });
}

// GSAP Stagger Animation for Cards
if (document.querySelector('.grid-2, .grid-3, .grid-4')) {
    gsap.from('.card', {
        scrollTrigger: {
            trigger: '.card',
            start: 'top 80%',
        },
        duration: 0.8,
        y: 50,
        opacity: 0,
        stagger: 0.15,
        ease: 'power3.out'
    });
}

// News Filter Functionality
if (document.querySelector('.filter-btn')) {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const newsCards = document.querySelectorAll('.news-card');
    
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active button
            filterButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter news cards
            newsCards.forEach(card => {
                const category = card.dataset.category;
                
                if (filter === 'all' || category === filter) {
                    gsap.to(card, {
                        duration: 0.5,
                        opacity: 1,
                        scale: 1,
                        display: 'block',
                        ease: 'power2.out'
                    });
                } else {
                    gsap.to(card, {
                        duration: 0.3,
                        opacity: 0,
                        scale: 0.8,
                        onComplete: () => {
                            card.style.display = 'none';
                        }
                    });
                }
            });
        });
    });
}

// Page Transitions
function pageTransition(url) {
    const transition = document.getElementById('page-transition');
    
    gsap.to(transition, {
        duration: 0.5,
        opacity: 1,
        onComplete: () => {
            window.location.href = url;
        }
    });
}

// Add click handlers to nav links for smooth transitions
const navLinksForTransition = document.querySelectorAll('a[href^="index.php"], a[href^="biography.php"], a[href^="manifesto.php"], a[href^="constituency.php"], a[href^="media.php"], a[href^="gallery.php"]');
navLinksForTransition.forEach(link => {
    link.addEventListener('click', function(e) {
        if (this.href.includes(window.location.hostname)) {
            e.preventDefault();
            pageTransition(this.href);
        }
    });
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            gsap.to(window, {
                duration: 1,
                scrollTo: target,
                ease: 'power3.inOut'
            });
        }
    });
});

// Parallax effect for hero background
if (document.querySelector('.hero-background')) {
    gsap.to('.hero-background', {
        scrollTrigger: {
            trigger: '.hero-section',
            start: 'top top',
            end: 'bottom top',
            scrub: true
        },
        y: 200,
        ease: 'none'
    });
}

// Counter animation for statistics
function animateCounter(element, target) {
    gsap.to(element, {
        innerHTML: target,
        duration: 2,
        snap: { innerHTML: 1 },
        ease: 'power1.inOut',
        scrollTrigger: {
            trigger: element,
            start: 'top 80%',
            once: true
        }
    });
}

// Initialize counters if they exist
document.querySelectorAll('[data-count]').forEach(counter => {
    const target = parseInt(counter.dataset.count);
    counter.innerHTML = '0';
    animateCounter(counter, target);
});

// Hover effect for cards
document.querySelectorAll('.card, .news-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        gsap.to(this, {
            duration: 0.3,
            scale: 1.02,
            ease: 'power2.out'
        });
    });
    
    card.addEventListener('mouseleave', function() {
        gsap.to(this, {
            duration: 0.3,
            scale: 1,
            ease: 'power2.out'
        });
    });
});

// Profile badge pulse animation
if (document.querySelector('.profile-badge')) {
    gsap.to('.profile-badge', {
        scale: 1.05,
        duration: 1.5,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut'
    });
}

console.log('Maithili Thakur Website - Scripts Loaded Successfully');

// Check if download widget should be hidden
const downloadWidget = document.getElementById('downloadAppWidget');
if (downloadWidget && localStorage.getItem('hideDownloadWidget') === 'true') {
    downloadWidget.classList.add('hidden');
}
