<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //usersにroleカラムを追加
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['general', 'admin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //usersからroleカラムを削除
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
