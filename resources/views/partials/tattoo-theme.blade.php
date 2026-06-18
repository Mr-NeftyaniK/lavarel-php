<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --tattoo-font-body: Inter, system-ui, -apple-system, 'Segoe UI', sans-serif;
    --tattoo-font-display: 'Bebas Neue', Inter, system-ui, -apple-system, 'Segoe UI', sans-serif;

    --tattoo-bg: #07070a;
    --tattoo-panel: rgba(255, 255, 255, 0.06);
    --tattoo-panel-2: rgba(255, 255, 255, 0.085);
    --tattoo-border: rgba(255, 255, 255, 0.10);
    --tattoo-text: rgba(255, 255, 255, 0.92);
    --tattoo-muted: rgba(255, 255, 255, 0.62);
    --tattoo-ink: #ff2748;
    --tattoo-ink-2: #b4162c;
    --tattoo-warning: #ffb020;
    --tattoo-success: #21c07a;
    --tattoo-info: #6f7cff;
    --tattoo-danger: #ff3b5c;

    --bs-body-bg: var(--tattoo-bg);
    --bs-body-color: var(--tattoo-text);
    --bs-primary: var(--tattoo-ink);
    --bs-primary-rgb: 255, 39, 72;
    --bs-border-radius: 0.55rem;
    --bs-border-radius-lg: 0.75rem;
}

body {
    font-family: var(--tattoo-font-body);
    background:
        radial-gradient(1200px 700px at 10% 0%, rgba(255, 39, 72, 0.20) 0%, transparent 55%),
        radial-gradient(900px 520px at 92% 10%, rgba(111, 124, 255, 0.10) 0%, transparent 50%),
        radial-gradient(700px 520px at 50% 110%, rgba(33, 192, 122, 0.07) 0%, transparent 55%),
        linear-gradient(180deg, #07070a 0%, #0b0b11 100%);
    min-height: 100vh;
}

/* “Print/Stencil” texture */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    pointer-events: none;
    background:
        repeating-linear-gradient(
            0deg,
            rgba(255, 255, 255, 0.018) 0px,
            rgba(255, 255, 255, 0.018) 1px,
            transparent 1px,
            transparent 6px
        ),
        radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.035) 0 2px, transparent 3px),
        radial-gradient(circle at 70% 60%, rgba(255, 255, 255, 0.03) 0 2px, transparent 3px);
    opacity: 0.9;
    mix-blend-mode: overlay;
}

h1, h2, h3, h4, h5, h6, .navbar-brand, .page-heading {
    font-family: var(--tattoo-font-display);
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.page-heading {
    color: rgba(255, 255, 255, 0.94);
}

.text-muted {
    color: var(--tattoo-muted) !important;
}

.form-label,
.form-check-label,
.col-form-label {
    color: rgba(255, 255, 255, 0.88);
}

.form-text {
    color: rgba(255, 255, 255, 0.62);
}

/* Navbar */
.navbar-salon {
    background: rgba(8, 8, 12, 0.72) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 10px 36px rgba(0, 0, 0, 0.45);
}

.navbar-salon .navbar-brand {
    font-weight: 700;
    font-size: 1.35rem;
    color: rgba(255, 255, 255, 0.92) !important;
}

.navbar-salon .navbar-brand i {
    color: var(--tattoo-ink);
    margin-right: 0.35rem;
}

.navbar-salon .nav-link {
    color: rgba(255, 255, 255, 0.70) !important;
    font-weight: 600;
    letter-spacing: 0.02em;
    text-transform: uppercase;
    font-size: 0.78rem;
    padding: 0.5rem 0.8rem !important;
    border-radius: 0.55rem;
    transition: background 0.15s, color 0.15s, transform 0.15s;
}

.navbar-salon .nav-link:hover,
.navbar-salon .nav-link:focus {
    background: rgba(255, 255, 255, 0.06);
    color: rgba(255, 255, 255, 0.92) !important;
}

.navbar-salon .nav-link.active {
    background: linear-gradient(135deg, rgba(255, 39, 72, 0.22) 0%, rgba(255, 39, 72, 0.10) 100%);
    border: 1px solid rgba(255, 39, 72, 0.30);
    color: rgba(255, 255, 255, 0.95) !important;
}

.navbar-salon .btn-link.nav-link {
    text-decoration: none;
}

/* Panels / Cards */
.card {
    background: rgba(255, 255, 255, 0.055);
    border: 1px solid var(--tattoo-border);
    box-shadow: 0 18px 46px rgba(0, 0, 0, 0.40);
    border-radius: var(--bs-border-radius-lg);
}

.card-header {
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    background: rgba(255, 255, 255, 0.03);
}

.card-header.bg-primary,
.card-header.bg-primary.text-white {
    background: linear-gradient(135deg, rgba(255, 39, 72, 0.35) 0%, rgba(180, 22, 44, 0.22) 100%) !important;
    border-bottom: 1px solid rgba(255, 39, 72, 0.25) !important;
}

.card-header.bg-info,
.card-header.bg-info.text-white,
.card-header.bg-success.text-white,
.card-header.bg-warning,
.card-header.bg-warning.text-white {
    background: rgba(255, 255, 255, 0.04) !important;
    color: rgba(255, 255, 255, 0.92) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}

/* Buttons */
.btn {
    border-radius: 0.6rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    font-size: 0.78rem;
    padding: 0.65rem 1.0rem;
}

.btn-primary {
    background: linear-gradient(135deg, #ff2748 0%, #b4162c 100%) !important;
    border: 1px solid rgba(255, 39, 72, 0.35) !important;
    box-shadow: 0 14px 30px rgba(255, 39, 72, 0.18);
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 18px 38px rgba(255, 39, 72, 0.24);
}

.btn-outline-primary {
    border-color: rgba(255, 39, 72, 0.42) !important;
    color: rgba(255, 255, 255, 0.88) !important;
    background: rgba(255, 255, 255, 0.03);
}

.btn-outline-primary:hover {
    background: rgba(255, 39, 72, 0.16) !important;
    border-color: rgba(255, 39, 72, 0.55) !important;
    transform: translateY(-1px);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.09) !important;
    border: 1px solid rgba(255, 255, 255, 0.16) !important;
    color: rgba(255, 255, 255, 0.9) !important;
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.15) !important;
    border-color: rgba(255, 255, 255, 0.24) !important;
}

