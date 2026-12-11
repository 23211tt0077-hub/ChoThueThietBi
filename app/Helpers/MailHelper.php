<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../../PHPMailer/src/SMTP.php';

class MailHelper {
    /**
     * Khởi tạo cấu hình Gmail SMTP dùng chung
     */
    private static function createMailer() {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hoanthang0307@gmail.com';
        $mail->Password   = 'vaonpseazmevbkag';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->Encoding   = 'base64';
        $mail->Timeout    = 20;

        // Bỏ qua kiểm tra chứng chỉ SSL cục bộ trên XAMPP Windows
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom('hoanthang0307@gmail.com', 'ChoThueThietBi');
        $mail->addReplyTo('hoanthang0307@gmail.com', 'Ho tro ChoThueThietBi');

        return $mail;
    }

    /**
     * Gửi mật khẩu mới trực tiếp về hộp thư Gmail mà người dùng đã nhập
     */
    public static function sendNewPassword($toEmail, $newPassword, $userName = '') {
        $mail = self::createMailer();
        $year = date('Y');
        $time = date('H:i d/m/Y');

        $safeEmail = htmlspecialchars($toEmail, ENT_QUOTES, 'UTF-8');
        $safePass  = htmlspecialchars($newPassword, ENT_QUOTES, 'UTF-8');
        $greeting  = !empty($userName)
            ? 'Xin chào <strong>' . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . '</strong>,'
            : 'Xin chào,';
        $plainGreeting = !empty($userName) ? "Xin chào {$userName}," : 'Xin chào,';

        try {
            $mail->addAddress($toEmail, $userName);

            $mail->isHTML(true);
            $mail->Subject = 'Mật Khẩu Mới Cho Tài Khoản ChoThueThietBi';
            $mail->Body    = "
            <!DOCTYPE html>
            <html lang='vi'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            </head>
            <body style=\"margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Tahoma, Arial, sans-serif; color:#1e293b;\">
                <table width='100%' cellpadding='0' cellspacing='0' style='background-color:#f1f5f9; padding:32px 16px;'>
                    <tr>
                        <td align='center'>
                            <table width='600' cellpadding='0' cellspacing='0' style='max-width:600px; width:100%; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 8px 24px rgba(15,23,42,0.08);'>
                                <tr>
                                    <td style='background:linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%); padding:28px 32px; text-align:center;'>
                                        <div style='font-size:24px; font-weight:800; color:#ffffff; letter-spacing:0.5px;'>ChoThueThietBi</div>
                                        <div style='font-size:13px; color:#bfdbfe; margin-top:6px;'>Hệ thống bán &amp; cho thuê thiết bị công nghệ</div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding:32px;'>
                                        <h1 style='margin:0 0 14px 0; font-size:21px; color:#0f172a;'>Cấp lại mật khẩu đăng nhập</h1>
                                        <p style='margin:0 0 12px 0; font-size:15px; line-height:1.6;'>{$greeting}</p>
                                        <p style='margin:0 0 22px 0; font-size:15px; line-height:1.6; color:#475569;'>
                                            Hệ thống vừa nhận được yêu cầu khôi phục mật khẩu cho tài khoản <strong>{$safeEmail}</strong> lúc {$time}. Dưới đây là mật khẩu mới của bạn:
                                        </p>

                                        <div style='background:#eff6ff; border:2px dashed #2563eb; border-radius:10px; padding:22px; text-align:center; margin:24px 0;'>
                                            <div style='font-size:12px; text-transform:uppercase; letter-spacing:1px; color:#475569; margin-bottom:8px; font-weight:600;'>Mật khẩu mới của bạn</div>
                                            <div style='font-family:Consolas, \"Courier New\", monospace; font-size:26px; font-weight:800; color:#1d4ed8; letter-spacing:3px;'>{$safePass}</div>
                                        </div>

                                        <div style='background:#f8fafc; border-left:4px solid #2563eb; border-radius:6px; padding:14px 18px; margin:20px 0; font-size:14px; color:#334155;'>
                                            <strong>Hướng dẫn đăng nhập:</strong>
                                            <ol style='margin:8px 0 0 18px; padding:0; line-height:1.7;'>
                                                <li>Sao chép chính xác mật khẩu mới ở khung phía trên (phân biệt chữ hoa, chữ thường).</li>
                                                <li>Đăng nhập bằng email <strong>{$safeEmail}</strong> và mật khẩu mới.</li>
                                                <li>Vào mục <strong>Tài khoản &rarr; Đổi mật khẩu</strong> để thiết lập mật khẩu riêng dễ nhớ và bảo mật hơn.</li>
                                            </ol>
                                        </div>

                                        <div style='background:#fffbeb; border:1px solid #fcd34d; border-radius:8px; padding:14px 16px; margin-top:20px; font-size:13px; color:#92400e;'>
                                            <strong>Lưu ý bảo mật:</strong> Tuyệt đối không chia sẻ mật khẩu này cho bất kỳ ai. Nếu bạn không thực hiện yêu cầu này, vui lòng đăng nhập và đổi mật khẩu ngay lập tức.
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style='background:#f8fafc; padding:18px 32px; text-align:center; border-top:1px solid #e2e8f0; font-size:12.5px; color:#64748b;'>
                                        <p style='margin:0 0 4px 0;'><strong>ChoThueThietBi</strong> — Giải pháp thiết bị công nghệ &amp; sự kiện</p>
                                        <p style='margin:0;'>&copy; {$year} ChoThueThietBi. All rights reserved.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
            </html>";

            $mail->AltBody = "{$plainGreeting}\n\n"
                . "Hệ thống ChoThueThietBi đã cấp mật khẩu mới cho tài khoản {$toEmail} lúc {$time}.\n"
                . "Mật khẩu mới của bạn: {$newPassword}\n\n"
                . "Vui lòng đăng nhập bằng mật khẩu mới này và đổi lại mật khẩu trong trang Tài khoản để đảm bảo an toàn.\n"
                . "Không chia sẻ mật khẩu này cho bất kỳ ai.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            return $mail->ErrorInfo;
        }
    }

