<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use \Carbon\Carbon;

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
        $dataRaw = Incident::with('incidentPeople:id,incident_id,name,type')
        ->get([
            'id', 
            'location', 
            'title', 
            'incident_category_id as category',
            'comments',
            'incident_date as incidentDate',
            'created_at as createDate',
            'updated_at as modifyDate',
        ])->toArray();

        foreach ($dataRaw as &$item) {
            $item['location'] = json_decode($item['location'],true);
            $item['people'] = $item['incident_people'];
            $item['people'] = $item['incident_people'];
            unset($item['incident_people']);
        }

        return ["data"=>$dataRaw];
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
            $people_list = $collection_people->map(function ($item) use($incident) {
                $item['incident_id'] = $incident->id;
                return $item;
            })->toArray();
            IncidentPeople::insert($people_list);

            DB::commit();

            $item = Incident::find($incident->id)
            ->with('incidentPeople:id,incident_id,name,type')
            ->get([
                'id', 
                'location', 
                'title', 
                'incident_category_id as category',
                'comments',
                'incident_date as incidentDate',
                'created_at as createDate',
                'updated_at as modifyDate',
            ])->first()->toArray();
            $item['location'] = json_decode($item['location'],true);
            $item['people'] = $item['incident_people'];
            $item['people'] = $item['incident_people'];
            unset($item['incident_people']);

            return $item;

        }catch(\Exception $e){
            DB::rollback();
            return ['errors'=>[$e->getMessage()]];
        }

    }

}
