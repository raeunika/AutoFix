document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('chat-widget');
    if (!root) return;

    const toggle = document.getElementById('cw-toggle');
    const panel  = document.getElementById('cw-panel');
    const closeB = document.getElementById('cw-close');
    const body   = document.getElementById('cw-body');
    const form   = document.getElementById('cw-form');
    const input  = document.getElementById('cw-input');
    const badge  = document.getElementById('cw-badge');

    const { sendUrl, fetchUrl, csrf } = root.dataset;

    let lastId = 0;
    let terbuka = false;
    let timer;

    const scrollBawah = () => { body.scrollTop = body.scrollHeight; };

    function setBadge(n) {
        badge.textContent = n > 9 ? '9+' : n;
        badge.hidden = terbuka || n <= 0;
    }

    function tambahBubble(p) {
        if (body.querySelector(`[data-id="${p.id}"]`)) return;

        body.querySelector('.cw-kosong')?.remove();

        const el = document.createElement('div');
        el.className = 'cw-bubble ' + (p.sender === 'customer' ? 'kanan' : 'kiri');
        el.dataset.id = p.id;
        el.textContent = p.pesan;
        body.appendChild(el);

        lastId = Math.max(lastId, p.id);
    }

    async function ambil() {
        try {
            const url = new URL(fetchUrl, window.location.origin);
            if (lastId) url.searchParams.set('after', lastId);
            if (terbuka) url.searchParams.set('baca', 1);

            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;

            const data = await res.json();
            data.pesan.forEach(tambahBubble);
            if (data.pesan.length && terbuka) scrollBawah();
            setBadge(terbuka ? 0 : data.unread);
        } catch (e) { /* coba lagi di polling berikutnya */ }
    }

    // lebih sering saat popup terbuka, lebih jarang saat tertutup (cuma untuk badge)
    function jadwal() {
        clearTimeout(timer);
        timer = setTimeout(async () => { await ambil(); jadwal(); }, terbuka ? 3000 : 8000);
    }

    function setTerbuka(nilai) {
        terbuka = nilai;
        panel.hidden = !nilai;
        if (nilai) {
            setBadge(0);
            ambil().then(scrollBawah);
            input.focus();
        }
        jadwal();
    }

    toggle.addEventListener('click', () => setTerbuka(!terbuka));
    closeB.addEventListener('click', () => setTerbuka(false));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const pesan = input.value.trim();
        if (!pesan) return;

        input.disabled = true;

        try {
            const res = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ pesan }),
            });

            if (!res.ok) throw new Error('Gagal mengirim pesan');

            tambahBubble(await res.json());
            input.value = '';
            scrollBawah();
        } catch (err) {
            alert(err.message);
        } finally {
            input.disabled = false;
            input.focus();
        }
    });

    ambil();   // muat riwayat + hitung unread saat halaman dibuka
    jadwal();
});