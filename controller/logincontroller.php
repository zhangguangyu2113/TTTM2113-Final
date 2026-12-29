<?php

class LoginController extends Controller
{
    public function index()
    {
        if (isset($_SESSION['staff_num'])) {
            header('Location: ' . BASE_URL . 'home.php');
            exit;
        }

        require_once __DIR__ . '/../config/turnstile.php';

        $error = $_SESSION['login_error'] ?? '';
        unset($_SESSION['login_error']);

        require __DIR__ . '/../view/login.php';
    }

    private function verifyTurnstile($token)
    {
        require_once __DIR__ . '/../config/turnstile.php';

        if (empty($token)) {
            return false;
        }

        if (!function_exists('curl_init')) {
            error_log('PHP cURL extension is not enabled.');
            return false;
        }

        $postData = [
            'secret' => TURNSTILE_SECRET_KEY,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ];

        $ch = curl_init(
            'https://challenges.cloudflare.com/turnstile/v0/siteverify'
        );

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($postData),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false) {
            error_log('Turnstile request failed: ' . curl_error($ch));
            curl_close($ch);
            return false;
        }

        curl_close($ch);

        if ($httpCode !== 200) {
            error_log('Turnstile returned HTTP status: ' . $httpCode);
            return false;
        }

        $result = json_decode($response, true);

        return isset($result['success']) && $result['success'] === true;
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                'Location: ' . BASE_URL .
                'home.php?controller=logincontroller&action=index'
            );
            exit;
        }

        $staffId = trim($_POST['staff_num'] ?? '');
        $password = $_POST['staff_password'] ?? '';
        $turnstileToken = $_POST['cf-turnstile-response'] ?? '';

        if ($staffId === '' || $password === '') {
            $_SESSION['login_error'] =
                'Please enter both Staff ID and Password.';

            header(
                'Location: ' . BASE_URL .
                'home.php?controller=logincontroller&action=index'
            );
            exit;
        }

        // Verify Cloudflare CAPTCHA first.
        if (!$this->verifyTurnstile($turnstileToken)) {
            $_SESSION['login_error'] =
                'CAPTCHA verification failed. Please try again.';

            header(
                'Location: ' . BASE_URL .
                'home.php?controller=logincontroller&action=index'
            );
            exit;
        }

        // Verify Staff ID and MD5 password.
        $model = $this->model('loginmodel');
        $staff = $model->authenticate($staffId, $password);

        if (!$staff) {
            $_SESSION['login_error'] =
                'Incorrect Staff ID or Password.';

            header(
                'Location: ' . BASE_URL .
                'home.php?controller=logincontroller&action=index'
            );
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['staff_num'] = $staff['fld_staff_num'];
        $_SESSION['staff_name'] = $staff['fld_staff_name'];
        $_SESSION['staff_email'] = $staff['fld_staff_email'];
        $_SESSION['staff_role'] = $staff['fld_staff_role'];

        header('Location: ' . BASE_URL . 'home.php');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        header(
            'Location: ' . BASE_URL .
            'home.php?controller=logincontroller&action=index'
        );
        exit;
    }
}