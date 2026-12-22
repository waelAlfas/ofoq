<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->string('icon', 50)->nullable();        // مفتاح أيقونة الواجهة: globe, bag, code ...

            $table->string('summary', 500)->nullable();    // الوصف المختصر في البطاقات
            $table->longText('description')->nullable();   // الوصف الكامل في صفحة الخدمة
            $table->json('features')->nullable();          // قائمة "ماذا تشمل الخدمة؟"
            $table->string('image')->nullable();

            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->string('meta_title', 160)->nullable();
            $table->string('meta_description', 300)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
