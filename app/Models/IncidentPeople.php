<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentPeople extends Model
{
    use HasFactory;

    protected $fillable = ['incident_id','name','type'];

    public function incident(){
    	$this->belongsTo(Incident::class);
    }
}
