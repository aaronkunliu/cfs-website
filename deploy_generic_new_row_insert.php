<?php
declare(strict_types=1);
if($argc!==8){fwrite(STDERR,"usage: php deploy_generic_new_row_insert.php ENGINE CONFIG CONTENT BACKUP_DIR ID SLUG KEYWORDS\n");exit(2);}
[$script,$engine,$configPath,$contentPath,$backupDir,$idArg,$slug,$keywords]=$argv;
if(!in_array($engine,['mysql','pgsql'],true))throw new InvalidArgumentException('ENGINE must be mysql or pgsql');
if(!is_file($configPath)||!is_file($contentPath)||!is_dir($backupDir))throw new RuntimeException('Missing config, content, or backup directory');
if(!ctype_digit($idArg))throw new InvalidArgumentException('ID must be a positive integer');
$id=(int)$idArg;
require $configPath;
$content=file_get_contents($contentPath);
if($content===false)throw new RuntimeException('Could not read content');
$svgCount=substr_count($content,'```svg');
if($svgCount<1)throw new RuntimeException('Content must contain at least one SVG');
if(preg_match('/<(?:script|foreignobject)\b|\son[a-z]+\s*=|\b(?:href|src)\s*=/i',$content))throw new RuntimeException('Unsafe SVG markup');

$dsn=$engine==='mysql'?sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4',APP_DB_HOST,APP_DB_NAME):sprintf('pgsql:host=%s;dbname=%s',APP_DB_HOST,APP_DB_NAME);
$pdo=new PDO($dsn,APP_DB_USER,APP_DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$pdo->beginTransaction();
try{
 $existingId=$pdo->prepare('SELECT id FROM qa_responses WHERE id=?');$existingId->execute([$id]);
 if($existingId->fetch())throw new RuntimeException("id $id already occupied — aborting");
 $existingSlug=$pdo->prepare('SELECT id FROM qa_responses WHERE slug=?');$existingSlug->execute([$slug]);
 if($existingSlug->fetch())throw new RuntimeException("slug $slug already in use — aborting");

 $ins=$pdo->prepare('INSERT INTO qa_responses (id, keywords, slug, response, created_at, keyword) VALUES (?,?,?,?,NOW(),?)');
 $ins->execute([$id,$keywords,$slug,$content,$slug]);
 if($ins->rowCount()!==1)throw new RuntimeException('Expected one inserted row');

 $stamp=gmdate('Ymd-His');
 $backup=sprintf('%s/%s-%d-new-row-%s-%s.json',rtrim($backupDir,'/'),$slug,$id,$engine,$stamp);
 $json=json_encode(['operation'=>'insert','id'=>$id,'slug'=>$slug,'keywords'=>$keywords,'response'=>$content],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
 if($json===false||file_put_contents($backup,$json."\n",LOCK_EX)===false)throw new RuntimeException('Backup failed');
 chmod($backup,0600);

 if($pdo->exec('UPDATE qa_cache_meta SET ver=ver+1 WHERE id=1')!==1)throw new RuntimeException('Cache bump failed');

 if($engine==='mysql'){
   $check=$pdo->prepare('SELECT OCTET_LENGTH(response) bytes FROM qa_responses WHERE id=?');
   $check->execute([$id]);$row=$check->fetch();
   if(!$row||(int)$row['bytes']!==strlen($content))throw new RuntimeException('Byte check failed');
 }else{
   $check=$pdo->prepare('SELECT CHAR_LENGTH(response) chars FROM qa_responses WHERE id=?');
   $check->execute([$id]);$row=$check->fetch();
   if(!$row||(int)$row['chars']!==mb_strlen($content))throw new RuntimeException('Char check failed');
 }

 $pdo->commit();
 printf("INSERTED engine=%s id=%d slug=%s bytes=%d backup=%s\n",$engine,$id,$slug,strlen($content),$backup);
}catch(Throwable $e){
 if($pdo->inTransaction())$pdo->rollBack();
 throw $e;
}
