@include('partials.consent-banner')
@include('partials.page-transition')
@include('partials.whatsapp-cta')

<script>
    const navbar = document.getElementById('navbar');
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    const navItems = Array.from(document.querySelectorAll('.nav-item'));

    const moveNavIndicator = target => {
        const navRect = navbar.getBoundingClientRect();
        const targetRect = target.getBoundingClientRect();
        navLinks.style.setProperty('--nav-indicator-left', `${targetRect.left - navRect.left}px`);
        navLinks.style.setProperty('--nav-indicator-width', `${targetRect.width}px`);
        navLinks.style.setProperty('--nav-indicator-opacity', '1');
    };
    const hideNavIndicator = () => navLinks.style.setProperty('--nav-indicator-opacity', '0');
    navLinks.querySelectorAll(':scope > a, .nav-trigger').forEach(item => {
        item.addEventListener('mouseenter', () => moveNavIndicator(item));
        item.addEventListener('focus', () => moveNavIndicator(item));
    });
    navLinks.addEventListener('mouseleave', hideNavIndicator);
    navLinks.addEventListener('focusout', event => {
        if (!navLinks.contains(event.relatedTarget)) hideNavIndicator();
    });

    const updateNavbar = () => {
        if (navbar.classList.contains('home-navbar')) {
            navbar.classList.toggle('scrolled', window.scrollY > 48);
        } else if (!navbar.classList.contains('always-visible')) {
            navbar.classList.toggle('visible', window.scrollY > 48);
        }
    };
    window.addEventListener('scroll', updateNavbar, { passive: true });
    updateNavbar();


    const closeNavItem = item => {
        item.classList.remove('open');
        item.querySelector('.nav-trigger').setAttribute('aria-expanded', 'false');
    };

    menuToggle.addEventListener('click', () => {
        const open = navLinks.classList.toggle('open');
        navItems.forEach(closeNavItem);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
    });

    navItems.forEach(item => {
        const trigger = item.querySelector('.nav-trigger');
        trigger.addEventListener('click', event => {
            if (window.matchMedia('(max-width: 798px)').matches && trigger.tagName === 'A') {
                event.preventDefault();
            }
            const shouldOpen = !item.classList.contains('open');
            navItems.forEach(closeNavItem);
            if (shouldOpen) {
                item.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
        item.addEventListener('mouseenter', () => {
            if (window.matchMedia('(hover: hover) and (min-width: 799px)').matches) {
                navItems.forEach(closeNavItem);
                item.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
        item.addEventListener('mouseleave', () => {
            if (window.matchMedia('(hover: hover) and (min-width: 799px)').matches && !item.contains(document.activeElement)) {
                closeNavItem(item);
            }
        });
    });

    navLinks.addEventListener('click', event => {
        if (event.target.closest('a') && !event.target.closest('.nav-trigger')) {
            navItems.forEach(closeNavItem);
            navLinks.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open navigation menu');
        }
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('.nav-inner')) navItems.forEach(closeNavItem);
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            navItems.forEach(item => {
                const wasOpen = item.classList.contains('open');
                closeNavItem(item);
                if (wasOpen) item.querySelector('.nav-trigger').focus();
            });
            navLinks.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Open navigation menu');
        }
    });

    const appTrack = document.getElementById('appTrack');
    const prevBtn = document.querySelector('.slider-btn.prev');
    const nextBtn = document.querySelector('.slider-btn.next');
    const moveApplications = direction => {
        if (!appTrack) return;
        const firstSlide = appTrack.querySelector('.app-slide');
        if (!firstSlide) return;
        const gap = parseFloat(getComputedStyle(appTrack).gap) || 0;
        const step = firstSlide.getBoundingClientRect().width + gap;
        const maxScroll = appTrack.scrollWidth - appTrack.clientWidth;
        if (direction > 0 && appTrack.scrollLeft >= maxScroll - 4) {
            appTrack.scrollTo({ left: 0, behavior: 'smooth' });
        } else if (direction < 0 && appTrack.scrollLeft <= 4) {
            appTrack.scrollTo({ left: maxScroll, behavior: 'smooth' });
        } else {
            appTrack.scrollBy({ left: direction * step, behavior: 'smooth' });
        }
    };
    if (prevBtn) prevBtn.addEventListener('click', () => moveApplications(-1));
    if (nextBtn) nextBtn.addEventListener('click', () => moveApplications(1));

    const inquiryForm = document.getElementById('inquiryForm');
    if (inquiryForm) {
        const nameInput = document.getElementById('inquiry-name');
        const emailInput = document.getElementById('inquiry-email');
        const phoneInput = document.getElementById('inquiry-phone');
        const messageInput = document.getElementById('inquiry-message');
        const formStatus = document.getElementById('inquiryFormStatus');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        const setFieldError = (input, message) => {
            const field = input.closest('.form-field');
            const errorEl = document.getElementById(`${input.id}-error`);
            if (!field || !errorEl) return;

            if (message) {
                field.classList.add('has-error');
                input.setAttribute('aria-invalid', 'true');
                errorEl.textContent = message;
                errorEl.hidden = false;
            } else {
                field.classList.remove('has-error');
                input.removeAttribute('aria-invalid');
                errorEl.textContent = '';
                errorEl.hidden = true;
            }
        };

        const validateName = () => {
            const value = nameInput.value.trim();
            if (!value) {
                setFieldError(nameInput, 'Please enter your name.');
                return false;
            }
            setFieldError(nameInput, '');
            return true;
        };

        const validateEmail = () => {
            const value = emailInput.value.trim();
            if (!value) {
                setFieldError(emailInput, 'Please enter your email address.');
                return false;
            }
            if (!emailPattern.test(value)) {
                setFieldError(emailInput, 'Please enter a valid email address (e.g. name@company.com).');
                return false;
            }
            setFieldError(emailInput, '');
            return true;
        };

        const validatePhone = () => {
            const value = phoneInput.value.trim();
            if (!value) {
                setFieldError(phoneInput, 'Please enter your phone number.');
                return false;
            }
            if (!/^\d+$/.test(value)) {
                setFieldError(phoneInput, 'Phone number must contain numbers only (0-9).');
                return false;
            }
            if (value.length < 7 || value.length > 15) {
                setFieldError(phoneInput, 'Phone number must be between 7 and 15 digits.');
                return false;
            }
            setFieldError(phoneInput, '');
            return true;
        };

        const validateMessage = () => {
            const value = messageInput.value.trim();
            if (!value) {
                setFieldError(messageInput, 'Please enter your message.');
                return false;
            }
            setFieldError(messageInput, '');
            return true;
        };

        const hideStatus = () => {
            if (!formStatus.hidden) {
                formStatus.textContent = '';
                formStatus.classList.remove('is-success', 'is-error');
                formStatus.hidden = true;
            }
        };

        const showStatus = (message, type = 'success') => {
            formStatus.textContent = message;
            formStatus.classList.remove('is-success', 'is-error');
            formStatus.classList.add(type === 'error' ? 'is-error' : 'is-success');
            formStatus.hidden = false;
        };

        phoneInput.addEventListener('input', () => {
            hideStatus();
            const raw = phoneInput.value;
            const digitsOnly = raw.replace(/\D/g, '');
            if (raw !== digitsOnly) {
                phoneInput.value = digitsOnly;
                setFieldError(phoneInput, 'Phone number must contain numbers only (0-9).');
                return;
            }
            if (phoneInput.closest('.form-field')?.classList.contains('has-error')) {
                validatePhone();
            }
        });

        [
            [nameInput, validateName],
            [emailInput, validateEmail],
            [phoneInput, validatePhone],
            [messageInput, validateMessage],
        ].forEach(([input, validator]) => {
            input.addEventListener('blur', validator);
            if (input !== phoneInput) {
                input.addEventListener('input', () => {
                    hideStatus();
                    if (input.closest('.form-field')?.classList.contains('has-error')) {
                        validator();
                    }
                });
            }
        });

        inquiryForm.addEventListener('submit', async event => {
            event.preventDefault();
            hideStatus();

            const checks = [
                [nameInput, validateName()],
                [emailInput, validateEmail()],
                [phoneInput, validatePhone()],
                [messageInput, validateMessage()],
            ];

            const firstInvalid = checks.find(([, valid]) => !valid);
            if (firstInvalid) {
                firstInvalid[0].focus();
                return;
            }

            const submitBtn = inquiryForm.querySelector('.form-submit');
            const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sending inquiry...';
            }

            try {
                const response = await fetch(inquiryForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(inquiryForm),
                });

                const payload = await response.json().catch(() => ({}));

                if (response.ok) {
                    inquiryForm.reset();
                    [nameInput, emailInput, phoneInput, messageInput].forEach(input => setFieldError(input, ''));
                    showStatus(payload.message || 'Thank you! Your inquiry has been received. Our team replies within 2 business days.', 'success');
                    return;
                }

                if (response.status === 422 && payload.errors) {
                    const fieldMap = {
                        name: nameInput,
                        email: emailInput,
                        phone: phoneInput,
                        message: messageInput,
                    };
                    let firstServerInvalid = null;
                    Object.entries(payload.errors).forEach(([key, messages]) => {
                        const input = fieldMap[key];
                        if (input && Array.isArray(messages) && messages[0]) {
                            setFieldError(input, messages[0]);
                            if (!firstServerInvalid) firstServerInvalid = input;
                        }
                    });
                    if (firstServerInvalid) firstServerInvalid.focus();
                    return;
                }

                showStatus(payload.message || 'Sorry, your inquiry could not be sent right now. Please try again.', 'error');
            } catch (_) {
                showStatus('Network error. Please check your connection and try again.', 'error');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            }
        });
    }
</script>
