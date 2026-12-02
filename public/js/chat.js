document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.chat-page');
    if (!page) return;

    const body  = document.getElementById('chat-body');
    const form  = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const csrf  = form.querySelector('input[name="_token"]').value;

    const mySender = page.dataset.sender;   // 'customer' atau 'admin'
    const sendUrl  = page.dataset.sendUrl;
    const fetchUrl = page.dataset.fetchUrl;
    let lastId     = parseInt(page.dataset.lastId || '0', 10);

    const scrollBawah = () => { body.scrollTop = body.scrollHeight; };

    function tambahBubble(p) {
        if (body.querySelector(`[data-id="${p.id}"]`)) return; // hindari duplikat

        const el = document.createElement('div');
        el.className = 'chat-bubble ' + (p.sender === mySender ? 'bubble-kanan' : 'bubble-kiri');
        el.dataset.id = p.id;
        el.textContent = p.pesan; // textContent = aman dari XSS
        body.appendChild(el);

        lastId = Math.max(lastId, p.id);
    }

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

    async function ambilPesanBaru() {
        try {
            const res = await fetch(`${fetchUrl}?after=${lastId}`, {
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) return;

            const data = await res.json();
            if (data.length) {
                data.forEach(tambahBubble);
                scrollBawah();
            }
        } catch (e) { /* abaikan, coba lagi di polling berikutnya */ }
    }

    // data-last-id dan bubble awal sudah dirender server, jadi cukup scroll ke bawah
    scrollBawah();
    setInterval(ambilPesanBaru, 3000);
});