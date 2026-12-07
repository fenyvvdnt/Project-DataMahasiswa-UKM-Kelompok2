<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --navy-950: #091a2e;
        --navy-900: #0f2942;
        --navy-800: #163a5c;
        --blue-700: #1d4ed8;
        --blue-600: #2563eb;
        --blue-50: #eff6ff;
        --blue-100: #dbeafe;
        --gold-600: #b45309;
        --gold-500: #d97706;
        --gold-100: #fef3c7;

        --bg-page: #f4f7fa;
        --bg-surface: #ffffff;
        --bg-subtle: #f8fafc;
        --border-color: #e2e8f0;
        --border-strong: #cbd5e1;

        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #64748b;

        --status-waiting-bg: #fef3c7;
        --status-waiting-text: #92400e;
        --status-waiting-border: #fde68a;

        --status-accepted-bg: #dcfce7;
        --status-accepted-text: #166534;
        --status-accepted-border: #bbf7d0;

        --status-rejected-bg: #fee2e2;
        --status-rejected-text: #991b1b;
        --status-rejected-border: #fecaca;

        --status-cancelled-bg: #f1f5f9;
        --status-cancelled-text: #475569;
        --status-cancelled-border: #cbd5e1;

        --radius-sm: 6px;
        --radius-md: 10px;
        --radius-lg: 14px;
        --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
        --shadow-md: 0 4px 12px rgba(15, 23, 42, 0.07);
        --shadow-lg: 0 12px 28px rgba(15, 23, 42, 0.12);
    }

    *, *::before, *::after {
        box-sizing: border-box;
    }

    @view-transition {
        navigation: auto;
    }

    html, body {
        margin: 0;
        padding: 0;
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        background-color: #f8fafc;
        color: var(--text-primary);
        line-height: 1.55;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    button, input, select, textarea {
        font-family: inherit;
    }

    /* Layout Container */
    .container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .app-shell {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background:
            radial-gradient(circle at 92% 8%, rgba(37, 99, 235, 0.05) 0%, transparent 42%),
            radial-gradient(circle at 8% 85%, rgba(217, 119, 6, 0.04) 0%, transparent 40%),
            #f8fafc;
    }

    .app-main {
        flex: 1;
        padding: 30px 0 56px;
        animation: pageEnter 0.36s cubic-bezier(0.16, 1, 0.3, 1) both;
        transition: opacity 0.2s ease, transform 0.2s ease;
    }

    .app-main.page-leaving {
        opacity: 0;
        transform: translateY(6px);
    }

    @keyframes pageEnter {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes cardPopIn {
        0% {
            opacity: 0;
            transform: translateY(12px) scale(0.99);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Top Academic Header */
    .academic-topbar {
        background: linear-gradient(135deg, var(--navy-950) 0%, var(--navy-900) 65%, var(--navy-800) 100%);
        color: #ffffff;
        border-bottom: 2px solid rgba(245, 158, 11, 0.85);
        box-shadow: 0 8px 24px -10px rgba(9, 26, 46, 0.35);
        position: sticky;
        top: 0;
        z-index: 40;
    }

    .topbar-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 68px;
        padding: 10px 0;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 28px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .brand-emblem {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fcd34d;
        flex-shrink: 0;
    }

    .brand-title {
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.2;
    }

    .brand-subtitle {
        font-size: 0.72rem;
        color: #cbd5e1;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .topbar-dropdown-wrap {
        position: relative;
    }

    .topbar-icon-btn {
        position: relative;
        width: 42px;
        height: 42px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.20);
        background: rgba(255, 255, 255, 0.10);
        color: #f8fafc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.16s ease;
    }

    .topbar-icon-btn:hover,
    .topbar-icon-btn[aria-expanded="true"] {
        background: rgba(255, 255, 255, 0.20);
        border-color: rgba(255, 255, 255, 0.38);
        transform: translateY(-1px);
    }

    .topbar-user-btn {
        width: auto;
        padding: 4px;
        gap: 8px;
    }

    .student-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.28);
    }

    .notif-badge {
        position: absolute;
        top: -3px;
        right: -3px;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--navy-900);
        font-variant-numeric: tabular-nums;
    }

    @keyframes popoverIn {
        0% {
            opacity: 0;
            transform: translateY(8px) scale(0.97);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .topbar-popover {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 310px;
        background: #ffffff;
        color: var(--text-primary);
        border-radius: 18px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 22px 44px -12px rgba(15, 41, 66, 0.22), 0 4px 12px rgba(15, 41, 66, 0.06);
        overflow: hidden;
        display: none;
        z-index: 80;
    }

    .topbar-popover.open {
        display: block;
        animation: popoverIn 0.2s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .topbar-popover.notif-popover {
        width: 350px;
        max-width: calc(100vw - 24px);
    }

    .popover-head {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .popover-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--navy-900);
    }

    .popover-action-link {
        background: none;
        border: none;
        padding: 0;
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--blue-700);
        cursor: pointer;
    }

    .popover-action-link:hover {
        text-decoration: underline;
    }

    .notif-list {
        max-height: 320px;
        overflow-y: auto;
    }

    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px 16px;
        border-bottom: 1px solid #f8fafc;
        transition: background-color 0.15s ease;
    }

    .notif-item:hover {
        background: #f8fafc;
    }

    .notif-item.unread {
        background: #eff6ff;
    }

    .notif-item-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .notif-item-icon.accepted {
        background: #dcfce7;
        color: #15803d;
    }

    .notif-item-icon.rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .notif-item-icon.waiting {
        background: #fef3c7;
        color: #b45309;
    }

    .profile-popover-header {
        padding: 16px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .profile-popover-body {
        padding: 12px 16px 14px;
    }

    .profile-detail-row {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 12px;
        padding: 10px 12px;
        background: #f8fafc;
        border-radius: 12px;
    }

    .profile-detail-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
    }

    .profile-detail-val {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--navy-900);
        font-variant-numeric: tabular-nums;
    }

    .popover-logout-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 11px;
        border: 1px solid #fecaca;
        background: #fff5f5;
        color: #b91c1c;
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .popover-logout-btn:hover {
        background: #fee2e2;
        border-color: #f87171;
    }

    /* Secondary Workspace Sub-navigation */
    .workspace-subnav {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(226, 232, 240, 0.85);
    }

    .subnav-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 10px 0;
    }

    .subnav-tabs {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 999px;
    }

    .subnav-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        border-radius: 999px;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-secondary);
        border: none;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .subnav-tab:hover {
        color: var(--navy-900);
    }

    .subnav-tab.active {
        background: #ffffff;
        color: var(--navy-900);
        box-shadow: 0 2px 8px rgba(15, 41, 66, 0.08);
    }

    .subnav-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: var(--blue-100);
        color: var(--blue-700);
    }

    .periode-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--navy-900);
        background: #f1f5f9;
        border: 1px solid var(--border-color);
        padding: 5px 12px;
        border-radius: 999px;
    }

    /* Cards & Surfaces */
    .card {
        background: var(--bg-surface);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 22px;
        box-shadow: 0 14px 34px -16px rgba(15, 41, 66, 0.09), 0 2px 6px rgba(15, 41, 66, 0.03);
    }

    .card-body {
        padding: 28px;
    }

    /* Page Heading */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .page-title {
        margin: 0;
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--navy-900);
        letter-spacing: -0.025em;
    }

    .page-subtitle {
        margin: 4px 0 0;
        font-size: 0.92rem;
        color: var(--text-secondary);
    }

    /* Quota Summary Bar */
    .quota-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .quota-stat-card {
        background: var(--bg-surface);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 18px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 8px 20px -14px rgba(15, 41, 66, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .quota-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -14px rgba(15, 41, 66, 0.12);
    }

    .quota-stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .quota-stat-desc {
        font-size: 0.84rem;
        color: var(--text-secondary);
        margin-top: 2px;
    }

    .quota-stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--navy-900);
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    /* Alerts & Banners */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 16px;
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        border: 1px solid transparent;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .alert-success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .alert-info {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e40af;
    }

    .alert-warning {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 0.88rem;
        font-weight: 600;
        border: 1px solid transparent;
        cursor: pointer;
        transition: transform 0.16s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.16s ease, background-color 0.16s ease, border-color 0.16s ease, filter 0.16s ease;
        line-height: 1.25;
        text-align: center;
    }

    .btn:disabled,
    .btn[aria-disabled="true"] {
        opacity: 0.55;
        cursor: not-allowed;
        pointer-events: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--blue-700) 0%, var(--blue-600) 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px -8px rgba(37, 99, 235, 0.5);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -8px rgba(37, 99, 235, 0.6);
        filter: brightness(1.04);
    }

    .btn-navy {
        background: linear-gradient(135deg, var(--navy-900) 0%, var(--blue-700) 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px -8px rgba(15, 41, 66, 0.45);
    }

    .btn-navy:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -8px rgba(15, 41, 66, 0.55);
        filter: brightness(1.04);
    }

    .btn-outline {
        background: #f8fafc;
        color: var(--navy-900);
        border-color: #e2e8f0;
    }

    .btn-outline:hover {
        background: #eef2f6;
        border-color: #cbd5e1;
        transform: translateY(-1px);
    }

    .btn-danger-outline {
        background: #fff5f5;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .btn-danger-outline:hover {
        background: #fee2e2;
        border-color: #f87171;
        transform: translateY(-1px);
    }

    .btn-success {
        background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
        color: #ffffff;
        box-shadow: 0 8px 18px -8px rgba(21, 128, 61, 0.45);
    }

    .btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px -8px rgba(21, 128, 61, 0.55);
        filter: brightness(1.04);
    }

    .btn-sm {
        padding: 8px 14px;
        font-size: 0.83rem;
        border-radius: 10px;
    }

    .btn-lg {
        padding: 12px 22px;
        font-size: 0.95rem;
        border-radius: 13px;
    }

    /* Badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1.4;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .badge-category {
        background: #eef2ff;
        color: #3730a3;
        border-color: #c7d2fe;
    }

    .badge-lembaga {
        background: #fef3c7;
        color: #92400e;
        border-color: #fde68a;
    }

    .badge-ukm {
        background: #f1f5f9;
        color: #334155;
        border-color: #cbd5e1;
    }

    .badge-penuh {
        background: #fee2e2;
        color: #991b1b;
        border-color: #fecaca;
    }

    .badge-status-menunggu {
        background: var(--status-waiting-bg);
        color: var(--status-waiting-text);
        border-color: var(--status-waiting-border);
    }

    .badge-status-diterima {
        background: var(--status-accepted-bg);
        color: var(--status-accepted-text);
        border-color: var(--status-accepted-border);
    }

    .badge-status-ditolak {
        background: var(--status-rejected-bg);
        color: var(--status-rejected-text);
        border-color: var(--status-rejected-border);
    }

    .badge-status-dibatalkan {
        background: var(--status-cancelled-bg);
        color: var(--status-cancelled-text);
        border-color: var(--status-cancelled-border);
    }

    /* Form Controls - Soft & Fluid */
    .form-group {
        margin-bottom: 18px;
    }

    .form-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.84rem;
        font-weight: 600;
        color: var(--navy-900);
        margin-bottom: 7px;
        letter-spacing: -0.01em;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        font-size: 0.92rem;
        font-weight: 500;
        color: var(--text-primary);
        background: #f1f5f9;
        border: 1.5px solid transparent;
        border-radius: 13px;
        transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .form-control:hover:not([readonly]):not(:disabled) {
        background: #e9eff6;
    }

    .form-control:focus {
        outline: none;
        background: #ffffff;
        border-color: var(--blue-600);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .form-control[readonly],
    .form-control:disabled {
        background: #f1f5f9;
        color: #475569;
        cursor: not-allowed;
        border-color: rgba(203, 213, 225, 0.55);
    }

    .form-hint {
        margin-top: 6px;
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    /* Filter Toolbar & Grid */
    .filter-toolbar {
        background: var(--bg-surface);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 20px;
        padding: 18px 20px;
        margin-bottom: 22px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-shadow: 0 10px 26px -16px rgba(15, 41, 66, 0.08);
    }

    .search-row {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 240px;
    }

    .search-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
        transition: color 0.18s ease;
    }

    .search-input-wrap:focus-within .search-input-icon {
        color: var(--blue-600);
    }

    .search-input-wrap .form-control {
        padding-left: 42px;
    }

    .category-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .pill-btn {
        padding: 8px 16px;
        border-radius: 999px;
        border: 1px solid transparent;
        background: #f1f5f9;
        color: var(--text-secondary);
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pill-btn:hover {
        background: #e2e8f0;
        color: var(--navy-900);
        transform: translateY(-1px);
    }

    .pill-btn.active {
        background: linear-gradient(135deg, var(--navy-900) 0%, var(--blue-700) 100%);
        color: #ffffff;
        box-shadow: 0 6px 14px -6px rgba(15, 41, 66, 0.45);
    }

    /* UKM Card Grid */
    .ukm-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .ukm-card {
        background: var(--bg-surface);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 20px;
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 10px 28px -16px rgba(15, 41, 66, 0.08), 0 2px 6px rgba(15, 41, 66, 0.03);
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        animation: cardPopIn 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .ukm-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px -14px rgba(15, 41, 66, 0.14);
        border-color: rgba(148, 163, 184, 0.45);
    }

    .ukm-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .ukm-card-title {
        margin: 0 0 6px;
        font-size: 1.12rem;
        font-weight: 700;
        color: var(--navy-900);
    }

    .ukm-card-desc {
        margin: 0;
        font-size: 0.86rem;
        color: var(--text-secondary);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .quota-meter {
        margin-top: 12px;
    }

    .quota-meter-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .progress-track {
        width: 100%;
        height: 7px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: var(--blue-600);
        border-radius: 999px;
        transition: width 0.25s ease;
    }

    .progress-fill.full {
        background: #dc2626;
    }

    .ukm-card-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid var(--border-color);
    }

    /* Detail Layout */
    .detail-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 22px;
        align-items: start;
    }

    .info-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-top: 18px;
    }

    .info-item {
        background: #f8fafc;
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 14px;
        padding: 14px 16px;
    }

    .info-item-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .info-item-value {
        margin-top: 4px;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--navy-900);
    }

    /* Registration Cards (UKM Saya) */
    .reg-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .reg-card {
        background: var(--bg-surface);
        border: 1px solid rgba(226, 232, 240, 0.85);
        border-radius: 20px;
        padding: 22px 24px;
        box-shadow: 0 10px 28px -16px rgba(15, 41, 66, 0.08), 0 2px 6px rgba(15, 41, 66, 0.03);
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease;
        animation: cardPopIn 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .reg-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -14px rgba(15, 41, 66, 0.12);
    }

    .reg-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .reg-meta-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        padding: 14px 16px;
        background: #f8fafc;
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 14px;
        margin-bottom: 14px;
    }

    .reg-meta-label {
        font-size: 0.73rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .reg-meta-val {
        font-size: 0.87rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-top: 2px;
    }

    .reg-reason-box {
        font-size: 0.88rem;
        color: var(--text-secondary);
        padding: 10px 12px;
        border-left: 3px solid var(--border-strong);
        background: #fafafa;
        border-radius: 0 6px 6px 0;
        margin-bottom: 14px;
    }

    .reg-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Login Page - Animated Campus Visual & Fluid Form */
    @keyframes kenBurnsSlow {
        0% { transform: scale(1) translate3d(0, 0, 0); }
        50% { transform: scale(1.06) translate3d(-1%, -1%, 0); }
        100% { transform: scale(1) translate3d(0, 0, 0); }
    }

    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }

    @keyframes fadeSlideUp {
        0% {
            opacity: 0;
            transform: translateY(14px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulseBeacon {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(1.35); }
    }

    .login-split {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 1.12fr 0.88fr;
        background: #f8fafc;
    }

    .login-visual {
        position: relative;
        min-height: 100vh;
        background-color: var(--navy-950);
        overflow: hidden;
    }

    .login-visual-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        animation: kenBurnsSlow 28s ease-in-out infinite;
        will-change: transform;
    }

    .login-visual-overlay {
        position: relative;
        z-index: 2;
        min-height: 100%;
        background: linear-gradient(
            180deg,
            rgba(9, 26, 46, 0.34) 0%,
            rgba(9, 26, 46, 0.22) 38%,
            rgba(9, 26, 46, 0.88) 84%,
            rgba(9, 26, 46, 0.96) 100%
        );
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 36px 42px;
        color: #ffffff;
    }

    .login-visual-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        animation: fadeSlideUp 0.6s ease both;
    }

    .login-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(15, 41, 66, 0.56);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: 0.78rem;
        font-weight: 600;
        color: #f8fafc;
    }

    .beacon-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.25);
        animation: pulseBeacon 2.2s ease-in-out infinite;
    }

    /* Floating UKM Showcase Pills on Campus Image */
    .ukm-float-stage {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin: 24px 0;
        max-width: 460px;
    }

    .ukm-float-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ukm-float-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(9, 26, 46, 0.18);
        animation: floatSlow 5.5s ease-in-out infinite;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .ukm-float-chip:nth-child(2) { animation-delay: 0.8s; }
    .ukm-float-chip:nth-child(3) { animation-delay: 1.6s; }
    .ukm-float-chip:nth-child(4) { animation-delay: 2.4s; }
    .ukm-float-chip:nth-child(5) { animation-delay: 3.2s; }

    .ukm-float-chip.is-highlighted {
        background: rgba(255, 255, 255, 0.94);
        color: var(--navy-900);
        border-color: #ffffff;
        transform: translateY(-3px) scale(1.03);
    }

    .ukm-spotlight-card {
        background: rgba(15, 41, 66, 0.62);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        padding: 16px 18px;
        max-width: 440px;
        transition: opacity 0.35s ease, transform 0.35s ease;
    }

    .ukm-spotlight-card.switching {
        opacity: 0;
        transform: translateY(6px);
    }

    .login-visual-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .login-visual-title {
        margin: 0 0 6px;
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.22;
        color: #ffffff;
    }

    .login-visual-sub {
        margin: 0;
        font-size: 0.92rem;
        color: rgba(241, 245, 249, 0.88);
        max-width: 440px;
    }

    /* Right Panel: Soft, Modern, Non-Rigid Form */
    .login-panel {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 36px 28px;
        background:
            radial-gradient(circle at 90% 10%, rgba(37, 99, 235, 0.06) 0%, transparent 45%),
            radial-gradient(circle at 10% 90%, rgba(217, 119, 6, 0.05) 0%, transparent 42%),
            #f8fafc;
    }

    .login-box {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border-radius: 24px;
        padding: 36px 34px 30px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow:
            0 20px 45px -15px rgba(15, 41, 66, 0.10),
            0 2px 6px rgba(15, 41, 66, 0.04);
        animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .login-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--blue-700);
        background: var(--blue-50);
        padding: 5px 11px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .login-heading {
        margin: 0 0 6px;
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--navy-900);
        letter-spacing: -0.03em;
    }

    .login-subheading {
        margin: 0 0 24px;
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 400;
    }

    .login-field-group {
        margin-bottom: 16px;
        animation: fadeSlideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .login-field-group:nth-child(1) { animation-delay: 0.06s; }
    .login-field-group:nth-child(2) { animation-delay: 0.12s; }
    .login-field-group:nth-child(3) { animation-delay: 0.18s; }
    .login-field-group:nth-child(4) { animation-delay: 0.24s; }

    .login-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--navy-900);
        margin-bottom: 7px;
        letter-spacing: -0.01em;
    }

    .input-soft-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-soft-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        display: inline-flex;
        pointer-events: none;
        transition: color 0.18s ease;
    }

    .input-soft {
        width: 100%;
        padding: 12px 14px 12px 42px;
        font-size: 0.92rem;
        font-weight: 500;
        color: var(--text-primary);
        background: #f1f5f9;
        border: 1.5px solid transparent;
        border-radius: 13px;
        transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, transform 0.15s ease;
    }

    .input-soft.no-icon {
        padding-left: 14px;
    }

    .input-soft::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .input-soft:hover {
        background: #e9eff6;
    }

    .input-soft:focus {
        outline: none;
        background: #ffffff;
        border-color: var(--blue-600);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .input-soft-wrap:focus-within .input-soft-icon {
        color: var(--blue-600);
    }

    select.input-soft {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 38px;
        cursor: pointer;
    }

    .captcha-surface {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px;
        background: #f1f5f9;
        border-radius: 13px;
        margin-bottom: 8px;
    }

    .captcha-canvas {
        border: none;
        border-radius: 9px;
        background: #ffffff;
        height: 42px;
        width: 158px;
        display: block;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }

    .btn-captcha-refresh {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 42px;
        border: none;
        border-radius: 9px;
        background: #ffffff;
        color: var(--navy-900);
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .btn-captcha-refresh:hover {
        background: #e2e8f0;
    }

    .btn-captcha-refresh:active svg {
        transform: rotate(180deg);
    }

    .btn-captcha-refresh svg {
        transition: transform 0.3s ease;
    }

    .btn-login-submit {
        width: 100%;
        margin-top: 8px;
        padding: 13px 20px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, var(--navy-900) 0%, var(--blue-700) 100%);
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 10px 22px -8px rgba(29, 78, 216, 0.45);
        transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
    }

    .btn-login-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px -8px rgba(29, 78, 216, 0.55);
        filter: brightness(1.04);
    }

    .btn-login-submit:active {
        transform: translateY(0px);
    }

    .login-demo-row {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .login-demo-links {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .login-demo-link {
        background: #f1f5f9;
        border: none;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--navy-900);
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .login-demo-link:hover {
        background: var(--blue-100);
        color: var(--blue-700);
    }

    @media (prefers-reduced-motion: reduce) {
        .login-visual-img,
        .ukm-float-chip,
        .beacon-dot,
        .login-box,
        .login-field-group {
            animation: none !important;
        }
    }

    /* Modal */
    @keyframes modalBackdropIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes modalPanelIn {
        0% {
            opacity: 0;
            transform: translateY(12px) scale(0.97);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        z-index: 100;
    }

    .modal-backdrop.open {
        display: flex;
        animation: modalBackdropIn 0.2s ease both;
    }

    .modal-panel {
        width: 100%;
        max-width: 500px;
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.25);
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.85);
        animation: modalPanelIn 0.26s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .modal-panel.modal-lg {
        max-width: 780px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .modal-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--navy-900);
    }

    .modal-body {
        padding: 20px;
        overflow-y: auto;
    }

    .modal-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--border-color);
        background: var(--bg-subtle);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }

    /* Official Letter Preview */
    .surat-paper {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 36px 40px;
        color: #111827;
        font-family: 'Times New Roman', Georgia, serif;
        line-height: 1.65;
    }

    .surat-kop {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 14px;
        border-bottom: 3px double #111827;
        margin-bottom: 22px;
    }

    .surat-kop-seal {
        width: 64px;
        height: 64px;
        border: 2px solid #0f2942;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: sans-serif;
        font-weight: 800;
        font-size: 0.8rem;
        color: #0f2942;
        flex-shrink: 0;
    }

    /* Footer */
    .academic-footer {
        background: var(--bg-surface);
        border-top: 1px solid var(--border-color);
        padding: 16px 0;
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .footer-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 46px 24px;
        background: var(--bg-surface);
        border: 1px dashed var(--border-strong);
        border-radius: var(--radius-lg);
    }

    /* Demo Panel */
    .demo-panel {
        margin-top: 28px;
        border: 1px dashed #94a3b8;
        background: #f8fafc;
        border-radius: var(--radius-lg);
        padding: 16px 20px;
    }

    /* Responsive */
    @media (max-width: 960px) {
        .ukm-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .detail-grid {
            grid-template-columns: 1fr;
        }
        .reg-meta-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .login-split {
            grid-template-columns: 1fr;
        }
        .login-visual {
            min-height: 220px;
        }
        .login-visual-overlay {
            padding: 24px 20px;
        }
        .login-panel {
            padding: 32px 20px;
        }
    }

    @media (max-width: 640px) {
        .ukm-grid {
            grid-template-columns: 1fr;
        }
        .quota-summary-grid {
            grid-template-columns: 1fr;
        }
        .info-list {
            grid-template-columns: 1fr;
        }
        .topbar-inner {
            flex-wrap: wrap;
        }
        .student-meta {
            display: none;
        }
        .surat-paper {
            padding: 20px;
        }
    }

    /* Print only the official letter when printing */
    @media print {
        body * {
            visibility: hidden;
        }
        #suratModal, #suratModal * {
            visibility: visible;
        }
        #suratModal {
            position: absolute;
            inset: 0;
            background: #ffffff !important;
            padding: 0 !important;
            display: block !important;
        }
        #suratModal .modal-panel {
            box-shadow: none !important;
            border: none !important;
            max-width: 100% !important;
            max-height: none !important;
        }
        #suratModal .modal-header,
        #suratModal .modal-footer {
            display: none !important;
        }
        .surat-paper {
            border: none !important;
            padding: 12mm !important;
        }
    }
</style>
