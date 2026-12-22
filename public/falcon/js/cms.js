/* perilaku umum cms: konfirmasi hapus, select2, flatpickr, tinymce, preview gambar, toast */
(function ($) {
    'use strict';

    // tombol [data-delete="url"] -> modal konfirmasi -> submit form DELETE bersama
    var deleteUrl = null;
    var modalEl = document.getElementById('cms-confirm');
    var modal = modalEl ? new bootstrap.Modal(modalEl) : null;
    $(document).on('click', '[data-delete]', function (e) {
        e.preventDefault();
        deleteUrl = $(this).data('delete');
        $('#cms-confirm-title').text($(this).data('title') || 'Hapus data?');
        $('#cms-confirm-text').text($(this).data('text') || 'Data yang dihapus tidak dapat dikembalikan.');
        modal && modal.show();
    });
    $('#cms-confirm-ok').on('click', function () {
        if (!deleteUrl) { return; }
        $(this).prop('disabled', true);
        $('#cms-delete-form').attr('action', deleteUrl).trigger('submit');
    });

    // form dengan [data-confirm] meminta konfirmasi sederhana sebelum submit
    $(document).on('submit', 'form[data-confirm]', function (e) {
        if (!window.confirm($(this).data('confirm'))) { e.preventDefault(); }
    });

    // cegah submit ganda
    $(document).on('submit', 'form.cms-form', function () {
        var $btn = $(this).find('[type=submit]');
        setTimeout(function () { $btn.prop('disabled', true).prepend('<span class="spinner-border spinner-border-sm me-2"></span>'); }, 0);
    });

    function initPlugins(root) {
        $(root).find('select.js-select2').each(function () {
            $(this).select2({ theme: 'bootstrap-5', width: '100%', placeholder: $(this).data('placeholder') || 'Pilih', allowClear: !$(this).prop('required') && !$(this).prop('multiple') });
        });
        $(root).find('.js-date').each(function () {
            flatpickr(this, { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd M Y', allowInput: true });
        });
        $(root).find('.js-datetime').each(function () {
            flatpickr(this, { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', altInput: true, altFormat: 'd M Y H:i', allowInput: true });
        });
    }
    window.cmsInitPlugins = initPlugins;
    initPlugins(document);

    // editor rich text dimuat hanya bila ada textarea.js-editor
    if (document.querySelector('textarea.js-editor')) {
        var s = document.createElement('script');
        s.src = window.CMS.assetUrl + '/vendors/tinymce/tinymce.min.js';
        s.onload = function () {
            tinymce.init({
                selector: 'textarea.js-editor',
                base_url: window.CMS.assetUrl + '/vendors/tinymce',
                suffix: '.min',
                height: 360,
                menubar: false,
                branding: false,
                promotion: false,
                license_key: 'gpl',
                skin: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'oxide-dark' : 'oxide',
                content_css: document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'default',
                plugins: 'lists link table autoresize wordcount',
                toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | alignleft aligncenter alignright | link table | removeformat',
                block_formats: 'Paragraf=p; Judul 2=h2; Judul 3=h3; Judul 4=h4',
                link_default_protocol: 'https',
                convert_urls: false,
                setup: function (ed) { ed.on('change', function () { ed.save(); }); },
            });
        };
        document.head.appendChild(s);
    }

    // preview gambar sebelum upload
    $(document).on('change', 'input[type=file][data-preview]', function () {
        var target = $($(this).data('preview'));
        var file = this.files && this.files[0];
        if (!file || !file.type.startsWith('image/')) { return; }
        var reader = new FileReader();
        reader.onload = function (e) { target.attr('src', e.target.result).removeClass('d-none'); };
        reader.readAsDataURL(file);
    });

    // toast dari flash session
    window.cmsToast = function (text, type) {
        Toastify({ text: text, duration: 3500, gravity: 'top', position: 'right', close: true, style: { background: type === 'error' ? '#e63757' : '#00d27a' } }).showToast();
    };
})(jQuery);

/* urutan drag & drop: tbody[data-sortable] berisi tr[data-id]; form[data-sortable-form] dikirim berisi ids[] */
(function () {
    'use strict';
    document.querySelectorAll('tbody[data-sortable]').forEach(function (tbody) {
        var dragging = null;
        var form = document.querySelector(tbody.dataset.sortable);
        tbody.querySelectorAll('tr[data-id]').forEach(function (row) {
            row.setAttribute('draggable', 'true');
            row.addEventListener('dragstart', function () { dragging = row; row.classList.add('cms-sortable-ghost'); });
            row.addEventListener('dragend', function () {
                row.classList.remove('cms-sortable-ghost');
                dragging = null;
                if (form) { form.classList.remove('d-none'); }
            });
            row.addEventListener('dragover', function (e) {
                e.preventDefault();
                if (!dragging || dragging === row) { return; }
                var rect = row.getBoundingClientRect();
                var after = (e.clientY - rect.top) > rect.height / 2;
                tbody.insertBefore(dragging, after ? row.nextSibling : row);
            });
        });
        if (form) {
            form.addEventListener('submit', function () {
                form.querySelectorAll('input[name="ids[]"]').forEach(function (i) { i.remove(); });
                tbody.querySelectorAll('tr[data-id]').forEach(function (row) {
                    var input = document.createElement('input');
                    input.type = 'hidden'; input.name = 'ids[]'; input.value = row.dataset.id;
                    form.appendChild(input);
                });
            });
        }
    });
})();

/* pemilih koordinat: klik peta untuk mengisi input latitude & longitude.
   dijalankan saat DOMContentLoaded karena leaflet dimuat lewat @stack setelah cms.js */
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-map-picker').forEach(function (el) {
        if (typeof L === 'undefined') { return; }
        var lat = document.querySelector(el.dataset.lat), lng = document.querySelector(el.dataset.lng);
        var center = [parseFloat(el.dataset.centerLat), parseFloat(el.dataset.centerLng)];
        var has = lat.value !== '' && lng.value !== '';
        var map = L.map(el).setView(has ? [parseFloat(lat.value), parseFloat(lng.value)] : center, has ? 17 : parseInt(el.dataset.zoom || '15', 10));
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
        var marker = null;
        function place(p) {
            if (!marker) {
                marker = L.circleMarker(p, { radius: 9, color: '#fff', weight: 3, fillColor: '#00a65a', fillOpacity: 1 }).addTo(map);
            } else { marker.setLatLng(p); }
        }
        if (has) { place([parseFloat(lat.value), parseFloat(lng.value)]); }
        map.on('click', function (e) {
            place(e.latlng);
            lat.value = e.latlng.lat.toFixed(7);
            lng.value = e.latlng.lng.toFixed(7);
        });
        [lat, lng].forEach(function (input) {
            input.addEventListener('change', function () {
                if (lat.value !== '' && lng.value !== '') { var p = [parseFloat(lat.value), parseFloat(lng.value)]; place(p); map.panTo(p); }
            });
        });
        setTimeout(function () { map.invalidateSize(); }, 300);
    });
});

