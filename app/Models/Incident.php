<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IncidentPeople;

class Incident extends Model
{
    use HasFactory;
    protected $table='incidents';

    protected $date_format = "Y-m-d\TH:i:sP";
    protected $fillable = ['incident_category_id','location','title','comments','incident_date'];

    /*public function getCreatedAtAttribute($date)
    {
        return \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $date)->format($date_format);
    }

    public function getUpdatedAtAttribute($date)
    {
        return \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $date)->format($date_format);
    }*/

    public function incidentPeople(){
    	return $this->hasMany(IncidentPeople::class,'incident_id');
    }
    public function incidentCategory(){
    	return $this->hasOne(IncidentCategory::class,'category_id','incident_category_id');
    }
}
