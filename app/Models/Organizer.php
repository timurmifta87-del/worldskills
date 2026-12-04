<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Организатор (тенант). Используется как пользователь guard'а "web" для входа в админку.
 */
class Organizer extends Authenticatable
{
    public $timestamps = false;

    protected $fillable = ['name', 'slug', 'email', 'password_hash'];

    protected $hidden = ['password_hash'];

    // Пароль в дампе хранится в колонке password_hash, а не password
    protected $authPasswordName = 'password_hash';

    // В таблице нет remember_token
    public function getRememberTokenName()
    {
        return null;
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
