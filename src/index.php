<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Messenger</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="auth-container" class="container">
        <div class="form-wrapper">
            <h1>Messenger</h1>
            <div class="tabs">
                <button id="tab-login" class="active">Login</button>
                <button id="tab-register">Register</button>
            </div>

            <form id="login-form">
                <input type="text" id="login-username" placeholder="Username" required>
                <input type="password" id="login-password" placeholder="Password" required>
                <button type="submit">Log In</button>
            </form>

            <form id="register-form" style="display:none;">
                <input type="text" id="reg-username" placeholder="Choose a Username" required>
                <input type="password" id="reg-password" placeholder="Choose a Password" required>
                <button type="submit">Register</button>
            </form>
            <div id="auth-error" class="error"></div>
        </div>
    </div>

    <div id="app-container" class="container hidden">
        <div class="sidebar">
            <div class="sidebar-header">
                <span id="current-user-display"></span>
                <button id="logout-btn">Logout</button>
            </div>
            <div id="users-list" class="users-list">
                <!-- Users will be loaded here -->
            </div>
        </div>
        <div class="chat-area">
            <div id="chat-header" class="chat-header hidden">
                <span id="chat-with-name">Select a user to chat</span>
            </div>
            <div id="messages-container" class="messages-container">
                <div class="empty-state">Select a contact to start messaging</div>
            </div>
            <div id="message-input-area" class="message-input-area hidden">
                <form id="message-form">
                    <input type="text" id="message-input" placeholder="Type a message..." autocomplete="off">
                    <button type="submit">Send</button>
                </form>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
</body>
</html>
