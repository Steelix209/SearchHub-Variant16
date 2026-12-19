<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users',function(Blueprint $t){$t->enum('role',['user','admin'])->default('user');});
  Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name');$t->string('slug')->unique();$t->timestamps();});
  Schema::create('items',function(Blueprint $t){$t->id();$t->foreignId('category_id')->constrained()->restrictOnDelete();$t->foreignId('created_by')->constrained('users')->restrictOnDelete();$t->string('title',150);$t->text('description');$t->dateTime('starts_at');$t->dateTime('ends_at');$t->unsignedInteger('capacity');$t->string('image_path')->nullable();$t->enum('status',['draft','published','archived'])->default('draft');$t->timestamps();$t->index(['status','starts_at']);});
  Schema::create('applications',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->restrictOnDelete();$t->foreignId('item_id')->constrained()->restrictOnDelete();$t->enum('status',['active','cancelled'])->default('active');$t->timestamps();$t->unique(['user_id','item_id']);$t->index(['item_id','status']);});
 }
 public function down(): void {Schema::dropIfExists('applications');Schema::dropIfExists('items');Schema::dropIfExists('categories');Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
