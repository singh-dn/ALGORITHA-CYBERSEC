<?php
declare(strict_types=1);
if (!($loggedIn ?? false)) { http_response_code(403); exit; }

// Read the existing Hostinger release settings. No changes to the site or its database.
$appFile = dirname(__DIR__).'/config/app.php';
$db = (static fn($file)=>(require $file)['database'])($appFile);
$table = $db['enquiries_table'];
if (!preg_match('/^[a-zA-Z0-9_]{1,64}$/D',$table)) throw new RuntimeException('Invalid table');
$options = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES=>false,
    PDO::ATTR_TIMEOUT=>5, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
if (!empty($db['ssl_ca'])) {
    $options[PDO::MYSQL_ATTR_SSL_CA]=$db['ssl_ca'];
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT]=true;
}
if ($action === 'export') $options[PDO::MYSQL_ATTR_USE_BUFFERED_QUERY] = false;
$pdo = new PDO(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',$db['host'],$db['port'],$db['name']),$db['user'],$db['password'],$options);
$pdo->exec("SET time_zone = '+05:30'");
$pdo->exec("START TRANSACTION READ ONLY");
$services = json_decode(file_get_contents(__DIR__.'/services.json'),true,flags:JSON_THROW_ON_ERROR);
$source = "CASE WHEN source_path='/' THEN 'Homepage' WHEN source_path LIKE '/contact%' THEN 'Contact page'
 WHEN source_path LIKE '/services/%' OR source_path LIKE '/our-services/%' THEN 'Service page' ELSE 'Other' END";
$parts = $params = [];
$q = trim(field('q'));
if (strlen($q)>600) stopRequest(400,'Search text too long.');
if ($q !== '') {
    $like = '%' . strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']) . '%';
    $parts[] = "(CONCAT_WS(' ',name,email,organisation,service,security_domain,message,source_path,id) LIKE ? ESCAPE '!'";
    $params[] = $like;
    foreach ($services as $slug=>$label) {
        if (stripos($label,$q)!==false) {
            $parts[0] .= " OR service = ?";
            $params[]=$slug;
        }
    }
    $parts[0] .= ')';
}
foreach (['service'=>'service','source'=>$source] as $key=>$expression) {
    if (field($key)!=='') {
        $parts[] = "($expression) = ?";
        $params[] = field($key);
    }
}
$days=(int)field('days');
if (in_array($days,[1,7,30,90],true)) $parts[]='created_at >= CURDATE() - INTERVAL '.($days-1).' DAY';
$where = $parts ? ' WHERE '.implode(' AND ',$parts) : '';
$dir = field('order')==='asc'?'ASC':'DESC';
$sql="SELECT CAST(id AS CHAR) AS ref,name,email,organisation,service,security_domain,message,source_path,created_at,
 $source AS source FROM `$table`$where ORDER BY created_at $dir, `$table`.id $dir";
if ($action === 'export') {
    $st=$pdo->prepare($sql);
    $st->execute($params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="algoritha-enquiries-'.date('Y-m-d').'.csv"');
    $out=fopen('php://output','wb');
    fwrite($out,"\xEF\xBB\xBF");
    $write = static function(array $row) use ($out) {
        $safe = array_map(static function($val) {
            $text=(string)$val;
            return preg_match('/^(?:[\t\r\n]|[\p{Z}\p{C}\s]*[=+@＝＋＠－-])/u',$text) ? "'".$text : $text;
        },$row);
        fputcsv($out,$safe,',','"','',"\r\n");
    };
    $write(['ID','Received (IST)','Name','Email','Organisation','Service','Security domain','Source','Page','Message']);
    while ($row=$st->fetch()) {
        $write([$row['ref'],$row['created_at'],$row['name'],$row['email'],$row['organisation'],
            $services[$row['service']]??$row['service'],$row['security_domain'],$row['source'],$row['source_path'],$row['message']]);
    }
    fclose($out);
    return;
}
$size = in_array((int)field('size'),[10,25,50],true)?(int)field('size'):10;
$count = $pdo->prepare("SELECT COUNT(*) FROM `$table`$where");
$count->execute($params);
$total = (int)$count->fetchColumn();
$page = max(1,min((int)ceil($total/$size),(int)field('page')));
$offset = ($page-1)*$size;
$list=$pdo->prepare("$sql LIMIT $size OFFSET $offset");
$list->execute($params);
$rows=$list->fetchAll();
$payload = compact('rows','page','total');
if (field('summary')==='1') {
    $all = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    $daily = array_fill(0,30,0);
    $hours = array_fill(0,(int)date('G')+1,0);
    $trend=$pdo->query("SELECT DATEDIFF(CURDATE(),created_at) AS age,HOUR(created_at) AS hr,COUNT(*) AS n FROM `$table`
        WHERE created_at >= CURDATE() - INTERVAL 29 DAY AND created_at <= NOW() GROUP BY age,hr");
    foreach ($trend as $bucket) {
        $age=(int)$bucket['age'];
        $daily[29-$age]+=(int)$bucket['n'];
        if (!$age) $hours[(int)$bucket['hr']]=(int)$bucket['n'];
    }
    $keys=$pdo->query("SELECT DISTINCT service FROM `$table` ORDER BY service")->fetchAll(PDO::FETCH_COLUMN);
    $choices=[];
    foreach ($keys as $key) $choices[$key]=$services[$key]??ucwords(str_replace('-',' ',$key));
    asort($choices);
    $payload['summary']=compact('all','daily','hours','choices');
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($payload,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