/* repeater baris generik: <div data-repeater="nama_field"> berisi [data-repeater-body], <template>, tombol [data-repeater-add].
   setiap baris [data-repeater-row]; tombol .js-remove menghapus, .js-up memindah ke atas; name diindeks ulang nama[i][...] */
(function () {
    document.querySelectorAll('[data-repeater]').forEach(function (box) {
        var name = box.dataset.repeater;
        var body = box.querySelector('[data-repeater-body]');
        var tpl = box.querySelector('template').innerHTML;
        var empty = box.querySelector('[data-repeater-empty]');
        var pola = new RegExp('^' + name.replace(/[-_]/g, '\\$&') + '\\[(\\d+|__i__)\\]');
        function reindex() {
            body.querySelectorAll('[data-repeater-row]').forEach(function (row, i) {
                row.querySelectorAll('[name]').forEach(function (el) { el.name = el.name.replace(pola, name + '[' + i + ']'); });
            });
            if (empty) { empty.classList.toggle('d-none', body.querySelectorAll('[data-repeater-row]').length > 0); }
        }
        box.querySelector('[data-repeater-add]').addEventListener('click', function () {
            body.insertAdjacentHTML('beforeend', tpl);
            reindex();
            var rows = body.querySelectorAll('[data-repeater-row]');
            var first = rows[rows.length - 1].querySelector('input,select');
            if (first) { first.focus(); }
        });
        body.addEventListener('click', function (e) {
            var row = e.target.closest('[data-repeater-row]');
            if (!row) { return; }
            if (e.target.closest('.js-remove')) { row.remove(); reindex(); }
            if (e.target.closest('.js-up') && row.previousElementSibling) { body.insertBefore(row, row.previousElementSibling); reindex(); }
        });
        reindex();
    });
})();
