<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bagian extends Model
{
    protected $fillable = ['code', 'name'];

    public function surats()
    {
        return $this->belongsToMany(Surat::class, 'surat_bagian')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
