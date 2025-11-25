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
        Schema::table('todos', function (Blueprint $table) {
            // 論理削除用のカラム (deleted_at) を追加
            // これにより、レコードは削除されずに、deleted_atに削除日時が記録される
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('todos', function (Blueprint $table) {
            // ロールバック時（マイグレーションを元に戻すとき）は、deleted_atカラムを削除する
            $table->dropSoftDeletes();
        });
    }
};