    /**
     * Giữ lại hàm gửi mã xác nhận 8 ký tự để tương thích ngược nếu cần dùng
     */
    public static function sendResetCode($toEmail, $code) {
        $mail = self::createMailer();
        $year = date('Y');

        try {
            $mail->addAddress($toEmail);

            $mail->isHTML(true);
            $mail->Subject = 'Mã Xác Thực Đặt Lại Mật Khẩu - ChoThueThietBi';
            $mail->Body    = "
            <!DOCTYPE html>
            <html lang='vi'>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; background-color: #f4f4f4; }
                    .email-container { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
                    .header { text-align: center; margin-bottom: 25px; }
                    .logo { font-size: 24px; font-weight: bold; color: #2563eb; margin-bottom: 8px; }
                    .title { color: #1f2937; font-size: 20px; margin: 0; }
                    .verification-code { background: #f8fafc; border: 2px dashed #2563eb; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
                    .code { font-family: 'Courier New', monospace; font-size: 24px; font-weight: bold; color: #2563eb; letter-spacing: 3px; }
                    .footer { text-align: center; margin-top: 25px; padding-top: 15px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 13px; }
                </style>
            </head>
            <body>
                <div class='email-container'>
                    <div class='header'>
                        <div class='logo'>ChoThueThietBi</div>
                        <h1 class='title'>Mã Xác Thực Đặt Lại Mật Khẩu</h1>
                    </div>
                    <p>Xin chào,</p>
                    <p>Mã xác thực đặt lại mật khẩu cho tài khoản <strong>" . htmlspecialchars($toEmail, ENT_QUOTES, 'UTF-8') . "</strong> của bạn là:</p>
                    <div class='verification-code'>
                        <div class='code'>" . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . "</div>
                    </div>
                    <p>Mã có hiệu lực trong vòng 15 phút. Không chia sẻ mã này với bất kỳ ai.</p>
                    <div class='footer'>
                        <p>&copy; {$year} ChoThueThietBi. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>";
            $mail->AltBody = "Mã xác thực đặt lại mật khẩu tài khoản {$toEmail} của bạn là: {$code} (hiệu lực 15 phút).";

            $mail->send();
            return true;
        } catch (Exception $e) {
            return $mail->ErrorInfo;
        }
    }
}
