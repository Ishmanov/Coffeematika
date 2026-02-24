<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'items'];

    /**
     * Автоматическое преобразование JSON из базы данных в массив PHP и наоборот.
     */
    protected $casts = [
        'items' => 'array',
    ];

    /**
     * Получить пользователя, которому принадлежит корзина.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
