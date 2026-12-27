// TK Santa Maria Tarutung — interaksi Template Admin
document.addEventListener('DOMContentLoaded', function () {
    // Toggle sidebar (layar kecil)
    var toggle = document.getElementById('sidebarToggle');
    var backdrop = document.getElementById('sidebarBackdrop');
    if (toggle) toggle.addEventListener('click', function () { document.body.classList.toggle('sidebar-open'); });
    if (backdrop) backdrop.addEventListener('click', function () { document.body.classList.remove('sidebar-open'); });
    document.querySelectorAll('.sidebar-link').forEach(function (link) {
        link.addEventListener('click', function () { document.body.classList.remove('sidebar-open'); });
    });

    // Toast notifikasi sukses/gagal
    document.querySelectorAll('.toast-admin').forEach(function (el) {
        if (window.bootstrap) new bootstrap.Toast(el, { delay: 4500 }).show();
    });

    // Konfirmasi sebelum logout (tidak bergantung pada Bootstrap JS)
    var logoutButton = document.getElementById('logoutConfirmButton');
    var logoutForm = logoutButton ? logoutButton.closest('form') : null;
    if (logoutButton && logoutForm) {
        logoutButton.addEventListener('click', function (event) {
            event.preventDefault();
            var yakinKeluar = window.confirm('Apakah Anda yakin ingin keluar dari Panel Admin?');
            if (yakinKeluar) {
                logoutForm.submit();
            }
            // Jika memilih Batal, tidak melakukan apa pun sehingga tetap di halaman admin.
        });
    }

    // Modal konfirmasi hapus: tombol membawa action + label data
    var deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        var form = document.getElementById('deleteForm');
        var label = document.getElementById('deleteLabel');
        document.querySelectorAll('[data-delete-action]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = btn.getAttribute('data-delete-action');
                label.textContent = btn.getAttribute('data-delete-label') || 'data ini';
                if (window.bootstrap) new bootstrap.Modal(deleteModal).show();
            });
        });
    }

    // Live preview gambar saat memilih file (input[data-preview])
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        var img = document.getElementById(input.getAttribute('data-preview'));
        var nameEl = document.getElementById(input.getAttribute('data-preview') + '-name');
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;
            if (nameEl) nameEl.textContent = file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';
            if (img && file.type.indexOf('image/') === 0) {
                var reader = new FileReader();
                reader.onload = function (e) { img.src = e.target.result; img.classList.remove('d-none'); };
                reader.readAsDataURL(file);
            }
        });
    });

    // Show/hide password (halaman login)
    var togglePass = document.getElementById('togglePassword');
    var passInput = document.getElementById('password');
    if (togglePass && passInput) {
        togglePass.addEventListener('click', function () {
            var show = passInput.type === 'password';
            passInput.type = show ? 'text' : 'password';
            togglePass.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            togglePass.querySelector('.icon-eye').classList.toggle('d-none', show);
            togglePass.querySelector('.icon-eye-off').classList.toggle('d-none', !show);
            passInput.focus();
        });
    }

    // Petunjuk dinamis jenis profil pada form Kelola Profil
    var jenisSelect = document.getElementById('jenis');
    var jenisHint = document.getElementById('jenisHint');
    if (jenisSelect && jenisHint && jenisHint.dataset.hints) {
        var hints = JSON.parse(jenisHint.dataset.hints);
        function updateHint() { jenisHint.textContent = hints[jenisSelect.value] || ''; }
        jenisSelect.addEventListener('change', updateHint);
        updateHint();
    }

    // Penghitung karakter textarea
    document.querySelectorAll('textarea[data-count]').forEach(function (ta) {
        var out = document.getElementById(ta.getAttribute('data-count'));
        if (!out) return;
        function update() { out.textContent = ta.value.length.toLocaleString('id-ID') + ' karakter'; }
        ta.addEventListener('input', update);
        update();
    });
});
