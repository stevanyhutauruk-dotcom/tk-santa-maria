// TK Santa Maria Tarutung — interaksi Template Guest
document.addEventListener('DOMContentLoaded', function () {
    // Bayangan navbar saat halaman digulir
    var navbar = document.querySelector('.navbar-guest');
    var backToTop = document.getElementById('backToTop');
    function onScroll() {
        var y = window.scrollY || 0;
        if (navbar) navbar.classList.toggle('scrolled', y > 8);
        if (backToTop) backToTop.classList.toggle('show', y > 500);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Animasi muncul saat elemen masuk layar
    var revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(function (el) { io.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('in'); });
    }

    // Animasi angka statistik (data-count)
    var counters = document.querySelectorAll('[data-count]');
    function animateCount(el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1100, start = null;
        function step(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / duration, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID') + suffix;
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }
    if ('IntersectionObserver' in window && counters.length) {
        var cio = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) { animateCount(entry.target); cio.unobserve(entry.target); }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (el) { cio.observe(el); });
    } else {
        counters.forEach(animateCount);
    }

    // Lightbox galeri: klik foto -> modal ukuran penuh + keterangan
    var lightbox = document.getElementById('lightboxModal');
    if (lightbox) {
        var img = lightbox.querySelector('.lightbox-img');
        var caption = lightbox.querySelector('.lightbox-caption');
        document.querySelectorAll('[data-lightbox]').forEach(function (item) {
            item.addEventListener('click', function () {
                img.src = item.getAttribute('data-lightbox');
                img.alt = item.getAttribute('data-caption') || '';
                caption.textContent = item.getAttribute('data-caption') || '';
                if (window.bootstrap) new bootstrap.Modal(lightbox).show();
            });
        });
    }

    // Buka tab profil sesuai hash URL (mis. /profil#sejarah dari dropdown navbar)
    if (window.location.hash && window.bootstrap) {
        var tabBtn = document.querySelector('[data-bs-target="#tab-' + window.location.hash.substring(1) + '"]');
        if (tabBtn) new bootstrap.Tab(tabBtn).show();
    }
    document.querySelectorAll('.profile-tabs [data-bs-toggle="tab"]').forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            var id = btn.getAttribute('data-bs-target').replace('#tab-', '');
            history.replaceState(null, '', '#' + id);
        });
    });
});
