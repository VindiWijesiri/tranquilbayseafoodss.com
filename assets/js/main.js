/**
 * Tranquil Bay Seafoods — UI Interactions, Animations & Form Validation
 */

// Home page brand intro — short intro, do NOT wait for all page images
(() => {
    const loader = document.getElementById('pageLoader');
    if (!loader) return;

    document.body.classList.add('is-loading');
    let done = false;

    const hideLoader = () => {
        if (done) return;
        done = true;
        loader.classList.add('is-done');
        loader.setAttribute('aria-busy', 'false');
        document.body.classList.remove('is-loading');
        window.setTimeout(() => loader.remove(), 1000);
    };

    const minMs = 900;
    const started = Date.now();

    const finish = () => {
        const wait = Math.max(0, minMs - (Date.now() - started));
        window.setTimeout(hideLoader, wait);
    };

    // Prefer first hero image decode; fall back quickly
    const firstHero = document.querySelector('.hero__slide.is-active');
    const bg = firstHero ? getComputedStyle(firstHero).backgroundImage : '';
    const match = bg && bg !== 'none' ? bg.match(/url\(["']?(.*?)["']?\)/) : null;

    if (match && match[1]) {
        const img = new Image();
        img.onload = finish;
        img.onerror = finish;
        img.src = match[1];
    } else if (document.readyState === 'interactive' || document.readyState === 'complete') {
        finish();
    } else {
        document.addEventListener('DOMContentLoaded', finish, { once: true });
    }

    window.setTimeout(hideLoader, 2200);
})();

document.addEventListener('DOMContentLoaded', () => {
    // Lazy-load CSS background images (exclude hero slides — those load on demand)
    const applyBg = (el) => {
        const src = el.getAttribute('data-bg');
        if (!src) return;
        el.style.backgroundImage = `url('${src}')`;
        el.removeAttribute('data-bg');
    };

    const lazyBgs = document.querySelectorAll('[data-bg]:not(.hero__slide)');
    if ('IntersectionObserver' in window && lazyBgs.length) {
        const bgObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        applyBg(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '200px 0px' }
        );
        lazyBgs.forEach((el) => bgObserver.observe(el));
    } else {
        lazyBgs.forEach(applyBg);
    }

    // 0. Home Hero Banner Image Swapper
    const heroBanner = document.getElementById('heroBanner');
    if (heroBanner) {
        const slides = heroBanner.querySelectorAll('.hero__slide');
        const dots = heroBanner.querySelectorAll('.hero__dot');
        if (slides.length > 1) {
            let current = 0;
            let timerId = null;

            const ensureSlideBg = (slide) => {
                if (slide && slide.hasAttribute('data-bg')) {
                    applyBg(slide);
                }
            };

            // Prefetch only the upcoming slide, not the whole gallery
            ensureSlideBg(slides[1]);

            const goToSlide = (idx) => {
                slides[current].classList.remove('is-active');
                if (dots[current]) dots[current].classList.remove('is-active');
                current = (idx + slides.length) % slides.length;
                ensureSlideBg(slides[current]);
                const next = slides[(current + 1) % slides.length];
                ensureSlideBg(next);
                slides[current].classList.add('is-active');
                if (dots[current]) dots[current].classList.add('is-active');
            };

            const startAuto = () => {
                stopAuto();
                timerId = window.setInterval(() => goToSlide(current + 1), 5000);
            };

            const stopAuto = () => {
                if (timerId !== null) {
                    window.clearInterval(timerId);
                    timerId = null;
                }
            };

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const target = Number(dot.dataset.slide ?? 0);
                    goToSlide(target);
                    startAuto();
                });
            });

            heroBanner.addEventListener('mouseenter', stopAuto);
            heroBanner.addEventListener('mouseleave', startAuto);
            startAuto();
        }
    }

    // 1. Sticky Header Scroll State
    const siteHeader = document.getElementById('siteHeader');
    if (siteHeader) {
        const updateHeader = () => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 18);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    // 2. Mobile Navigation Drawer
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const mobileDrawer = document.getElementById('mobileDrawer');
    if (mobileToggle && mobileDrawer) {
        const setDrawerState = (open) => {
            mobileToggle.classList.toggle('is-open', open);
            mobileDrawer.classList.toggle('is-open', open);
            mobileToggle.setAttribute('aria-expanded', String(open));
            mobileDrawer.setAttribute('aria-hidden', String(!open));
        };

        mobileToggle.addEventListener('click', () => {
            const isOpen = mobileDrawer.classList.contains('is-open');
            setDrawerState(!isOpen);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
                setDrawerState(false);
            }
        });
    }

    // 3. Scroll Reveal Animations (IntersectionObserver)
    const revealElements = document.querySelectorAll('.reveal-up');
    if ('IntersectionObserver' in window && revealElements.length > 0) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
        );
        revealElements.forEach((el) => observer.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    }

    // 4. Client-side Validation for Contact / Export Inquiry Form
    const inquiryForm = document.getElementById('inquiryForm');
    if (inquiryForm) {
        const validators = {
            full_name: (val) => {
                const v = val.trim();
                if (v.length < 2 || v.length > 120) return 'Please enter your full name (2–120 characters).';
                return '';
            },
            email: (val) => {
                const v = val.trim();
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!re.test(v)) return 'Please enter a valid email address.';
                return '';
            },
            phone: (val) => {
                const v = val.trim();
                const digits = v.replace(/\D/g, '');
                if (digits.length < 7 || digits.length > 15 || !/^[+\d\s()-]{7,25}$/.test(v)) {
                    return 'Please enter a valid phone / WhatsApp number (7–15 digits).';
                }
                return '';
            },
            country: (val) => {
                const v = val.trim();
                if (v.length < 2) return 'Please enter your destination country or city.';
                return '';
            },
            product_interest: (val) => {
                if (!val.trim()) return 'Please select a product or inquiry type.';
                return '';
            },
            message: (val) => {
                const v = val.trim();
                if (v.length < 10) return 'Please enter at least 10 characters describing your inquiry.';
                return '';
            },
        };

        const validateField = (field) => {
            const fn = validators[field.name];
            if (!fn) return true;
            const errorMsg = fn(field.value);
            const group = field.closest('.form-group');
            const errorEl = group ? group.querySelector('.field-error') : null;
            if (group && errorEl) {
                group.classList.toggle('has-error', errorMsg !== '');
                errorEl.textContent = errorMsg;
            }
            return errorMsg === '';
        };

        Object.keys(validators).forEach((name) => {
            const field = inquiryForm.elements[name];
            if (field) {
                field.addEventListener('blur', () => validateField(field));
                field.addEventListener('input', () => {
                    if (field.closest('.form-group')?.classList.contains('has-error')) {
                        validateField(field);
                    }
                });
            }
        });

        inquiryForm.addEventListener('submit', (e) => {
            let allValid = true;
            Object.keys(validators).forEach((name) => {
                const field = inquiryForm.elements[name];
                if (field && !validateField(field)) {
                    allValid = false;
                }
            });
            if (!allValid) {
                e.preventDefault();
                const firstInvalid = inquiryForm.querySelector('.has-error input, .has-error select, .has-error textarea');
                if (firstInvalid) firstInvalid.focus();
            }
        });
    }

    // 5. One-by-One Testimonial Carousel & Feedback Modal Overlay
    const testimonialCarousel = document.getElementById('testimonialCarousel');
    if (testimonialCarousel) {
        const tSlides = testimonialCarousel.querySelectorAll('.testimonial-slide');
        const tDots = testimonialCarousel.querySelectorAll('.testimonial-dot');
        const prevBtn = document.getElementById('testimonialPrev');
        const nextBtn = document.getElementById('testimonialNext');

        if (tSlides.length > 1) {
            let tIndex = 0;
            let tTimer = null;

            const showTestimonial = (idx) => {
                tSlides[tIndex].classList.remove('is-active');
                if (tDots[tIndex]) tDots[tIndex].classList.remove('is-active');
                tIndex = (idx + tSlides.length) % tSlides.length;
                tSlides[tIndex].classList.add('is-active');
                if (tDots[tIndex]) tDots[tIndex].classList.add('is-active');
            };

            const startTAuto = () => {
                stopTAuto();
                tTimer = window.setInterval(() => showTestimonial(tIndex + 1), 6000);
            };
            const stopTAuto = () => {
                if (tTimer !== null) {
                    window.clearInterval(tTimer);
                    tTimer = null;
                }
            };

            if (prevBtn) prevBtn.addEventListener('click', () => { showTestimonial(tIndex - 1); startTAuto(); });
            if (nextBtn) nextBtn.addEventListener('click', () => { showTestimonial(tIndex + 1); startTAuto(); });
            tDots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    showTestimonial(Number(dot.dataset.tDot ?? 0));
                    startTAuto();
                });
            });

            testimonialCarousel.addEventListener('mouseenter', stopTAuto);
            testimonialCarousel.addEventListener('mouseleave', startTAuto);
            startTAuto();
        }
    }

    const feedbackModal = document.getElementById('feedbackModal');
    const openFeedbackBtn = document.getElementById('openFeedbackModal');
    const closeFeedbackBtn = document.getElementById('closeFeedbackModal');
    if (feedbackModal && openFeedbackBtn && closeFeedbackBtn) {
        const setModalOpen = (open) => {
            feedbackModal.classList.toggle('is-open', open);
            feedbackModal.setAttribute('aria-hidden', String(!open));
            document.body.style.overflow = open ? 'hidden' : '';
        };

        openFeedbackBtn.addEventListener('click', () => setModalOpen(true));
        closeFeedbackBtn.addEventListener('click', () => setModalOpen(false));
        feedbackModal.addEventListener('click', (e) => {
            if (e.target === feedbackModal) setModalOpen(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && feedbackModal.classList.contains('is-open')) {
                setModalOpen(false);
            }
        });
    }

    // 6. Client-side Validation for Home Page Customer Feedback Form
    const testimonialForm = document.getElementById('testimonialForm');
    if (testimonialForm) {
        const fbValidators = {
            customer_name: (val) => {
                const v = val.trim();
                if (v.length < 2 || v.length > 120) return 'Please enter your name (2–120 characters).';
                return '';
            },
            rating: (val) => {
                const n = Number(val);
                if (!Number.isInteger(n) || n < 1 || n > 5) return 'Please select a rating between 1 and 5.';
                return '';
            },
            feedback: (val) => {
                const v = val.trim();
                if (v.length < 10 || v.length > 1000) return 'Please share your feedback (10–1000 characters).';
                return '';
            },
        };

        const validateFbField = (field) => {
            const fn = fbValidators[field.name];
            if (!fn) return true;
            const errorMsg = fn(field.value);
            const group = field.closest('.form-group');
            const errorEl = group ? group.querySelector('.field-error') : null;
            if (group && errorEl) {
                group.classList.toggle('has-error', errorMsg !== '');
                errorEl.textContent = errorMsg;
            }
            return errorMsg === '';
        };

        Object.keys(fbValidators).forEach((name) => {
            const field = testimonialForm.elements[name];
            if (field) {
                field.addEventListener('blur', () => validateFbField(field));
                field.addEventListener('input', () => {
                    if (field.closest('.form-group')?.classList.contains('has-error')) {
                        validateFbField(field);
                    }
                });
            }
        });

        testimonialForm.addEventListener('submit', (e) => {
            let ok = true;
            Object.keys(fbValidators).forEach((name) => {
                const field = testimonialForm.elements[name];
                if (field && !validateFbField(field)) ok = false;
            });
            if (!ok) {
                e.preventDefault();
                const firstInvalid = testimonialForm.querySelector('.has-error input, .has-error select, .has-error textarea');
                if (firstInvalid) firstInvalid.focus();
            }
        });
    }

    // 6. Client-side Validation for Footer Newsletter Form
    const newsletterForm = document.getElementById('footer-subscribe');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            const emailInput = newsletterForm.querySelector('input[type="email"]');
            if (emailInput && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
                e.preventDefault();
                emailInput.focus();
                emailInput.style.borderColor = '#FCA5A5';
            }
        });
    }

    // 7. Success Submission Overlay (inquiry / feedback / newsletter)
    const successOverlay = document.getElementById('successOverlay');
    if (successOverlay) {
        const closeSuccess = () => {
            successOverlay.classList.remove('is-open');
            successOverlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        };

        document.body.style.overflow = 'hidden';

        const closeBtn = document.getElementById('closeSuccessOverlay');
        const okBtn = document.getElementById('successOverlayOk');
        if (closeBtn) closeBtn.addEventListener('click', closeSuccess);
        if (okBtn) okBtn.addEventListener('click', closeSuccess);

        successOverlay.addEventListener('click', (e) => {
            if (e.target === successOverlay) closeSuccess();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && successOverlay.classList.contains('is-open')) {
                closeSuccess();
            }
        });

        // Auto-dismiss after loader finishes (home) or immediately elsewhere
        const startAutoClose = () => window.setTimeout(closeSuccess, 6000);
        const pageLoader = document.getElementById('pageLoader');
        if (pageLoader && !pageLoader.classList.contains('is-done')) {
            const watch = new MutationObserver(() => {
                if (pageLoader.classList.contains('is-done') || !document.contains(pageLoader)) {
                    watch.disconnect();
                    startAutoClose();
                }
            });
            watch.observe(pageLoader, { attributes: true, attributeFilter: ['class'] });
            window.setTimeout(() => {
                watch.disconnect();
                startAutoClose();
            }, 5500);
        } else {
            startAutoClose();
        }
    }
});
