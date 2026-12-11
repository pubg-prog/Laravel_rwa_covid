<?php

namespace App\Http\Controllers\Admin;

use App\City;
use App\Supply;
use App\Facility;
use App\Facial;
use App\Coviddata;
use App\Covidlink;
use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class cityController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('city_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $citys = City::withTrashed()->get();

        return view('admin.citys.index', compact('citys'));
    }

    public function create()
    {
        abort_if(Gate::denies('city_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.citys.create');
    }

     public function getlinkdata()
    {
        
  $citys = City::all();
        return view('admin.citys.step3data', compact('citys'));

    }


    public function store(Request $request)
    {
        $validatedData = $request->validate(['city_name' => 'unique:citys']);
        $city = City::create($request->all());

        return redirect()->route('admin.citys.index');
    }

public function assignadd()
    {
       $citys = City::all(); 
 $cityds = City::all()->pluck('city_name', 'id');
  $supplys = Supply::all()->pluck('supply_name', 'id');
        return view('admin.citys.assign', compact('cityds','supplys','citys'));
    }

     public function assign(Request $request)
    {

        foreach ($request['citys'] as $key => $val) {
  $city = City::where('id' , $val)->first();
   $city->supplys()->sync($request->input('supplys', []));

        }
        return redirect()->route('admin.citys.index');
    }

   public function assigncovid(Request $request)
    {

 foreach ($request['facilitys'] as $key => $val) {

 Facial::create(['city_id' => $request['citys'],
            'supply_id' => $request['supplys'],
            'facility_id' => $val ]);

  }
  return redirect()->route('admin.citys.index');

    }



        public function assigncat()
    {
        
 $cityds = City::all()->pluck('city_name', 'id')->prepend(trans('global.pleaseSelect'), '');
  $facilitys = Facility::all()->pluck('facility_name', 'id');
        return view('admin.citys.assigncat', compact('cityds','facilitys'));
    }



       public  function fetch(Request $request)
    {

        $input = $request->get('id');
       $city= City::where('id',$input)->first();

        $data = $city->supplys()->pluck('id', 'supply_name');
 
         if($data->isNotEmpty()){

       $output = '<option value="">Select Category </option>';
      
     foreach($data as  $name => $id)
     {
      $output .= '<option value="'.$id.'">'.$name.'</option>';
     }
     echo $output;  
    }
    else{
        $output = '<option value="" disabled>No Category Assigned in  this city</option>';
        echo $output;
    }
   
    }

       public function assignget()
    {
        
 $cityds = City::all()->pluck('city_name', 'id')->prepend(trans('global.pleaseSelect'), '');
  $coviddatas = Coviddata::all()->pluck('covid_name', 'id');
        return view('admin.citys.assigndata', compact('cityds','coviddatas'));
    }

     public function assigndata(Request $request)
    {
foreach ($request['facilitys'] as $key => $valve) {
 foreach ($request['covids'] as $key => $val) {

 Covidlink::create(['city_id' => $request['citys'],
            'supply_id' => $request['supplys'],
            'facility_id' => $valve,
            'coviddata_id' => $val ]);

  }
}
  return redirect()->route('admin.citys.index');

    }


 public function fetchdata(Request $request)
    {

        $input = $request->get('id');
         $sid = $request->get('sid');

          $facial = Facial::where('city_id', $input)->where('supply_id', $sid)->select('facility_id')->get();
      


   $data = Facility::whereIn('id', $facial)->select('facility_name', 'id')->get();
 
         if($data->isNotEmpty()){

       $output = '';
      
     foreach($data as  $datas)
     {
      $output .= '<option value="'.$datas->id.'">'.$datas->facility_name.'</option>';
     }
     echo $output;  
    }
    else{
        $output = '<option value="" disabled>No Data in this Category</option>';
        echo $output;
    }

   
    }



    public function edit(City $city)
    {
        abort_if(Gate::denies('city_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $city->load('created_by');

        return view('admin.citys.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $validatedData = $request->validate(['city_name' => 'unique:citys']);
        $city->update($request->all());

        return redirect()->route('admin.citys.index');
    }

    public function show(City $city)
    {
        //abort_if(Gate::denies('city_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
$supplys = Supply::all()->pluck('supply_name', 'id');
        $city->load('supplys');

        return view('admin.citys.show', compact('city','supplys'));
    }

      public function editassign(Request $request)
    {
        $city = City::findOrFail($request['id']);
        $city->supplys()->sync($request->input('supplys', []));

        return redirect()->route('admin.citys.assignadd');
    }

    public function destroy(City $city)
    {
        abort_if(Gate::denies('city_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    

        $city->delete();

        return back();
    }


    public function massDestroy(Request $request)
    {


       City::withTrashed()->whereIn('id', request('ids'))->restore();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
