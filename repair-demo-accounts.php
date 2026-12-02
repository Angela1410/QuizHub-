<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/vendor/autoload.php';
$app=require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
DB::transaction(function(){
 foreach(['admin','instructor','student'] as $role){
  $email=$role.'@quizhub.test';
  DB::table('users')->updateOrInsert(['email'=>$email],['name'=>ucfirst($role),'role'=>$role,'active'=>true,'password'=>password_hash('QuizHub123!',PASSWORD_DEFAULT)]);
  echo "Restored $email\n";
 }
});
echo "Demo accounts restored. Existing quizzes and attempts retained.\n";
