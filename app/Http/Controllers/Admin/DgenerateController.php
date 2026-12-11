<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Gate;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Artisan;

class DgenerateController extends Controller
{

 public function index()
    {
        
        abort_if(Gate::denies('database_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
      $datas = Schema::getAllTables();

   
      return view('admin.dgenerates.index', compact('datas'));

    }


public function makemodal(Request $request)
    {


       $moname  =  $request->uname;
       Artisan::call('make:model',['name' => $moname]);
           $version =  Artisan::output();
  
   
     return  redirect()->route('admin.dgenerates.index')->with('data',$version);

    }

    public function maketable(Request $request)
    {
       $name = $request->name;  

        Schema::connection('mysql')->create($name, function($table)
    {
        $table->increments('id');
        $table->timestamps();
    });

        return  redirect()->route('admin.dgenerates.index')->with('Success','Table Created Successfully');
    }

    public function addfield(Request $request)
    {
      $newColumnType = $request->type;
$newColumnName = $request->colname;
$tname = $request->name;

Schema::table($tname, function (Blueprint $table) use ($newColumnType, $newColumnName) {

       $table->$newColumnType($newColumnName)->nullable();

});

return  redirect()->route('admin.dgenerates.index')->with('Success','Column Created Successfully');
    }

   

}
