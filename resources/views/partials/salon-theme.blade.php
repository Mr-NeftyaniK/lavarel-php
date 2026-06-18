<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
<style>
:root {
    --salon-font: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    --salon-cream: #0b0b10;
    --salon-shell: #12121a;
    --salon-ink: #e8e8ee;
    --salon-muted: rgba(232, 232, 238, 0.68);

    --bs-primary: #b4162c; /* red ink */
    --bs-primary-rgb: 180, 22, 44;
    --bs-secondary: #7b7b86;
    --bs-secondary-rgb: 123, 123, 134;
    --bs-success: #21c07a;
    --bs-success-rgb: 33, 192, 122;
    --bs-info: #6f7cff;
    --bs-info-rgb: 111, 124, 255;
    --bs-warning: #ffb020;
    --bs-warning-rgb: 255, 176, 32;
    --bs-danger: #ff3b5c;
    --bs-danger-rgb: 255, 59, 92;

    --bs-body-bg: var(--salon-cream);
    --bs-body-color: var(--salon-ink);
    --bs-border-radius: 0.75rem;
    --bs-border-radius-lg: 1rem;
}

body {
    font-family: var(--salon-font);
    font-weight: 400;
    line-height: 1.55;
    background:
        radial-gradient(ellipse 70% 50% at 10% 0%, rgba(180, 22, 44, 0.18) 0%, transparent 55%),
        radial-gradient(ellipse 60% 45% at 92% 15%, rgba(111, 124, 255, 0.10) 0%, transparent 55%),
        radial-gradient(ellipse 55% 45% at 50% 105%, rgba(33, 192, 122, 0.08) 0%, transparent 55%),
        linear-gradient(180deg, var(--salon-cream) 0%, var(--salon-shell) 100%);
    min-height: 100vh;
}

h1, h2, h3, h4, h5, h6,
.navbar-brand,
.display-4,
.display-5,
.display-6 {
    font-family: var(--salon-font);
    font-weight: 600;
    letter-spacing: -0.02em;
}

h1, h2, h3, h4 {
    color: var(--salon-ink);
}

main.container {
    padding-bottom: 3rem;
}

.navbar-salon {
    background: rgba(18, 18, 26, 0.82) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 1px 0 rgba(255, 255, 255, 0.04) inset, 0 10px 28px rgba(0, 0, 0, 0.35);
}

.navbar-salon .navbar-brand {
    color: var(--salon-ink) !important;
    font-weight: 700;
    font-size: 1.15rem;
    letter-spacing: -0.03em;
    transform: none;
}

.navbar-salon .navbar-brand i {
    color: var(--bs-primary);
    margin-right: 0.35rem;
}

.navbar-salon .nav-link {
    color: rgba(232, 232, 238, 0.72) !important;
    font-weight: 500;
    font-size: 0.9rem;
    padding: 0.45rem 0.75rem !important;
    border-radius: 0.5rem;
    transition: color 0.15s, background 0.15s;
}

.navbar-salon .nav-link:hover,
.navbar-salon .nav-link:focus {
    color: var(--salon-ink) !important;
    background: rgba(255, 255, 255, 0.06);
    transform: none;
}

