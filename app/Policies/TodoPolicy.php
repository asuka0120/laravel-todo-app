<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Todo;
use Illuminate\Auth\Access\Response;

class TodoPolicy
{
    /**
     * タスクの閲覧を許可するかどうかを決定する。
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function view(User $user, Todo $todo): bool
    {
        // 所有者、または共有ユーザーに含まれている場合に許可
        return $user->id === $todo->user_id || $todo->sharedUsers->contains($user);
    }

    /**
     * タスクの作成を許可するかどうかを決定する。
     * 作成は認証済みユーザーなら誰でも可能
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * タスクの更新を許可するかどうかを決定する。（タイトル、説明、完了状態の変更）
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function update(User $user, Todo $todo): bool
    {
        // 所有者、または共有ユーザーに含まれている場合に許可
        return $user->id === $todo->user_id || $todo->sharedUsers->contains($user);
    }

    /**
     * タスクの論理削除を許可するかどうかを決定する。
     * 論理削除はタスクの所有者のみに許可
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function delete(User $user, Todo $todo): bool
    {
        // 所有者のみに許可
        return $user->id === $todo->user_id;
    }

    /**
     * タスクの完了状態をトグルすることを許可するかどうかを決定する。
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function toggle(User $user, Todo $todo): bool
    {
        // 所有者、または共有ユーザーに含まれている場合に許可
        return $user->id === $todo->user_id || $todo->sharedUsers->contains($user);
    }
    
    /**
     * タスクの共有設定の変更を許可するかどうかを決定する。
     * 共有設定の変更はタスクの所有者のみに許可
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function share(User $user, Todo $todo): bool
    {
        // 所有者のみに許可
        return $user->id === $todo->user_id;
    }

    // --- ゴミ箱機能 ---

    /**
     * タスクの復元を許可するかどうかを決定する。
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function restore(User $user, Todo $todo): bool
    {
        // 復元は、所有者、または共有ユーザーに含まれていた場合に許可
        return $user->id === $todo->user_id || $todo->sharedUsers->contains($user);
    }

    /**
     * タスクの物理削除（完全に削除）を許可するかどうかを決定する。
     * @param User $user
     * @param Todo $todo
     * @return bool
     */
    public function forceDelete(User $user, Todo $todo): bool
    {
        // 物理削除は所有者のみに許可
        return $user->id === $todo->user_id;
    }
}