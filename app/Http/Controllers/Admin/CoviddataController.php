<?php

namespace App\Http\Controllers\Admin;

use App\Coviddata;
use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CoviddataController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('coviddata_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $coviddatas = Coviddata::withTrashed()->get();

        return view('admin.coviddatas.index', compact('coviddatas'));
    }

    public function create()
    {
        abort_if(Gate::denies('coviddata_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.coviddatas.create');
    }

     public function cvupload(Request $request)
     {
       $filecsv = $request->file('csvs');
        $extension = $filecsv->getClientOriginalExtension();
        $valid_extension = array("csv");
        if(in_array(strtolower($extension),$valid_extension)){
        $fileD = fopen($filecsv,"r");
       
        
       
      

   
      
     
     $importData_arr = array();
      $flag = true;
          $i = 0;

          while (($filedata = fgetcsv($fileD, 1000, ",")) !== FALSE) {
            //codeflag for header remove
                if($flag) { $flag = false; continue; }
             $num = count($filedata );
             
             // Skip first row (Remove below comment if you want to skip the first row)
             /*if($i == 0){
                $i++;
                continue; 
             }*/
             for ($c=0; $c < $num; $c++) {
                $importData_arr[$i][] = $filedata [$c];
             }
             $i++;
          }
         

 
         
        foreach ($importData_arr as $key => $value) {
            
       
                        
            $inserted_data=array('covid_name'=>$value[0],
                                 'covid_logo'=>$value[1],
                                 'covid_email'=>$value[2],
                                 'covid_data'=>$value[3],
                                 'covid_mno'=>$value[4],
                                 'covid_area'=>$value[5],
                                 'covid_cpname'=>$value[6],
                                 'covid_location'=>$value[7]

                            );

              Coviddata::create($inserted_data);
         

        }  
       return  redirect()->route('admin.coviddatas.index')->with('Success','Data Successfully Inserted');
   }

        else{
          return redirect()->route('admin.coviddatas.index')->with('Error','Please upload only csv file');
      }
      
}

    public function store(Request $request)
    {
        $validatedData = $request->validate(['covid_name' => 'unique:coviddatas']);


       $files1 = $request->file('covid_logo');
  $requestData = $request->all();


 

          if (isset($files1))
                    {
                        $destinationPath = 'public/image/ucoviddata/';
                       $fileName1 = "covid-" . time() . '.' . $request->covid_logo->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);

                    
                     
                    $requestData['covid_logo'] = $fileName1;

                        }
          
             

                 Coviddata::create($requestData);


        return redirect()->route('admin.coviddatas.index')->with('success','This Category 
                    '. $request['coviddata_name'].' Added Successfully');
    }

    public function edit(Coviddata $coviddata)
    {
        abort_if(Gate::denies('coviddata_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $coviddata->load('created_by');

        return view('admin.coviddatas.edit', compact('coviddata'));
    }

    public function update(Request $request, Coviddata $coviddata)
    {
        $validatedData = $request->validate(['covid_name' => 'unique:coviddatas,covid_name,'.$coviddata->id,]);

          $files1 = $request->file('covid_logo');
  $requestData = $request->all();


 

          if (isset($files1))
                    {
                        $destinationPath = 'public/image/ucoviddata/';
                       $fileName1 = "2coviduvaup-" . time() . '.' . $request->covid_logo->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);

                    
                     
                    $requestData['covid_logo'] = $fileName1;

                        }
          

        $coviddata->update($requestData);

        return redirect()->route('admin.coviddatas.index');
    }

    public function show(Coviddata $coviddata)
    {
        abort_if(Gate::denies('coviddata_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $coviddata->load('created_by');

        return view('admin.coviddatas.show', compact('coviddata'));
    }

    public function destroy(Coviddata $coviddata)
    {
        abort_if(Gate::denies('coviddata_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    

        $coviddata->delete();

        return back();
    }


    public function massDestroy(Request $request)
    {


       coviddata::withTrashed()->whereIn('id', request('ids'))->restore();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
