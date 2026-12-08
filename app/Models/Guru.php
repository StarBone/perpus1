<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'gurus';

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];
}
