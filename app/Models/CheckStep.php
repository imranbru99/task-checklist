<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckStep extends Model
{
    protected $table = 'check_steps';

    protected $fillable = ['checklist', 'step', 'step_no', 'checked', 'hint'];

    protected $casts = ['checked' => 'boolean'];
}
