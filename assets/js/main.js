/**
 * MrPhone — front-end interactions.
 * Vanilla JS, no dependencies. Everything is progressive: the page and the
 * forms still work if a feature is unsupported.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------------------------------------------
       Header: solid background once scrolled
       ------------------------------------------------------------------ */
    var header = document.getElementById('site-header');
    var lastScrolled = false;

    function onScroll() {
        if (!header) return;
        var scrolled = window.scrollY > 24;
        if (scrolled !== lastScrolled) {
            header.classList.toggle('is-scrolled', scrolled);
            lastScrolled = scrolled;
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ------------------------------------------------------------------
       Desktop store dropdown
       ------------------------------------------------------------------ */
    var dropdowns = Array.prototype.slice.call(document.querySelectorAll('[data-dropdown]'));

    function closeDropdown(dropdown) {
        var toggle = dropdown.querySelector('[data-dropdown-toggle]');
        var panel = dropdown.querySelector('[data-dropdown-panel]');
        if (!toggle || !panel) return;
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        var chevron = toggle.querySelector('[data-dropdown-chevron]');
        if (chevron) chevron.classList.remove('is-open');
    }

    function openDropdown(dropdown) {
        dropdowns.forEach(function (other) {
            if (other !== dropdown) closeDropdown(other);
        });
        var toggle = dropdown.querySelector('[data-dropdown-toggle]');
        var panel = dropdown.querySelector('[data-dropdown-panel]');
        if (!toggle || !panel) return;
        panel.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        var chevron = toggle.querySelector('[data-dropdown-chevron]');
        if (chevron) chevron.classList.add('is-open');
    }

    dropdowns.forEach(function (dropdown) {
        var toggle = dropdown.querySelector('[data-dropdown-toggle]');
        if (!toggle) return;

        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            var panel = dropdown.querySelector('[data-dropdown-panel]');
            if (panel && panel.hidden) {
                openDropdown(dropdown);
            } else {
                closeDropdown(dropdown);
            }
        });

        dropdown.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdown(dropdown);
                toggle.focus();
            }
        });

        dropdown.addEventListener('focusout', function (event) {
            if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) {
                closeDropdown(dropdown);
            }
        });

        if (window.matchMedia('(hover: hover) and (min-width: 1024px)').matches) {
            var closeTimer = null;

            dropdown.addEventListener('mouseenter', function () {
                if (closeTimer) window.clearTimeout(closeTimer);
                openDropdown(dropdown);
            });

            dropdown.addEventListener('mouseleave', function () {
                closeTimer = window.setTimeout(function () {
                    closeDropdown(dropdown);
                }, 180);
            });

            dropdown.addEventListener('focusin', function () {
                if (closeTimer) window.clearTimeout(closeTimer);
            });
        }
    });

    document.addEventListener('click', function (event) {
        dropdowns.forEach(function (dropdown) {
            if (!dropdown.contains(event.target)) closeDropdown(dropdown);
        });
    });

    /* ------------------------------------------------------------------
       Mobile menu
       ------------------------------------------------------------------ */
    var toggle = document.getElementById('menu-toggle');
    var menu = document.getElementById('mobile-menu');
    var icons = toggle ? toggle.querySelectorAll('.menu-icon') : [];

    function setMenu(open) {
        if (!toggle || !menu) return;
        menu.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        document.body.classList.toggle('menu-open', open);
        if (icons.length === 2) {
            icons[0].classList.toggle('hidden', open);
            icons[1].classList.toggle('hidden', !open);
        }
    }

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            setMenu(menu.hidden);
        });

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenu(false);
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024 && !menu.hidden) setMenu(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !menu.hidden) {
                setMenu(false);
                toggle.focus();
            }
        });
    }

    /* ------------------------------------------------------------------
       Reveal on scroll
       ------------------------------------------------------------------ */
    var revealItems = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window && !reduceMotion) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

        revealItems.forEach(function (item) {
            revealObserver.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }

    /* ------------------------------------------------------------------
       Animated statistics
       ------------------------------------------------------------------ */
    var counters = document.querySelectorAll('[data-counter]');

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
        if (reduceMotion) {
            el.textContent = String(target);
            return;
        }
        var duration = 1500;
        var start = null;

        function frame(timestamp) {
            if (start === null) start = timestamp;
            var progress = Math.min((timestamp - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = String(Math.round(target * eased));
            if (progress < 1) window.requestAnimationFrame(frame);
        }

        window.requestAnimationFrame(frame);
    }

    if (counters.length) {
        if ('IntersectionObserver' in window) {
            var counterObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.6 });
            counters.forEach(function (el) {
                counterObserver.observe(el);
            });
        } else {
            counters.forEach(function (el) {
                el.textContent = el.getAttribute('data-counter');
            });
        }
    }

    /* ------------------------------------------------------------------
       Service cards (What we repair)
       ------------------------------------------------------------------ */
    var serviceCards = Array.prototype.slice.call(document.querySelectorAll('[data-service-card]'));
    var serviceAction = document.querySelector('[data-service-action]');
    var serviceLabel = serviceAction ? serviceAction.querySelector('[data-service-action-label]') : null;
    var serviceLink = serviceAction ? serviceAction.querySelector('[data-service-action-link]') : null;

    function selectServiceCard(card) {
        serviceCards.forEach(function (other) {
            var active = other === card;
            other.classList.toggle('is-active', active);
            other.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        var title = card.getAttribute('data-service-title') || '';
        if (serviceLabel) serviceLabel.textContent = title;
        if (serviceLink && title) serviceLink.href = 'contact.php?service=' + encodeURIComponent(title);
    }

    serviceCards.forEach(function (card) {
        card.addEventListener('click', function () {
            selectServiceCard(card);
        });

        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectServiceCard(card);
            }
        });
    });

    /* ------------------------------------------------------------------
       Review slider
       ------------------------------------------------------------------ */
    var slider = document.querySelector('[data-slider]');

    if (slider) {
        var track = slider.querySelector('[data-slider-track]');
        var slides = track ? Array.prototype.slice.call(track.children) : [];
        var dotsWrap = document.querySelector('[data-slider-dots]');
        var currentLabel = document.querySelector('[data-slider-current]');
        var prevBtn = document.querySelector('[data-slider-prev]');
        var nextBtn = document.querySelector('[data-slider-next]');
        var index = 0;
        var timer = null;
        var paused = false;

        function pad(number) {
            return number < 10 ? '0' + number : String(number);
        }

        function buildDots() {
            if (!dotsWrap) return;
            slides.forEach(function (_, i) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'slider-dot';
                dot.setAttribute('aria-label', 'Show review ' + (i + 1));
                dot.addEventListener('click', function () {
                    goTo(i);
                    restart();
                });
                dotsWrap.appendChild(dot);
            });
        }

        function render() {
            if (track) track.style.transform = 'translateX(-' + index * 100 + '%)';

            if (currentLabel) currentLabel.textContent = pad(index + 1);

            if (dotsWrap) {
                Array.prototype.forEach.call(dotsWrap.children, function (dot, i) {
                    dot.classList.toggle('is-active', i === index);
                    if (i === index) {
                        dot.setAttribute('aria-current', 'true');
                    } else {
                        dot.removeAttribute('aria-current');
                    }
                });
            }

            if (prevBtn) prevBtn.disabled = false;
            if (nextBtn) nextBtn.disabled = false;
        }

        function goTo(next) {
            if (!slides.length) return;
            index = ((next % slides.length) + slides.length) % slides.length;
            render();
        }

        function start() {
            if (reduceMotion || slides.length < 2) return;
            stop();
            timer = window.setInterval(function () {
                if (paused) return;
                goTo(index === slides.length - 1 ? 0 : index + 1);
            }, 7000);
        }

        function stop() {
            if (timer) window.clearInterval(timer);
            timer = null;
        }

        function restart() {
            stop();
            start();
        }

        buildDots();
        render();
        start();

        if (prevBtn) prevBtn.addEventListener('click', function () { goTo(index - 1); restart(); });
        if (nextBtn) nextBtn.addEventListener('click', function () { goTo(index + 1); restart(); });

        slider.addEventListener('mouseenter', function () { paused = true; });
        slider.addEventListener('mouseleave', function () { paused = false; });
        slider.addEventListener('focusin', function () { paused = true; });
        slider.addEventListener('focusout', function () { paused = false; });

        slider.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') { goTo(index - 1); restart(); }
            if (event.key === 'ArrowRight') { goTo(index + 1); restart(); }
        });

        var touchStartX = null;
        slider.addEventListener('touchstart', function (event) {
            touchStartX = event.changedTouches[0].clientX;
        }, { passive: true });
        slider.addEventListener('touchend', function (event) {
            if (touchStartX === null) return;
            var delta = event.changedTouches[0].clientX - touchStartX;
            if (Math.abs(delta) > 45) {
                goTo(index + (delta < 0 ? 1 : -1));
                restart();
            }
            touchStartX = null;
        }, { passive: true });
    }

    /* ------------------------------------------------------------------
       Store gallery (fades between shop photos every 3 seconds)
       ------------------------------------------------------------------ */
    var galleries = Array.prototype.slice.call(document.querySelectorAll('[data-gallery]'));

    galleries.forEach(function (gallery) {
        var images = Array.prototype.slice.call(gallery.querySelectorAll('.store-gallery__img'));
        if (images.length < 2) return;

        var active = 0;
        window.setInterval(function () {
            if (document.hidden) return;
            images[active].classList.remove('is-active');
            active = (active + 1) % images.length;
            images[active].classList.add('is-active');
        }, 3000);
    });

    /* ------------------------------------------------------------------
       Enquiry forms (repair, complaint and wholesale)
       ------------------------------------------------------------------ */
    var forms = document.querySelectorAll('form[data-ajax-form]');

    forms.forEach(function (form) {
        var status = form.querySelector('[data-form-status]');
        var submit = form.querySelector('button[type="submit"]');
        var label = form.querySelector('[data-submit-label]');
        var originalLabel = label ? label.textContent : '';

        function showStatus(message, type) {
            if (!status) return;
            status.textContent = message;
            status.classList.add('is-visible');
            status.classList.toggle('is-success', type === 'success');
            status.classList.toggle('is-error', type !== 'success');
            status.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest' });
        }

        function clearFieldErrors() {
            form.querySelectorAll('[aria-invalid]').forEach(function (field) {
                field.removeAttribute('aria-invalid');
                field.classList.remove('border-red-400/70');
            });
        }

        form.addEventListener('input', function (event) {
            if (event.target.matches('[aria-invalid]')) {
                event.target.removeAttribute('aria-invalid');
                event.target.classList.remove('border-red-400/70');
            }
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearFieldErrors();

            var checkedGroup = form.querySelector('[data-required-group] input[type="checkbox"]');
            var groupWrap = form.querySelector('[data-required-group]');

            if (groupWrap && checkedGroup) {
                var anyChecked = groupWrap.querySelectorAll('input[type="checkbox"]:checked').length > 0;
                if (!anyChecked) {
                    showStatus('Please choose at least one option before sending.', 'error');
                    groupWrap.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                    return;
                }
            }

            if (!form.checkValidity()) {
                var invalid = form.querySelector(':invalid');
                if (invalid) {
                    invalid.classList.add('border-red-400/70');
                    invalid.setAttribute('aria-invalid', 'true');
                    invalid.focus();
                }
                showStatus('Please check the highlighted fields and try again.', 'error');
                return;
            }

            var email = form.elements.namedItem('email');
            if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value)) {
                email.classList.add('border-red-400/70');
                email.setAttribute('aria-invalid', 'true');
                email.focus();
                showStatus('That email address doesn\'t look quite right.', 'error');
                return;
            }

            if (submit) {
                submit.dataset.loading = 'true';
                submit.disabled = true;
            }
            if (label) label.textContent = 'Sending…';

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' }
            })
                .then(function (response) {
                    return response.json().then(function (body) {
                        return { ok: response.ok, body: body };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.body && result.body.ok) {
                        form.reset();
                        showStatus(result.body.message || 'Thanks — your request is in. We\'ll be in touch shortly.', 'success');
                    } else {
                        showStatus(
                            (result.body && result.body.message) || 'Sorry, something went wrong. Please call us instead.',
                            'error'
                        );
                    }
                })
                .catch(function () {
                    showStatus('We couldn\'t send that just now. Please call the shop and we\'ll sort it out.', 'error');
                })
                .finally(function () {
                    if (submit) {
                        submit.dataset.loading = 'false';
                        submit.disabled = false;
                    }
                    if (label) label.textContent = originalLabel;
                });
        });
    });
})();
