<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanhoTosa extends Model
{
    protected $table = 'banho_e_tosas';
    protected $fillable = ['nome','raça','serviço','dia'];
}
