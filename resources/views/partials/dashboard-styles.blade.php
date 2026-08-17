<style>
    :root {
        --sidebar-width: 260px;
        --bg-dark: #f0f5fc; /* Azul muy claro */
        --bg-card: #ffffff;
        --bg-card-hover: #f1f5f9;
        --accent: #1d4ed8; /* Azul intenso (blue-700) */
        --accent-light: #3b82f6; /* Azul medio (blue-500) */
        --accent-glow: rgba(29, 78, 216, 0.25);
        --text-primary: #000000;
        --text-secondary: #334155;
        --border-color: #cbd5e1;
        --success: #22c55e;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #06b6d4;
    }
    * { font-family: 'Inter', sans-serif; }
    body { background: var(--bg-dark); color: var(--text-primary); min-height: 100vh; overflow-x: hidden; }

    .sidebar {
        position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh;
        background: #ffffff; /* Blanco */
        border-right: 1px solid var(--border-color); z-index: 1040;
        transition: all .3s ease; display: flex; flex-direction: column;
        box-shadow: 2px 0 10px rgba(0,0,0,0.05);
    }
    .sidebar-brand {
        padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: .75rem;
        border-bottom: 1px solid var(--border-color);
    }
    .sidebar-brand .brand-icon {
        width: 40px; height: 40px; background: var(--accent);
        border-radius: 10px; display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem; color: #fff; font-weight: 800;
    }
    .sidebar-brand h5 { margin: 0; font-weight: 700; font-size: 1.1rem; color: var(--text-primary); }
    .sidebar-brand small { color: var(--text-secondary); font-size: .7rem; text-transform: uppercase; letter-spacing: 1px; }

    .sidebar-nav { flex: 1; overflow-y: auto; padding: .75rem 0; }
    .sidebar-nav::-webkit-scrollbar { width: 4px; }
    .sidebar-nav::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 4px; }

    .nav-section-title {
        padding: .5rem 1.5rem; font-size: .65rem; text-transform: uppercase;
        letter-spacing: 1.5px; color: var(--text-secondary); font-weight: 600; margin-top: .5rem;
    }
    .sidebar-link {
        display: flex; align-items: center; gap: .75rem;
        padding: .6rem 1.5rem; color: var(--text-secondary);
        text-decoration: none; font-size: .875rem; font-weight: 500;
        transition: all .2s ease; border-left: 3px solid transparent; margin: 1px 0;
    }
    .sidebar-link:hover { color: var(--text-primary); background: rgba(29,78,216,.08); border-left-color: var(--accent-light); }
    .sidebar-link.active { color: var(--accent); background: rgba(29,78,216,.12); border-left-color: var(--accent); font-weight: 600; }
    .sidebar-link i { font-size: 1.1rem; width: 22px; text-align: center; }

    .sidebar-footer {
        padding: 1rem 1.5rem; border-top: 1px solid var(--border-color); background: #f8fafc;
    }
    .sidebar-user { display: flex; align-items: center; gap: .75rem; }
    .sidebar-avatar {
        width: 36px; height: 36px; border-radius: 10px;
        background: var(--accent);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .85rem; color: #fff;
    }
    .sidebar-user-info small { color: var(--text-secondary); font-size: .7rem; }
    .sidebar-user-info span { display: block; font-size: .85rem; font-weight: 600; color: var(--text-primary); }

    .main-content { margin-left: var(--sidebar-width); min-height: 100vh; transition: margin .3s ease; }

    .top-navbar {
        height: 64px; background: #ffffff;
        border-bottom: 1px solid var(--border-color);
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 1.5rem; position: sticky; top: 0; z-index: 1030;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .top-navbar .page-title { font-weight: 700; font-size: 1.1rem; color: var(--text-primary); }

    .btn-icon {
        width: 38px; height: 38px; border-radius: 10px; border: 1px solid var(--border-color);
        background: transparent; color: var(--text-secondary); display: flex;
        align-items: center; justify-content: center; transition: all .2s;
    }
    .btn-icon:hover { background: var(--bg-card-hover); color: var(--accent); border-color: var(--accent); }

    .content-area { padding: 1.5rem; }

    .glass-card, .card {
        background: var(--bg-card); border: 1px solid var(--border-color);
        border-radius: 12px; transition: all .3s ease; color: var(--text-primary);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .glass-card:hover { border-color: var(--accent); box-shadow: 0 0 15px var(--accent-glow); }

    .stat-card { padding: 1.25rem 1.5rem; }
    .stat-card .stat-icon {
        width: 48px; height: 48px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
    }
    .stat-card .stat-value { font-size: 1.75rem; font-weight: 800; color: var(--text-primary); }
    .stat-card .stat-label { font-size: .8rem; color: var(--text-secondary); font-weight: 500; }

    .badge-role { font-size: .7rem; padding: .35em .65em; border-radius: 6px; font-weight: 600; }

    .table-dark-custom, .table { background: #ffffff; color: var(--text-primary); }
    .table th, .table-dark-custom th { color: var(--text-secondary); font-size: .75rem; text-transform: uppercase; letter-spacing: 1px; border-color: var(--border-color); font-weight: 600; }
    .table td, .table-dark-custom td { border-color: var(--border-color); vertical-align: middle; font-size: .875rem; color: var(--text-primary); }
    .table-dark-custom tbody tr:hover, .table-hover > tbody > tr:hover { background: rgba(29,78,216,.05); color: var(--text-primary); }
    .table-striped > tbody > tr:nth-of-type(odd) { background-color: rgba(0,0,0,.02); color: var(--text-primary); }

    .card-header { background-color: #f8fafc; border-bottom: 1px solid var(--border-color); font-weight: 600; color: var(--text-primary); }
    .card-header.bg-primary { background: var(--accent) !important; color: #fff !important; }
    
    .form-control, .form-select { background: #ffffff; border: 1px solid var(--border-color); color: var(--text-primary); }
    .form-control:focus, .form-select:focus { background: #ffffff; border-color: var(--accent); color: var(--text-primary); box-shadow: 0 0 0 3px rgba(29,78,216,.2); }
    .form-label { color: var(--text-primary); font-weight: 500; }
    .bg-light { background: #ffffff !important; }
    
    .btn-primary, .btn-auth, .btn-success, .btn-info { background: var(--accent); border-color: var(--accent); color: #ffffff !important; font-weight: 600; }
    .btn-primary:hover, .btn-auth:hover, .btn-success:hover, .btn-info:hover { background: var(--accent-light); border-color: var(--accent-light); color: #ffffff !important; }
    .btn-warning { background: var(--warning); border-color: var(--warning); color: #fff !important; }
    .btn-danger { color: #fff !important; background: var(--danger); border-color: var(--danger); }
    .btn-outline-danger { color: var(--danger); border-color: var(--danger); }
    a { color: var(--accent); text-decoration: none; }
    a:hover { color: var(--accent-light); }

    .sidebar-toggle { display: none; }
    @media (max-width: 991.98px) {
        .sidebar { transform: translateX(-100%); }
        .sidebar.show { transform: translateX(0); }
        .main-content { margin-left: 0; }
        .sidebar-toggle { display: flex; }
        .sidebar-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1035; display: none; }
        .sidebar-overlay.show { display: block; }
    }

    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .fade-in-up { animation: fadeInUp .5s ease forwards; }
    .delay-1 { animation-delay: .1s; opacity: 0; }
    .delay-2 { animation-delay: .2s; opacity: 0; }
    .delay-3 { animation-delay: .3s; opacity: 0; }
    .delay-4 { animation-delay: .4s; opacity: 0; }
</style>
