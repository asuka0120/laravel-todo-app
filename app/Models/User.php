<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes; // ★ 修正1: SoftDeletesをインポート

class User extends Authenticatable
{
    // ★ 修正2: SoftDeletesトレイトを使用
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * このユーザーが所有するタスクを取得 (1対多)
     */
    public function todos(): HasMany
    {
        // User モデルと Todo モデルが 1対多 の関係であることを定義
        return $this->hasMany(Todo::class); 
    }

    /**
     * このユーザーに共有されているTodoを取得 (多対多)
     */
    public function sharedTodos(): BelongsToMany
    {
        // belongsToManyメソッドで多対多の関係を定義
        // Todo モデルとのリレーションを中間テーブル 'todo_user' 経由で設定
        return $this->belongsToMany(Todo::class);
    }
}