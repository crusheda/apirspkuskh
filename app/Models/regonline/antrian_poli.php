<?php

namespace App\Models\regonline;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class antrian_poli extends Model
{
    protected $connection = 'db_regonline';
    protected $table = 'antrian_poli';
    use HasFactory;
}
