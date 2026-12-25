<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('avatar')->nullable()->after('email');
            });
        }

        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $after = Schema::hasColumn('users', 'avatar') ? 'avatar' : 'email';
                $table->string('role', 30)->default('editor')->after($after);
            });
        }

        if (! Schema::hasColumn('users', 'is_suspended')) {
            Schema::table('users', function (Blueprint $table) {
                $after = Schema::hasColumn('users', 'role')
                    ? 'role'
                    : (Schema::hasColumn('users', 'avatar') ? 'avatar' : 'email');

                $table->boolean('is_suspended')->default(false)->after($after);
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter(
                ['avatar', 'role', 'is_suspended'],
                fn (string $column): bool => Schema::hasColumn('users', $column)
            );

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
