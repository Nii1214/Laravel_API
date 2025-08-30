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
        Schema::table('users', function (Blueprint $table) {
            //ユーザーステータスカラムを追加
            $table->enum('user_status', ['active', 'inactive', 'banned'])->default('active')->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //usersテーブルからuse_statusを削除
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('user_status');
        });
    }
};
