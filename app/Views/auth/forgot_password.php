<?php
/**
 * @var string $error
 * @var string $success
 * @var string $oldEmail
 * @var string $sentEmail
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="/DOANBe1/public/images/favicon.avif">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu — ChoThueThietBi</title>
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
        <!-- Cột trái: Thương hiệu -->
        <aside class="brand-panel">
            <div class="brand-top">
                <a href="/DOANBe1/" class="brand-logo">
                    <span class="brand-logo-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    </span>
                    <span>ChoThueThietBi</span>
                </a>
                <h1>Khôi phục quyền truy cập nhanh chóng</h1>
                <p class="lead">Đừng lo lắng nếu bạn quên mật khẩu. Chỉ cần nhập đúng Gmail đã đăng ký, hệ thống sẽ cấp và gửi mật khẩu mới trực tiếp về hộp thư của bạn.</p>

                <ul class="feature-list">
                    <li>
                        <span class="feature-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <span>Tạo tự động mật khẩu mới có độ bảo mật cao (chữ hoa, thường, số, ký tự đặc biệt)</span>
                    </li>
                    <li>
                        <span class="feature-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <span>Gửi thẳng đến đúng hộp thư Gmail bạn nhập qua giao thức bảo mật SMTP</span>
                    </li>
                    <li>
                        <span class="feature-icon">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <span>Có thể đổi lại mật khẩu theo ý muốn ngay sau khi đăng nhập thành công</span>
                    </li>
                </ul>
            </div>

            <div class="brand-bottom">
                <a href="/DOANBe1/" class="back-home">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    <span>Quay lại trang chủ</span>
                </a>
            </div>
        </aside>

        <!-- Cột phải: Form quên mật khẩu -->
        <main class="form-panel">
            <div class="form-header">
                <span class="form-badge" style="color:#d97706; background:#fffbeb;">Khôi phục mật khẩu</span>
                <h2>Quên mật khẩu?</h2>
                <p>Nhập địa chỉ Gmail đã đăng ký tài khoản. Hệ thống sẽ tạo mật khẩu mới và gửi trực tiếp về hộp thư Gmail của bạn.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="success-box">
                    <div class="success-box-head">
                        <span class="success-circle">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                        <h3>Đã gửi mật khẩu mới thành công!</h3>
                    </div>
                    <p>Mật khẩu mới đã được gửi về đúng hộp thư <strong><?= htmlspecialchars($sentEmail ?? $oldEmail ?? '') ?></strong>.</p>
                    <ul>
                        <li>Mở Gmail và kiểm tra <strong>Hộp thư đến</strong> (hoặc mục <strong>Thư rác / Spam</strong> nếu chưa thấy sau 1 phút).</li>
                        <li>Sử dụng mật khẩu mới trong email để đăng nhập vào hệ thống.</li>
                        <li>Khuyến nghị vào trang <strong>Tài khoản</strong> để đổi lại mật khẩu riêng của bạn.</li>
                    </ul>
                </div>

                <a href="/DOANBe1/auth/login?email=<?= urlencode($sentEmail ?? $oldEmail ?? '') ?>" class="btn-primary">
                    <span>Đi tới trang Đăng nhập</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="/DOANBe1/auth/forgotPassword" class="btn-secondary">Gửi lại cho một địa chỉ Email khác</a>
            <?php else: ?>
                <form action="/DOANBe1/auth/forgotPassword" method="POST" id="forgotForm">
                    <div class="form-group">
                        <label for="forgot-email">Địa chỉ Gmail đã đăng ký <span class="req">*</span></label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <input id="forgot-email" type="email" name="email" value="<?= htmlspecialchars($oldEmail ?? '') ?>" placeholder="nhapgmailcuaban@gmail.com" autocomplete="email" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" id="submitForgotBtn">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        <span id="submitForgotText">Gửi mật khẩu mới về Gmail</span>
                    </button>
                </form>

                <div class="hint-note">
                    <strong>Lưu ý:</strong> Mật khẩu cũ của bạn sẽ chỉ được thay đổi sau khi hệ thống gửi thành công mật khẩu mới đến hộp thư Gmail bạn đã nhập.
                </div>
            <?php endif; ?>

            <div class="auth-footer">
                Nhớ lại mật khẩu rồi? <a href="/DOANBe1/auth/login">Quay lại Đăng nhập</a>
            </div>
        </main>
    </div>

    <script>
        (function() {
            var form = document.getElementById('forgotForm');
            var btn  = document.getElementById('submitForgotBtn');
            var text = document.getElementById('submitForgotText');
            if (!form || !btn) return;

            form.addEventListener('submit', function() {
                btn.disabled = true;
                if (text) text.textContent = 'Đang gửi mật khẩu mới về Gmail...';
            });
        })();
    </script>
</body>
</html>
