<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PhoneNumber extends Model
{
    //
    use HasFactory;
    protected $fillable = ['user_id', 'number'];
    protected $hidden=['created_at','updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
