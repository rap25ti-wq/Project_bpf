<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('role')->default('admin')->after('password');
            $table->string('id_pelaksana')->nullable()->unique()->after('role');
            $table->string('phone')->nullable()->after('id_pelaksana');
            $table->boolean('is_active')->default(true)->after('phone');
            $table->string('email')->nullable()->change(); // pelaksana tidak wajib punya email
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'id_pelaksana', 'phone', 'is_active']);
        });
    }
};