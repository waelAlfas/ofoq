<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('category', 100)->nullable()->index();   // تجارة، صحة، تعليم ...
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('accent', 7)->default('#ff7a00');        // لون غلاف المشروع الافتراضي

            $table->string('summary', 500)->nullable();
            $table->longText('description')->nullable();
            $table->text('challenge')->nullable();
            $table->text('solution')->nullable();
            $table->json('tags')->nullable();

            $table->string('cover_image')->nullable();
            $table->json('gallery')->nullable();

            $table->string('client_name')->nullable();
            $table->string('project_url', 2048)->nullable();

            $table->boolean('is_featured')->default(false)->index();  // يظهر في الصفحة الرئيسية
            $table->boolean('is_example')->default(false);            // شارة "نموذج توضيحي"

            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->string('meta_title', 160)->nullable();
            $table->string('meta_description', 300)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
