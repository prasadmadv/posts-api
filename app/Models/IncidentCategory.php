<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentCategory extends Model
{
    use HasFactory;

    protected $fillable = ['title','category_id'];

    public function incident(){
    	$this->hasMany(Incident::class,'incident_category_id','category_id');
    }
}
