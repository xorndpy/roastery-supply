{{-- Skrip tombol Bagikan (dipakai kartu produk & halaman detail). Dimuat sekali per halaman. --}}
@once
<script>
(function () {
    function toast(msg) {
        var t = document.createElement('div');
        t.setAttribute('role', 'status');
        t.textContent = msg;
        t.style.cssText = 'position:fixed;left:50%;bottom:5.5rem;transform:translateX(-50%);z-index:70;background:#1c1917;color:#fff;padding:.6rem 1rem;border-radius:999px;font-size:.875rem;box-shadow:0 8px 24px rgba(0,0,0,.25);max-width:90vw;text-align:center';
        document.body.appendChild(t);
        setTimeout(function () { t.remove(); }, 2200);
    }
    function copy(text) {
        if (navigator.clipboard && window.isSecureContext) { return navigator.clipboard.writeText(text); }
        return new Promise(function (resolve, reject) {
            var a = document.createElement('textarea');
            a.value = text; a.setAttribute('readonly', ''); a.style.cssText = 'position:fixed;opacity:0';
            document.body.appendChild(a); a.select();
            try { document.execCommand('copy') ? resolve() : reject(); } catch (e) { reject(e); } finally { a.remove(); }
        });
    }
    // Dipanggil dari tombol: data-url, data-title, data-text
    window.shareProduct = function (btn) {
        var d = { title: btn.dataset.title || document.title, text: btn.dataset.text || '', url: btn.dataset.url || location.href };
        if (navigator.share) {
            navigator.share(d).catch(function (e) { if (e && e.name !== 'AbortError') { copy(d.url).then(function () { toast('Link produk disalin'); }); } });
            return;
        }
        copy(d.url).then(function () { toast('Link produk disalin'); }, function () { window.prompt('Salin link produk:', d.url); });
    };
})();
</script>
@endonce
