<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Minute extends Model
{
    use HasFactory;
    protected $table ='minute';
    protected $fillable = [
        'tanggal',
        'topik',
        'jam',
        'lokasi',
        'pemimpin',
        'peserta',
        'pembuka',
        'pembicara',
        'points',
        'penanggungjawab',
        'nip_penanggungjawab',
        'pembuat',
        'nip_pembuat',
        'foto1',
        'foto2',
        'foto3',
        'foto4'
    ];

    public function setFoto1Attribute($value)
    {
        $this->attributes['foto1'] = Storage::put('public', $value);
    }

    public function setFoto2Attribute($value)
    {
        $this->attributes['foto2'] = Storage::put('public', $value);
    }

    public function setFoto3Attribute($value)
    {
        $this->attributes['foto3'] = Storage::put('public', $value);
    }

    public function setFoto4Attribute($value)
    {
        $this->attributes['foto4'] = Storage::put('public', $value);
    }
}
