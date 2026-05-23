<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?= base_url() ?>">
    <title>Login — SINOPAL</title>
    <link rel="icon" type="image/png" href="foto/default.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --accent:      #6D8BFF;
            --accent-dark: #4C3DB2;
            --success:     #32C48D;
            --danger:      #FF7D8D;
            --warning:     #FFC552;
            --n1: #0D0D14;
            --n2: #1F2233;
            --n3: #2E3250;
            --n4: #6B7199;
            --n5: #C2C6DA;
            --n6: #F7F8FC;
            --r: 14px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--n1);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            width: 520px; height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(109,139,255,.35) 0%, transparent 70%);
            top: -140px; right: -140px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,125,141,.25) 0%, transparent 70%);
            bottom: -120px; left: -120px;
            pointer-events: none;
        }

        .login-outer {
            width: 100%;
            max-width: 700px;
            padding: 16px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            display: flex;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0,0,0,.55);
            border: 1px solid rgba(255,255,255,.07);
        }

        /* ── LEFT PANEL ── */
        .lp-left {
            width: 260px;
            flex-shrink: 0;
            background: linear-gradient(155deg, var(--accent) 0%, var(--accent-dark) 100%);
            padding: 44px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .lp-left::before {
            content: '';
            position: absolute;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            top: -60px; right: -70px;
        }
        .lp-left::after {
            content: '';
            position: absolute;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            bottom: -50px; left: -40px;
        }

        .lp-logo-box {
            background: #fff;
            border-radius: 12px;
            padding: 10px 14px;
            display: inline-block;
            width: fit-content;
        }
        .lp-logo-box img { height: 38px; display: block; }

        .lp-brand { position: relative; z-index: 1; }
        .lp-brand-name {
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.3px;
            margin-bottom: 6px;
        }
        .lp-brand-desc {
            font-size: 12px;
            color: rgba(255,255,255,.7);
            line-height: 1.6;
        }

        .lp-footer {
            font-size: 11px;
            color: rgba(255,255,255,.45);
            position: relative;
            z-index: 1;
        }

        /* ── RIGHT PANEL ── */
        .lp-right {
            flex: 1;
            background: rgba(20,22,36,.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .lp-title {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
        }
        .lp-sub {
            font-size: 13px;
            color: var(--n4);
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--n5);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .input-group-text {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.09);
            border-right: none;
            color: var(--n4);
            border-radius: 10px 0 0 10px;
        }

        .form-control {
            background: rgba(255,255,255,.05) !important;
            border: 1px solid rgba(255,255,255,.09);
            border-left: none;
            color: #fff !important;
            font-size: 14px;
            padding: 10px 14px;
            border-radius: 0 10px 10px 0;
        }
        .form-control::placeholder { color: var(--n4); }
        .form-control:focus {
            box-shadow: none;
            border-color: var(--accent);
            background: rgba(109,139,255,.07) !important;
        }
        .input-group:focus-within .input-group-text {
            border-color: var(--accent);
        }
        /* password toggle button */
        .input-group-text.toggle-pwd {
            border-left: none;
            border-right: 1px solid rgba(255,255,255,.09);
            border-radius: 0 10px 10px 0;
            cursor: pointer;
        }
        .input-group-text.toggle-pwd:hover { color: var(--accent); }
        #pwdInput { border-radius: 0; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            letter-spacing: .3px;
            transition: opacity .2s, transform .15s, box-shadow .2s;
            margin-top: 6px;
        }
        .btn-login:hover {
            opacity: .92;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(109,139,255,.35);
            color: #fff;
        }
        .btn-login:active { transform: translateY(0); box-shadow: none; }

        .alert {
            font-size: 13px;
            border-radius: 10px;
            border: none;
            padding: 10px 14px;
            margin-bottom: 20px;
        }
        .alert-danger { background: rgba(255,125,141,.15); color: #ffaab5; }
        .alert-success { background: rgba(50,196,141,.15); color: #5febb6; }

        @media (max-width: 600px) {
            .lp-left { display: none; }
            .lp-right { border-radius: 22px; }
        }
    </style>
</head>
<body>
