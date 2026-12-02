<?php
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
$dir=__DIR__.'/storage/app';
if(!is_dir($dir)&&!mkdir($dir,0700,true)){exit(1);}
$file=$dir.'/quizhub-registration.json';
if(is_file($file)){$codes=json_decode(file_get_contents($file),true);if(!is_array($codes)||empty($codes['admin'])||empty($codes['instructor'])){fwrite(STDERR,"Invalid existing code file.\n");exit(1);}}
else{$codes=['admin'=>bin2hex(random_bytes(12)),'instructor'=>bin2hex(random_bytes(12))];if(file_put_contents($file,json_encode($codes),LOCK_EX)===false)exit(1);chmod($file,0600);}
echo "Administrator registration code: {$codes['admin']}\nInstructor registration code: {$codes['instructor']}\nKeep these private. Do not commit storage/app/quizhub-registration.json to Git.\n";