.btn-danger {
    background: linear-gradient(135deg, rgba(255, 59, 92, 0.9) 0%, rgba(182, 24, 52, 0.95) 100%) !important;
    border: 1px solid rgba(255, 59, 92, 0.45) !important;
    color: rgba(255, 255, 255, 0.95) !important;
}

.btn-warning {
    background: linear-gradient(135deg, rgba(255, 176, 32, 0.95) 0%, rgba(192, 126, 12, 0.96) 100%) !important;
    border: 1px solid rgba(255, 176, 32, 0.5) !important;
    color: #18120a !important;
}

/* Forms */
.form-control,
.form-select {
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: rgba(255, 255, 255, 0.92);
    border-radius: 0.65rem;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.45);
}

.form-control:focus,
.form-select:focus {
    border-color: rgba(255, 39, 72, 0.6);
    box-shadow: 0 0 0 0.2rem rgba(255, 39, 72, 0.18);
}

.form-select option {
    background: #0f1017;
    color: rgba(255, 255, 255, 0.92);
}

.form-control:disabled,
.form-select:disabled {
    background: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.55);
}

/* Tables */
.table {
    --bs-table-bg: transparent;
    --bs-table-color: rgba(255, 255, 255, 0.9);
    --bs-table-striped-color: rgba(255, 255, 255, 0.9);
    --bs-table-hover-color: rgba(255, 255, 255, 0.94);
    --bs-table-striped-bg: rgba(255, 255, 255, 0.03);
    --bs-table-hover-bg: rgba(255, 255, 255, 0.04);
    --bs-table-border-color: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.88);
}

.table-dark {
    --bs-table-bg: rgba(0, 0, 0, 0.45);
    --bs-table-border-color: rgba(255, 255, 255, 0.10);
}

.table thead th {
    color: rgba(255, 255, 255, 0.92);
    border-bottom-color: rgba(255, 255, 255, 0.14);
}

.table td,
.table th {
    vertical-align: middle;
}

.table tbody td,
.table tbody td strong,
.table tbody td small {
    color: rgba(255, 255, 255, 0.9) !important;
}

/* Status badge */
.status-badge,
.status-pending,
.status-confirmed,
.status-completed,
.status-cancelled {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.28rem 0.6rem;
    border-radius: 999px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    font-size: 0.70rem;
    border: 1px solid rgba(255, 255, 255, 0.10);
    background: rgba(255, 255, 255, 0.05);
}

.status-pending { border-color: rgba(255, 176, 32, 0.35); }
.status-confirmed { border-color: rgba(111, 124, 255, 0.35); }
.status-completed { border-color: rgba(33, 192, 122, 0.35); }
.status-cancelled { border-color: rgba(255, 59, 92, 0.35); }

.badge {
    border: 1px solid rgba(255, 255, 255, 0.14);
    font-weight: 700;
}

.badge.bg-warning {
    background: rgba(255, 176, 32, 0.24) !important;
    color: #ffd38a !important;
    border-color: rgba(255, 176, 32, 0.4);
}

.badge.bg-success {
    background: rgba(33, 192, 122, 0.2) !important;
    color: #8ee3bb !important;
    border-color: rgba(33, 192, 122, 0.35);
}

.badge.bg-info {
    background: rgba(111, 124, 255, 0.2) !important;
    color: #bec6ff !important;
    border-color: rgba(111, 124, 255, 0.35);
}

