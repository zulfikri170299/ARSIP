<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $fillable = [
        'nomor_surat',
        'tgl_surat',
        'perihal',
        'jenis',
        'file_path',
        'status',
        'is_delete_requested',
    ];

    public function bagians()
    {
        return $this->belongsToMany(Bagian::class, 'surat_bagian')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    public function disposisis()
    {
        return $this->hasMany(Disposisi::class);
    }

    public function logs()
    {
        return $this->hasMany(LogSurat::class);
    }
}
