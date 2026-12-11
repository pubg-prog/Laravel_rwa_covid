<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Expense;
use App\Rwa;
use App\User;
use App\ExpenseCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Resources\Admin\ExpenseResource;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExpenseApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('expense_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ExpenseResource(Expense::with(['expense_category', 'created_by'])->get());
    }

   public function fetchrdata()
    {
 $expense_categories = ExpenseCategory::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
         $rwas = Rwa::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
return response(['pcategory' => $expense_categories, 'rwa' => $rwas]);
     

    }

     function fetchbal(Request $request)
    {

       
         $sid = $request->get('sid');
      

         
        $data = User::all()->where('rwa_id',$sid)->pluck('id', 'name');
 
         if($data->isNotEmpty()){

       $output = '<option value="">Select user </option>';
      
     foreach($data as  $name => $id)
     {
      $output .= '<option value="'.$id.'">'.$name.'</option>';
     }
     echo $output;  
    }
    else{
        $output = '<option value="" disabled>No User Found  in this RWA</option>';
        echo $output;
    }

   
    }


    public function store(StoreExpenseRequest $request)
    {
        $expense = Expense::create($request->all());

        return (new ExpenseResource($expense))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Expense $expense)
    {
        abort_if(Gate::denies('expense_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ExpenseResource($expense->load(['expense_category', 'created_by']));
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $expense->update($request->all());

        return (new ExpenseResource($expense))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Expense $expense)
    {
        abort_if(Gate::denies('expense_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expense->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