.badge.bg-danger {
    background: rgba(255, 59, 92, 0.22) !important;
    color: #ffb2c1 !important;
    border-color: rgba(255, 59, 92, 0.38);
}

.badge.bg-primary {
    background: rgba(255, 39, 72, 0.2) !important;
    color: #ffb1bd !important;
    border-color: rgba(255, 39, 72, 0.35);
}

/* Footer */
.footer-salon {
    background: rgba(0, 0, 0, 0.55);
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    padding: 2.25rem 0 2rem;
}

/* Hero */
.hero-salon {
    background:
        radial-gradient(900px 520px at 14% 25%, rgba(255, 39, 72, 0.25) 0%, transparent 55%),
        radial-gradient(850px 520px at 88% 22%, rgba(255, 255, 255, 0.06) 0%, transparent 55%),
        linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(0,0,0,0.1) 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

/* Dashboard stat cards (override old gradient classes) */
.dash-welcome-card {
    background:
        radial-gradient(900px 520px at 10% 10%, rgba(255, 39, 72, 0.25) 0%, transparent 55%),
        linear-gradient(135deg, rgba(255, 255, 255, 0.06) 0%, rgba(0,0,0,0.12) 100%) !important;
    border: 1px solid rgba(255, 255, 255, 0.10) !important;
    box-shadow: 0 18px 46px rgba(0, 0, 0, 0.40) !important;
}

.stat-card-soft {
    background: rgba(255, 255, 255, 0.055) !important;
    border: 1px solid rgba(255, 255, 255, 0.10) !important;
}

.stat-card-soft.bg-primary,
.stat-card-soft.bg-info,
.stat-card-soft.bg-warning,
.stat-card-soft.bg-success,
.stat-card-soft.bg-secondary,
.stat-card-soft.bg-dark {
    background: rgba(255, 255, 255, 0.055) !important;
}

.stat-card-soft .display-4 {
    font-family: var(--tattoo-font-display);
    letter-spacing: 0.06em;
}

/* Promotions */
.promo-card {
    background: rgba(255, 255, 255, 0.055);
    border: 1px solid rgba(255, 255, 255, 0.10);
    border-radius: var(--bs-border-radius-lg);
    box-shadow: 0 18px 46px rgba(0, 0, 0, 0.40);
    overflow: hidden;
}

.promo-card-inner {
    border-top: 2px solid rgba(255, 39, 72, 0.70);
}

.promo-label {
    background: rgba(255, 39, 72, 0.14);
    border: 1px solid rgba(255, 39, 72, 0.22);
    color: rgba(255, 255, 255, 0.88);
}

.promo-card-title {
    color: rgba(255, 255, 255, 0.92);
}

.promo-price-new {
    color: rgba(255, 255, 255, 0.94);
}

.promo-price-old,
.promo-meta {
    color: rgba(255, 255, 255, 0.58);
}

/* Make alerts look like panels */
.alert {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.10);
    color: rgba(255, 255, 255, 0.90);
}

.alert-success {
    background: rgba(33, 192, 122, 0.12);
    border-color: rgba(33, 192, 122, 0.26);
    color: rgba(200, 255, 231, 0.95);
}

.alert-danger {
    background: rgba(255, 59, 92, 0.12);
    border-color: rgba(255, 59, 92, 0.26);
    color: rgba(255, 211, 220, 0.95);
}

.alert-warning {
    background: rgba(255, 176, 32, 0.11);
    border-color: rgba(255, 176, 32, 0.28);
    color: rgba(255, 231, 190, 0.95);
}

.dropdown-menu {
    background: #13141c;
    border: 1px solid rgba(255, 255, 255, 0.10);
}

.dropdown-item {
    color: rgba(255, 255, 255, 0.86);
}

.dropdown-item:hover,
.dropdown-item:focus {
    background: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.95);
}

.dropdown-item.active,
.dropdown-item:active {
    background: rgba(255, 39, 72, 0.22);
    color: rgba(255, 255, 255, 0.95);
}

.modal-content {
    background: #13141c;
    border: 1px solid rgba(255, 255, 255, 0.10);
    color: rgba(255, 255, 255, 0.9);
}

.modal-header,
.modal-footer {
    border-color: rgba(255, 255, 255, 0.10);
}

.btn-close {
    filter: invert(1) grayscale(100%) brightness(160%);
}

.border,
.border-top,
.border-bottom,
.border-start,
.border-end {
    border-color: rgba(255, 255, 255, 0.14) !important;
}

hr {
    border-color: rgba(255, 255, 255, 0.14);
    opacity: 1;
}

a {
    color: rgba(255, 121, 145, 0.95);
}

a:hover {
    color: rgba(255, 167, 181, 0.95);
}

code {
    color: rgba(255, 255, 255, 0.92);
}
</style>
