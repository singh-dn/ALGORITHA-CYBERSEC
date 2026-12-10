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

function contactPage(string $method, array $config, array $services, string $path, string $defaultService, bool $scopingForm = false, array $domains = []): array
{
    require_once __DIR__ . '/Database.php';

    startContactSession($config['secure']);
    $formAction = $path . ($domains === [] ? '#enquiry' : '#cybersecurity-enquiry');
    $fields = ['name' => '', 'email' => '', 'organisation' => '', 'service' => '', 'message' => '', 'domain' => ''];
    $errors = [];
    $success = false;
    $successName = '';

    if ($method === 'GET') {
        $success = isset($_SESSION['enquiry_receipts'][$path]);
        if ($success) {
            $successName = $_SESSION['enquiry_receipts'][$path];
            unset($_SESSION['enquiry_receipts'][$path]);
        }
        $requested = $_GET['service'] ?? $defaultService;
        $fields['service'] = $defaultService;
        if (!$scopingForm && is_string($requested) && isset($services[$requested])) {
            $fields['service'] = $requested;
        }
    }

    if ($method === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 49152) {
            http_response_code(413);
            $errors['form'] = 'The submission was too large. Please shorten your message and try again.';
        } else {
            foreach ($fields as $field => $default) {
                $value = $_POST[$field] ?? $default;
                $fields[$field] = is_string($value) ? trim($value) : '';
            }
            if ($scopingForm) {
                $fields['service'] = $defaultService;
                $fields['organisation'] = '';
            }
            if ($domains === []) {
                $fields['domain'] = '';
            } else {
                $fields['service'] = 'general';
            }
            if (!is_string($token) || $token === '' || !hash_equals($_SESSION['contact_tokens'][$path] ?? '', $token)) {
                http_response_code(403);
                $errors['form'] = 'This form expired. Please submit it again.';
            } else {
                $errors = validateEnquiry($fields, $services, $scopingForm, $domains);
                if ($errors !== []) {
                    http_response_code(422);
                } else {
                    try {
                        if (($_POST['company_website'] ?? '') === '') {
                            if ($config['production']) {
                                requireProductionDatabaseCredentials($config['database']);
                            }
                            saveEnquiry($config['database'], $fields, hash('sha256', $token), $path);
                        }
                        unset($_SESSION['contact_tokens'][$path]);
                        $_SESSION['enquiry_receipts'][$path] = $scopingForm ? $fields['name'] : '';
                        session_write_close();
                        header('Location: ' . $formAction, true, 303);
                        exit;
                    } catch (PDOException | InvalidArgumentException $error) {
                        $reference = enquiryErrorCategory($error) . '-' . bin2hex(random_bytes(6));
                        $details = $error instanceof PDOException ? databaseFailureDetails($error) : $error->getMessage();
                        error_log("Enquiry storage failed. Reference {$reference}. {$details}");
                        http_response_code(503);
                        $errors['form'] = "We could not save your enquiry. Please try again or contact us by email. Reference {$reference}.";
                    }
                }
            }
        }
    }

    $csrf = $_SESSION['contact_tokens'][$path] ??= bin2hex(random_bytes(32));
    session_write_close();
    return compact('fields', 'errors', 'success', 'successName', 'csrf', 'formAction');
}

function validateEnquiry(array $fields, array $services, bool $scopingForm, array $domains): array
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
    if ($domains !== [] && !in_array($fields['domain'], $domains, true)) {
        $errors['domain'] = 'Choose a security domain or select Not sure yet.';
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
