<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

function dashboardData(PDO $connection, string $table, DateTimeImmutable $today, array $filters, int $page, ?int $enquiryId): array
{
    $connection->exec("SET time_zone = '+00:00'");
    $connection->exec('SET SESSION TRANSACTION READ ONLY');
    $connection->beginTransaction();

    try {
        $source = "`{$table}`";
        $statsQuery = $connection->prepare(
            "SELECT COUNT(*) AS total, COUNT(CASE WHEN created_at >= :week THEN 1 END) AS week,
                    COUNT(CASE WHEN created_at >= :month THEN 1 END) AS month
             FROM {$source}"
        );
        $statsQuery->execute(['week' => dashboardCutoff($today, 7), 'month' => dashboardCutoff($today, 30)]);
        $stats = $statsQuery->fetch(PDO::FETCH_ASSOC);

        $activityQuery = $connection->prepare(
            "SELECT DATE(CONVERT_TZ(created_at, '+00:00', '+05:30')) AS day, COUNT(*) AS total
             FROM {$source} WHERE created_at >= :since GROUP BY day ORDER BY day"
        );
        $activityQuery->execute(['since' => dashboardCutoff($today, 7)]);
        $countsByDay = $activityQuery->fetchAll(PDO::FETCH_KEY_PAIR);
        $activity = [];
        for ($ago = 6; $ago >= 0; $ago--) {
            $day = $today->modify('-' . $ago . ' days');
            $activity[] = [
                'date' => $day->format('Y-m-d'),
                'label' => $day->format('j M'),
                'total' => (int) ($countsByDay[$day->format('Y-m-d')] ?? 0),
            ];
        }

        $serviceQuery = $connection->prepare(
            "SELECT service, COUNT(*) AS total FROM {$source} WHERE created_at >= :since
             GROUP BY service ORDER BY total DESC, service LIMIT 5"
        );
        $serviceQuery->execute(['since' => dashboardCutoff($today, 30)]);
        $topServices = $serviceQuery->fetchAll(PDO::FETCH_ASSOC);
        $serviceOptions = $connection->query("SELECT DISTINCT service FROM {$source} ORDER BY service")->fetchAll(PDO::FETCH_COLUMN);

        [$where, $parameters] = dashboardWhere($filters, $today);
        $countQuery = $connection->prepare("SELECT COUNT(*) FROM {$source}{$where}");
        $countQuery->execute($parameters);
        $total = (int) $countQuery->fetchColumn();
        $perPage = 20;
        $pageCount = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pageCount);

        $listQuery = $connection->prepare(
            "SELECT id, name, organisation, service, created_at FROM {$source}{$where}
             ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($parameters as $name => $value) {
            $listQuery->bindValue($name, $value);
        }
        $listQuery->bindValue('limit', $perPage, PDO::PARAM_INT);
        $listQuery->bindValue('offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $listQuery->execute();
        $enquiries = $listQuery->fetchAll(PDO::FETCH_ASSOC);

        $enquiry = null;
        if ($enquiryId !== null) {
            $columns = $connection->query("SHOW COLUMNS FROM {$source}")->fetchAll(PDO::FETCH_COLUMN);
            $context = [];
            foreach (['security_domain', 'source_path'] as $column) {
                $context[] = in_array($column, $columns, true) ? $column : "NULL AS {$column}";
            }
            $detailQuery = $connection->prepare(
                "SELECT id, name, email, organisation, service, message, created_at, " . implode(', ', $context) . "
                 FROM {$source} WHERE id = :id"
            );
            $detailQuery->bindValue('id', $enquiryId, PDO::PARAM_INT);
            $detailQuery->execute();
            $enquiry = $detailQuery->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        $connection->commit();
        return compact('stats', 'activity', 'topServices', 'serviceOptions', 'enquiries', 'enquiry', 'total', 'page', 'pageCount', 'perPage');
    } finally {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
    }
}

function dashboardWhere(array $filters, DateTimeImmutable $today): array
{
    $conditions = [];
    $parameters = [];

    if ($filters['search'] !== '') {
        $conditions[] = "(name LIKE :name ESCAPE '!' OR email LIKE :email ESCAPE '!' OR organisation LIKE :organisation ESCAPE '!')";
        $search = '%' . strtr($filters['search'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $parameters += ['name' => $search, 'email' => $search, 'organisation' => $search];
    }
    if ($filters['service'] !== '') {
        $conditions[] = 'service = :service';
        $parameters['service'] = $filters['service'];
    }
    if ($filters['period'] !== 'all') {
        $conditions[] = 'created_at >= :cutoff';
        $parameters['cutoff'] = dashboardCutoff($today, (int) $filters['period']);
    }

    return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $parameters];
}

function dashboardCutoff(DateTimeImmutable $today, int $days): string
{
    return $today->modify('-' . ($days - 1) . ' days')->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
}

function dashboardServiceName(string $slug, array $services): string
{
    return $services[$slug]['title'] ?? match ($slug) {
        '', 'general' => 'General enquiry',
        'data-privacy-security-advisory' => 'Data Privacy & Security Advisory',
        default => ucfirst(str_replace('-', ' ', $slug)),
    };
}

function dashboardLocalDate(string $date): DateTimeImmutable
{
    return (new DateTimeImmutable($date, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Kolkata'));
}
