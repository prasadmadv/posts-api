<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = ['incident_category_id','location','title','comments','incident_date'];

    public function people(){
    	$this->hasMany(IncidentPeople::class);
    }
    public function categoty(){
    	$this->belongsTo(IncidentCategory::class);
    }
}
