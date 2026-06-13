document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. PRELOADER & PAGE INITIAL FADE-IN ---
    const preloader = document.getElementById('preloader');
    const progressBar = document.getElementById('preloader-progress');
    const percentText = document.getElementById('preloader-percent');
    const pageContent = document.getElementById('page-content');
    
    let progress = 0;
    const isFirstLoad = !sessionStorage.getItem('portfolio_loaded');
    
    // Simulates preloader progression speeds
    const speed = isFirstLoad ? 20 : 6; 
    
    const loaderInterval = setInterval(() => {
        progress += Math.floor(Math.random() * 8) + 4;
        if (progress >= 100) {
            progress = 100;
            clearInterval(loaderInterval);
            
            // Fade out preloader
            if (preloader) {
                preloader.classList.add('opacity-0', 'pointer-events-none');
                sessionStorage.setItem('portfolio_loaded', 'true');
                
                // Show page content
                setTimeout(() => {
                    preloader.style.display = 'none';
                    if (pageContent) {
                        pageContent.classList.remove('opacity-0');
                    }
                    triggerLoginEntrance();
                }, 600);
            }
        }
        
        if (progressBar) progressBar.style.width = `${progress}%`;
        if (percentText) percentText.textContent = `${progress}%`;
    }, speed);

    function triggerLoginEntrance() {
        const loginCard = document.getElementById('login-card');
        if (loginCard) {
            loginCard.classList.remove('opacity-0', 'translate-y-6');
            loginCard.classList.add('opacity-100', 'translate-y-0');
        }
    }


    // --- 2. OPTIMIZED CANVAS PARTICLE SYSTEM ---
    const canvas = document.getElementById('bg-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let particles = [];
        let width = (canvas.width = window.innerWidth);
        let height = (canvas.height = window.innerHeight);
        
        // Mouse coordinate mapping for interactive offset
        let mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };
        
        // Throttle mousemove coordinate tracks with requestAnimationFrame
        let mouseMoveTimeout;
        window.addEventListener('mousemove', (e) => {
            if (mouseMoveTimeout) {
                window.cancelAnimationFrame(mouseMoveTimeout);
            }
            mouseMoveTimeout = window.requestAnimationFrame(() => {
                mouse.targetX = (e.clientX - width / 2) * 0.05;
                mouse.targetY = (e.clientY - height / 2) * 0.05;
            });
        });

        window.addEventListener('resize', () => {
            width = (canvas.width = window.innerWidth);
            height = (canvas.height = window.innerHeight);
        });

        class Particle {
            constructor() {
                this.reset();
            }

            reset() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 1.8 + 0.6;
                this.speedX = Math.random() * 0.2 - 0.1;
                this.speedY = Math.random() * 0.15 + 0.05;
                this.alpha = Math.random() * 0.2 + 0.05;
            }

            update() {
                mouse.x += (mouse.targetX - mouse.x) * 0.08;
                mouse.y += (mouse.targetY - mouse.y) * 0.08;
                
                this.x += this.speedX + (mouse.x * 0.1);
                this.y -= this.speedY + (mouse.y * 0.1);

                if (this.x < 0 || this.x > width || this.y < 0 || this.y > height) {
                    this.reset();
                    this.y = height + 5;
                }
            }

            draw() {
                ctx.fillStyle = `rgba(34, 197, 94, ${this.alpha})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        // Reduce count on mobile (max 25/30 particles)
        const isMobile = window.innerWidth < 768;
        const particleCount = isMobile ? 25 : Math.min(60, Math.floor(width / 25));
        
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, width, height);
            particles.forEach((p) => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animate);
        }
        animate();
    }


    // --- 3. FLOATING CAPSULE NAVBAR SCROLL ENGINE ---
    const navbar = document.getElementById('navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('section[id]');
    
    // Throttled scroll handler for navbar shrink
    let scrollTimeout;
    window.addEventListener('scroll', () => {
        if (scrollTimeout) {
            window.cancelAnimationFrame(scrollTimeout);
        }
        scrollTimeout = window.requestAnimationFrame(() => {
            if (navbar) {
                const offset = window.scrollY;
                if (offset > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            }
        });
    });


    // --- 4. INTERSECTION OBSERVER SCROLL SPY ---
    let observerActive = true;
    let currentActiveId = null;

    const observerOptions = {
        root: null,
        threshold: 0.3,
        rootMargin: '-80px 0px -20px 0px'
    };

    function setActiveLink(sectionId) {
        if (currentActiveId === sectionId) return;
        currentActiveId = sectionId;

        navLinks.forEach((link) => {
            const href = link.getAttribute('href');
            if (href === `#${sectionId}`) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    const scrollSpyObserver = new IntersectionObserver((entries) => {
        if (!observerActive) return;

        entries.forEach((entry) => {
            const sectionId = entry.target.getAttribute('id');

            if (entry.isIntersecting) {
                // Section has entered viewport — activate it
                setActiveLink(sectionId);
            } else {
                // Section has left the viewport — deactivate only if it was the active one
                if (currentActiveId === sectionId) {
                    currentActiveId = null;
                    navLinks.forEach((link) => link.classList.remove('active'));
                }
            }
        });
    }, observerOptions);

    sections.forEach((sec) => scrollSpyObserver.observe(sec));

    // Nav click smooth scrolling & immediate indicator moving
    navLinks.forEach((link) => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId.startsWith('#')) {
                e.preventDefault();
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    // Temporarily disable scroll spy observer to prevent fighting
                    observerActive = false;

                    // Immediately highlight clicked link (moves arrow indicator immediately)
                    const targetSectionId = targetId.replace('#', '');
                    setActiveLink(targetSectionId);

                    // Smooth scroll to target
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Update URL hash without jumping
                    history.pushState(null, null, targetId);

                    // Re-enable observer after smooth scroll completes
                    setTimeout(() => {
                        observerActive = true;
                    }, 800);
                }
            }
        });
    });

    // Set initial active state correctly on page load
    function setInitialActiveState() {
        const hash = window.location.hash;
        if (hash) {
            const initialLink = document.querySelector(`.nav-link[href="${hash}"]`);
            if (initialLink) {
                const sectionId = hash.replace('#', '');
                setActiveLink(sectionId);
                return;
            }
        }

        // Fallback: use IntersectionObserver's first intersecting section
        // or default to 'hero'
        const heroLink = document.querySelector('.nav-link[href="#hero"]');
        if (heroLink) {
            setActiveLink('hero');
        }
    }

    setInitialActiveState();


    // --- 5. MOBILE DRAWER ACTIONS ---
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const menuClose = document.getElementById('mobile-menu-close');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuContent = mobileMenu?.querySelector('div');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
            mobileMenu.classList.add('opacity-100');
            if (mobileMenuContent) {
                mobileMenuContent.classList.remove('translate-x-full');
                mobileMenuContent.classList.add('translate-x-0');
            }
        });
    }

    function closeMobileMenu() {
        if (mobileMenu) {
            mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            mobileMenu.classList.remove('opacity-100');
            if (mobileMenuContent) {
                mobileMenuContent.classList.add('translate-x-full');
                mobileMenuContent.classList.remove('translate-x-0');
            }
        }
    }

    if (menuClose) {
        menuClose.addEventListener('click', closeMobileMenu);
    }
    
    if (mobileMenu) {
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu) closeMobileMenu();
        });
    }
    
    mobileNavLinks.forEach((link) => {
        link.addEventListener('click', () => {
            mobileNavLinks.forEach(l => l.querySelector('span:last-child').classList.add('opacity-0'));
            link.querySelector('span:last-child').classList.remove('opacity-0');
            closeMobileMenu();
        });
    });


    // --- 6. INTERSECTION REVEALS & TIMELINES ---
    const skillCards = document.querySelectorAll('.skill-card');
    const projectCards = document.querySelectorAll('.project-card');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.remove('opacity-0', 'translate-y-6', 'translate-y-8', 'translate-y-20', 'translate-y-30');
                entry.target.classList.add('opacity-100', 'translate-y-0');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.05, rootMargin: '0px 0px -30px 0px' });

    // Skill cards stagger: index 0=0ms, 1=80ms, 2=160ms, etc.
    skillCards.forEach((card, index) => {
        card.style.transitionDelay = `${index * 80}ms`;
        revealObserver.observe(card);
    });

    // Project cards stagger: index 0=0ms, 1=120ms, 2=240ms.
    projectCards.forEach((card, index) => {
        card.style.transitionDelay = `${index * 120}ms`;
        revealObserver.observe(card);
    });

    // Timelines progress fills height 0% to 100% when scrolled into view (0.8s)
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const container = entry.target;
                const progressFill = container.querySelector('.timeline-progress-fill');
                const nodes = container.querySelectorAll('.timeline-node');
                
                if (progressFill) progressFill.style.height = '100%';

                nodes.forEach((node, idx) => {
                    setTimeout(() => {
                        node.classList.remove('opacity-0', 'translate-x-2');
                        node.classList.add('opacity-100', 'translate-x-0');
                        node.querySelector('.timeline-dot-active')?.classList.remove('opacity-0');
                        node.querySelector('.timeline-dot-active')?.classList.add('opacity-100');
                    }, idx * 250);
                });
                timelineObserver.unobserve(container);
            }
        });
    }, { threshold: 0.15 });

    const educationTimelineNode = document.querySelector('.education-timeline');
    if (educationTimelineNode) {
        timelineObserver.observe(educationTimelineNode);
    }

    const educationProgressObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const container = entry.target;
                const mainFill = container.querySelector('.timeline-main-fill');
                const items = container.querySelectorAll('.timeline-item');

                if (mainFill) mainFill.style.height = '100%';

                items.forEach((item, idx) => {
                    setTimeout(() => {
                        item.classList.remove('opacity-0', 'translate-y-6');
                        item.classList.add('opacity-100', 'translate-y-0');
                        item.querySelector('.bullet-dot')?.classList.remove('opacity-0');
                        item.querySelector('.bullet-dot')?.classList.add('opacity-100');
                    }, idx * 300);
                });
                educationProgressObserver.unobserve(container);
            }
        });
    }, { threshold: 0.15 });

    const mainTimelineTrack = document.querySelector('.education-section-timeline');
    if (mainTimelineTrack) {
        educationProgressObserver.observe(mainTimelineTrack);
    }


    // --- 7. BUTTON CLICK RIPPLES ---
    const rippleButtons = document.querySelectorAll('button, a.bg-gradient-to-r, a.border');
    rippleButtons.forEach((btn) => {
        btn.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const rippleSpan = document.createElement('span');
            rippleSpan.classList.add('ripple');
            rippleSpan.style.left = `${x}px`;
            rippleSpan.style.top = `${y}px`;
            
            this.appendChild(rippleSpan);
            
            setTimeout(() => {
                rippleSpan.remove();
            }, 600);
        });
    });


    // --- 8. REAL-TIME VALIDATION & CONTACT SUBMIT ---
    const contactForm = document.getElementById('contact-form');
    const submitBtn = document.getElementById('contact-submit-btn');
    const successOverlay = document.getElementById('contact-success-overlay');
    const successMsg = document.getElementById('contact-success-msg');
    const resetBtn = document.getElementById('contact-reset-btn');
    
    // Form Inputs
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('contact-email');
    const messageInput = document.getElementById('message');
    
    // Error spans
    const errorName = document.getElementById('error-name');
    const errorEmail = document.getElementById('error-email');
    const errorMessage = document.getElementById('error-message');

    // Validation Functions
    function validateName() {
        if (!nameInput) return true;
        if (!nameInput.value.trim()) {
            showError(nameInput, errorName, 'Full name is required.');
            return false;
        } else {
            hideError(nameInput, errorName);
            return true;
        }
    }

    function validateEmail() {
        if (!emailInput) return true;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailInput.value.trim()) {
            showError(emailInput, errorEmail, 'Email address is required.');
            return false;
        } else if (!emailRegex.test(emailInput.value.trim())) {
            showError(emailInput, errorEmail, 'Please enter a valid email address.');
            return false;
        } else {
            hideError(emailInput, errorEmail);
            return true;
        }
    }

    function validateMessage() {
        if (!messageInput) return true;
        if (!messageInput.value.trim()) {
            showError(messageInput, errorMessage, 'Message content is required.');
            return false;
        } else if (messageInput.value.trim().length < 5) {
            showError(messageInput, errorMessage, 'Message must be at least 5 characters long.');
            return false;
        } else {
            hideError(messageInput, errorMessage);
            return true;
        }
    }

    function showError(input, errorElement, message) {
        input.classList.add('border-rose-500', 'focus:ring-rose-500/10');
        input.classList.remove('border-[#E2E8F0]', 'focus:border-[#22C55E]', 'focus:ring-[#22C55E]/10');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }
    }

    function hideError(input, errorElement) {
        input.classList.remove('border-rose-500', 'focus:ring-rose-500/10');
        input.classList.add('border-[#E2E8F0]', 'focus:border-[#22C55E]', 'focus:ring-[#22C55E]/10');
        if (errorElement) {
            errorElement.textContent = '';
            errorElement.classList.add('hidden');
        }
    }

    // Attach real-time validation triggers
    if (nameInput) {
        nameInput.addEventListener('input', validateName);
        nameInput.addEventListener('blur', validateName);
    }
    if (emailInput) {
        emailInput.addEventListener('input', validateEmail);
        emailInput.addEventListener('blur', validateEmail);
    }
    if (messageInput) {
        messageInput.addEventListener('input', validateMessage);
        messageInput.addEventListener('blur', validateMessage);
    }

    // Intercept form submissions
    if (contactForm && submitBtn) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Run full validations
            const isNameValid = validateName();
            const isEmailValid = validateEmail();
            const isMessageValid = validateMessage();
            
            if (!isNameValid || !isEmailValid || !isMessageValid) {
                // Focus first invalid element
                if (!isNameValid) nameInput.focus();
                else if (!isEmailValid) emailInput.focus();
                else if (!isMessageValid) messageInput.focus();
                return;
            }

            // Enter submit loading state
            const spinner = document.getElementById('contact-spinner');
            const sendIcon = document.getElementById('contact-send-icon');
            const btnText = document.getElementById('contact-btn-text');

            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.85';
            if (spinner) spinner.classList.remove('hidden');
            if (sendIcon) sendIcon.classList.add('hidden');
            if (btnText) btnText.textContent = 'Sending...';
            
            const formData = new FormData(contactForm);
            
            try {
                const response = await fetch(contactForm.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (response.ok && result.status === 'success') {
                    // Show success overlay (z-index 30 overlay)
                    if (successOverlay && successMsg) {
                        successMsg.textContent = result.message;
                        successOverlay.classList.remove('opacity-0', 'pointer-events-none');
                        successOverlay.classList.add('opacity-100', 'pointer-events-auto');
                    }
                    contactForm.reset();
                } else {
                    alert('Submission failed. Please confirm fields.');
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred during submission. Please try again.');
            } finally {
                // Reset Button loading state
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                if (spinner) spinner.classList.add('hidden');
                if (sendIcon) sendIcon.classList.remove('hidden');
                if (btnText) btnText.textContent = 'Send Message';
            }
        });
    }

    if (resetBtn && successOverlay) {
        resetBtn.addEventListener('click', () => {
            successOverlay.classList.remove('opacity-100', 'pointer-events-auto');
            successOverlay.classList.add('opacity-0', 'pointer-events-none');
        });
    }

});
