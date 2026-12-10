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
})();
