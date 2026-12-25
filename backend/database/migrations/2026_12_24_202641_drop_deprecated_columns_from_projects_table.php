<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // حذف الفهرس المرتبط بـ is_featured إن كان موجوداً (خاصة في MySQL)
            $table->dropIndex(['is_featured']);

            $table->dropColumn([
                'accent',
                'challenge',
                'solution',
                'is_featured',
                'is_example',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('accent', 7)->default('#ff7a00');
            $table->text('challenge')->nullable();
            $table->text('solution')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_example')->default(false);
        });
    }
};
