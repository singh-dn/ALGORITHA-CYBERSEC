<?php

declare(strict_types=1);

function startContactSession(bool $secure): void
{
    session_name('algoritha_enquiries');
    session_cache_limiter('');
    $started = session_start([
        'cookie_path' => '/',
        'cookie_secure' => $secure,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
    ]);
    if (!$started) {
        throw new RuntimeException('Could not start an enquiry session.');
    }
}

function handleEnquiry(string $method, array $config, array $services, array $pages, ?string $legacyPath = null): void
{
    require_once __DIR__ . '/Database.php';

    $source = $legacyPath ?? ($method === 'POST' ? ($_POST['source_path'] ?? null) : ($_GET['source_path'] ?? null));
    $path = is_string($source) && isset($pages[$source]) && pageHasEnquiry($source, $pages[$source])
        ? $source
        : '/contact-us/';
    $page = $pages[$path];
    $slug = $page['slug'] ?? '';
    if (isset($page['service'])) {
        $services += [$slug => $page['service']];
    }

    startContactSession($config['secure']);
    $json = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    $requested = $_GET['service'] ?? $slug;
    $requested = is_string($requested) ? canonicalEnquiryService($requested, $pages) : '';
    $fields = [
        'name' => '',
        'email' => '',
        'organisation' => '',
        'service' => isset($services[$requested]) ? $requested : '',
        'message' => '',
        'domain' => '',
    ];
    $errors = [];
    $status = 200;
    $success = $method === 'GET' && !$json && isset($_GET['received'], $_SESSION['enquiry_receipts'][$path]);

    if ($method === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        $activeToken = $_SESSION['contact_tokens'][$path] ?? '';
        $receivedToken = $_SESSION['enquiry_receipts'][$path] ?? '';
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 49152) {
            $status = 413;
            $errors['form'] = 'The submission was too large. Please shorten your message and try again.';
        } else {
            foreach (array_keys($fields) as $field) {
                $value = $_POST[$field] ?? $fields[$field];
                $fields[$field] = is_string($value) ? trim($value) : '';
            }
            $fields['service'] = canonicalEnquiryService($fields['service'], $pages);
            if ($legacyPath === '/' && $fields['service'] === '') {
                $fields['service'] = 'general';
            }
            if ($legacyPath !== '/' || !in_array($fields['domain'], require dirname(__DIR__) . '/content/enquiry-domains.php', true)) {
                $fields['domain'] = '';
            }

            if (is_string($token) && $token !== '' && hash_equals($receivedToken, $token)) {
                $success = true;
            } elseif (!is_string($token) || $token === '' || !hash_equals($activeToken, $token)) {
                $status = 403;
                $errors['form'] = $token === '' ? 'Review your enquiry and submit it here.' : 'This form expired. Please submit it again.';
            } else {
                $legacyScoping = $legacyPath !== null && isset($page['service']['editorial']['formCopy']);
                $errors = validateEnquiry($fields, $services, $legacyScoping);
                if ($errors !== []) {
                    $status = 422;
                } else {
                    try {
                        if (($_POST['company_website'] ?? '') === '') {
                            if ($config['production']) {
                                requireProductionDatabaseCredentials($config['database']);
                            }
                            saveEnquiry($config['database'], $fields, hash('sha256', $token), $path);
                        }
                        unset($_SESSION['contact_tokens'][$path]);
                        $_SESSION['enquiry_receipts'][$path] = $token;
                        $success = true;
                    } catch (PDOException | InvalidArgumentException $error) {
                        $category = enquiryErrorCategory($error);
                        if ($category === 'E03') {
                            $category .= '-' . $config['database']['password_state'];
                        }
                        $reference = $category . '-' . bin2hex(random_bytes(6));
                        $details = $error instanceof PDOException ? databaseFailureDetails($error) : $error->getMessage();
                        error_log("Enquiry storage failed. Reference {$reference}. {$details}");
                        $status = 503;
                        $errors['form'] = "We could not save your enquiry. Please try again or contact us by email. Reference {$reference}.";
                    }
                }
            }
        }
    }

    $csrf = $success ? '' : ($_SESSION['contact_tokens'][$path] ??= bin2hex(random_bytes(32)));
    session_write_close();

    if ($json) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);
        echo json_encode($method === 'GET'
            ? ['token' => $csrf]
            : ['message' => $success ? 'Your enquiry was received. Thank you for contacting Algoritha.' : implode(' ', $errors)],
            JSON_THROW_ON_ERROR);
        return;
    }

    if ($method === 'POST' && $success) {
        header('Location: /enquiry/?source_path=' . rawurlencode($path) . '&received=1', true, 303);
        return;
    }

    header('Content-Type: text/html; charset=utf-8');
    http_response_code($status);
    $page = [
        'view' => 'enquiry',
        'title' => 'Project Enquiry',
        'description' => 'Send an enquiry to Algoritha Security.',
    ];
    view('layout', compact('config', 'services', 'path', 'page', 'fields', 'errors', 'success', 'csrf') + ['indexable' => false]);
}

function canonicalEnquiryService(string $service, array $pages): string
{
    $page = $pages['/services/' . $service . '/'] ?? null;

    return isset($page['canonicalPath']) ? $page['slug'] : $service;
}

function validateEnquiry(array $fields, array $services, bool $scopingForm): array
{
    $errors = [];
    if (!validEnquiryText($fields['name'], 1, 120)) {
        $errors['name'] = 'Enter your name using up to 120 characters.';
    }
    if (strlen($fields['email']) > 254 || filter_var($fields['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!validEnquiryText($fields['organisation'], 0, 160)) {
        $errors['organisation'] = 'Enter up to 160 characters.';
    }
    if ($fields['service'] !== 'general' && !isset($services[$fields['service']])) {
        $errors['service'] = 'Choose a service or select General enquiry.';
    }
    if (!validEnquiryText($fields['message'], $scopingForm ? 0 : 10, 2500)) {
        $errors['message'] = $scopingForm ? 'Enter an objective of up to 2,500 characters.' : 'Enter a message of 10 to 2,500 characters.';
    }

    return $errors;
}

function validEnquiryText(string $value, int $min, int $max): bool
{
    if (strlen($value) > $max * 4 || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value) === 1) {
        return false;
    }
    $length = preg_match_all('/./us', $value);
    return $length !== false && $length >= $min && $length <= $max;
}

function saveEnquiry(array $settings, array $fields, string $key, string $sourcePath): void
{
    $table = enquiryTableName($settings);
    $pdo = database($settings);
    $query = prepareEnquiryInsert($pdo, $table);
    $fields['domain'] = $fields['domain'] === '' ? null : $fields['domain'];
    try {
        $query->execute(['submission_key' => $key, 'source_path' => $sourcePath] + $fields);
    } catch (PDOException $error) {
        if (($error->errorInfo[1] ?? null) !== 1062) {
            throw $error;
        }
    }
}
