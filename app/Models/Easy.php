<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Easy extends Model
{
    protected $table = 'easy';

    protected $fillable = [
        'name',
        'descricao',
    ];
}
