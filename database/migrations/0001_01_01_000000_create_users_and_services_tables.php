<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up():void {
 Schema::create('services',function(Blueprint $t){$t->id();$t->string('nom_service',100)->unique();$t->text('description')->nullable();$t->timestamps();});
 Schema::create('users',function(Blueprint $t){$t->id();$t->string('matricule',50)->nullable()->unique();$t->string('nom',100);$t->string('prenom',100)->nullable();$t->string('fonction',100)->nullable();$t->string('email',150)->unique();$t->timestamp('email_verified_at')->nullable();$t->string('password');$t->string('role',50)->default('responsable_service');$t->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();$t->boolean('active')->default(true);$t->rememberToken();$t->timestamps();});
 Schema::create('password_reset_tokens',function(Blueprint $t){$t->string('email')->primary();$t->string('token');$t->timestamp('created_at')->nullable();});
 } public function down():void {Schema::dropIfExists('password_reset_tokens');Schema::dropIfExists('users');Schema::dropIfExists('services');} };
