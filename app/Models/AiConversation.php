<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiConversation extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id', 'user_id', 'scope', 'title', 'turns'];

    protected function casts(): array
    {
        return ['title' => 'encrypted', 'turns' => 'encrypted:array'];
    }
}
