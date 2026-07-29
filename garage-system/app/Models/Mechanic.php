<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;
use App\Models\User;

class mechanic extends Model
{
    protected $fillable=[
'name',
'phone',
'email',
'specialization',
'status'

];

     public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    

}
