<?php
declare(strict_types=1);

// JSON requests from the signed-in dashboard use its session and CSRF checks.
// The scheduled Google worker has a separate key scoped to new enquiry rows.
function sheetDatabase(): array
{
    require_once dirname(__DIR__).'/php/Database.php';
    $config = require dirname(__DIR__).'/config/app.php';
    $db = $config['database'];
    $table = enquiryTableName($db);
    $pdo = database($db);
    $pdo->exec("SET time_zone = '+05:30'");
    $pdo->exec('START TRANSACTION READ ONLY');
    return [$pdo, $table];
}

function sheetBatch(string $cursor): array
{
    [$pdo,$table] = sheetDatabase();
    $sql = "SELECT CAST(id AS CHAR),created_at,name,email,organisation,service,security_domain,source_path,message
            FROM `$table` WHERE id > ? ORDER BY id ASC LIMIT 100";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cursor]);
    $rows = $stmt->fetchAll(PDO::FETCH_NUM);
    $labels = json_decode(file_get_contents(__DIR__.'/services.json'), true, flags: JSON_THROW_ON_ERROR);
    foreach ($rows as &$row) {
        $row[5] = $labels[$row[5]] ?? $row[5];
    }
    return $rows;
}

function sheetRequest(array &$state, string $action, bool $admin): array
{
    $input = static fn(string $name): string => is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    if ($admin) {
        if ($action === 'sheets-stop') {
            $state = [];
        }
        if ($action === 'sheets-setup') {
            if (isset($state['key'])) stopRequest(409,'Disconnect the current spreadsheet first.');
            $target = trim($input('target'));
            $id = '';
            if ($target !== '') {
                if (!preg_match('~^https://docs\.google\.com/spreadsheets/(?:u/[0-9]+/)?d/([a-zA-Z0-9_-]{20,160})(?:[/?#]|$)~D',$target,$match)) {
                    stopRequest(400,'Enter a Google Sheets link or leave the field blank.');
                }
                $id = $match[1];
            }
            [$pdo,$table] = sheetDatabase();
            $cursor = (string)$pdo->query("SELECT COALESCE(MAX(id),0) FROM `$table`")->fetchColumn();
            $ticket = bin2hex(random_bytes(32));
            $state = ['ticket'=>hash('sha256',$ticket),'expires'=>time()+1800,'target'=>$id,'cursor'=>$cursor];
            $script = str_replace(['__PAIR__','__TARGET__'],[$ticket,$id],file_get_contents(__DIR__.'/sheets.gs'));
            return ['script'=>$script];
        }
        return [
            'sheet'=>$state['sheet']??null,
            'pending'=>($state['expires']??0)>time(),
            'lastCheck'=>$state['checked']??null,
            'lastWrite'=>$state['written']??null,
            'count'=>$state['count']??0,
            'waiting'=>isset($state['batch'])
        ];
    }

    $key = $input('key');
    $sheet = $input('sheet');
    if (!preg_match('/^[a-f0-9]{64}$/D',$key) || !preg_match('/^[a-zA-Z0-9_-]{20,160}$/D',$sheet)) {
        stopRequest(403,'Access denied.');
    }
    $digest = hash('sha256',$key);
    if ($action==='pair' && isset($state['ticket'])) {
        if (time()>=$state['expires'] || !hash_equals($state['ticket'],hash('sha256',$input('ticket')))
            || ($state['target']!=='' && $sheet!==$state['target'])) stopRequest(403,'Access denied.');
        $state = ['key'=>$digest,'sheet'=>$sheet,'cursor'=>$state['cursor'],'count'=>0];
        return ['ok'=>true];
    }
    if (!isset($state['key']) || !hash_equals($state['key'],$digest) || $state['sheet']!==$sheet) {
        stopRequest(403,'Access denied.');
    }
    if ($action==='pair') return ['ok'=>true]; // A previous response may have been lost.
    if ($action==='ack') {
        if (isset($state['batch']) && $input('through')===$state['batch']['end']) {
            $state['cursor']=$state['batch']['end'];
            $state['count']+=$state['batch']['size'];
            $state['written']=time();
            unset($state['batch']);
        } elseif ($input('through')!==$state['cursor']) {
            stopRequest(409,'Unexpected checkpoint.');
        }
        return ['ok'=>true];
    }
    if ($action!=='pull') stopRequest(400,'Unknown request.');
    $rows = sheetBatch($state['cursor']);
    $state['checked']=time();
    if ($rows) {
        $state['batch']=['end'=>$rows[count($rows)-1][0],'size'=>count($rows)];
    }
    return ['rows'=>$rows];
}

function sheetEndpoint(bool $admin, string $action): never
{
    header('Cache-Control: private, no-store');
    header('Referrer-Policy: no-referrer');
    if ($_SERVER['REQUEST_METHOD']!=='POST' || (int)($_SERVER['CONTENT_LENGTH']??0)>8192) stopRequest(400,'Invalid request.');
    $path = ADMIN_STATE.'/sheets.json';
    $lock = fopen(ADMIN_STATE.'/sheets.lock','c');
    if (!$lock || !flock($lock,LOCK_EX)) stopRequest(503,'Sync unavailable.');
    try {
        $before = is_file($path) ? json_decode(file_get_contents($path),true,flags:JSON_THROW_ON_ERROR) : [];
        $state = $before;
        $result = sheetRequest($state,$action,$admin);
        if ($state!==$before) {
            $json=json_encode($state,JSON_THROW_ON_ERROR);
            $temp=tempnam(ADMIN_STATE,'sheet-');
            if (!$temp || file_put_contents($temp,$json)!==strlen($json) || !rename($temp,$path)) {
                throw new RuntimeException('Checkpoint unavailable');
            }
        }
        fclose($lock);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
    } catch (Throwable $e) {
        error_log('Algoritha spreadsheet sync error '.get_class($e).' code '.$e->getCode());
        stopRequest(503,'Sync unavailable. Check the database and private storage.');
    }
    exit;
}
