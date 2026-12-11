<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\City;
use App\Supply;
use App\Facility;
use App\Facial;
use App\Covidlink;
use App\Coviddata;
use Illuminate\Support\Facades\Auth;


use Symfony\Component\HttpFoundation\Response;
use Validator;

class CovidController extends Controller
{
   

   public function getcity()
   {
     $citys= City::get();
      return response(['citys' => $citys]);
       
   }


   public function getfacility(Request $request)
   {

// code for covid facility
   $city =  City::where('id', $request['id'])->first();
   $data = $city->supplys()->get();
    return response(['supplys'=>$data]);

   }



   public function getsubcat(Request $request)
   {
           $facial = Facial::where('city_id', $request['cid'])->where('supply_id', $request['sid'])->select('facility_id')->get();
        //   return $facial;


   $data = Facility::whereIn('id', $facial)->get();
    return response(['facilitys'=>$data]);

   }

   public function coviddata(Request $request)
   {
           $cdata = Covidlink::where('city_id', $request['cid'])->where('supply_id', $request['sid'])->where('facility_id', $request['fid'])->select('coviddata_id')->get();
        //   return $facial;


   $data = Coviddata::whereIn('id', $cdata)->get();
    return response(['coviddata'=>$data]);

   }
  

}

