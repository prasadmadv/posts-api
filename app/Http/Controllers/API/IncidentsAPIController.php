<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

use App\Models\Incident;
use App\Models\IncidentPeople;
use App\Models\IncidentCategory;

class IncidentsAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Incident::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request->all());
        request()->validate([
            'location'=>'required|json',
            'title'=>'nullable',
            'category'=>'required',
            'people'=>'nullable|json',
            'comments'=>'nullable',
            'incidentDate'=>'required|date',
            'createDate'=>'nullable|date',
            'modifyDate'=>'nullable|date',
        ]);

        //prepare data
        $input = $request->all();

        $people = !empty($input['people']) ? json_decode($input['people'],true) : [];

        try{
            DB::beginTransaction();

            $incident = Incident::create([
                'incident_category_id' => $input['category'],
                'location' => $input['location'],
                'title' => $input['title'],
                'incident_date' => $input['incidentDate'],
                'comments' => $input['comments'],
            ]);

            $collection_people = collect($people);
            $people_list = $collection_people->map(function ($item) {
                $item['incident_id'] = $incident->id;
                return $item;
            });
            dd($people_list);
            IncidentPeople::insert($people_list);

            DB::commit();
        }catch(\Exception $e){
            DB::rollback();
            return ['errors'=>[$e->getMessage()]];
        }

    }

}
