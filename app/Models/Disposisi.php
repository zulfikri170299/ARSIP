<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    protected $fillable = [
        'surat_id',
        'dari_id',
        'untuk_id',
        'instruksi',
        'catatan_kabag',
    ];

    public function surat()
    {
        return $this->belongsTo(Surat::class);
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'dari_id');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'untuk_id');
    }
}
