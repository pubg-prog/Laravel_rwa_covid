<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Rwa;

use App\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RwaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       

     //   abort_if(Gate::denies('rwa_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $rwas =Rwa::all();

        return view('admin.rwas.index', compact('rwas'));  //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    //	abort_if(Gate::denies('rwa_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
    
     


      
   
        return view('admin.rwas.create', compact('users'));
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    	 $rwa = rwa::create($request->all());
       
         
       

        return redirect()->route('admin.rwas.index');
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Rwa  $rwa
     * @return \Illuminate\Http\Response
     */
    public function show(Rwa $rwa)
    {
    	abort_if(Gate::denies('rwa_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

     $rwa->load('created_by');


        return view('admin.rwas.show', compact('rwa'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Rwa  $rwa
     * @return \Illuminate\Http\Response
     */
    public function edit(Rwa $rwa)
    {
    	    abort_if(Gate::denies('rwa_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
 $rwa->load('created_by');

       

        return view('admin.rwas.edit', compact('rwa'));
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Rwa  $rwa
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Rwa $rwa)
    {
    	  $rwa->update($request->all());

        return redirect()->route('admin.rwas.index');
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Rwa  $rwa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Rwa $rwa)
    {
    	  abort_if(Gate::denies('rwa_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $rwa->delete();

        return back();
        //
    }
}
