<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
public function up(): void {
Schema::create('users',function(Blueprint $t){$t->id();$t->string('name');$t->string('email')->unique();$t->string('password');$t->string('role');$t->boolean('active')->default(true);});
Schema::create('quizzes',function(Blueprint $t){$t->id();$t->foreignId('owner')->constrained('users');$t->string('title');$t->text('instructions');$t->integer('minutes');$t->integer('passing');$t->string('status')->default('draft');$t->boolean('visible')->default(true);$t->dateTime('opens')->nullable();$t->dateTime('closes')->nullable();});
Schema::create('questions',function(Blueprint $t){$t->id();$t->foreignId('quiz_id')->constrained();$t->text('prompt');$t->text('options');$t->integer('correct');});
Schema::create('attempts',function(Blueprint $t){$t->id();$t->foreignId('quiz_id')->constrained();$t->foreignId('user_id')->constrained();$t->dateTime('started');$t->dateTime('submitted')->nullable();$t->integer('score')->nullable();$t->integer('total')->nullable();$t->text('answers')->nullable();$t->text('snapshot');});
foreach(['admin','instructor','student'] as $r) DB::table('users')->insert(['name'=>ucfirst($r),'email'=>$r.'@quizhub.test','password'=>password_hash('QuizHub123!',PASSWORD_DEFAULT),'role'=>$r]);
$id=DB::table('quizzes')->insertGetId(['owner'=>2,'title'=>'Computer Basics','instructions'=>'Choose the best answer.','minutes'=>10,'passing'=>60,'status'=>'published','visible'=>true]);
foreach([['What does CPU stand for?',['Central Processing Unit','Computer Personal Unit','Control Power Unit'],0],['RAM is volatile memory.',['True','False'],0],['Which is an input device?',['Monitor','Keyboard','Speaker'],1]] as $q) DB::table('questions')->insert(['quiz_id'=>$id,'prompt'=>$q[0],'options'=>json_encode($q[1]),'correct'=>$q[2]]);
}
public function down(): void {foreach(['attempts','questions','quizzes','users'] as $t) Schema::dropIfExists($t);}
};
