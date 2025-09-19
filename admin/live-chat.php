<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['aid']) == 0) { 
    header('location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Live Chat | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #111827; color: #F9FAFB; }
        .chat-container {
            height: calc(100vh - 120px);
            display: flex;
        }
        .chat-list {
            width: 300px;
            background-color: #1f2937;
            overflow-y: auto;
            border-right: 1px solid #374151;
        }
        .chat-thread {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        #chat-thread-body {
            flex-grow: 1;
            padding: 1rem;
            overflow-y: auto;
            background-color: #111827;
            display: flex;
            flex-direction: column-reverse;
        }
    </style>
</head>
<body class="flex h-screen">
    <?php include_once('includes/sidebar.php');?>
    <div class="flex flex-col flex-1 w-full">
        <?php include_once('includes/navbar.php');?>
        <main class="h-full pb-16 overflow-y-auto">
            <div class="container grid px-6 mx-auto chat-container">
                <div class="chat-list">
                    </div>
                <div class="chat-thread">
                    <div id="chat-thread-body">
                        </div>
                    <form id="admin-chat-form" class="p-4 border-t border-gray-700 bg-gray-800">
                        <input type="hidden" name="session_id" id="session_id_input">
                        <div class="flex items-center">
                            <input type="text" id="admin-chat-input" placeholder="Ketik balasan..." class="flex-grow p-2 rounded-lg bg-gray-700 text-white border border-gray-600">
                            <button type="submit" class="ml-2 px-4 py-2 bg-amber-500 text-white rounded-lg">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script>
        // Kode JavaScript untuk admin akan ditambahkan di sini
        document.addEventListener('DOMContentLoaded', function() {
    const chatList = document.querySelector('.chat-list');
    const chatThreadBody = document.getElementById('chat-thread-body');
    const adminChatForm = document.getElementById('admin-chat-form');
    const adminChatInput = document.getElementById('admin-chat-input');
    const sessionIdInput = document.getElementById('session_id_input');
    
    let activeSessionId = null;

    // Fungsi untuk memuat daftar sesi chat
    function fetchChatSessions() {
        fetch('get-messages.php')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.sessions) {
                    chatList.innerHTML = '';
                    data.sessions.forEach(session => {
                        const sessionDiv = document.createElement('div');
                        sessionDiv.textContent = session.session_id;
                        sessionDiv.classList.add('cursor-pointer', 'p-4', 'border-b', 'border-gray-700', 'hover:bg-gray-700');
                        sessionDiv.onclick = () => {
                            activeSessionId = session.session_id;
                            sessionIdInput.value = activeSessionId;
                            fetchChatThread(activeSessionId);
                        };
                        chatList.appendChild(sessionDiv);
                    });
                }
            });
    }

    // Fungsi untuk memuat riwayat pesan dari sesi tertentu
    function fetchChatThread(sessionId) {
        fetch(`get-messages.php?session_id=${sessionId}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    chatThreadBody.innerHTML = '';
                    data.messages.forEach(msg => {
                        const messageDiv = document.createElement('div');
                        messageDiv.classList.add(msg.from_admin == 1 ? 'message-admin' : 'message-user');
                        messageDiv.textContent = msg.message;
                        chatThreadBody.appendChild(messageDiv);
                    });
                    chatThreadBody.scrollTop = chatThreadBody.scrollHeight;
                }
            });
    }

    // Fungsi untuk mengirim balasan dari admin
    adminChatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = adminChatInput.value;
        if (!activeSessionId || message.trim() === '') return;
        
        // Kirim pesan ke server
        fetch('send-message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `message=${encodeURIComponent(message)}&session_id=${encodeURIComponent(activeSessionId)}&from_admin=1`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                adminChatInput.value = '';
                fetchChatThread(activeSessionId); // Muat ulang percakapan
            }
        });
    });

    // Muat daftar sesi saat halaman dimuat
    fetchChatSessions();
    
    // Perbarui riwayat chat setiap 3 detik jika ada sesi yang aktif
    setInterval(() => {
        if (activeSessionId) {
            fetchChatThread(activeSessionId);
        }
    }, 3000);
});
    </script>
</body>
</html>