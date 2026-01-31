/* Jobee Theme - JavaScript */

(function() {
    'use strict';

    // Mobile Menu Toggle
    function setupMobileMenu() {
        const menuToggle = document.getElementById('menu-toggle');
        const siteNav = document.querySelector('.site-navigation');
        
        if (!menuToggle || !siteNav) return;
        
        menuToggle.addEventListener('click', function() {
            siteNav.classList.toggle('active');
        });
        
        // Close menu when clicking on a link
        const navLinks = siteNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                siteNav.classList.remove('active');
            });
        });
    }

    // Smooth Scroll
    function setupSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#' && document.querySelector(href)) {
                    e.preventDefault();
                    document.querySelector(href).scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    // Reveal Animation for Elements
    function setupRevealAnimation() {
        const revealElements = document.querySelectorAll('.reveal');
        if (!revealElements.length) return;
        
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        revealElements.forEach(el => observer.observe(el));
    }

    // Active Navigation Item
    function setupActiveNav() {
        const currentUrl = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-menu a');
        
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentUrl) {
                link.closest('li').classList.add('current-menu-item');
            }
        });
    }

    // Search Form Handler
    function setupSearch() {
        const searchBtn = document.querySelector('.jobee-search-btn');
        const searchInput = document.querySelector('.jobee-search-bar input[type="text"]');
        
        if (!searchBtn || !searchInput) return;
        
        searchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const query = searchInput.value.trim();
            if (query) {
                window.location.href = window.location.origin + '?s=' + encodeURIComponent(query);
            }
        });
        
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchBtn.click();
            }
        });
    }

    // Scroll to Top Button
    function setupScrollTop() {
        const scrollBtn = document.querySelector('.scroll-to-top');
        if (!scrollBtn) return;
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollBtn.classList.add('visible');
            } else {
                scrollBtn.classList.remove('visible');
            }
        });
        
        scrollBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Initialize on DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        setupMobileMenu();
        setupSmoothScroll();
        setupRevealAnimation();
        setupActiveNav();
        setupSearch();
        setupScrollTop();
    });

    // Lazy Load Images
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('img[data-src]');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
})();
