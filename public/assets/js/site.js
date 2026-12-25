// Titi Rent-a-Car: the site's behaviour, no libraries (it replaces the old jQuery, datetimepicker and validity
// scripts). The mobile menu, the FAQ, the vehicle filter, the home page's date search, the four-step rental form
// with its quote, and sending the rental and contact forms to /api/… as JSON.
// The quote here is only shown to the customer: the server works the price out again (app/data/pricing.php) and
// its numbers are the ones stored and emailed. Keep the two in step.
(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const escapeHtml = (text) => String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const scrollToEl = (el) => {
        if (!el) return;
        const top = el.getBoundingClientRect().top + window.scrollY - 10;
        window.scrollTo({ top, behavior: reduceMotion ? 'auto' : 'smooth' });
    };
    const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    // ---- Dates (as local calendar days; a date input's value is Y-m-d) --------------------------------------

    const parseDate = (value) => {
        const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || '');
        if (!m) return null;
        const d = new Date(Number(m[1]), Number(m[2]) - 1, Number(m[3]));
        return d.getMonth() === Number(m[2]) - 1 ? d : null;
    };
    const today = () => { const d = new Date(); return new Date(d.getFullYear(), d.getMonth(), d.getDate()); };
    const addDays = (d, n) => new Date(d.getFullYear(), d.getMonth(), d.getDate() + n);
    const addYears = (d, n) => new Date(d.getFullYear() + n, d.getMonth(), d.getDate());
    const ymd = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    const longDate = (d) => `${MONTHS[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
    const dayCount = (from, to) => Math.round((to - from) / 86400000);
    const money = (n) => (Math.round(n * 100) / 100).toFixed(2).replace(/\.00$/, '');

    /** The rental dates' problem as [field, message], or null. Messages as on the old site. */
    function checkRentalDates(pickupInput, returnInput) {
        const pickup = parseDate(pickupInput.value);
        const ret = parseDate(returnInput.value);
        const max = addYears(today(), 3);
        if (!pickup) return [pickupInput, 'Choose a date to pick up your vehicle.'];
        if (pickup <= today()) return [pickupInput, 'Earliest online pick up is tomorrow. Call us to pick up today.'];
        if (pickup > max) return [pickupInput, 'Choose a pick up date within the next three years.'];
        if (!ret) return [returnInput, 'Choose a date to return your vehicle.'];
        if (ret <= pickup) return [returnInput, 'Your return date must be at least one day after pick up.'];
        if (ret > max) return [returnInput, 'Choose a return date within the next three years.'];
        return null;
    }

    /** Keeps a return date input's minimum one day after its pick-up date. */
    function linkDates(pickupInput, returnInput) {
        const sync = () => {
            const pickup = parseDate(pickupInput.value);
            if (!pickup) return;
            returnInput.min = ymd(addDays(pickup, 1));
            const ret = parseDate(returnInput.value);
            if (ret && ret <= pickup) returnInput.value = ymd(addDays(pickup, 1));
        };
        pickupInput.addEventListener('change', sync);
        sync();
    }

    /** Shows (or with null clears) a form's message and marks the field. */
    function showError(form, found) {
        $$('.fail', form).forEach((el) => el.classList.remove('fail'));
        const box = $('.form-error-message', form);
        if (!found) {
            if (box) { box.hidden = true; box.textContent = ''; }
            return true;
        }
        const [field, message] = found;
        if (box) { box.textContent = message; box.hidden = false; }
        if (field) {
            field.classList.add('fail');
            field.focus({ preventScroll: true });
            scrollToEl(field.closest('label, div, form') || field);
        }
        return false;
    }

    // ---- Header: mobile menu --------------------------------------------------------------------------------

    function initMenu() {
        const button = $('#mobile-menu');
        const nav = $('#site-nav');
        const overlay = $('#nav-overlay');
        if (!button || !nav) return;
        const set = (open) => {
            nav.classList.toggle('showing', open);
            overlay?.classList.toggle('showing', open);
            button.setAttribute('aria-expanded', String(open));
        };
        button.addEventListener('click', () => set(!nav.classList.contains('showing')));
        overlay?.addEventListener('click', () => set(false));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
    }

    // ---- FAQ: click a question to open its answer -----------------------------------------------------------

    function initFaq() {
        $$('.question').forEach((q) => {
            const heading = $('h3', q);
            if (!heading) return;
            heading.setAttribute('role', 'button');
            heading.tabIndex = 0;
            heading.setAttribute('aria-expanded', 'false');
            const toggle = () => heading.setAttribute('aria-expanded', String(q.classList.toggle('showing')));
            heading.addEventListener('click', toggle);
            heading.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); } });
        });
    }

    // ---- Vehicle filter (home page and step 1 of the rental form) -------------------------------------------

    function initVehicleFilter() {
        const cars = $$('.vehicle-select-car');
        if (!cars.length) return;
        const buttons = $$('nav.vehicle-select [data-filter]');
        const select = $('select.vehicle-select');
        const apply = (type) => {
            cars.forEach((car) => {
                const show = type === 'all'
                    || (type === 'vip' ? car.dataset.vehiclecategory === 'VIP' : car.dataset.vehicletype === type);
                car.hidden = !show;
            });
            buttons.forEach((b) => {
                const on = b.dataset.filter === type;
                b.classList.toggle('current', on);
                b.setAttribute('aria-pressed', String(on));
            });
            if (select && select.value !== type) select.value = type;
        };
        buttons.forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); apply(b.dataset.filter); }));
        select?.addEventListener('change', () => apply(select.value));
        if (select && select.value !== 'all') apply(select.value);   // a choice the browser kept on reload
    }

    // ---- Home page: pick dates, then choose a car -----------------------------------------------------------

    function initQuickSearch() {
        const form = $('#quick-search');
        if (!form) return;
        const pickupInput = $('#quick-search-pickup', form);
        const returnInput = $('#quick-search-return', form);
        const links = $$('a.vehicle-select-car[data-vehicle-slug]');
        linkDates(pickupInput, returnInput);
        const setLinks = (dates) => links.forEach((a) => {
            let href = '/rental-form?v=' + encodeURIComponent(a.dataset.vehicleSlug);
            if (dates) href += '&pickup=' + encodeURIComponent(pickupInput.value) + '&return=' + encodeURIComponent(returnInput.value);
            a.href = href;
        });
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const found = checkRentalDates(pickupInput, returnInput);
            setLinks(!found);
            if (showError(form, found)) scrollToEl($('#vehicles'));
        });
        [pickupInput, returnInput].forEach((input) => input.addEventListener('input', () => showError(form, null)));
    }

    // ---- Rental form: four steps and the quote --------------------------------------------------------------

    function initRentalForm() {
        const root = $('#rental-form');
        if (!root) return;
        const sections = $$('.rental-form-section', root);
        const section = (n) => $(`.rental-form-section[data-section-index="${n}"]`, root);
        const details = $('#rental-details', root);
        const addOnsForm = $('#rental-addons', root);
        const submitForm = $('#rental-submit', root);
        const pickupInput = $('#rental-form-pickup', root);
        const returnInput = $('#rental-form-dropoff', root);
        const locationSelect = $('#rental-form-pickuploc', root);
        let seasons = [];
        try { seasons = JSON.parse(root.dataset.seasons || '[]'); } catch (e) { seasons = []; }
        let vehicle = $('.vehicle-select-car.selected', root);

        const isLowSeason = (d) => {
            const md = ymd(d).slice(5);
            return seasons.some(([start, end]) => start <= md && md <= end);
        };

        const goTo = (n, scroll = true) => {
            sections.forEach((s) => {
                const i = Number(s.dataset.sectionIndex);
                s.classList.toggle('current', i === n);
                if (i < n) s.classList.add('complete');
                if (i > n) s.classList.remove('complete');
            });
            if (scroll) scrollToEl(section(n));
        };

        // A finished step's header opens it again.
        $$('.form-section-header', root).forEach((header) => {
            const open = () => {
                const s = header.closest('.rental-form-section');
                if (s.classList.contains('complete') && !s.classList.contains('current')) {
                    sections.forEach((x) => x.classList.remove('current'));
                    s.classList.add('current');
                }
            };
            header.addEventListener('click', open);
            header.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
        });

        // Step 1: the vehicle.
        const vip = () => vehicle?.dataset.vip === '1';
        const useVehicle = (car) => {
            vehicle = car;
            $$('.vehicle-select-car', root).forEach((c) => c.classList.toggle('selected', c === car));
            root.classList.toggle('is-vip', vip());
            $('#preview-vehicle').textContent = `You've selected a ${car.dataset.name} ...`;
            $$('.insurance-price', root).forEach((el) => { el.textContent = car.dataset.insurance; });
            $$('.insurance-vehicle', root).forEach((el) => { el.textContent = car.dataset.name; });
            $$('.insurance-minimum', root).forEach((el) => { el.textContent = car.dataset.excess; });
            const none = $('input[name="insurance"][value="0"]', addOnsForm);
            if (none) none.checked = true;
            // A changed vehicle means the later steps are checked again.
            section(3).classList.remove('complete');
            section(4).classList.remove('complete');
            $('#preview-addons').textContent = '';
        };
        $$('.vehicle-select-car', root).forEach((car) => {
            const pick = () => { useVehicle(car); goTo(2); };
            car.addEventListener('click', pick);
            car.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pick(); } });
        });
        if (vehicle) useVehicle(vehicle);

        // Step 2: dates, pick-up and the driver.
        linkDates(pickupInput, returnInput);
        const detailInputs = $$('.rental-form-pickuploc-details', details);
        const showLocationDetail = () => {
            detailInputs.forEach((input) => {
                const on = input.dataset.location === locationSelect.value;
                input.hidden = !on;
                input.disabled = !on;
            });
        };
        locationSelect.addEventListener('change', () => { showLocationDetail(); showError(details, null); });
        showLocationDetail();

        const detailProblem = () => {
            const dates = checkRentalDates(pickupInput, returnInput);
            if (dates) return dates;
            const detail = detailInputs.find((input) => !input.disabled);
            if (detail && !detail.value.trim()) {
                return [detail, { 'Airport': 'Please enter your flight #.', 'Your Hotel': 'Please enter the hotel name.', 'Other': 'Please enter your preferred pickup location.' }[locationSelect.value] || 'Enter a location for pick up.'];
            }
            const name = $('#rental-form-name', details);
            const email = $('#rental-form-email', details);
            const phone = $('#rental-form-phone', details);
            if (name.value.trim().length < 2) return [name, 'Enter your name.'];
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email.value.trim())) return [email, 'Enter a valid email.'];
            if (!/^\+?[0-9][0-9\s().-]{5,28}$/.test(phone.value.trim())) return [phone, 'Enter your phone number.'];
            if (!vip()) {
                const number = $('#rental-form-licencenumber', details);
                const expiryInput = $('#rental-form-licenseexpiration', details);
                const expiry = parseDate(expiryInput.value);
                if (!number.value.trim()) return [number, 'Enter your license number.'];
                if (!expiry) return [expiryInput, 'Choose a license expiration date.'];
                if (expiry <= parseDate(returnInput.value)) return [expiryInput, 'Your license must be valid until car return.'];
            }
            return null;
        };
        details.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!vehicle) { goTo(1); return; }
            if (!showError(details, detailProblem())) return;
            const pickup = parseDate(pickupInput.value);
            const ret = parseDate(returnInput.value);
            const days = dayCount(pickup, ret);
            $('#preview-details').textContent = `... From ${longDate(pickup)} for ${days} day${days > 1 ? 's' : ''} until ${longDate(ret)} ...`;
            goTo(3);
        });
        $$('input, select', details).forEach((input) => input.addEventListener('input', () => {
            if (input.classList.contains('fail')) showError(details, null);
        }));

        // Step 3: insurance and add-ons, then the quote (step 4).
        addOnsForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!vehicle) { goTo(1); return; }
            if (!showError(details, detailProblem())) { goTo(2); return; }
            const insured = !vip() && $('input[name="insurance"]:checked', addOnsForm)?.value === '1';
            const chosen = $$('input[name="addOns"]:checked', addOnsForm);
            const names = chosen.map((c) => c.dataset.name);
            $('#preview-addons').textContent = vip()
                ? '... With ' + (names.length ? names.join(' & ') : 'No Add-Ons')
                : '... ' + [insured ? 'With Insurance' : 'With No Insurance', ...names].join(' & ');
            fillQuote(insured, chosen);
            goTo(4);
        });

        function fillQuote(insured, chosen) {
            const pickup = parseDate(pickupInput.value);
            const days = dayCount(pickup, parseDate(returnInput.value));
            const d = vehicle.dataset;
            const insurance = insured ? Number(d.insurance) : 0;
            const addOnsPerDay = chosen.reduce((sum, c) => sum + Number(c.dataset.price), 0);
            const extrasPerDay = insurance + addOnsPerDay;
            let vehicleTotal;
            let rateText;
            let dayText;
            if (days > 1) {
                const low = Number(d.priceLow);
                const high = Number(d.priceHigh);
                let lowDays = 0;
                for (let i = 0; i < days; i++) if (isLowSeason(addDays(pickup, i))) lowDays++;
                const highDays = days - lowDays;
                vehicleTotal = lowDays * low + highDays * high;
                if (lowDays && highDays) {
                    rateText = `$${money(low)} per Day (${lowDays} low season) + $${money(high)} per Day (${highDays} high season)`;
                    dayText = `${money(low + extrasPerDay)} / $${money(high + extrasPerDay)}`;
                } else {
                    const rate = lowDays ? low : high;
                    rateText = `$${money(rate)} per Day`;
                    dayText = money(rate + extrasPerDay);
                }
            } else {
                vehicleTotal = Number(d.priceDay);
                rateText = `$${money(vehicleTotal)} per Day`;
                dayText = money(vehicleTotal + extrasPerDay);
            }
            const total = vehicleTotal + extrasPerDay * days;
            const daysText = `${days} Day${days > 1 ? 's' : ''} from ${longDate(pickup)}`;

            const image = $('#rental-form-overview-image', root);
            image.src = d.image;
            image.alt = d.name;
            $$('.rental-form-overview-vehicle', root).forEach((el) => { el.textContent = d.name; });
            $$('.rental-form-overview-daycount', root).forEach((el) => { el.textContent = daysText; });
            $$('.rental-form-overview-addons', root).forEach((box) => {
                box.innerHTML = chosen.map((c) => `<h4>With ${escapeHtml(c.dataset.name)}: +$${escapeHtml(money(Number(c.dataset.price)))} per Day</h4>`).join('');
            });
            $('#rental-form-overview-vehicleprice').textContent = rateText;
            $('#rental-form-overview-insurance').textContent = insured ? `With Insurance: +$${money(insurance)} per Day` : 'With No Insurance';
            $('#rental-form-overview-dayprice').textContent = dayText;
            $('#rental-form-overview-total').textContent = money(total);
        }

        // Step 4: send. Everything the steps collected goes as one JSON request.
        submitForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!vehicle) { goTo(1); return; }
            if (!showError(details, detailProblem())) { goTo(2); return; }
            const insured = !vip() && $('input[name="insurance"]:checked', addOnsForm)?.value === '1';
            const detail = detailInputs.find((input) => !input.disabled);
            const field = (id) => ($(id, details)?.value || '').trim();
            const data = {
                vehicle: vehicle.dataset.slug,
                pickup: pickupInput.value,
                return: returnInput.value,
                pickupLocation: locationSelect.value,
                pickupDetails: detail ? detail.value.trim() : '',
                name: field('#rental-form-name'),
                email: field('#rental-form-email'),
                phone: field('#rental-form-phone'),
                licenseNumber: vip() ? '' : field('#rental-form-licencenumber'),
                licenseExpiry: vip() ? '' : field('#rental-form-licenseexpiration'),
                insurance: insured,
                addOns: $$('input[name="addOns"]:checked', addOnsForm).map((c) => Number(c.value)),
            };
            send(submitForm, data, {
                ok: (message) => {
                    sections.forEach((s) => s.classList.add('complete'));
                    return `<div class="submit-response green"><h3>Thank you for your Rental Request</h3><h4>${escapeHtml(message || 'We\'ll get back to you as soon as possible')}</h4></div>`;
                },
                fail: (message) => `<div class="submit-response red"><h3>We couldn't send your Rental Request</h3><h4>${escapeHtml(message)}</h4></div>`,
            });
        });

        // Opened with a vehicle (and maybe dates) from the home page: start at step 2.
        if (vehicle) goTo(2, false);
    }

    // ---- Contact form ---------------------------------------------------------------------------------------

    function initContactForm() {
        const form = $('#contact-form');
        if (!form) return;
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const value = (name) => (form.elements[name]?.value || '').trim();
            const missing = [];
            if (!value('firstname') || !value('lastname')) missing.push('your first and last name');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value('email'))) missing.push('a valid email address');
            if (!value('country')) missing.push('your country');
            if (value('message').length < 2) missing.push('your message');
            if (missing.length) {
                const list = missing.length > 1 ? missing.slice(0, -1).join(', ') + ' and ' + missing[missing.length - 1] : missing[0];
                status(form, `<h4 class="red">Please fill in ${escapeHtml(list)}.</h4>`);
                return;
            }
            send(form, { firstname: value('firstname'), lastname: value('lastname'), email: value('email'), country: value('country'), message: value('message') }, {
                ok: () => '<div class="submit-response green"><h3>Thank you for your message</h3><h4>We\'ll get back to you as soon as possible</h4></div>',
                fail: (message) => `<div class="submit-response red"><h3>We couldn't send your message</h3><h4>${escapeHtml(message)}</h4></div>`,
            });
        });
    }

    // ---- Sending (rental and contact forms; both have data-request-form) ------------------------------------

    function status(form, html) {
        const box = $('.form-status', form);
        if (box) box.innerHTML = html;
    }

    // hCaptcha calls these (app/partials/captcha.php): the Submit button works once the box is ticked.
    window.captchaDone = () => $$('form[data-request-form] button[type="submit"]').forEach((b) => { b.disabled = false; });
    window.captchaExpired = () => $$('form[data-request-form] button[type="submit"]').forEach((b) => { b.disabled = true; });

    async function send(form, data, messages) {
        const button = $('button[type="submit"]', form);
        const captchaOn = Boolean($('.h-captcha', form));
        const token = $('[name="h-captcha-response"]', form)?.value || '';
        if (captchaOn && !token) {
            status(form, '<h4 class="red">Please complete the captcha check first.</h4>');
            return;
        }
        $$('.form-hp input', form).forEach((input) => { data[input.name] = input.value; });
        data.captchaToken = token;
        button.disabled = true;
        status(form, `<img src="${escapeHtml(form.dataset.loader || '/assets/img/icon/loader.svg')}" width="48" height="48" alt="Sending…">`);
        let answer = null;
        try {
            const response = await fetch(form.getAttribute('action') || '/api/rental-request', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify(data),
                credentials: 'same-origin',
            });
            answer = await response.json().catch(() => null);
        } catch (error) {
            answer = null;
        }
        if (answer && answer.success) {
            status(form, messages.ok(answer.message !== 'success' ? answer.message : ''));
            button.hidden = true;
            $('.captcha-widget', form)?.setAttribute('hidden', '');
            return;
        }
        const message = answer && answer.message && answer.message !== 'error'
            ? answer.message
            : 'Try reloading this page and resubmitting, or call us on +1 (268) 460-1452.';
        status(form, messages.fail(message));
        if (captchaOn && window.hcaptcha) {
            window.hcaptcha.reset();   // a token works once: tick the box again
            button.disabled = true;
        } else {
            button.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        initMenu();
        initFaq();
        initVehicleFilter();
        initQuickSearch();
        initRentalForm();
        initContactForm();
    });
})();
