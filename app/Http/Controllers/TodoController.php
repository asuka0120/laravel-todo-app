<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller; 
// ★ 修正1: 認可機能を提供するトレイトをインポート
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; 

use App\Models\Todo;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TodoController extends Controller
{
    // ★ 修正2: AuthorizesRequestsトレイトを使用
    use AuthorizesRequests;
    
    /**
     * タスク一覧を表示する。
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userId = Auth::id();
        
        // 1. 自分が作成した未削除のタスクのIDリスト
        $myTodoIds = Todo::where('user_id', $userId)->whereNull('deleted_at')->pluck('id');

        // 2. 自分に共有された未削除のタスクのIDリスト
        // sharedUsers リレーションシップ（中間テーブル）を介して自分に共有されているタスクを検索
        $sharedTodoIds = Todo::whereHas('sharedUsers', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->whereNull('deleted_at')
        ->pluck('id');

        // 3. 全てのタスクIDを結合（重複を排除）して配列に変換
        // これにより、自分が作成し、かつ自分に共有されているタスクも重複せず1つだけ取得できる
        $allTodoIds = $myTodoIds->merge($sharedTodoIds)->unique()->toArray();

        // 4. IDリストに基づいてタスクを取得し、Policyチェックに必要なリレーションをEager Loadingする
        // Eager Loadingすることで、Policyで $todo->sharedUsers を参照する際にN+1問題を回避し、
        // Policyの認可チェックを確実に成功させる。
        $todos = Todo::whereIn('id', $allTodoIds)
            ->with(['user', 'sharedUsers']) 
            // 共有タスク（自分が作成者でないもの）をリストの上部に表示するためのソート
            // 共有タスク: 0, 非共有タスク: 1 としてソート
            ->orderByRaw('CASE WHEN todos.user_id != ? THEN 0 ELSE 1 END', [$userId])
            // 完了状態と作成日時のソート
            ->orderBy('is_completed')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('todos.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return redirect()->route('todos.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
        ]);

        $todo = new Todo([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        Auth::user()->todos()->save($todo);

        return redirect()->route('todos.index')
            ->with('status', 'タスクが追加されました！');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function show(Todo $todo)
    {
        return redirect()->route('todos.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function edit(Todo $todo)
    {
        // Policyで認可チェック
        $this->authorize('update', $todo);

        // ログインユーザー以外の全ユーザーを取得（自分自身を除外）
        // UserモデルにSoftDeletesが適用されているため、論理削除されていないユーザーのみを取得
        $users = User::where('id', '!=', Auth::id())
                     ->whereNull('deleted_at') // 論理削除されていないユーザーのみ
                     ->get();

        return view('todos.edit', compact('todo', 'users'));
    }

    /**
     * Update the specified resource in storage.
     * (タスク内容のみを更新するメソッド)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Todo $todo)
    {
        // TodoPolicyで認可チェック
        $this->authorize('update', $todo);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'boolean',
        ]);

        $todo->title = $request->title;
        $todo->description = $request->description;
        $todo->is_completed = $request->has('is_completed');
        $todo->save();

        // タスク一覧に戻るようにリダイレクト
        return redirect()->route('todos.index') 
            ->with('status', 'タスク内容が更新されました！');
    }

    /**
     * Remove the specified resource from storage.
     * (論理削除)
     *
     * @param  \App\Models\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Todo $todo)
    {
        $this->authorize('delete', $todo);

        $todo->delete(); // 論理削除

        return redirect()->route('todos.index')
            ->with('status', "タスク「{$todo->title}」を削除（非表示）しました。");
    }

    /**
     * タスクの完了状態をトグルする（完了 ⇔ 未完了）
     *
     * @param  \App\Models\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function toggle(Todo $todo)
    {
        // update ではなく toggle アクションにポリシーを定義済み
        $this->authorize('toggle', $todo);

        $todo->is_completed = !$todo->is_completed;
        $todo->save();

        return back()
            ->with('status', $todo->is_completed ? 'タスクを完了にしました！' : 'タスクを未完了に戻しました。');
    }

    /**
     * タスクの共有設定のみを更新する
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Todo  $todo
     * @return \Illuminate\Http\Response
     */
    public function share(Request $request, Todo $todo)
    {
        // 共有設定の変更権限は share アクションでチェック
        $this->authorize('share', $todo);

        $request->validate([
            'shared_users' => ['nullable', 'array'],
            'shared_users.*' => ['exists:users,id'],
        ]);

        // リクエストから共有ユーザーIDの配列を取得（配列が空の場合は共有解除）
        $sharedUserIds = $request->input('shared_users', []);

        // 共有ユーザーを同期 (sync) します。
        $todo->sharedUsers()->sync($sharedUserIds);

        return redirect()
            ->route('todos.index') 
            ->with('status', '共有設定が更新されました！');
    }


    /**
     * 削除済みタスクの一覧を表示する（ゴミ箱機能）
     *
     * @return \Illuminate\Http\Response
     */
    public function trashed()
    {
        $userId = Auth::id();
        
        // 自分が作成した、または自分に共有された論理削除済みタスクを取得
        $trashedTodos = Todo::onlyTrashed()
            ->where(function ($query) use ($userId) {
                $query->where('user_id', $userId) // 自分が作成者
                    ->orWhereHas('sharedUsers', function ($q) use ($userId) {
                        $q->where('user_id', $userId); // 自分に共有されている
                    });
            })
            // Policyチェックのために sharedUsers をロード
            ->with(['user', 'sharedUsers']) 
            ->latest('deleted_at') // 削除日時の新しい順にソート
            ->get();
            
        return view('todos.trashed', compact('trashedTodos'));
    }

    /**
     * 論理削除されたタスクを復元する
     *
     * @param  int $todoId
     * @return \Illuminate\Http\Response
     */
    public function restore($todoId)
    {
        // Policyチェックのため sharedUsers を Eager Loadingしてから取得
        $todo = Todo::onlyTrashed()->with('sharedUsers')->findOrFail($todoId);
        
        // 復元権限チェック
        $this->authorize('restore', $todo);

        $todo->restore(); 
        
        return redirect()->route('todos.trashed')
            ->with('status', "タスク「{$todo->title}」を復元しました。");
    }

    /**
     * タスクをデータベースから完全に削除する（物理削除）
     *
     * @param  int  $todoId
     * @return \Illuminate\Http\Response
     */
    public function forceDelete($todoId)
    {
        // Policyチェックのため sharedUsers を Eager Loadingしてから取得
        $todo = Todo::onlyTrashed()->with('sharedUsers')->findOrFail($todoId);
        
        // 権限チェック: 物理削除権限があるか（通常は作成者のみ）
        $this->authorize('forceDelete', $todo); 

        $todo->forceDelete(); // 物理削除実行
        
        return redirect()->route('todos.trashed')
            ->with('status', 'タスクを完全に削除しました。');
    }
}