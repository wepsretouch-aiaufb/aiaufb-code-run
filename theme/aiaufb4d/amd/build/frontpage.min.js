// This file defines the interactive behaviour for the AIAUFB 4D Ultra Theme frontpage.
// The module orchestrates the hero particles, dark mode toggle, AJAX-driven filters,
// AI-powered course recommendations, and scroll-triggered animations.

define(['jquery', 'core/ajax', 'core/templates', 'core/notification'], function($, Ajax, Templates, Notification) {
    'use strict';

    const SELECTORS = {
        courseGrid: '#aiaufb4d-course-grid',
        searchInput: '#aiaufb4d-filter-search',
        tagSelect: '#aiaufb4d-filter-tag',
        darkModeToggle: '#aiaufb4d-darkmode-toggle',
        heroDarkLabel: '.hero__darkmode-label',
        particleCanvas: '#aiaufb4d-particles'
    };
    const CACHE_KEY = 'aiaufb4d_course_cache';
    const CACHE_TTL = 1000 * 60 * 5;

    /**
     * Initializes the particle animation overlay for the hero banner.
     * The animation uses a light-weight, custom particle system for performance reasons.
     * @param {HTMLCanvasElement} canvas
     */
    const initParticles = canvas => {
        if (!canvas) {
            return;
        }
        const ctx = canvas.getContext('2d');
        const particles = [];
        const particleCount = 120;
        const maxVelocity = 0.4;

        const resize = () => {
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;
        };
        resize();
        window.addEventListener('resize', resize);

        const randomBetween = (min, max) => Math.random() * (max - min) + min;

        for (let i = 0; i < particleCount; i++) {
            particles.push({
                x: randomBetween(0, canvas.width),
                y: randomBetween(0, canvas.height),
                z: randomBetween(0.1, 1),
                vx: randomBetween(-maxVelocity, maxVelocity),
                vy: randomBetween(-maxVelocity, maxVelocity),
                radius: randomBetween(1, 4)
            });
        }

        const render = () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(particle => {
                particle.x += particle.vx * particle.z;
                particle.y += particle.vy * particle.z;

                if (particle.x < 0 || particle.x > canvas.width) {
                    particle.vx *= -1;
                }
                if (particle.y < 0 || particle.y > canvas.height) {
                    particle.vy *= -1;
                }

                const gradient = ctx.createRadialGradient(
                    particle.x,
                    particle.y,
                    0,
                    particle.x,
                    particle.y,
                    particle.radius * 4
                );
                gradient.addColorStop(0, 'rgba(44, 110, 255, 0.9)');
                gradient.addColorStop(1, 'rgba(249, 207, 0, 0.05)');

                ctx.beginPath();
                ctx.fillStyle = gradient;
                ctx.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
                ctx.fill();
            });

            window.requestAnimationFrame(render);
        };

        render();
    };

    /**
     * Applies dark mode preferences stored in localStorage.
     */
    const applyStoredMode = () => {
        const stored = window.localStorage.getItem('aiaufb4d_darkmode');
        const shouldBeDark = stored === 'dark' || stored === null;
        if (shouldBeDark) {
            document.body.classList.add('dark-mode');
            document.body.classList.remove('light-mode');
        } else {
            document.body.classList.remove('dark-mode');
            document.body.classList.add('light-mode');
        }
    };

    /**
     * Toggles between dark and light mode states.
     */
    const initDarkModeToggle = () => {
        const toggle = document.querySelector(SELECTORS.darkModeToggle);
        if (!toggle) {
            return;
        }
        const label = toggle.querySelector(SELECTORS.heroDarkLabel);

        const updateLabel = () => {
            if (!label) {
                return;
            }
            if (document.body.classList.contains('dark-mode')) {
                label.textContent = label.dataset.dark;
                toggle.querySelector('.material-symbols-outlined').textContent = 'dark_mode';
            } else {
                label.textContent = label.dataset.light;
                toggle.querySelector('.material-symbols-outlined').textContent = 'light_mode';
            }
        };

        applyStoredMode();
        updateLabel();

        toggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            document.body.classList.toggle('light-mode');
            const isDark = document.body.classList.contains('dark-mode');
            window.localStorage.setItem('aiaufb4d_darkmode', isDark ? 'dark' : 'light');
            updateLabel();
        });
    };

    /**
     * Loads courses using Moodle's AJAX API and renders them in the featured grid.
     * Applies optional filtering for search keywords and tags.
     * Incorporates a very light-weight AI-inspired ranking based on tags and enrolment count.
     *
     * @param {Object} [options]
     */
    const renderCourses = (courses, options) => {
        const grid = document.querySelector(SELECTORS.courseGrid);
        if (!grid) {
            return;
        }

        const search = options.search || '';
        const tag = options.tag && options.tag !== 'all' ? options.tag : '';

        const filtered = courses.filter(course => {
            const matchesSearch = !search || course.fullname.toLowerCase().includes(search.toLowerCase());
            const matchesTag = !tag || course.tags.includes(tag.toLowerCase());
            return matchesSearch && matchesTag;
        }).sort((a, b) => {
            const aScore = (parseInt(a.progress, 10) || 0) + (a.tags.includes('ai') ? 20 : 0);
            const bScore = (parseInt(b.progress, 10) || 0) + (b.tags.includes('ai') ? 20 : 0);
            return bScore - aScore;
        });

        if (!filtered.length) {
            grid.innerHTML = '<div class="course-grid__empty">' + grid.dataset.empty + '</div>';
            return;
        }

        const tagSet = new Set(['all']);
        filtered.forEach(course => {
            if (course.primarytag) {
                tagSet.add(course.primarytag.toLowerCase());
            }
        });

        const tagSelect = document.querySelector(SELECTORS.tagSelect);
        if (tagSelect && tagSelect.options.length <= 1) {
            tagSet.forEach(tagname => {
                if (tagname === 'all') {
                    return;
                }
                const option = document.createElement('option');
                option.value = tagname;
                option.textContent = tagname;
                tagSelect.appendChild(option);
            });
        }

        Templates.render('theme_aiaufb4d/partials_course_card', {courses: filtered}).then(html => {
            const container = document.createElement('div');
            container.innerHTML = html;
            grid.innerHTML = '';
            container.childNodes.forEach(child => grid.appendChild(child));
        }).catch(Notification.exception);
    };

    const loadCourses = (options = {}) => {
        const grid = document.querySelector(SELECTORS.courseGrid);
        if (!grid) {
            return;
        }
        grid.classList.add('loading');

        const useCachedCourses = () => {
            try {
                const raw = window.sessionStorage.getItem(CACHE_KEY);
                if (!raw) {
                    return null;
                }
                const parsed = JSON.parse(raw);
                if (!parsed || !parsed.timestamp || !parsed.courses) {
                    return null;
                }
                if (Date.now() - parsed.timestamp > CACHE_TTL) {
                    return null;
                }
                return parsed.courses;
            } catch (err) {
                window.console && window.console.warn('AIAUFB cache parse error', err);
                return null;
            }
        };

        const cachedCourses = useCachedCourses();
        if (cachedCourses) {
            renderCourses(cachedCourses, options);
            grid.classList.remove('loading');
            return;
        }

        Ajax.call([{
            methodname: 'core_course_get_enrolled_courses_by_timeline_classification',
            args: {
                classification: 'all',
                offset: 0,
                limit: 36
            }
        }])[0].then(response => {
            const courses = (response.courses || []).map(course => {
                const tags = (course.coursecategory || '').split(',');
                const primarytag = tags.length ? tags[0] : 'Featured';
                const summarytext = $('<div>').html(course.summary || '').text().trim();
                return {
                    id: course.id,
                    fullname: course.fullname,
                    summary: summarytext.substring(0, 140) + (summarytext.length > 140 ? '…' : ''),
                    image: course.courseimage || course.overviewfiles?.[0]?.fileurl || M.cfg.wwwroot + '/theme/image.php/aiaufb4d/theme/1/course-placeholder',
                    tags: tags.join(' ').toLowerCase(),
                    primarytag: primarytag,
                    progress: Math.round(course.progress || 0) + '%',
                    url: course.viewurl || M.cfg.wwwroot + '/course/view.php?id=' + course.id
                };
            });

            try {
                window.sessionStorage.setItem(CACHE_KEY, JSON.stringify({
                    timestamp: Date.now(),
                    courses: courses
                }));
            } catch (err) {
                window.console && window.console.warn('AIAUFB cache write error', err);
            }

            renderCourses(courses, options);
        }).catch(Notification.exception).finally(() => {
            grid.classList.remove('loading');
        });
    };

    /**
     * Wires up the AJAX filter controls with debounced input handling.
     */
    const initFilters = () => {
        const searchInput = document.querySelector(SELECTORS.searchInput);
        const tagSelect = document.querySelector(SELECTORS.tagSelect);
        if (!searchInput || !tagSelect) {
            return;
        }

        let timer = null;
        const triggerLoad = () => {
            clearTimeout(timer);
            timer = setTimeout(() => {
                loadCourses({
                    search: searchInput.value,
                    tag: tagSelect.value
                });
            }, 220);
        };

        searchInput.addEventListener('input', triggerLoad);
        tagSelect.addEventListener('change', triggerLoad);
    };

    /**
     * Applies ScrollReveal animations for sections.
     */
    const initScrollReveal = () => {
        if (typeof window.ScrollReveal === 'undefined') {
            return;
        }
        window.ScrollReveal().reveal('[data-scroll-reveal]', {
            distance: '40px',
            duration: 800,
            easing: 'cubic-bezier(0.5, 0, 0, 1)',
            interval: 120
        });
    };

    /**
     * Lazy loads hero assets to ensure the above-the-fold content paints quickly.
     */
    const initLazyLoad = () => {
        const images = document.querySelectorAll('img[loading="lazy"]');
        images.forEach(img => {
            img.dataset.loaded = 'false';
            img.addEventListener('load', () => {
                img.dataset.loaded = 'true';
            });
        });
    };

    /**
     * Initialises the frontpage experience.
     */
    const init = () => {
        initParticles(document.querySelector(SELECTORS.particleCanvas));
        initDarkModeToggle();
        initFilters();
        initScrollReveal();
        initLazyLoad();
        loadCourses();
        applyStoredMode();
    };

    return {
        init: init
    };
});
