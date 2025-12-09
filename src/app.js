document.addEventListener('DOMContentLoaded', () => {
    // State
    let currentUser = null;
    let selectedContactId = null;
    let lastMessageId = 0;
    let pollingInterval = null;

    // DOM Elements
    const authContainer = document.getElementById('auth-container');
    const appContainer = document.getElementById('app-container');

    const tabLogin = document.getElementById('tab-login');
    const tabRegister = document.getElementById('tab-register');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const authError = document.getElementById('auth-error');

    const usersList = document.getElementById('users-list');
    const chatHeader = document.getElementById('chat-header');
    const chatWithName = document.getElementById('chat-with-name');
    const messagesContainer = document.getElementById('messages-container');
    const messageInputArea = document.getElementById('message-input-area');
    const messageForm = document.getElementById('message-form');
    const messageInput = document.getElementById('message-input');
    const logoutBtn = document.getElementById('logout-btn');
    const currentUserDisplay = document.getElementById('current-user-display');

    // Auth Toggling
    tabLogin.addEventListener('click', () => {
        tabLogin.classList.add('active');
        tabRegister.classList.remove('active');
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
        authError.textContent = '';
    });

    tabRegister.addEventListener('click', () => {
        tabRegister.classList.add('active');
        tabLogin.classList.remove('active');
        registerForm.style.display = 'block';
        loginForm.style.display = 'none';
        authError.textContent = '';
    });

    // Check Login Status on Load
    fetch('api/check_auth.php')
        .then(res => res.json())
        .then(data => {
            console.log('Auth check:', data);
            if (data.authenticated) {
                currentUser = { id: data.user_id, username: data.username };
                showApp();
            }
        });

    // Login
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const username = document.getElementById('login-username').value;
        const password = document.getElementById('login-password').value;

        try {
            const res = await fetch('api/login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            const data = await res.json();

            if (res.ok) {
                currentUser = data.user;
                showApp();
            } else {
                authError.textContent = data.error;
            }
        } catch (err) {
            console.error(err);
            authError.textContent = 'Connection error';
        }
    });

    // Register
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const username = document.getElementById('reg-username').value;
        const password = document.getElementById('reg-password').value;

        try {
            const res = await fetch('api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username, password })
            });
            const data = await res.json();

            if (res.ok) {
                alert('Registration successful! Please log in.');
                tabLogin.click();
            } else {
                authError.textContent = data.error;
            }
        } catch (err) {
            console.error(err);
            authError.textContent = 'Connection error';
        }
    });

    // Logout
    logoutBtn.addEventListener('click', async () => {
        await fetch('api/logout.php');
        location.reload();
    });

    function showApp() {
        console.log('Showing app...');
        authContainer.classList.add('hidden');
        appContainer.classList.remove('hidden');
        currentUserDisplay.textContent = currentUser.username;
        loadUsers();
        // Poll for new users occasionally
        setInterval(loadUsers, 10000);
    }

    async function loadUsers() {
        console.log('Loading users...');
        try {
            const res = await fetch('api/get_users.php');
            if (!res.ok) {
                console.error('Failed to load users:', res.status, res.statusText);
                return;
            }
            const data = await res.json();
            console.log('Users data:', data);

            const currentActive = document.querySelector('.user-item.active');
            const activeId = currentActive ? parseInt(currentActive.dataset.id) : null;

            usersList.innerHTML = '';
            data.users.forEach(user => {
                const div = document.createElement('div');
                div.className = 'user-item';
                div.textContent = user.username;
                div.dataset.id = user.id;
                if (user.id === activeId) div.classList.add('active');

                div.addEventListener('click', () => selectUser(user.id, user.username));
                usersList.appendChild(div);
            });
        } catch (err) {
            console.error('Error loading users:', err);
        }
    }

    function selectUser(id, username) {
        console.log('Selected user:', id, username);
        selectedContactId = id;
        lastMessageId = 0;

        // Update UI
        document.querySelectorAll('.user-item').forEach(el => el.classList.remove('active'));
        const userEl = document.querySelector(`.user-item[data-id="${id}"]`);
        if (userEl) userEl.classList.add('active');

        chatHeader.classList.remove('hidden');
        messageInputArea.classList.remove('hidden');
        chatWithName.textContent = username;
        messagesContainer.innerHTML = ''; // Clear current messages

        loadMessages();

        if (pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(loadMessages, 3000); // Poll every 3 seconds
    }

    async function loadMessages() {
        if (!selectedContactId) return;

        try {
            const res = await fetch(`api/get_messages.php?contact_id=${selectedContactId}&last_id=${lastMessageId}`);
            const data = await res.json();

            if (data.messages && data.messages.length > 0) {
                // Remove empty state if exists
                const emptyState = document.querySelector('.empty-state');
                if (emptyState) emptyState.remove();

                data.messages.forEach(msg => {
                    const div = document.createElement('div');
                    div.className = `message ${msg.sender_id == currentUser.id ? 'sent' : 'received'}`;
                    div.textContent = msg.message;
                    messagesContainer.appendChild(div);
                    lastMessageId = Math.max(lastMessageId, msg.id);
                });

                // Scroll to bottom
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        } catch (err) {
            console.error(err);
        }
    }

    // Send Message
    messageForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = messageInput.value.trim();
        if (!message || !selectedContactId) return;

        try {
            const res = await fetch('api/send_message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ receiver_id: selectedContactId, message })
            });

            if (res.ok) {
                messageInput.value = '';
                loadMessages(); // Load immediately
            }
        } catch (err) {
            console.error(err);
        }
    });
});
