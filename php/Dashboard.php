<?php

declare(strict_types=1);

function handleDashboard(array $config, array $services, string $method, string $requestedPath): void
{
    header('Cache-Control: private, no-store');
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('Referrer-Policy: no-referrer');
    header('Content-Type: text/html; charset=utf-8');

    $settings = $config['dashboard'];
    if ($settings['username'] === '' || password_get_info($settings['password_hash'])['algo'] === null) {
        http_response_code(404);
        if ($method !== 'HEAD') {
            echo 'Page not found.';
        }
        return;
    }

    if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
        http_response_code(405);
        header('Allow: GET, HEAD, POST');
        return;
    }

    $https = in_array(strtolower((string) ($_SERVER['HTTPS'] ?? '')), ['on', '1'], true);
    if ($config['production'] && !$https) {
        if ($method === 'POST') {
            http_response_code(403);
            return;
        }
        header('Location: ' . $config['url'] . '/admin/', true, 308);
        return;
    }

    if ($requestedPath !== '/admin/') {
        header('Location: /admin/', true, 308);
        return;
    }
    if ($method === 'HEAD') {
        return;
    }

    startDashboardSession($config['secure']);
    $now = time();
    $credentialVersion = hash('sha256', $settings['username'] . "\0" . $settings['password_hash']);
    $session = $_SESSION['dashboard_auth'] ?? null;
    $signedIn = is_array($session)
        && hash_equals($credentialVersion, $session['version'])
        && $session['active'] + 1800 > $now
        && $session['started'] + 28800 > $now;

    if ($signedIn) {
        $_SESSION['dashboard_auth']['active'] = $now;
    } else {
        unset($_SESSION['dashboard_auth'], $_SESSION['dashboard_filters']);
    }

    $csrf = $_SESSION['dashboard_csrf'] ??= bin2hex(random_bytes(32));
    $error = '';
    if ($method === 'POST') {
        $token = $_POST['csrf'] ?? '';
        $action = $_POST['action'] ?? '';
        if (!is_string($token) || !hash_equals($csrf, $token)) {
            http_response_code(403);
            $error = 'This form has expired. Refresh the page and try again.';
        } elseif ($signedIn && $action === 'sign-out') {
            endDashboardSession($config['secure']);
            dashboardRedirect();
            return;
        } elseif ($signedIn && in_array($action, ['filter', 'clear-filters'], true)) {
            $_SESSION['dashboard_filters'] = dashboardFilters($action === 'filter' ? $_POST : []);
            dashboardRedirect();
            return;
        } elseif (!$signedIn && $action === 'sign-in') {
            $wait = dashboardLoginWait($settings['state_dir'], $now);
            if ($wait > 0) {
                http_response_code(429);
                header('Retry-After: ' . $wait);
                $error = 'Too many sign-in attempts. Wait a few minutes and try again.';
            } else {
                $username = dashboardInput($_POST['username'] ?? '', 160);
                $password = $_POST['password'] ?? '';
                $valid = is_string($password) && strlen($password) <= 1024
                    && password_verify($password, $settings['password_hash']);
                if ($valid && hash_equals($settings['username'], $username)) {
                    if (!session_regenerate_id(true)) {
                        throw new RuntimeException('Could not renew the dashboard session.');
                    }
                    $_SESSION = [
                        'dashboard_auth' => ['version' => $credentialVersion, 'started' => $now, 'active' => $now],
                        'dashboard_csrf' => bin2hex(random_bytes(32)),
                    ];
                    dashboardRedirect();
                    return;
                }
                http_response_code(401);
                $error = 'The username or password is incorrect.';
            }
        } else {
            http_response_code(403);
            $error = 'Sign in again to continue.';
        }
    }

    $filters = dashboardFilters($_SESSION['dashboard_filters'] ?? []);
    session_write_close();

    if (!$signedIn) {
        view('dashboard/layout', compact('config', 'csrf', 'error', 'signedIn'));
        return;
    }

    require __DIR__ . '/DashboardData.php';
    $requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
    $enquiryId = filter_var($_GET['enquiry'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata'));
    $report = null;

    try {
        if ($config['production']) {
            requireProductionDatabaseCredentials($config['database']);
        }
        $table = enquiryTableName($config['database']);
        $connection = database($config['database']);
        $report = dashboardData($connection, $table, $today, $filters, $requestedPage, $enquiryId);
    } catch (PDOException | InvalidArgumentException $exception) {
        http_response_code(503);
        $details = $exception instanceof PDOException ? databaseFailureDetails($exception) : $exception->getMessage();
        error_log('Algoritha enquiries dashboard could not load: ' . $details);
        $error = 'Enquiries are temporarily unavailable. Please try again later.';
    }

    view('dashboard/layout', compact('config', 'services', 'csrf', 'error', 'report', 'filters', 'enquiryId', 'signedIn'));
}

function startDashboardSession(bool $secure): void
{
    session_name('algoritha_dashboard');
    session_cache_limiter('');
    if (!session_start([
        'cookie_path' => '/admin/',
        'cookie_lifetime' => 0,
        'cookie_secure' => $secure,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'use_trans_sid' => false,
    ])) {
        throw new RuntimeException('Could not start the dashboard session.');
    }
}

function endDashboardSession(bool $secure): void
{
    $_SESSION = [];
    session_destroy();
    setcookie(session_name(), '', [
        'expires' => 1,
        'path' => '/admin/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
}

function dashboardRedirect(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    header('Location: /admin/', true, 303);
}

function dashboardInput(mixed $input, int $limit): string
{
    if (!is_string($input)) {
        return '';
    }
    $value = trim($input);
    return strlen($value) <= $limit && preg_match('//u', $value) === 1 ? $value : '';
}

function dashboardFilters(array $input): array
{
    $period = $input['period'] ?? 'all';
    return [
        'search' => dashboardInput($input['search'] ?? '', 160),
        'service' => dashboardInput($input['service'] ?? '', 64),
        'period' => in_array($period, ['all', '7', '30', '90'], true) ? $period : 'all',
    ];
}

function dashboardLoginWait(string $directory, int $now): int
{
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Could not create the private dashboard state directory.');
    }

    $file = fopen($directory . '/sign-in-attempts.json', 'c+');
    if ($file === false) {
        throw new RuntimeException('Could not open the private dashboard sign-in history.');
    }

    try {
        if (!flock($file, LOCK_EX)) {
            throw new RuntimeException('Could not lock the dashboard sign-in history.');
        }
        $stored = stream_get_contents($file);
        $window = intdiv($now, 900);
        $state = $stored === '' ? [] : json_decode($stored, true, flags: JSON_THROW_ON_ERROR);
        if (($state['window'] ?? null) !== $window) {
            $state = ['window' => $window, 'total' => 0, 'sources' => []];
        }

        $source = hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        $attempts = $state['sources'][$source] ?? 0;
        if ($attempts >= 8 || $state['total'] >= 60) {
            return ($window + 1) * 900 - $now;
        }

        $state['sources'][$source] = $attempts + 1;
        $state['total']++;
        $updated = json_encode($state, JSON_THROW_ON_ERROR);
        if (!rewind($file) || !ftruncate($file, 0) || fwrite($file, $updated) !== strlen($updated) || !fflush($file)) {
            throw new RuntimeException('Could not save the dashboard sign-in history.');
        }
        return 0;
    } finally {
        fclose($file);
    }
}
