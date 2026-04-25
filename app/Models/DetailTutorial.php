<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTutorial extends Model
{
    protected $guarded = [];

    // Relasi sebaliknya: Detail ini milik 1 Master tertentu
    public function master()
    {
        return $this->belongsTo(MasterTutorial::class, 'master_tutorial_id');
    }
}