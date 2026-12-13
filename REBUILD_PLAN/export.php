<?php
// CLI only. Write to a new private directory, or compare restored schemas.
if (PHP_SAPI !== 'cli') exit;
$dir = 'backups/P00-20261213';
$verify = ($argv[1] ?? '') === 'verify';
$db = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4','root','',[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,Pdo\Mysql::ATTR_USE_BUFFERED_QUERY=>false]);
$db->exec("SET time_zone='+00:00'");
$db->exec('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
$report = [];
foreach(['interview_platform','interview_website'] as $source){
 $schema = $verify ? "p00_20261213_$source" : $source;
 $db->exec("USE `$schema`");
 $tables=$db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
 foreach($tables as $t){
  if(!preg_match('/^\w+$/D',$t)) throw new Exception('identifier');
  $key=$db->query("SHOW KEYS FROM `$t` WHERE Key_name='PRIMARY'")->fetchAll(PDO::FETCH_COLUMN,4);
  $ddl=$db->query("SHOW CREATE TABLE `$t`")->fetchAll()[0][1];
  $name="$source.$t";
  $filename="$dir/$name.ndjson";
  if(!$verify)$file=fopen($filename,'xb');
  $hash=hash_init('sha256'); $n=0;
  $rows=$db->query("SELECT * FROM `$t`".($key?' ORDER BY `'.implode('`,`',$key).'`':''));
  foreach($rows as $row){
   $line=json_encode(array_filter($row,'is_string',ARRAY_FILTER_USE_KEY),JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)."\n";
   hash_update($hash,$line); ++$n;
   if(!$verify && fwrite($file,$line)!==strlen($line))throw new Exception($name);
  }
  if(!$verify) fclose($file);
  $digest=hash_final($hash);
  if(hash_file('sha256',$filename)!==$digest)throw new Exception("Data mismatch $name");
  $report[$name]=[$n,implode(',',$key),$digest,hash('sha256',preg_replace('/ AUTO_INCREMENT=\d+/','',$ddl))];
 }
}
$db->rollBack();
if($verify){
 if(json_decode(file_get_contents("$dir/manifest.json"),true)!==$report)throw new Exception('schema or counts differ');
 echo "Restored records and definitions match\n";
}else{
 file_put_contents("$dir/manifest.json",json_encode($report,JSON_PRETTY_PRINT));
 $out="Table | Rows | Primary key\n---|---:|---\n";
 foreach($report as $name=>[$n,$key])$out.="$name | $n | $key\n";
 file_put_contents(__DIR__.'/counts.md',$out);
}
echo count($report).' tables, '.array_sum(array_column($report,0))." rows\n";