.navbar-salon .nav-link.active {
    color: #fff !important;
    background: linear-gradient(135deg, #b4162c 0%, #7a0d1b 100%);
    box-shadow: 0 6px 18px rgba(180, 22, 44, 0.35);
}

.navbar-salon .btn-link.nav-link {
    color: var(--salon-muted) !important;
    text-decoration: none;
}

.navbar-salon .btn-link.nav-link:hover {
    color: var(--bs-danger) !important;
    background: rgba(255, 59, 92, 0.10);
}

.navbar-salon .navbar-toggler {
    border-color: rgba(176, 109, 128, 0.35);
}

.navbar-salon .navbar-toggler-icon {
    filter: none;
    opacity: 0.7;
}

.footer-salon {
    margin-top: auto;
    padding: 2rem 0 1.75rem;
    background: linear-gradient(180deg, #0c0c12 0%, #07070b 100%);
    color: rgba(255, 255, 255, 0.82);
    text-align: center;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.footer-salon .text-muted {
    color: rgba(255, 255, 255, 0.45) !important;
}

.card {
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: var(--bs-border-radius-lg);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.30);
    overflow: hidden;
    background: rgba(18, 18, 26, 0.92);
}

.card-header {
    font-family: var(--salon-font);
    font-weight: 600;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.card-header.bg-primary.text-white {
    background: linear-gradient(135deg, #b4162c 0%, #7a0d1b 100%) !important;
    border: none !important;
}

.card-header.bg-success.text-white {
    background: linear-gradient(135deg, #21c07a 0%, #158657 100%) !important;
    border: none !important;
}

.card-header.bg-info.text-white {
    background: linear-gradient(135deg, #6f7cff 0%, #4452d9 100%) !important;
    border: none !important;
}

.card-header.bg-warning.text-white,
.card-header.bg-warning {
    background: linear-gradient(135deg, #ffb020 0%, #d08811 100%) !important;
    color: #17171c !important;
    border: none !important;
}

.card-footer.bg-transparent {
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.btn {
    font-family: var(--salon-font);
    font-weight: 600;
    border-radius: 0.6rem;
    padding: 0.5rem 1.1rem;
    letter-spacing: -0.01em;
}

.btn-primary {
    border: none;
    background: linear-gradient(135deg, #b4162c 0%, #7a0d1b 100%);
    box-shadow: 0 6px 18px rgba(180, 22, 44, 0.35);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #d11c36 0%, #8b0f1f 100%);
    transform: translateY(-1px);
    box-shadow: 0 10px 26px rgba(180, 22, 44, 0.42);
}

.btn-outline-primary:hover,
.btn-outline-success:hover,
.btn-outline-info:hover,
.btn-outline-secondary:hover,
.btn-outline-dark:hover {
    transform: translateY(-1px);
}

.form-control,
.form-select {
    border-radius: 0.6rem;
    border: 1px solid rgba(255, 255, 255, 0.10);
    padding: 0.5rem 0.85rem;
    background: rgba(10, 10, 14, 0.55);
    color: var(--salon-ink);
}

.form-control:focus,
.form-select:focus {
    border-color: rgba(180, 22, 44, 0.60);
    box-shadow: 0 0 0 0.2rem rgba(180, 22, 44, 0.18);
}

.form-control::placeholder {
    color: rgba(232, 232, 238, 0.45);
}

.form-select option {
    background: #0b0b10;
    color: var(--salon-ink);
}

.alert {
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: var(--bs-border-radius);
}

.table thead.table-dark th {
    font-weight: 600;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-badge,
.status-pending,
.status-confirmed,
.status-completed,
.status-cancelled {
    display: inline-block;
    padding: 0.3rem 0.65rem;
    border-radius: 2rem;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.02em;
}

.status-pending {
    background: rgba(255, 176, 32, 0.18);
    color: rgba(255, 255, 255, 0.88);
}

.status-confirmed {
    background: rgba(111, 124, 255, 0.18);
    color: rgba(255, 255, 255, 0.88);
}

.status-completed {
    background: rgba(33, 192, 122, 0.18);
    color: rgba(255, 255, 255, 0.88);
}

.status-cancelled {
    background: rgba(255, 59, 92, 0.16);
    color: rgba(255, 255, 255, 0.88);
}

.hero-salon {
    position: relative;
    background: linear-gradient(135deg, rgba(180, 22, 44, 0.25) 0%, rgba(18, 18, 26, 0.92) 45%, rgba(10, 10, 14, 0.98) 100%);
    color: var(--salon-ink);
    padding: 4rem 0 3.5rem;
    margin-bottom: 2.5rem;
    overflow: hidden;
}

.hero-salon::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 18% 24%, rgba(255, 255, 255, 0.10) 0 14%, transparent 15%),
        radial-gradient(circle at 78% 30%, rgba(255, 255, 255, 0.06) 0 12%, transparent 13%);
    pointer-events: none;
}

.hero-salon .container {
    position: relative;
    z-index: 1;
}

.hero-salon h1 {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.03em;
}

.hero-salon .lead {
    font-weight: 400;
    opacity: 0.88;
    font-size: 1.05rem;
    max-width: 36rem;
    margin-left: auto;
    margin-right: auto;
}

.hero-salon .btn-light {
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: rgba(255, 255, 255, 0.92);
    font-weight: 600;
    padding: 0.65rem 1.5rem;
    border-radius: 0.65rem;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.28);
}

.hero-salon .btn-light:hover {
    background: rgba(255, 255, 255, 0.14);
    color: #fff;
}

.service-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    border-radius: var(--bs-border-radius-lg) !important;
}

.service-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 44px rgba(0, 0, 0, 0.40) !important;
}

.service-card .text-primary {
    color: var(--bs-primary) !important;
}

.page-heading {
    font-family: var(--salon-font);
    font-weight: 600;
    color: var(--salon-ink);
    margin-bottom: 1rem;
    letter-spacing: -0.03em;
}

.auth-card .card-header {
    background: linear-gradient(135deg, #b4162c 0%, #7a0d1b 100%) !important;
    color: #fff !important;
    border: none;
    padding: 1.15rem 1.35rem;
}

.auth-card .card-header h4,
.auth-card .card-header small {
    color: #fff !important;
}

.auth-card .card-header small {
    display: block;
    margin-top: 0.2rem;
    font-weight: 400;
    opacity: 0.9;
    font-size: 0.88rem;
}

.auth-card .card-body {
    padding: 1.5rem;
}

.manager-action-btn {
    border-radius: 0.6rem !important;
}

.quick-actions .btn {
    border-color: rgba(180, 22, 44, 0.50);
    color: rgba(255, 255, 255, 0.88);
    background: rgba(255, 255, 255, 0.06);
}

.quick-actions .btn:hover,
.quick-actions .btn:focus {
    border-color: transparent;
    color: #fff;
    background: linear-gradient(135deg, #b4162c 0%, #7a0d1b 100%);
}

.dash-welcome-card {
    background: linear-gradient(120deg, rgba(180, 22, 44, 0.92) 0%, rgba(122, 13, 27, 0.92) 50%, rgba(18, 18, 26, 0.92) 100%) !important;
    border: none !important;
    color: #fff !important;
    box-shadow: 0 12px 34px rgba(0, 0, 0, 0.38) !important;
}

.dash-welcome-card h4,
.dash-welcome-card p {
    color: #fff !important;
}

.dash-welcome-card p {
    opacity: 0.93;
    font-weight: 400;
}

.stat-card-soft {
    border: none !important;
    border-radius: var(--bs-border-radius-lg) !important;
    box-shadow: 0 12px 34px rgba(0, 0, 0, 0.34) !important;
    color: #fff !important;
}

.stat-card-soft .card-body {
    color: #fff !important;
}

.stat-card-soft h5,
.stat-card-soft h5.card-title {
    color: rgba(255, 255, 255, 0.96) !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.22);
}

.stat-card-soft.bg-info {
    background: linear-gradient(145deg, rgba(111, 124, 255, 0.90) 0%, rgba(68, 82, 217, 0.90) 100%) !important;
}

.stat-card-soft.bg-warning {
    background: linear-gradient(145deg, rgba(255, 176, 32, 0.90) 0%, rgba(208, 136, 17, 0.92) 100%) !important;
}

.stat-card-soft.bg-success {
    background: linear-gradient(145deg, rgba(33, 192, 122, 0.90) 0%, rgba(21, 134, 87, 0.92) 100%) !important;
}

.stat-card-soft.bg-primary {
    background: linear-gradient(145deg, rgba(180, 22, 44, 0.92) 0%, rgba(122, 13, 27, 0.92) 100%) !important;
}

.stat-card-soft.bg-secondary {
    background: linear-gradient(145deg, rgba(123, 123, 134, 0.88) 0%, rgba(72, 72, 82, 0.92) 100%) !important;
}

.stat-card-soft.bg-dark {
    background: linear-gradient(145deg, rgba(26, 26, 34, 0.95) 0%, rgba(12, 12, 18, 0.98) 100%) !important;
}

.stat-card-soft h5 {
    font-family: var(--salon-font);
    font-size: 0.8rem;
    font-weight: 700;
    opacity: 1;
    text-transform: uppercase;
    letter-spacing: 0.07em;
}

.stat-card-soft .display-4 {
    font-family: var(--salon-font);
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.1;
    color: #fff !important;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.contact-info p {
    margin-bottom: 15px;
}

.contact-info strong {
    color: var(--bs-primary);
    font-weight: 600;
}

#map {
    flex: 1;
    min-height: 720px;
    border-radius: 8px;
    box-shadow: 0 14px 38px rgba(0, 0, 0, 0.38);
}

.contacts-left-column {
    gap: 1.5rem;
}

.contacts-map-widget {
    flex: 1;
    min-height: 720px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 14px 38px rgba(0, 0, 0, 0.38);
}

.contacts-map-widget iframe {
    display: block;
    border: 0;
    min-height: 420px;
}

@media (max-width: 767.98px) {
    #map,
    .contacts-map-widget {
        min-height: 420px;
    }
}

.table-dark {
    --bs-table-bg: rgba(12, 12, 18, 0.95);
    --bs-table-border-color: rgba(255, 255, 255, 0.09);
}

.promo-section .page-heading {
    font-size: 1.15rem;
    margin-bottom: 1rem !important;
}

.promo-card {
    height: 100%;
    background: rgba(18, 18, 26, 0.92);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: var(--bs-border-radius-lg);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.30);
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.promo-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 44px rgba(0, 0, 0, 0.40);
}

.promo-card-inner {
    height: 100%;
    display: flex;
    flex-direction: column;
    border-top: 3px solid rgba(180, 22, 44, 0.65);
}

.promo-card-header {
    padding: 1rem 1.25rem 0;
}

.promo-card-body {
    padding: 0.5rem 1.25rem 0.75rem;
    flex-grow: 1;
}

.promo-card-footer {
    padding: 0 1.25rem 1.25rem;
}

.promo-label {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--bs-primary);
    background: rgba(180, 22, 44, 0.16);
    padding: 0.28rem 0.65rem;
    border-radius: 2rem;
}

.promo-card-title {
    font-family: var(--salon-font);
    font-weight: 700;
    color: var(--salon-ink);
    font-size: 1.05rem;
    margin: 0.65rem 0 0.35rem;
}

.promo-card-desc {
    color: rgba(232, 232, 238, 0.70);
    font-size: 0.88rem;
    margin-bottom: 0.75rem;
    line-height: 1.45;
}

.promo-price-row {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 0.45rem;
    margin-bottom: 0.35rem;
}

.promo-price-old {
    text-decoration: line-through;
    color: rgba(232, 232, 238, 0.58);
    font-size: 0.88rem;
}

.promo-price-new {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--bs-primary);
}

.promo-save-badge {
    font-size: 0.72rem;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.90);
    background: rgba(255, 176, 32, 0.16);
    padding: 0.18rem 0.5rem;
    border-radius: 2rem;
}

.promo-meta {
    font-size: 0.8rem;
    color: rgba(232, 232, 238, 0.58);
    margin-bottom: 0;
}

.promo-combo-items {
    list-style: none;
    padding: 0;
    margin: 0 0 0.75rem;
    font-size: 0.88rem;
    color: var(--salon-ink);
}

.promo-combo-items li {
    padding: 0.15rem 0;
}

.promo-combo-items li::before {
    content: '·';
    color: var(--bs-primary);
    font-weight: 700;
    margin-right: 0.35rem;
}

.service-price-discounted .original-price {
    text-decoration: line-through;
    color: rgba(232, 232, 238, 0.58);
    font-size: 0.85rem;
}

.service-day-badge {
    display: inline-block;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    background: rgba(180, 22, 44, 0.16);
    color: rgba(255, 255, 255, 0.90);
    padding: 0.2rem 0.55rem;
    border-radius: 2rem;
    margin-bottom: 0.5rem;
}

code {
    color: rgba(255, 255, 255, 0.92);
}
</style>
