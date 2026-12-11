<?php

class NewsletterController extends Controller
{
    public function subscribe()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /DOANBe1/');
            exit;
        }

        // Khớp với name="newsletter_email" trong footer.php
        $email = trim($_POST['newsletter_email'] ?? '');

        $newsletterModel = $this->model('NewsletterModel');
        // Trả về: 'success', 'exists', 'invalid' hoặc 'error'
        $status = $newsletterModel->subscribe($email);

        $_SESSION['newsletter_result'] = [
            'status' => $status,
            'email'  => $email
        ];

        header('Location: /DOANBe1/newsletter/success');
        exit;
    }

    public function success()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $result = $_SESSION['newsletter_result'] ?? [
            'status' => 'success',
            'email'  => ''
        ];
        unset($_SESSION['newsletter_result']);

        $this->view('newsletter/success', $result);
    }
}