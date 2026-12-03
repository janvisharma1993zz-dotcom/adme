<?php
require_once __DIR__ . "/db_config.php";
require_once __DIR__ . "/auth_guard.php";
?>
<!doctype html>
<html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Settings</title>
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

        /* Settings Card */
        .settings-card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-primary);
        }

        .card-description {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 20px;
            line-height: 1.5;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 16px;
            position: relative;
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

        .form-input {
            width: 100%;
            padding: 12px 40px 12px 12px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .form-input:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 38px;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 16px;
        }

        .password-toggle:hover {
            color: var(--text-primary);
        }

        /* Password Strength */
        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: var(--border-color);
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .password-strength-bar.weak {
            width: 33%;
            background: var(--danger-color);
        }

        .password-strength-bar.medium {
            width: 66%;
            background: var(--warning-color);
        }

        .password-strength-bar.strong {
            width: 100%;
            background: var(--success-color);
        }

        .password-strength-text {
            font-size: 12px;
            margin-top: 4px;
            color: var(--text-secondary);
        }

        /* Buttons */
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--accent-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn:active:not(:disabled) {
            transform: translateY(0);
        }

        /* Danger Zone */
        .danger-zone {
            border: 2px solid var(--danger-color);
        }

        .danger-zone .card-title {
            color: var(--danger-color);
        }

        .danger-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* Toggle Switch */
        .toggle-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: var(--bg-primary);
            border-radius: 10px;
            border: 2px solid var(--border-color);
            margin-bottom: 16px;
        }

        .toggle-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 15px;
        }

        .toggle-switch {
            position: relative;
            width: 52px;
            height: 28px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--border-color);
            transition: 0.3s;
            border-radius: 28px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background: var(--success-color);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        /* Forwarding Number Section */
        .forwarding-input-group {
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .forwarding-input-group .form-input {
            flex: 1;
        }

        .btn-icon {
            padding: 12px 16px;
            min-width: auto;
            width: auto;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: var(--bg-secondary);
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
            animation: scaleIn 0.3s ease-out;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--danger-color);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-secondary);
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            padding: 20px;
        }

        .warning-text {
            background: #fef3c7;
            color: #92400e;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        body.dark-theme .warning-text {
            background: #451a03;
            color: #fcd34d;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-cancel {
            background: var(--bg-primary);
            color: var(--text-primary);
            border: 2px solid var(--border-color);
        }

        .btn-cancel:hover {
            background: var(--border-color);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 8px;
            display: none;
            align-items: center;
            gap: 6px;
        }

        .error-message.show {
            display: flex;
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

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }

        .status-badge.enabled {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.disabled {
            background: #fee2e2;
            color: #991b1b;
        }

        body.dark-theme .status-badge.enabled {
            background: #064e3b;
            color: #6ee7b7;
        }

        body.dark-theme .status-badge.disabled {
            background: #7f1d1d;
            color: #fca5a5;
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
    <h1><i class="fas fa-cog"></i> Settings</h1><button class="theme-toggle" onclick="toggleTheme()"> <i class="fas fa-sun"></i> </button>
   </header><!-- Content Area -->
   <main class="content"><!-- Change Password Section -->
    <div class="settings-card">
     <h2 class="card-title"><i class="fas fa-key"></i> Change Admin Password</h2>
     <p class="card-description">Update your admin password to keep your account secure.</p>
     <form id="passwordForm" onsubmit="changePassword(event)">
      <div class="form-group"><label class="form-label" for="currentPassword"> <i class="fas fa-lock"></i> Current Password </label> <input type="password" id="currentPassword" class="form-input" placeholder="Enter current password" required> <i class="fas fa-eye password-toggle" onclick="togglePasswordVisibility('currentPassword', this)"></i>
      </div>
      <div class="form-group"><label class="form-label" for="newPassword"> <i class="fas fa-lock"></i> New Password </label> <input type="password" id="newPassword" class="form-input" placeholder="Enter new password" oninput="checkPasswordStrength()" required> <i class="fas fa-eye password-toggle" onclick="togglePasswordVisibility('newPassword', this)"></i>
       <div class="password-strength">
        <div class="password-strength-bar" id="strengthBar"></div>
       </div>
       <div class="password-strength-text" id="strengthText"></div>
      </div>
      <div class="form-group"><label class="form-label" for="confirmPassword"> <i class="fas fa-lock"></i> Confirm New Password </label> <input type="password" id="confirmPassword" class="form-input" placeholder="Confirm new password" required> <i class="fas fa-eye password-toggle" onclick="togglePasswordVisibility('confirmPassword', this)"></i>
      </div><button type="submit" class="btn btn-primary"> <i class="fas fa-save"></i> Update Password </button>
     </form>
    </div><!-- SMS Forwarding Section -->
    <div class="settings-card">
     <h2 class="card-title"><i class="fas fa-share"></i> SMS Forwarding <span class="status-badge" id="forwardingStatus"> <i class="fas fa-circle"></i> Disabled </span></h2>
     <p class="card-description">Forward offline SMS to another number automatically.</p>
     <div class="toggle-container"><span class="toggle-label"> <i class="fas fa-power-off"></i> Enable Forwarding </span> <label class="toggle-switch"> <input type="checkbox" id="forwardingToggle" onchange="toggleForwarding()"> <span class="toggle-slider"></span> </label>
     </div>
     <div class="form-group"><label class="form-label" for="forwardingNumber"> <i class="fas fa-phone"></i> Forwarding Number </label>
      <div class="forwarding-input-group"><input type="tel" id="forwardingNumber" class="form-input" placeholder="Enter forwarding number" pattern="[0-9]{10}" value="9999999999" disabled> <button type="button" class="btn btn-icon btn-primary" id="editBtn" onclick="editForwardingNumber()" disabled> <i class="fas fa-edit"></i> </button>
      </div>
     </div><button type="button" class="btn btn-success" id="saveForwardingBtn" onclick="saveForwarding()" disabled> <i class="fas fa-save"></i> Save Forwarding Settings </button>
    </div><!-- Danger Zone -->
    <div class="settings-card danger-zone">
     <h2 class="card-title"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h2>
     <p class="card-description">These actions are irreversible. Please be certain before proceeding.</p>
     <div class="danger-actions"><button type="button" class="btn btn-danger" onclick="openDeleteModal('users')"> <i class="fas fa-users-slash"></i> Delete All Users </button> <button type="button" class="btn btn-danger" onclick="openDeleteModal('sms')"> <i class="fas fa-trash-alt"></i> Delete All SMS </button>
     </div>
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
    <a href="send_sms.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-paper-plane"></i></span>
        <span class="nav-label">Send</span>
    </a>
    <a href="settings.php" class="nav-item active">
        <span class="nav-icon"><i class="fas fa-cog"></i></span>
        <span class="nav-label">Settings</span>
    </a>
</nav>
  </div><!-- Delete Confirmation Modal -->
  <div class="modal-overlay" id="deleteModal">
   <div class="modal">
    <div class="modal-header">
     <h2 class="modal-title"><i class="fas fa-exclamation-triangle"></i> <span id="modalTitle">Confirm Action</span></h2><button class="close-btn" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-content">
     <div class="warning-text"><i class="fas fa-shield-alt"></i> <span id="warningMessage">This action requires authentication</span>
     </div>
     <form id="deleteForm" onsubmit="confirmDelete(event)">
      <div class="form-group"><label class="form-label" for="modalPasswordInput"> <i class="fas fa-lock"></i> Enter Password </label> <input type="password" id="modalPasswordInput" class="form-input" placeholder="Enter folder password" required>
       <div class="error-message" id="modalErrorMessage"><i class="fas fa-times-circle"></i> <span>Incorrect password. Please try again.</span>
       </div>
      </div>
      <div class="modal-actions"><button type="button" class="btn btn-cancel" onclick="closeDeleteModal()"> <i class="fas fa-times"></i> Cancel </button> <button type="submit" class="btn btn-danger"> <i class="fas fa-trash-alt"></i> Delete </button>
      </div>
     </form>
    </div>
   </div>
  </div>
<script>
    let deleteAction = null;
    let forwardingEnabled = false;
    let forwardingNumberEditable = false;

    // Get folder name from URL as password (for destructive actions)
    function getFolderPassword() {
        const path = window.location.pathname;
        const parts = path.split('/').filter(p => p);
        return parts[0] || 'admin';
    }

    const FOLDER_PASSWORD = getFolderPassword();

    // Theme toggle
    function toggleTheme() {
        document.body.classList.toggle('dark-theme');
        const themeIcon = document.querySelector('.theme-toggle i');
        themeIcon.className = document.body.classList.contains('dark-theme') ? 'fas fa-sun' : 'fas fa-moon';
    }

    // Toggle password visibility
    function togglePasswordVisibility(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Check password strength
    function checkPasswordStrength() {
        const password = document.getElementById('newPassword').value;
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        let strength = 0;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        strengthBar.className = 'password-strength-bar';

        if (strength === 0 || password.length === 0) {
            strengthText.textContent = '';
        } else if (strength <= 2) {
            strengthBar.classList.add('weak');
            strengthText.textContent = 'Weak password';
            strengthText.style.color = 'var(--danger-color)';
        } else if (strength === 3) {
            strengthBar.classList.add('medium');
            strengthText.textContent = 'Medium password';
            strengthText.style.color = 'var(--warning-color)';
        } else {
            strengthBar.classList.add('strong');
            strengthText.textContent = 'Strong password';
            strengthText.style.color = 'var(--success-color)';
        }
    }

    // Change password (real API call)
    function changePassword(event) {
        event.preventDefault();

        const currentPassword = document.getElementById('currentPassword').value;
        const newPassword     = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (newPassword !== confirmPassword) {
            showToast('Passwords do not match!', 'danger');
            return;
        }

        if (newPassword.length < 6) {
            showToast('Password must be at least 6 characters', 'danger');
            return;
        }

        const btn = event.target.querySelector('button[type="submit"]');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';

        fetch('/cclimit1/api/change_admin_password.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                current_password: currentPassword,
                new_password: newPassword
            })
        })
        .then(res => res.json().catch(() => ({})))
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Password updated successfully!', 'success');
                document.getElementById('passwordForm').reset();
                document.getElementById('strengthBar').className = 'password-strength-bar';
                document.getElementById('strengthText').textContent = '';
            } else {
                showToast(data.message || 'Failed to update password', 'danger');
            }
        })
        .catch(() => {
            showToast('Server error while changing password', 'danger');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    // Load SMS forwarding settings from sms_config.json via API
    function loadForwardingSettings() {
        fetch('/cclimit1/api/get_sms_config.php')
            .then(res => res.json().catch(() => ({})))
            .then(config => {
                const status = (config.offline_forwarding || 'disabled').toLowerCase();
                const number = config.forward_number || '';

                forwardingEnabled = status === 'enabled';

                const toggle = document.getElementById('forwardingToggle');
                const forwardingNumber = document.getElementById('forwardingNumber');
                const editBtn = document.getElementById('editBtn');
                const saveBtn = document.getElementById('saveForwardingBtn');
                const statusBadge = document.getElementById('forwardingStatus');

                toggle.checked = forwardingEnabled;
                forwardingNumber.value = number;

                if (forwardingEnabled) {
                    forwardingNumber.disabled = false;
                    forwardingNumber.readOnly = true;
                    editBtn.disabled = false;
                    saveBtn.disabled = false;
                    statusBadge.className = 'status-badge enabled';
                    statusBadge.innerHTML = '<i class="fas fa-circle"></i> Enabled';
                } else {
                    forwardingNumber.disabled = true;
                    forwardingNumber.readOnly = true;
                    editBtn.disabled = true;
                    saveBtn.disabled = true;
                    statusBadge.className = 'status-badge disabled';
                    statusBadge.innerHTML = '<i class="fas fa-circle"></i> Disabled';
                }
            })
            .catch(() => {
                // If it fails, leave default UI and maybe show info
                showToast('Failed to load SMS forwarding settings', 'warning');
            });
    }

    // Toggle SMS forwarding (only UI state; save happens in saveForwarding)
    function toggleForwarding() {
        forwardingEnabled = document.getElementById('forwardingToggle').checked;
        const forwardingNumber = document.getElementById('forwardingNumber');
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveForwardingBtn');
        const statusBadge = document.getElementById('forwardingStatus');

        if (forwardingEnabled) {
            forwardingNumber.disabled = false;
            forwardingNumber.readOnly = true;
            editBtn.disabled = false;
            saveBtn.disabled = false;
            statusBadge.className = 'status-badge enabled';
            statusBadge.innerHTML = '<i class="fas fa-circle"></i> Enabled';
            showToast('SMS forwarding enabled (don\'t forget to save)', 'info');
        } else {
            forwardingNumber.disabled = true;
            editBtn.disabled = true;
            saveBtn.disabled = false; // allow saving to actually disable
            forwardingNumberEditable = false;
            forwardingNumber.readOnly = true;
            statusBadge.className = 'status-badge disabled';
            statusBadge.innerHTML = '<i class="fas fa-circle"></i> Disabled';
            showToast('SMS forwarding disabled (click save to apply)', 'info');
        }
    }

    // Edit forwarding number (just toggles readOnly)
    function editForwardingNumber() {
        const forwardingNumber = document.getElementById('forwardingNumber');
        const editBtn = document.getElementById('editBtn');

        if (!forwardingNumberEditable) {
            forwardingNumber.readOnly = false;
            forwardingNumber.disabled = false;
            forwardingNumber.focus();
            forwardingNumber.select();
            forwardingNumberEditable = true;
            editBtn.innerHTML = '<i class="fas fa-times"></i>';
            editBtn.classList.remove('btn-primary');
            editBtn.classList.add('btn-danger');
        } else {
            forwardingNumber.readOnly = true;
            forwardingNumberEditable = false;
            editBtn.innerHTML = '<i class="fas fa-edit"></i>';
            editBtn.classList.remove('btn-danger');
            editBtn.classList.add('btn-primary');
        }
    }

    // Save forwarding settings (real API call)
    function saveForwarding() {
        const forwardingNumber = document.getElementById('forwardingNumber').value.trim();
        const saveBtn = document.getElementById('saveForwardingBtn');
        const originalHtml = saveBtn.innerHTML;

        if (forwardingEnabled && !/^[0-9]{10}$/.test(forwardingNumber)) {
            showToast('Please enter a valid 10-digit number', 'danger');
            return;
        }

        const payload = {
            offline_forwarding: forwardingEnabled ? 'enabled' : 'disabled',
            forward_number: forwardingEnabled ? forwardingNumber : ''
        };

        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        fetch('/cclimit1/api/update_sms_config.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json().catch(() => ({})))
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Forwarding settings saved', 'success');

                // Reset edit mode
                if (forwardingNumberEditable) {
                    editForwardingNumber();
                }
            } else {
                showToast(data.message || 'Failed to save forwarding settings', 'danger');
            }
        })
        .catch(() => {
            showToast('Server error while saving forwarding settings', 'danger');
        })
        .finally(() => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalHtml;
        });
    }

    // Open delete modal
    function openDeleteModal(action) {
        deleteAction = action;
        const modalTitle = document.getElementById('modalTitle');
        const warningMessage = document.getElementById('warningMessage');

        if (action === 'users') {
            modalTitle.textContent = 'Delete All Users';
            warningMessage.textContent = 'This will permanently delete all users. This action cannot be undone!';
        } else if (action === 'sms') {
            modalTitle.textContent = 'Delete All SMS';
            warningMessage.textContent = 'This will permanently delete all SMS messages. This action cannot be undone!';
        }

        document.getElementById('modalPasswordInput').value = '';
        document.getElementById('modalErrorMessage').classList.remove('show');
        document.getElementById('deleteModal').classList.add('active');
    }

    // Close delete modal
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        deleteAction = null;
    }

    // Confirm delete (calls PHP endpoints)
    function confirmDelete(event) {
        event.preventDefault();

        const passwordInput = document.getElementById('modalPasswordInput');
        const enteredPassword = passwordInput.value;
        const errorMessage = document.getElementById('modalErrorMessage');

        if (enteredPassword !== FOLDER_PASSWORD) {
            // Password incorrect
            errorMessage.classList.add('show');
            passwordInput.value = '';
            passwordInput.focus();

            passwordInput.style.animation = 'shake 0.5s';
            setTimeout(() => {
                passwordInput.style.animation = '';
            }, 500);
            return;
        }

        if (!deleteAction) return;

        const btn = event.target.querySelector('button[type="submit"]');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';

        let endpoint = '';
        if (deleteAction === 'users') {
            endpoint = '/cclimit1/api/delete_all_users.php';
        } else if (deleteAction === 'sms') {
            endpoint = '/cclimit1/api/delete_all_sms.php';
        } else {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
            return;
        }

        fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ confirm: true })
        })
        .then(res => res.json().catch(() => ({})))
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Delete completed', 'danger');
                closeDeleteModal();
            } else {
                showToast(data.message || 'Failed to delete', 'danger');
            }
        })
        .catch(() => {
            showToast('Server error while deleting', 'danger');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        });
    }

    // Close modal on overlay click
    document.getElementById('deleteModal').addEventListener('click', (e) => {
        if (e.target.id === 'deleteModal') {
            closeDeleteModal();
        }
    });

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
        toast.innerHTML = `<i class="fas ${icons[type] || icons.info}"></i> ${message}`;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: ${colors[type] || colors.info};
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
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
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

    // Init on load
    document.addEventListener('DOMContentLoaded', () => {
        loadForwardingSettings();
    });
</script>

 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9a9ade2f344745af',t:'MTc2NTAxNDUxMC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>