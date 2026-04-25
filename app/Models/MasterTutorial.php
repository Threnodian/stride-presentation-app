<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterTutorial extends Model
{
    // Mengizinkan semua kolom diisi (karena kita sudah validasi di Controller)
    protected $guarded = [];

    // Relasi One-to-Many: 1 Master punya Banyak Detail
    public function details()
    {
        return $this->hasMany(DetailTutorial::class);
    }
}