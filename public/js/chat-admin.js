const chatBody = document.getElementById('chat-body');

if (chatBody) {
    const customerId = chatBody.dataset.customerId;
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');

    function scrollKeBawah() {
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function renderPesan(daftarPesan) {
        chatBody.innerHTML = '';
        daftarPesan.forEach(p => {
            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble ' + (p.sender === 'admin' ? 'bubble-kanan' : 'bubble-kiri');
            bubble.textContent = p.pesan;
            chatBody.appendChild(bubble);
        });
        scrollKeBawah();
    }

    function ambilPesan() {
        fetch(`/admin/chat/${customerId}/ambil`)
            .then(res => res.json())
            .then(data => renderPesan(data));
    }

    chatForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(chatForm);

        fetch(`/admin/chat/${customerId}/kirim`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        }).then(() => {
            chatInput.value = '';
            ambilPesan();
        });
    });

    scrollKeBawah();
    setInterval(ambilPesan, 3000);
}