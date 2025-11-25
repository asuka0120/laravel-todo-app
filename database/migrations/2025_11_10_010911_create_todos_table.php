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
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            // --- ここから追加・修正 ---
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ユーザーID
            $table->string('title'); // タスクのタイトル
            $table->text('description')->nullable(); // タスクの詳細（任意）
            $table->boolean('is_completed')->default(false); // 完了フラグ
            // --- ここまで追加・修正 ---
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
