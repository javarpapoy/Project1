<style>
/* CSS untuk tombol chat yang mengambang */
#chat-button {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #f59e0b; /* Warna oranye dari Tailwind */
    color: white;
    border-radius: 9999px; /* Bulat */
    padding: 1rem;
    cursor: pointer;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

/* CSS untuk jendela chat */
#chat-window {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 350px;
    height: 450px;
    background-color: #1f2937; /* Warna gelap */
    border-radius: 0.5rem;
    box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
    display: none; /* Sembunyikan secara default */
    flex-direction: column;
    z-index: 1000;
}

#chat-header {
    background-color: #111827;
    color: white;
    padding: 1rem;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top-left-radius: 0.5rem;
    border-top-right-radius: 0.5rem;
}

#chat-body {
    flex-grow: 1;
    padding: 1rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column-reverse; /* Pesan terbaru di bawah */
}

.message-user {
    background-color: #3b82f6; /* Warna biru */
    color: white;
    align-self: flex-end;
    border-radius: 0.5rem;
    padding: 0.5rem 1rem;
    margin-bottom: 0.5rem;
    max-width: 80%;
}

.message-admin {
    background-color: #f59e0b; /* Warna oranye */
    color: white;
    align-self: flex-start;
    border-radius: 0.5rem;
    padding: 0.5rem 1rem;
    margin-bottom: 0.5rem;
    max-width: 80%;
}

#chat-form {
    display: flex;
    padding: 1rem;
    border-top: 1px solid #374151;
}

#chat-input {
    flex-grow: 1;
    background-color: #4b5563;
    border: none;
    padding: 0.75rem;
    border-radius: 0.5rem;
    color: white;
}

#chat-send-btn {
    background-color: #f59e0b;
    color: white;
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 0.5rem;
    margin-left: 0.5rem;
    cursor: pointer;
}
</style>

<div id="chat-button">
    <i class="fas fa-comment-alt fa-2x"></i>
</div>

<div id="chat-window">
    <div id="chat-header">
        Live Chat
        <button id="close-chat-btn">&times;</button>
    </div>
    <div id="chat-body">
        </div>
    <form id="chat-form">
        <input type="text" id="chat-input" placeholder="Ketik pesan...">
        <button type="submit" id="chat-send-btn">Kirim</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatButton = document.getElementById('chat-button');
        const chatWindow = document.getElementById('chat-window');
        const closeChatBtn = document.getElementById('close-chat-btn');
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-input');
        const chatBody = document.getElementById('chat-body');
        
        // Fungsi untuk mengirim pesan
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const message = chatInput.value;
            if (message.trim() === '') return;

            // Kirim pesan ke server
            fetch('send-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'message=' + encodeURIComponent(message)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    chatInput.value = '';
                } else {
                    console.error('Gagal mengirim pesan');
                }
            });
        });

        // Tampilkan/sembunyikan jendela obrolan
        chatButton.addEventListener('click', () => {
            chatWindow.style.display = 'flex';
            chatButton.style.display = 'none';
        });

        closeChatBtn.addEventListener('click', () => {
            chatWindow.style.display = 'none';
            chatButton.style.display = 'block';
        });
    });
    
    document.addEventListener('DOMContentLoaded', function() {
    const chatButton = document.getElementById('chat-button');
    const chatWindow = document.getElementById('chat-window');
    const closeChatBtn = document.getElementById('close-chat-btn');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatBody = document.getElementById('chat-body');

    // Fungsi untuk memuat pesan dari server
    function fetchMessages() {
        // Ambil ID sesi dari URL jika ada
        const sessionId = "<?php echo session_id(); ?>"; 
        
        fetch(`get-messages.php?session_id=${sessionId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Kosongkan jendela chat dan muat ulang pesan
                    chatBody.innerHTML = ''; 
                    data.messages.forEach(msg => {
                        const messageDiv = document.createElement('div');
                        messageDiv.classList.add(msg.from_admin == 1 ? 'message-admin' : 'message-user');
                        messageDiv.textContent = msg.message;
                        chatBody.appendChild(messageDiv);
                    });
                    // Gulir ke bawah agar pesan terbaru terlihat
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            })
            .catch(error => console.error('Error fetching messages:', error));
    }

    // Fungsi untuk mengirim pesan
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = chatInput.value;
        if (message.trim() === '') return;

        // Kirim pesan ke server
        fetch('send-message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'message=' + encodeURIComponent(message)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                chatInput.value = '';
                fetchMessages(); // Muat ulang pesan setelah berhasil dikirim
            } else {
                console.error('Gagal mengirim pesan');
            }
        });
    });

    // Tampilkan/sembunyikan jendela obrolan
    chatButton.addEventListener('click', () => {
        chatWindow.style.display = 'flex';
        chatButton.style.display = 'none';
        fetchMessages(); // Muat pesan saat jendela dibuka
    });

    closeChatBtn.addEventListener('click', () => {
        chatWindow.style.display = 'none';
        chatButton.style.display = 'block';
    });
    
    // Perbarui pesan setiap 3 detik
    setInterval(fetchMessages, 3000);
});
</script>