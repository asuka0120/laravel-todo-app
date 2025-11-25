<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth; // ★ ログインユーザーのIDを取得するために追加

class Todo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'is_completed',
    ];

    /**
     * 完了フラグをboolean型にキャストする設定
     */
    protected $casts = [
        'is_completed' => 'boolean',
    ];

    /**
     * JSONに含めるアクセサを追加
     */
    protected $appends = ['is_shared'];

    /**
     * このタスクを所有しているユーザーを取得 (1対多の逆)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * このタスクを共有しているユーザーを取得 (多対多)
     */
    public function sharedUsers(): BelongsToMany
    {
        // belongsToManyメソッドで多対多の関係を定義
        return $this->belongsToMany(User::class); 
    }

    /**
     * 共有タスクかどうかを判定するアクセサ
     * 自分が所有者ではない、または共有ユーザーが自分以外にいる場合に true
     *
     * @return bool
     */
    public function getIsSharedAttribute(): bool
    {
        // 自分がこのタスクの所有者である場合
        if ($this->user_id === Auth::id()) {
            // 共有ユーザーが自分以外に1人以上いるか確認
            // Controllerで sharedUsers がロードされていることを前提とする
            return $this->sharedUsers->where('id', '!=', Auth::id())->isNotEmpty();
        }
        
        // 自分が所有者ではない場合（つまり共有されたタスクの場合）
        return true;
    }

    /**
     * title属性にアクセスする際に、HTMLエンティティをデコードする
     */
    protected function title(): Attribute
    {
        // DBに保存されたHTMLエンティティをデコードして取得（セキュリティ対策）
        return Attribute::make(
            get: fn (string $value) => html_entity_decode($value),
        );
    }
}