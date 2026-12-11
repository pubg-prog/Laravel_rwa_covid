<?php

namespace App\Http\Controllers\Admin;

use App\Facility;
use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FacilityController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('facility_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $facilitys = Facility::withTrashed()->get();

        return view('admin.facilitys.index', compact('facilitys'));
    }

    public function create()
    {
        abort_if(Gate::denies('facility_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.facilitys.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(['facility_name' => 'unique:facilitys']);


       $files1 = $request->file('facility_logo');
  $requestData = $request->all();


 

          if (isset($files1))
                    {
                        $destinationPath = 'public/image/uvacovid/';
                       $fileName1 = "2uvacovid-" . time() . '.' . $request->facility_logo->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);

                    
                     
                    $requestData['facility_logo'] = $fileName1;

                        }
          
             

                 Facility::create($requestData);


        return redirect()->route('admin.facilitys.index')->with('success','This Category 
                    '. $request['facility_name'].' Added Successfully');
    }

    public function edit(Facility $facility)
    {
        abort_if(Gate::denies('facility_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $facility->load('created_by');

        return view('admin.facilitys.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validatedData = $request->validate(['facility_name' => 'unique:facilitys,facility_name,'.$facility->id,]);

          $files1 = $request->file('facility_logo');
  $requestData = $request->all();


 

          if (isset($files1))
                    {
                        $destinationPath = 'public/image/uvacovid/';
                       $fileName1 = "2uvacovidup-" . time() . '.' . $request->facility_logo->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);

                    
                     
                    $requestData['facility_logo'] = $fileName1;

                        }
          

        $facility->update($requestData);

        return redirect()->route('admin.facilitys.index');
    }

    public function show(Facility $facility)
    {
        abort_if(Gate::denies('facility_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $facility->load('created_by');

        return view('admin.facilitys.show', compact('facility'));
    }

    public function destroy(Facility $facility)
    {
        abort_if(Gate::denies('facility_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    

        $facility->delete();

        return back();
    }


    public function massDestroy(Request $request)
    {


       Facility::withTrashed()->whereIn('id', request('ids'))->restore();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
