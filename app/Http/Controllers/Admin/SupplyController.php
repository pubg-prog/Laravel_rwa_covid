<?php

namespace App\Http\Controllers\Admin;

use App\Supply;
use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SupplyController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('supply_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $supplys = Supply::withTrashed()->get();

        return view('admin.supplys.index', compact('supplys'));
    }

    public function create()
    {
        abort_if(Gate::denies('supply_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.supplys.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(['supply_name' => 'unique:supplys']);


       $files1 = $request->file('supply_logo');
  $requestData = $request->all();


 

          if (isset($files1))
                    {
                        $destinationPath = 'public/image/uvacovid/';
                       $fileName1 = "uvacovid-" . time() . '.' . $request->supply_logo->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);

                    
                     
                    $requestData['supply_logo'] = $fileName1;

                        }
          
             

                 Supply::create($requestData);


        return redirect()->route('admin.supplys.index')->with('success','This Category 
                    '. $request['supply_name'].' Added Successfully');
    }

    public function edit(Supply $supply)
    {
        abort_if(Gate::denies('supply_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $supply->load('created_by');

        return view('admin.supplys.edit', compact('supply'));
    }

    public function update(Request $request, Supply $supply)
    {
        $validatedData = $request->validate(['supply_name' => 'unique:supplys,supply_name,'.$supply->id,]);

          $files1 = $request->file('supply_logo');
  $requestData = $request->all();


 

          if (isset($files1))
                    {
                        $destinationPath = 'public/image/uvacovid/';
                       $fileName1 = "uvacovidup-" . time() . '.' . $request->supply_logo->getClientOriginalExtension();

                        $files1->move($destinationPath, $fileName1);

                    
                     
                    $requestData['supply_logo'] = $fileName1;

                        }
          

        $supply->update($requestData);

        return redirect()->route('admin.supplys.index');
    }

    public function show(Supply $supply)
    {
        abort_if(Gate::denies('supply_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $supply->load('created_by');

        return view('admin.supplys.show', compact('supply'));
    }

    public function destroy(Supply $supply)
    {
        abort_if(Gate::denies('supply_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    

        $supply->delete();

        return back();
    }


    public function massDestroy(Request $request)
    {


       supply::withTrashed()->whereIn('id', request('ids'))->restore();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
