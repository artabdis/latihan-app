<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class LatihanApp extends Model
{
    use HasFactory;

    protected $table = 'public.pengguna';
    protected $fillable = ['nama', 'email', 'password'];
    protected $primaryKey = 'id';

    public function getPengguna()
    {
        return DB::table('pengguna')->get();
    }
}
