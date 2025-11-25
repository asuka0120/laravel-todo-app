<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ------------------------------------
// 1. 認証不要なルート
// ------------------------------------
Route::get('/', function () {
    return view('welcome');
});


// ------------------------------------
// 2. 認証済みユーザー向けのルート
// ------------------------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // プロフィール管理ルート（Breezeデフォルト）
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // --------------------------------------------------------
    // 【重要】カスタムルートはRoute::resourceより前に定義する
    // --------------------------------------------------------
    
    // 1. ゴミ箱機能のルート
    // 削除済みタスクの一覧表示
    Route::get('/todos/trashed', [TodoController::class, 'trashed'])->name('todos.trashed');
    // タスクの復元 (PATCHを使用)
    Route::patch('/todos/{todo}/restore', [TodoController::class, 'restore'])->name('todos.restore');
    // タスクの物理削除（完全に削除）
    Route::delete('/todos/{todo}/force-delete', [TodoController::class, 'forceDelete'])->name('todos.forceDelete');

    // 2. 個別のPATCH/POSTルート
    // タスクの完了状態をトグルする (PATCH)
    Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    // タスクの共有設定を更新する (PATCHがより適切だが、POSTも許容される)
    // PATCHに変更: 共有設定もリソース（Todo）の一部を更新する操作であるため、PATCHがより適切です。
    Route::patch('/todos/{todo}/share', [TodoController::class, 'share'])->name('todos.share');
    
    // 3. ToDo機能のCRUDルート
    // index, store, edit, update, destroy の5つを使用
    Route::resource('todos', TodoController::class)->only([
        'index', 'store', 'edit', 'update', 'destroy'
    ]);
});

// ------------------------------------
// 3. 認証関連のルート（ログイン、登録など）
// ------------------------------------
require __DIR__.'/auth.php';