/* MyGadget — interaksi kecil untuk navigasi dan form admin */
(function () {
    'use strict';

    /* Navigasi mobile */
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');

    if (toggle && nav) {
        const closeNav = () => {
            nav.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', function () {
            const isOpen = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeNav);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeNav();
            }
        });

        document.addEventListener('click', function (event) {
            if (!nav.contains(event.target) && !toggle.contains(event.target)) {
                closeNav();
            }
        });

        // Panel hanya untuk tampilan kecil; tutup saat layar dilebarkan.
        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) {
                closeNav();
            }
        }, { passive: true });
    }

    /* Form produk: field iPhone hanya tampil untuk kategori iPhone */
    const categorySelect = document.querySelector('[data-category-select]');
    const iphoneFields = document.querySelector('[data-iphone-fields]');

    if (categorySelect && iphoneFields) {
        const conditionSelect = iphoneFields.querySelector('#iphone_condition');
        const batteryInput = iphoneFields.querySelector('[data-battery-input]');

        const syncIphoneFields = function () {
            const isIphone = categorySelect.value === 'iphone';

            iphoneFields.classList.toggle('is-hidden', !isIphone);

            iphoneFields.querySelectorAll('[data-iphone-required]').forEach(function (field) {
                field.required = isIphone;
            });

            if (batteryInput) {
                batteryInput.required = isIphone && conditionSelect && conditionSelect.value === 'Second';
            }
        };

        categorySelect.addEventListener('change', syncIphoneFields);

        if (conditionSelect) {
            conditionSelect.addEventListener('change', syncIphoneFields);
        }

        syncIphoneFields();
    }

    /* Bayangan header saat halaman digulir */
    const header = document.querySelector('[data-header]');

    if (header) {
        const onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* Bilah aksi detail produk: muncul saat harga terlewat, sembunyi di dekat footer */
    const mobileBar = document.querySelector('.mobile-bar');
    const priceBox = document.querySelector('.detail__price-box');
    const footer = document.querySelector('.site-footer');

    if (mobileBar) {
        let footerInView = false;

        const updateBar = function () {
            const priceGone = priceBox
                ? priceBox.getBoundingClientRect().bottom < 0
                : window.scrollY > 260;

            mobileBar.classList.toggle('is-visible', priceGone && !footerInView);
        };

        if (footer && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                footerInView = entries[0].isIntersecting;
                updateBar();
            }, { threshold: 0 }).observe(footer);
        }

        updateBar();
        window.addEventListener('scroll', updateBar, { passive: true });
        window.addEventListener('resize', updateBar, { passive: true });
    }

    /* Form produk: tambah/hapus baris spesifikasi */
    const specRows = document.querySelector('[data-spec-rows]');
    const addSpec = document.querySelector('[data-add-spec]');
    const specTemplate = document.querySelector('[data-spec-template]');

    if (specRows && addSpec && specTemplate) {
        addSpec.addEventListener('click', function () {
            const row = specTemplate.content.cloneNode(true);
            specRows.appendChild(row);

            const inputs = specRows.querySelectorAll('[data-spec-row] input');
            const lastInput = inputs[inputs.length - 2];

            if (lastInput) {
                lastInput.focus();
            }
        });

        specRows.addEventListener('click', function (event) {
            const removeButton = event.target.closest('[data-remove-spec]');

            if (!removeButton) {
                return;
            }

            const row = removeButton.closest('[data-spec-row]');
            const rows = specRows.querySelectorAll('[data-spec-row]');

            if (rows.length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(function (input) {
                    input.value = '';
                });
            }
        });
    }

    /* Pratinjau foto sebelum diunggah */
    const imageInput = document.querySelector('[data-image-input]');
    const preview = document.querySelector('[data-image-preview]');
    const previewImage = document.querySelector('[data-image-preview-img]');

    if (imageInput && preview && previewImage) {
        imageInput.addEventListener('change', function () {
            const file = imageInput.files && imageInput.files[0];

            if (!file) {
                preview.hidden = true;
                previewImage.removeAttribute('src');
                return;
            }

            previewImage.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    }

    /* Pratinjau gambar halaman utama, per form agar tidak saling tertukar */
    document.querySelectorAll('[data-upload-form]').forEach(function (form) {
        const input = form.querySelector('[data-upload-input]');
        const preview = form.querySelector('[data-upload-preview]');
        const previewImage = form.querySelector('[data-upload-preview-img]');

        if (!input || !preview || !previewImage) {
            return;
        }

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];

            if (!file) {
                preview.hidden = true;
                previewImage.removeAttribute('src');
                return;
            }

            previewImage.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    });
})();
