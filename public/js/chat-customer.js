const chatBody = document.getElementById('chat-body');
const chatForm = document.getElementById('chat-form');
const chatInput = document.getElementById('chat-input');

function scrollKeBawah() {
    chatBody.scrollTop = chatBody.scrollHeight;
}

function renderPesan(daftarPesan) {
    chatBody.innerHTML = '';
    daftarPesan.forEach(p => {
        const bubble = document.createElement('div');
        bubble.className = 'chat-bubble ' + (p.sender === 'customer' ? 'bubble-kanan' : 'bubble-kiri');
        bubble.textContent = p.pesan;
        chatBody.appendChild(bubble);
    });
    scrollKeBawah();
}

function ambilPesan() {
    fetch('/chat/ambil')
        .then(res => res.json())
        .then(data => renderPesan(data));
}

chatForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(chatForm);

    fetch('/chat/kirim', {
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