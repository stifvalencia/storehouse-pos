<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Storehouse') }} - Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: #e0f2fe; /* Azul claro */
            color: #000000;
        }
        .auth-container { width: 100%; max-width: 460px; padding: 1rem; }
        .auth-card {
            background: #ffffff; /* Blanco */
            border: 1px solid #cbd5e1; border-radius: 12px;
            padding: 2.5rem; box-shadow: 0 10px 25px rgba(0,0,0,.05);
        }
        .auth-brand { text-align: center; margin-bottom: 2rem; }
        .auth-brand .brand-icon {
            width: 56px; height: 56px; margin: 0 auto 1rem;
            background: #1d4ed8; /* Azul */
            border-radius: 16px; display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; color: #fff; font-weight: 800;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.3);
        }
        .auth-brand h3 { color: #000000; font-weight: 800; margin-bottom: .25rem; }
        .auth-brand p { color: #334155; font-size: .875rem; }

        .form-label { color: #000000; font-size: .85rem; font-weight: 600; }
        .form-control, .form-select {
            background: #ffffff; border: 1px solid #cbd5e1; color: #000000;
            border-radius: 8px; padding: .65rem 1rem; font-size: .9rem;
            transition: all .3s ease;
        }
        .form-control:focus, .form-select:focus {
            background: #ffffff; border-color: #1d4ed8; color: #000000;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.2);
        }
        .form-control::placeholder { color: #94a3b8; }
        .form-select option { background: #ffffff; color: #000000; }

        .btn-auth {
            width: 100%; padding: .7rem; border-radius: 8px; font-weight: 700;
            background: #1d4ed8; border: none; color: #ffffff !important;
            font-size: .95rem; transition: all .3s ease;
            box-shadow: 0 4px 10px rgba(29, 78, 216, 0.2);
        }
        .btn-auth:hover {
            transform: translateY(-2px); box-shadow: 0 6px 15px rgba(29, 78, 216, 0.3);
            background: #3b82f6; color: #ffffff !important;
        }
        .auth-link { color: #1d4ed8; text-decoration: none; font-size: .85rem; font-weight: 500; transition: color .2s; }
        .auth-link:hover { color: #3b82f6; text-decoration: underline; }

        .form-check-input {
            background-color: #ffffff; border-color: #cbd5e1;
        }
        .form-check-input:checked { background-color: #1d4ed8; border-color: #1d4ed8; }
        .form-check-label { color: #334155; font-size: .85rem; }

        .input-group-text {
            background: #f8fafc; border: 1px solid #cbd5e1; border-right: none;
            color: #64748b; border-radius: 8px 0 0 8px;
        }
        .input-group .form-control { border-left: none; border-radius: 0 8px 8px 0; }

        .divider { display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
        .divider span { color: #64748b; font-size: .75rem; text-transform: uppercase; letter-spacing: 1px; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .auth-card { animation: fadeIn .4s ease; }

        .invalid-feedback { color: #ef4444; font-size: .8rem; }
        .is-invalid { border-color: #ef4444 !important; }
    </style>
</head>
<body>
    <div class="auth-container">
        {{ $slot ?? '' }}
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
