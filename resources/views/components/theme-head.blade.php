<script>
    (function() {
        var theme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', theme);
    })();
</script>
<style>
    *, *::before, *::after {
        transition: background-color 0.35s ease, color 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease !important;
    }

    [data-theme="dark"] body { background: #0f1117 !important; color: #e8eaf0 !important; }
    [data-theme="dark"] .navbar { background: #181c27 !important; border-color: #2a2f45 !important; }
    [data-theme="dark"] .category-bar { background: #181c27 !important; border-color: #2a2f45 !important; }
    [data-theme="dark"] .nav-link { color: #a0a8c0 !important; }
    [data-theme="dark"] .nav-link:hover, [data-theme="dark"] .nav-link.active { color: #4f8ef7 !important; }
    [data-theme="dark"] .card { background: #181c27 !important; border-color: #2a2f45 !important; }
    [data-theme="dark"] .card .card-title { color: #f0f2ff !important; font-weight: 600 !important; }
    [data-theme="dark"] .card .card-text { color: #b0b8d4 !important; }
    [data-theme="dark"] .card-body { color: #c8cfe8 !important; }
    [data-theme="dark"] .badge { color: #fff !important; }
    [data-theme="dark"] h1,[data-theme="dark"] h2,[data-theme="dark"] h3,
    [data-theme="dark"] h4,[data-theme="dark"] h5,[data-theme="dark"] h6 { color: #f0f2ff !important; }
    [data-theme="dark"] p { color: #b0b8d4 !important; }
    [data-theme="dark"] .text-muted { color: #6a7090 !important; }
    [data-theme="dark"] label { color: #a0a8c0 !important; }
    [data-theme="dark"] .form-control { background: #1e2333 !important; border-color: #2a2f45 !important; color: #e8eaf0 !important; }
    [data-theme="dark"] .form-control::placeholder { color: #5a5f78 !important; }
    [data-theme="dark"] .form-select { background-color: #1e2333 !important; border-color: #2a2f45 !important; color: #e8eaf0 !important; }
    [data-theme="dark"] .dropdown-menu { background: #1e2333 !important; border-color: #2a2f45 !important; }
    [data-theme="dark"] .dropdown-item { color: #a0a8c0 !important; }
    [data-theme="dark"] .dropdown-item:hover { background: #2a2f45 !important; color: #e8eaf0 !important; }
    [data-theme="dark"] .dropdown-divider { border-color: #2a2f45 !important; }
    [data-theme="dark"] .table { color: #c8cfe8 !important; }
    [data-theme="dark"] .table td, [data-theme="dark"] .table th { border-color: #2a2f45 !important; }
    [data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > * { background: #1e2333 !important; }
    [data-theme="dark"] .alert-success { background: #0d2e1f !important; border-color: #1a5c3a !important; color: #3ecf8e !important; }
    [data-theme="dark"] .alert-danger { background: #2e0d0d !important; border-color: #5c1a1a !important; color: #f7594f !important; }
    [data-theme="dark"] .bg-white { background: #181c27 !important; }
    [data-theme="dark"] .bg-light { background: #1e2333 !important; }
    [data-theme="dark"] .border, [data-theme="dark"] .border-bottom { border-color: #2a2f45 !important; }
    [data-theme="dark"] .shadow-sm { box-shadow: 0 2px 12px rgba(0,0,0,0.4) !important; }
    [data-theme="dark"] .navbar-brand span { color: #4f8ef7 !important; }
    [data-theme="dark"] .form-check-label { color: #a0a8c0 !important; }
    [data-theme="dark"] .fw-bold, [data-theme="dark"] .fw-semibold { color: #e0e4f8 !important; }
    .theme-toggle { display: flex; align-items: center; gap: 8px; }
    .toggle-icon { font-size: 15px; opacity: 0.5; line-height: 1; transition: opacity 0.3s ease !important; }
    [data-theme="dark"] .toggle-icon.moon { opacity: 1; }
    [data-theme="light"] .toggle-icon.sun { opacity: 1; }
    .toggle-track {
        position: relative; width: 46px; height: 25px;
        background: #d0d4e8; border-radius: 999px; cursor: pointer;
        border: 1.5px solid #c0c6de; flex-shrink: 0;
    }
    [data-theme="dark"] .toggle-track { background: #2a2f45; border-color: #3a4060; }
    .toggle-knob {
        position: absolute; top: 2px; left: 2px;
        width: 19px; height: 19px; background: #fff;
        border-radius: 50%; box-shadow: 0 1px 5px rgba(0,0,0,0.25);
    }
    [data-theme="dark"] .toggle-knob { transform: translateX(21px); }
    [data-theme="dark"] input[type="number"] { color-scheme: dark; }
</style>
