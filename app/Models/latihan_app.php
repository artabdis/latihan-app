<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class LatihanApp extends Model
{
    use HasFactory;

    protected $table = 'pengguna'; // tidak perlu public.
    protected $fillable = ['nama', 'email', 'password'];
    protected $primaryKey = 'id';

    // OPTIONAL (kalau tetap mau pakai query manual)
    public function getPengguna()
    {
        return DB::table('pengguna')->get();
    }
}
