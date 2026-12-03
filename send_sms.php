<?php
require_once __DIR__ . "/auth_guard.php";
require_once __DIR__ . "/db_config.php";
?>
<!doctype html>
<html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Send SMS</title>
  <meta name="theme-color" content="#6366f1">
  <link rel="manifest" href="manifest.json">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
        body {
            box-sizing: border-box;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #f8fafc;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --accent-color: #6366f1;
            --accent-hover: #4f46e5;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        body.dark-theme {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.5);
        }

        html, body {
            height: 100%;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        .container {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: var(--bg-secondary);
            padding: 16px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header h1 {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .theme-toggle {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background 0.2s;
            color: var(--text-primary);
        }

        .theme-toggle:hover {
            background: var(--bg-primary);
        }

        /* Content Area */
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            padding-bottom: 80px;
        }

        /* Search Section */
        .search-section {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-primary);
        }

        .search-box {
            position: relative;
            margin-bottom: 12px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 40px 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 15px;
            background: var(--bg-primary);
            color: var(--text-primary);
            transition: border-color 0.2s;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
        }

        .user-results {
            max-height: 250px;
            overflow-y: auto;
            display: none;
        }

        .user-results.show {
            display: block;
        }

        .user-item {
            padding: 12px;
            background: var(--bg-primary);
            border: 2px solid var(--border-color);
            border-radius: 10px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .user-item:hover {
            border-color: var(--accent-color);
            background: var(--bg-secondary);
        }

        .user-item.selected {
            border-color: var(--accent-color);
            background: var(--accent-color);
            color: white;
        }

        .user-item.selected .user-mobile,
        .user-item.selected .user-sim {
            color: rgba(255, 255, 255, 0.9);
        }

        .user-name {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-mobile {
            color: var(--text-secondary);
            font-size: 13px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .user-sim {
            color: var(--text-secondary);
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Selected User Display */
        .selected-user-display {
            display: none;
            background: linear-gradient(135deg, var(--accent-color), var(--accent-hover));
            color: white;
            padding: 16px;
            border-radius: 12px;
            margin-top: 12px;
        }

        .selected-user-display.show {
            display: block;
        }

        .selected-user-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .selected-user-name {
            font-size: 17px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .clear-selection-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .clear-selection-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .selected-user-info {
            font-size: 14px;
            opacity: 0.95;
        }

        .selected-user-info div {
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form Section */
        .form-section {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .radio-group {
            display: flex;
            gap: 12px;
        }

        .radio-option {
            flex: 1;
            position: relative;
        }

        .radio-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .radio-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            background: var(--bg-primary);
            border: 2px solid var(--border-color);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 14px;
        }

        .radio-option input[type="radio"]:checked + .radio-label {
            background: var(--accent-color);
            border-color: var(--accent-color);
            color: white;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .form-input:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.5;
        }
.id-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 8px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: #fef08a;
    color: #854d0e;
    border: 1px solid #facc15;
    margin-right: 6px;
}

        .char-counter {
            text-align: right;
            font-size: 12px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .char-counter.warning {
            color: var(--warning-color);
        }

        .char-counter.danger {
            color: var(--danger-color);
        }

        .send-btn {
            width: 100%;
            padding: 14px;
            background: var(--success-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .send-btn:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .send-btn:active:not(:disabled) {
            transform: translateY(0);
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg-secondary);
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-around;
            padding: 8px 0 max(8px, env(safe-area-inset-bottom));
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.2s;
            cursor: pointer;
        }

        .nav-item.active {
            color: var(--accent-color);
        }

        .nav-icon {
            font-size: 20px;
        }

        .nav-label {
            font-size: 11px;
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 12px;
            opacity: 0.5;
        }

        .empty-state-text {
            font-size: 14px;
        }

        .info-box {
            background: #dbeafe;
            color: #1e40af;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        body.dark-theme .info-box {
            background: #1e3a8a;
            color: #93c5fd;
        }

        .info-icon {
            flex-shrink: 0;
            margin-top: 2px;
        }
    </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
  <script src="/_sdk/element_sdk.js" type="text/javascript"></script>
  <script src="https://cdn.tailwindcss.com" type="text/javascript"></script>
 </head>
  <body class="dark-theme">
  <div class="container"><!-- Header -->
   <header class="header">
    <h1><i class="fas fa-paper-plane"></i> Send SMS</h1><button class="theme-toggle" onclick="toggleTheme()"> <i class="fas fa-sun"></i> </button>
   </header><!-- Content Area -->
   <main class="content"><!-- User Search Section -->
    <div class="search-section">
     <div class="section-title"><i class="fas fa-user-friends"></i> Select User
     </div>
     <div class="search-box"><input type="text" id="userSearch" placeholder="Search by name or mobile number..." oninput="searchUsers()"> <span class="search-icon"><i class="fas fa-search"></i></span>
     </div><!-- User Results -->
     <div class="user-results" id="userResults"><!-- Results will be dynamically inserted here -->
     </div><!-- Selected User Display -->
     <div class="selected-user-display" id="selectedUserDisplay">
      <div class="selected-user-header">
       document.getElementById('selectedUserName').innerHTML =
    `<span class="id-pill">ID ${selectedUser.id}</span> ${selectedUser.fullname}`;
<button class="clear-selection-btn" onclick="clearSelection()"> <i class="fas fa-times"></i> Clear </button>
      </div>
      <div class="selected-user-info">
       <div><i class="fas fa-mobile-alt"></i> <span id="selectedUserMobile"></span>
       </div>
       <div><i class="fas fa-sim-card"></i> <span>SIM 1: <span id="selectedUserSim1"></span></span>
       </div>
       <div><i class="fas fa-sim-card"></i> <span>SIM 2: <span id="selectedUserSim2"></span></span>
       </div>
      </div>
     </div>
    </div><!-- SMS Form Section -->
    <div class="form-section">
     <div class="section-title"><i class="fas fa-envelope"></i> Message Details
     </div>
     <div class="info-box"><i class="fas fa-info-circle info-icon"></i> <span>Select a user above to send SMS. The message will be queued and sent from their device.</span>
     </div>
     <form id="smsForm" onsubmit="sendSms(event)"><!-- SIM Selection -->
      <div class="form-group"><label class="form-label"> <i class="fas fa-sim-card"></i> Send From SIM </label>
       <div class="radio-group">
        <div class="radio-option"><input type="radio" id="sim1" name="sim" value="1" checked> <label for="sim1" class="radio-label"> <i class="fas fa-sim-card"></i> SIM 1 </label>
        </div>
        <div class="radio-option"><input type="radio" id="sim2" name="sim" value="2"> <label for="sim2" class="radio-label"> <i class="fas fa-sim-card"></i> SIM 2 </label>
        </div>
       </div>
      </div><!-- Recipient -->
      <div class="form-group"><label class="form-label" for="recipient"> <i class="fas fa-user"></i> Recipient Number </label> <input type="tel" id="recipient" class="form-input" placeholder="Enter recipient mobile number" pattern="[0-9]{10}" required>
      </div><!-- SMS Content -->
      <div class="form-group"><label class="form-label" for="smsContent"> <i class="fas fa-comment-dots"></i> Message Content </label> <textarea id="smsContent" class="form-textarea" placeholder="Type your message here..." maxlength="1000" oninput="updateCharCounter()" required></textarea>
       <div class="char-counter" id="charCounter">
        0 / 1000 characters
       </div>
      </div><!-- Send Button --> <button type="submit" class="send-btn" id="sendBtn" disabled> <i class="fas fa-paper-plane"></i> Send SMS to Queue </button>
     </form>
    </div>
   </main><!-- Bottom Navigation -->
<nav class="bottom-nav">
    <a href="index.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-home"></i></span>
        <span class="nav-label">Home</span>
    </a>
    <a href="sms.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-comments"></i></span>
        <span class="nav-label">SMS</span>
    </a>
    <a href="send_sms.php" class="nav-item active">
        <span class="nav-icon"><i class="fas fa-paper-plane"></i></span>
        <span class="nav-label">Send</span>
    </a>
    <a href="settings.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-cog"></i></span>
        <span class="nav-label">Settings</span>
    </a>
</nav>
  </div>
  <script>

        let usersData = [];
        let selectedUser = null;

        // Theme toggle
        function toggleTheme() {
            document.body.classList.toggle('dark-theme');
            const themeIcon = document.querySelector('.theme-toggle i');
            themeIcon.className = document.body.classList.contains('dark-theme') ? 'fas fa-sun' : 'fas fa-moon';
        }

        // Search users (from backend)
function searchUsers() {
    const inputEl = document.getElementById('userSearch');
    const rawInput = inputEl.value;
    const resultsContainer = document.getElementById('userResults');

    const trimmed = rawInput.trim();

    if (trimmed === '') {
        resultsContainer.innerHTML = '';
        resultsContainer.classList.remove('show');
        return;
    }

    const isNumeric = /^\d+$/.test(trimmed);
    const endsWithSpace = rawInput.endsWith(' ');

    const payload = {
        q: trimmed,
        mode: (isNumeric && endsWithSpace) ? 'id_first' : 'normal'
    };

    fetch('/cclimit1/api/search_users.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        usersData = Array.isArray(data) ? data : [];

        if (!usersData.length) {
            resultsContainer.innerHTML = `
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="fas fa-user-slash"></i></div>
                    <p class="empty-state-text">No users found</p>
                </div>
            `;
            resultsContainer.classList.add('show');
            return;
        }

        resultsContainer.innerHTML = usersData.map(user => `
            <div class="user-item" onclick="selectUser(${user.id})">
                <div class="user-name">
                    <span class="id-pill">
                        <i class="fas fa-id-badge"></i> ID ${user.id}
                    </span>
                    ${user.fullname}
                </div>
                <div class="user-mobile">
                    <i class="fas fa-mobile-alt"></i> ${user.mobilenumber}
                </div>
                <div class="user-sim">
                    SIM1: ${user.sim1number} | SIM2: ${user.sim2number}
                </div>
            </div>
        `).join('');

        resultsContainer.classList.add('show');
    })
    .catch(() => {
        resultsContainer.innerHTML = `
            <div class="empty-state">
                <p class="empty-state-text">Failed to load users</p>
            </div>
        `;
        resultsContainer.classList.add('show');
    });
}


        // Select user
        function selectUser(userId) {
            selectedUser = usersData.find(u => u.id === userId);
            
            if (selectedUser) {
                // Update selected user display
                document.getElementById('selectedUserName').textContent = selectedUser.fullname;
                document.getElementById('selectedUserMobile').textContent = selectedUser.mobilenumber;
                document.getElementById('selectedUserSim1').textContent = selectedUser.sim1number;
                document.getElementById('selectedUserSim2').textContent = selectedUser.sim2number;
                document.getElementById('selectedUserDisplay').classList.add('show');

                // Hide search results
                document.getElementById('userResults').classList.remove('show');
                document.getElementById('userSearch').value = '';

                // Enable send button
                updateSendButtonState();

                // Show toast
                showToast(`Selected: ${selectedUser.fullname}`, 'success');
            }
        }

        // Clear selection
        function clearSelection() {
            selectedUser = null;
            document.getElementById('selectedUserDisplay').classList.remove('show');
            document.getElementById('sendBtn').disabled = true;
            showToast('User selection cleared', 'warning');
        }

        // Update character counter
        function updateCharCounter() {
            const content = document.getElementById('smsContent').value;
            const length = content.length;
            const counter = document.getElementById('charCounter');
            
            counter.textContent = `${length} / 1000 characters`;
            
            if (length > 900) {
                counter.classList.add('danger');
                counter.classList.remove('warning');
            } else if (length > 700) {
                counter.classList.add('warning');
                counter.classList.remove('danger');
            } else {
                counter.classList.remove('warning', 'danger');
            }

            updateSendButtonState();
        }

        // Update send button state
        function updateSendButtonState() {
            const sendBtn = document.getElementById('sendBtn');
            const recipient = document.getElementById('recipient').value;
            const content = document.getElementById('smsContent').value;
            
            sendBtn.disabled = !(selectedUser && recipient.length === 10 && content.trim().length > 0);
        }

        // Listen to recipient input
        document.getElementById('recipient').addEventListener('input', updateSendButtonState);

        // Send SMS
// Send SMS
function sendSms(event) {
    event.preventDefault();

    if (!selectedUser) {
        showToast('Please select a user first', 'danger');
        return;
    }

    const sendFromSim = document.querySelector('input[name="sim"]:checked').value;
    const sendTo = document.getElementById('recipient').value;
    const smsContent = document.getElementById('smsContent').value;

    // Prepare payload for backend
const payload = {
    device_id: selectedUser.id,   // APPLICATION ID
    send_from_sim: parseInt(sendFromSim, 10),
    send_to: sendTo,
    sms_content: smsContent
};


    const sendBtn = document.getElementById('sendBtn');
    const originalText = sendBtn.innerHTML;

    // Show loading state
    sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    sendBtn.disabled = true;

    fetch('/cclimit1/api/send_sms_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.success) {
            showToast('SMS queued successfully!', 'success');

            // Reset form
            document.getElementById('smsForm').reset();
            document.getElementById('smsContent').value = '';
            updateCharCounter();
        } else {
            showToast(resp.message || 'Failed to queue SMS', 'danger');
        }
    })
    .catch(() => {
        showToast('Failed to queue SMS', 'danger');
    })
    .finally(() => {
        sendBtn.innerHTML = originalText;
        updateSendButtonState();
    });
}


        // Toast notification
        function showToast(message, type = 'success') {
            const colors = {
                success: 'var(--success-color)',
                danger: 'var(--danger-color)',
                warning: 'var(--warning-color)',
                info: 'var(--accent-color)'
            };

            const icons = {
                success: 'fa-check-circle',
                danger: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };
            
            const toast = document.createElement('div');
            toast.innerHTML = `<i class="fas ${icons[type]}"></i> ${message}`;
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: ${colors[type]};
                color: white;
                padding: 12px 24px;
                border-radius: 8px;
                z-index: 10000;
                display: flex;
                align-items: center;
                gap: 8px;
                box-shadow: var(--shadow-lg);
                animation: slideDown 0.3s ease-out;
                max-width: 90%;
            `;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.animation = 'slideUp 0.3s ease-out';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Add animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideDown {
                from {
                    transform: translateX(-50%) translateY(-100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(-50%) translateY(0);
                    opacity: 1;
                }
            }
            @keyframes slideUp {
                from {
                    transform: translateX(-50%) translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(-50%) translateY(-100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9a9a4f14b5a8594e',t:'MTc2NTAwODY0OC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>