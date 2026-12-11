<?php

namespace App\Http\Controllers\Admin;

use App\Covidtest;
use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CovidtestController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('covidtest_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $covidtests = Covidtest::withTrashed()->get();

        return view('admin.covidtests.index', compact('covidtests'));
    }

    public function create()
    {
        abort_if(Gate::denies('covidtest_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.covidtests.create');
    }

// code for edit field in table
        public  function eupdate(Request $request)
    {

      
         $field = $request->get('field');
$value = $request->get('value');
$editid = $request->get('id');
$covidtesta= Covidtest::where('id',$editid)->first();

$ucdata=array(

  $field=>$value);
 $covidtesta->update($ucdata);
 echo "Field Updated Successfully";

    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(['covid_label' => 'unique:covid_tests']);



                 Covidtest::create($request->all());


        return redirect()->route('admin.covidtests.index')->with('success','This covid Label 
                    '. $request['covid_label'].' Added Successfully');
    }

    public function edit(Covidtest $covidtest)
    {
        abort_if(Gate::denies('covidtest_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $covidtest;

        return view('admin.covidtests.edit', compact('covidtest'));
    }

    public function update(Request $request, Covidtest $covidtest)
    {
        $validatedData = $request->validate(['covidtest_title' => 'unique:covid_tests,covid_label,'.$covidtest->id,]);

        $covidtest->update($request->all());

        return redirect()->route('admin.covidtests.index');
    }

    public function show(Covidtest $covidtest)
    {
        abort_if(Gate::denies('covidtest_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $covidtest;

        return view('admin.covidtests.show', compact('covidtest'));
    }

    public function destroy(Covidtest $covidtest)
    {
        abort_if(Gate::denies('covidtest_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    

        $covidtest->delete();

        return back();
    }


    public function massDestroy(Request $request)
    {


       Covidtest::withTrashed()->whereIn('id', request('ids'))->restore();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
