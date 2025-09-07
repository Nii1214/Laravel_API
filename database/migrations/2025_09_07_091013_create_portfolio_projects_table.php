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
        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id(); // 主キーとして自動増分ID
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // 募集者のID、userテーブルを参照
            $table->string('title'); // プロジェクトのタイトル
            $table->text('description'); // プロジェクトの概要
            $table->json('positions'); // 募集している役割（例：フロントエンド、デザイナー）をJSON形式で保存
            $table->string('status')->default('open'); // 募集ステータス（open, closed, completedなど）
            $table->timestamps(); // created_atとupdated_atカラムを自動で追加
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_projects');
    }
};
