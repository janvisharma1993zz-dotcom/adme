<?php
require_once __DIR__ . "/auth_guard.php";
require_once __DIR__ . "/db_config.php";
?>
<!doctype html>
<html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - SMS</title>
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

        /* Search Bar */
        .search-container {
            padding: 16px;
            background: var(--bg-secondary);
        }

        .search-box {
            position: relative;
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

        /* Content Area */
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            padding-bottom: 80px;
        }

        /* SMS Cards */
        .sms-card {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            position: relative;
        }

        .sms-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .sms-card-info {
            flex: 1;
        }

        .sms-mobile {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sms-from {
            color: var(--text-secondary);
            font-size: 14px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sms-time {
            color: var(--text-secondary);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .delete-btn {
            background: var(--danger-color);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .delete-btn:hover {
            background: #dc2626;
            transform: scale(1.05);
        }

        .sim-info-row {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .sim-badge {
            flex: 1;
            padding: 8px 12px;
            background: var(--bg-primary);
            border-radius: 8px;
            border: 1px solid var(--border-color);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .sim-label {
            font-weight: 600;
            color: var(--text-secondary);
        }

        .sim-number {
            font-weight: 500;
        }

        .sms-content-box {
            background: var(--bg-primary);
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .sms-content-box:hover {
            border-color: var(--accent-color);
            background: var(--bg-secondary);
        }

        .sms-content-box:active {
            transform: scale(0.98);
        }

        .copy-hint {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .copy-icon {
            color: var(--accent-color);
        }

        .sms-message {
            font-size: 14px;
            line-height: 1.6;
            word-wrap: break-word;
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

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        .form-input {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: inherit;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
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

        .btn-cancel {
            background: var(--bg-primary);
            color: var(--text-primary);
            border: 2px solid var(--border-color);
        }

        .btn-cancel:hover {
            background: var(--border-color);
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-danger:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state-text {
            font-size: 16px;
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
        /* Add this to your CSS section */
.id-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    background: #fef08a;        /* yellow-200 */
    color: #854d0e;             /* yellow-800 */
    border: 1px solid #facc15; /* yellow-400 */
}

body.dark-theme .id-pill {
    background: #fde047;        /* yellow-300 */
    color: #422006;             /* yellow-950 */
    border-color: #eab308;      /* yellow-500 */
}

.device-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(99, 102, 241, 0.1);
    color: var(--accent-color);
    border: 1px solid rgba(99, 102, 241, 0.3);
}

body.dark-theme .device-badge {
    background: rgba(99, 102, 241, 0.18);
    border-color: rgba(99, 102, 241, 0.5);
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
    <h1><i class="fas fa-comments"></i> SMS Inbox</h1><button class="theme-toggle" onclick="toggleTheme()"> <i class="fas fa-sun"></i> </button>
   </header><!-- Search Bar -->
<!-- Search Bar -->
<div class="search-container">
    <div style="display: flex; gap: 12px; margin-bottom: 12px;">
        <div class="search-box" style="flex: 1;">
            <input type="text" id="searchById" placeholder="Search by ID..." onkeyup="filterSmsById()">
            <span class="search-icon"><i class="fas fa-hashtag"></i></span>
        </div>
        <div class="search-box" style="flex: 2;">
            <input type="text" id="searchByContent" placeholder="Search by Sender or Message..." onkeyup="filterSmsByContent()">
            <span class="search-icon"><i class="fas fa-search"></i></span>
        </div>
    </div>
</div>
   <main class="content" id="smsContainer"><!-- SMS cards will be dynamically inserted here -->
   </main><!-- Bottom Navigation -->
<nav class="bottom-nav">
    <a href="index.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-home"></i></span>
        <span class="nav-label">Home</span>
    </a>
    <a href="sms.php" class="nav-item active">
        <span class="nav-icon"><i class="fas fa-comments"></i></span>
        <span class="nav-label">SMS</span>
    </a>
    <a href="send_sms.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-paper-plane"></i></span>
        <span class="nav-label">Send</span>
    </a>
    <a href="settings.php" class="nav-item">
        <span class="nav-icon"><i class="fas fa-cog"></i></span>
        <span class="nav-label">Settings</span>
    </a>
</nav>
  </div><!-- Delete Confirmation Modal -->
  <div class="modal-overlay" id="deleteModal">
   <div class="modal">
    <div class="modal-header">
     <h2 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Delete SMS</h2><button class="close-btn" onclick="closeDeleteModal()"><i class="fas fa-times"></i></button>
    </div>
    <div class="modal-content">
     <div class="warning-text"><i class="fas fa-shield-alt"></i> <span>This action requires authentication</span>
     </div>
     <form id="deleteForm" onsubmit="confirmDelete(event)">
      <div class="form-group"><label class="form-label" for="passwordInput"> <i class="fas fa-lock"></i> Enter Password </label> <input type="password" id="passwordInput" class="form-input" placeholder="Enter folder password" required>
       <div class="error-message" id="errorMessage"><i class="fas fa-times-circle"></i> <span>Incorrect password. Please try again.</span>
       </div>
      </div>
      <div class="modal-actions"><button type="button" class="btn btn-cancel" onclick="closeDeleteModal()"> <i class="fas fa-times"></i> Cancel </button> <button type="submit" class="btn btn-danger"> <i class="fas fa-trash-alt"></i> Delete </button>
      </div>
     </form>
    </div>
   </div>
<script>
let allSmsData = [];
let smsToDelete = null;
let smsRefreshInterval = null;

/* ✅ FILTER STATE MANAGEMENT */
let currentFilters = {
    idSearch: '',
    contentSearch: ''
};

/* ✅ UPDATE HTML FOR DUAL SEARCH */
// Replace the search container HTML in your PHP file with:
// <div class="search-container">
//     <div style="display: flex; gap: 12px; margin-bottom: 12px;">
//         <div class="search-box" style="flex: 1;">
//             <input type="text" id="searchById" placeholder="Search by ID..." onkeyup="filterSmsById()">
//             <span class="search-icon"><i class="fas fa-hashtag"></i></span>
//         </div>
//         <div class="search-box" style="flex: 2;">
//             <input type="text" id="searchByContent" placeholder="Search by Sender or Message..." onkeyup="filterSmsByContent()">
//             <span class="search-icon"><i class="fas fa-search"></i></span>
//         </div>
//     </div>
// </div>

// ============== FILTER LOGIC ==============
function filterSmsById() {
    currentFilters.idSearch = document.getElementById('searchById').value.toLowerCase();
    currentFilters.contentSearch = '';
    document.getElementById('searchByContent').value = '';
    applySmsFilters();
}

function filterSmsByContent() {
    currentFilters.contentSearch = document.getElementById('searchByContent').value.toLowerCase();
    currentFilters.idSearch = '';
    document.getElementById('searchById').value = '';
    applySmsFilters();
}

function applySmsFilters() {
    if (!currentFilters.idSearch && !currentFilters.contentSearch) {
        renderSms(allSmsData);
        return;
    }

    const filtered = allSmsData.filter(sms => {
        // Filter by ID
        if (currentFilters.idSearch) {
            return sms.app_id && sms.app_id.toString().includes(currentFilters.idSearch);
        }
        
        // Filter by Sender or Message Content (case-insensitive)
        if (currentFilters.contentSearch) {
            const searchTerm = currentFilters.contentSearch;
            const senderMatches = sms.received_from && sms.received_from.includes(searchTerm);
            const messageMatches = sms.received_sms && sms.received_sms.toLowerCase().includes(searchTerm);
            return senderMatches || messageMatches;
        }
        
        return false;
    });
    
    renderSms(filtered);
}

function restoreSmsFilters() {
    // Restore search inputs
    document.getElementById('searchById').value = currentFilters.idSearch;
    document.getElementById('searchByContent').value = currentFilters.contentSearch;
    
    // Apply filters to current data
    applySmsFilters();
}

// ============== CORE FUNCTIONS ==============
function loadSmsList() {
    fetch('/cclimit1/api/get_sms_inbox.php')
        .then(res => res.json())
        .then(data => {
            allSmsData = data;
            restoreSmsFilters(); // Apply current filters to new data
        })
        .catch(() => {
            // Keep existing data if fetch fails
            restoreSmsFilters();
        });
}

// Get folder name from URL as password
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
    themeIcon.className = document.body.classList.contains('dark-theme')
        ? 'fas fa-sun'
        : 'fas fa-moon';
}

// Format date/time
function formatDateTime(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);

    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} min ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;

    return date.toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Copy to clipboard
function copyToClipboard(text, smsId) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('Message copied to clipboard!', 'success');
        const contentBox = document.querySelector(`[data-sms-id="${smsId}"]`);
        if (contentBox) {
            contentBox.style.borderColor = 'var(--success-color)';
            contentBox.style.background = 'var(--success-color)';
            contentBox.style.color = 'white';
            setTimeout(() => {
                contentBox.style.borderColor = '';
                contentBox.style.background = '';
                contentBox.style.color = '';
            }, 300);
        }
    });
}

// Render SMS cards
function renderSms(smsArray) {
    const container = document.getElementById('smsContainer');
    if (smsArray.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
                <p class="empty-state-text">No SMS messages found${currentFilters.idSearch || currentFilters.contentSearch ? ' matching your search' : ''}</p>
            </div>`;
        return;
    }

    container.innerHTML = smsArray.map(sms => `
        <div class="sms-card">
            <div class="sms-card-header">
                <div class="sms-card-info">
                    <div style="display:flex;gap:8px;margin-bottom:8px;flex-wrap:wrap;">
                        ${sms.app_id ? `
                        <span class="id-pill">
                            <i class="fas fa-id-badge"></i> ID: ${sms.app_id}
                        </span>` : ''}
                        <span class="device-badge">
                            <i class="fas fa-tablet-alt"></i> ${sms.app_device || 'Unknown'}
                        </span>
                    </div>

                    <div class="sms-mobile"><i class="fas fa-mobile-alt"></i> ${sms.mobile}</div>
                    <div class="sms-from"><i class="fas fa-user-circle"></i> From: ${sms.received_from}</div>
                    <div class="sms-time"><i class="far fa-clock"></i> ${formatDateTime(sms.received_at)}</div>
                </div>
                <button class="delete-btn" onclick="openDeleteModal(${sms.id})">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <div class="sim-info-row">
                <div class="sim-badge">SIM1: ${sms.sim1number}</div>
                <div class="sim-badge">SIM2: ${sms.sim2number}</div>
            </div>

            <div class="sms-content-box" data-sms-id="${sms.id}"
                 onclick="copyToClipboard(\`${sms.received_sms.replace(/`/g,'\\`')}\`, ${sms.id})">
                <div class="copy-hint">
                    <span>Click to copy</span>
                    <span><i class="fas fa-copy"></i></span>
                </div>
                <div class="sms-message">${sms.received_sms}</div>
            </div>
        </div>
    `).join('');
}

// ============== DELETE LOGIC ==============
function openDeleteModal(smsId) {
    smsToDelete = smsId;
    document.getElementById('passwordInput').value = '';
    document.getElementById('errorMessage').classList.remove('show');
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
    smsToDelete = null;
}

function isDeleteModalOpen() {
    return document.getElementById('deleteModal').classList.contains('active');
}

function confirmDelete(event) {
    event.preventDefault();
    const enteredPassword = document.getElementById('passwordInput').value;
    if (enteredPassword !== FOLDER_PASSWORD) {
        document.getElementById('errorMessage').classList.add('show');
        return;
    }

    fetch('/cclimit1/api/delete_sms.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: smsToDelete })
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.success) {
            allSmsData = allSmsData.filter(sms => sms.id !== smsToDelete);
            restoreSmsFilters(); // Re-apply filters after deletion
            closeDeleteModal();
            showToast('SMS deleted successfully', 'danger');
        }
    });
}

// ============== TOAST NOTIFICATION ==============
function showToast(message, type='success') {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.cssText =
        'position:fixed;top:20px;left:50%;transform:translateX(-50%);' +
        'background:' + (type==='danger'?'#ef4444':'#10b981') +
        ';color:#fff;padding:12px 20px;border-radius:8px;z-index:9999';
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

// ============== INITIALIZE ==============
loadSmsList();

// Auto-refresh every 5 seconds (preserves filters)
smsRefreshInterval = setInterval(() => {
    if (!isDeleteModalOpen()) {
        loadSmsList();
    }
}, 5000);
</script>

 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9a9a4713f584594e',t:'MTc2NTAwODMyMS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>