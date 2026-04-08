<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $table = 'states';

    public $timestamps = false;

    protected $primaryKey = 'state_id';

    protected $fillable = [
        'state_id',
        'state_name',
    ];

    public function lgas()
    {
        return $this->hasMany(Lga::class, 'state_id', 'state_id');
    }
}
