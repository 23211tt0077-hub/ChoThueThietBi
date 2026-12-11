<?php
/**
 * @var string $email
 * @var string $error
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu — ChoThueThietBi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 48%, #e0f2fe 100%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .auth-wrapper {
            width: 100%;
            max-width: 960px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.02fr 1.18fr;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12), 0 4px 16px rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.9);
        }
        .brand-panel {
            position: relative;
            background: linear-gradient(155deg, #0f172a 0%, #1e3a5f 55%, #1d4ed8 100%);
            color: #ffffff;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .brand-panel::before,
        .brand-panel::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .brand-panel::before {
            width: 280px;
            height: 280px;
            top: -90px;
            right: -90px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, rgba(56, 189, 248, 0) 70%);
        }
        .brand-panel::after {
            width: 240px;
            height: 240px;
            bottom: -80px;
            left: -70px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.22) 0%, rgba(249, 115, 22, 0) 70%);
        }
        .brand-top { position: relative; z-index: 1; }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: 0.3px;
            margin-bottom: 34px;
        }
        .brand-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #38bdf8, #2563eb);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        }
        .brand-panel h1 {
            font-size: 27px;
            line-height: 1.3;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .brand-panel p.lead {
            font-size: 14.5px;
            line-height: 1.65;
            color: #cbd5e1;
            margin-bottom: 28px;
        }
        .feature-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13.5px;
            line-height: 1.5;
            color: #e2e8f0;
        }
        .feature-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .brand-bottom {
            position: relative;
            z-index: 1;
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #bae6fd;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: color 0.2s, transform 0.2s;
        }
        .back-home:hover { color: #ffffff; transform: translateX(-2px); }

        .form-panel {
            padding: 44px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-header { margin-bottom: 26px; }
        .form-badge {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #2563eb;
            background: #eff6ff;
            padding: 5px 11px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .form-header h2 {
            font-size: 25px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .form-header p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.55;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.5;
            margin-bottom: 20px;
        }
        .alert svg { flex-shrink: 0; margin-top: 1px; }
        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .form-group { margin-bottom: 18px; }
        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 7px;
        }
        label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }
        .label-row label { margin-bottom: 0; }
        .req { color: #ef4444; }
        .forgot-link {
            font-size: 13px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        .forgot-link:hover { text-decoration: underline; }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            left: 13px;
            color: #94a3b8;
            display: inline-flex;
            pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14.5px;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .input-wrap input.has-toggle { padding-right: 44px; }
        .input-wrap input:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        }
        .input-wrap input::placeholder { color: #94a3b8; }

        .toggle-pw {
            position: absolute;
            right: 10px;
            background: transparent;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-pw:hover { color: #0f172a; background: #e2e8f0; }

        .btn-primary {
            width: 100%;
            padding: 13px 18px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
            transition: transform 0.15s, box-shadow 0.2s, opacity 0.2s;
            margin-top: 4px;
            text-decoration: none;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 22px rgba(37, 99, 235, 0.32);
        }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 8px 18px rgba(5, 150, 105, 0.25);
        }
        .btn-success:hover {
            box-shadow: 0 12px 22px rgba(5, 150, 105, 0.32);
        }

        .btn-secondary {
            width: 100%;
            padding: 11px 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
            margin-top: 10px;
        }
        .btn-secondary:hover { background: #f8fafc; border-color: #94a3b8; }

        .auth-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }
        .auth-footer a {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }
        .auth-footer a:hover { text-decoration: underline; }

        .pw-strength {
            margin-top: 7px;
            font-size: 12px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .pw-bar {
            flex: 1;
            height: 5px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }
        .pw-bar-fill {
            height: 100%;
            width: 0%;
            border-radius: 999px;
            transition: width 0.25s, background-color 0.25s;
        }

        .success-box {
            background: #f0fdf4;
            border: 1.5px solid #86efac;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 18px;
        }
        .success-box-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }
        .success-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #16a34a;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .success-box h3 { font-size: 16.5px; color: #14532d; margin: 0; }
        .success-box p { font-size: 13.8px; color: #166534; line-height: 1.6; margin: 0 0 10px 0; }
        .success-box ul {
            margin: 8px 0 0 18px;
            font-size: 13px;
            color: #166534;
            line-height: 1.6;
        }

        .hint-note {
            margin-top: 14px;
            padding: 12px 14px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 12.8px;
            color: #475569;
            line-height: 1.55;
        }

        .code-input {
            letter-spacing: 5px;
            font-size: 18px !important;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
            padding-left: 14px !important;
        }

        @media (max-width: 820px) {
            .auth-wrapper { grid-template-columns: 1fr; max-width: 480px; }
            .brand-panel { padding: 30px 26px; }
            .feature-list { display: none; }
            .brand-bottom { margin-top: 16px; padding-top: 14px; }
            .form-panel { padding: 30px 24px; }
            .form-row-2 { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <aside class="brand-panel">
            <div class="brand-top">
                <a href="/DOANBe1/" class="brand-logo">
                    <span class="brand-logo-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </span>
                    <span>ChoThueThietBi</span>
                </a>
                <h1>Thiết lập mật khẩu mới</h1>
                <p class="lead">Nhập mã bảo mật đã nhận qua email và chọn mật khẩu mới an toàn cho tài khoản của bạn.</p>
            </div>
            <div class="brand-bottom">
                <a href="/DOANBe1/auth/login" class="back-home">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Quay lại đăng nhập</span>
                </a>
            </div>
        </aside>

        <main class="form-panel">
            <div class="form-header">
                <span class="form-badge">Bảo mật tài khoản</span>
                <h2>Đặt lại mật khẩu</h2>
                <p>Mã xác nhận 8 ký tự đã được gửi tới <strong><?= htmlspecialchars($email ?? '') ?></strong>.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="/DOANBe1/auth/resetPassword" method="POST">
                <div class="form-group">
                    <label for="reset-code">Mã bảo mật (8 ký tự) <span class="req">*</span></label>
                    <div class="input-wrap">
                        <input id="reset-code" type="text" name="code" maxlength="8" class="code-input" required placeholder="XXXXXXXX">
                    </div>
                </div>

                <div class="form-group">
                    <label for="reset-password">Mật khẩu mới <span class="req">*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input id="reset-password" class="has-toggle" type="password" name="password" minlength="6" required placeholder="Tối thiểu 6 ký tự">
                        <button type="button" class="toggle-pw" data-target="reset-password" aria-label="Hiện mật khẩu">
                            <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-closed" style="display:none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reset-confirm">Xác nhận mật khẩu mới <span class="req">*</span></label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </span>
                        <input id="reset-confirm" class="has-toggle" type="password" name="confirm_password" minlength="6" required placeholder="Nhập lại mật khẩu mới">
                        <button type="button" class="toggle-pw" data-target="reset-confirm" aria-label="Hiện mật khẩu">
                            <svg class="icon-eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-closed" style="display:none;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-success">Đổi mật khẩu &amp; Đăng nhập</button>
            </form>
        </main>
    </div>

    <script>
        document.querySelectorAll('.toggle-pw').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var targetId = btn.getAttribute('data-target');
                var input = document.getElementById(targetId);
                if (!input) return;
                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.setAttribute('aria-label', isPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
                btn.querySelector('.icon-eye-open').style.display = isPassword ? 'none' : 'block';
                btn.querySelector('.icon-eye-closed').style.display = isPassword ? 'block' : 'none';
            });
        });
    </script>
</body>
</html>
