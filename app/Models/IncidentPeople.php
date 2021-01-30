<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Incident;

class IncidentPeople extends Model
{
    use HasFactory;
    protected $table='incident_people';
	protected $hidden = ['id','incident_id'];
    protected $fillable = ['incident_id','name','type'];

    public function incident(){
    	return $this->belongsTo(Incident::class);
    }
}
