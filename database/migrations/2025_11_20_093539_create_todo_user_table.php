<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // タスクとユーザーの多対多リレーションシップのための新しい中間テーブルを作成します。
        // テーブル名は、Laravelの規約に従い、関連するモデル名をアルファベット順にした複数形 ('todo_user') を使用します。
        Schema::create('todo_user', function (Blueprint $table) {
            $table->id();

            // 外部キー制約付きで 'todo_id' カラムを追加し、タスク削除時にレコードも削除
            $table->foreignId('todo_id')
                  ->constrained() // 'todos' テーブルを参照
                  ->onDelete('cascade'); 

            // 外部キー制約付きで 'user_id' カラムを追加し、ユーザー削除時にレコードも削除
            $table->foreignId('user_id')
                  ->constrained() // 'users' テーブルを参照
                  ->onDelete('cascade'); 

            // 同じタスクとユーザーの組み合わせが重複しないように複合ユニーク制約を設定
            $table->unique(['todo_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('todo_user');
    }
};