<?php

namespace App\Http\Controllers\Admin;

use App\Expense;
use App\ExpenseCategory;
use App\User;
use App\Rwa;


use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyExpenseRequest;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExpenseController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('expense_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expenses = Expense::all();

        return view('admin.expenses.index', compact('expenses'));
    }

    public function create()
    {
        abort_if(Gate::denies('expense_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
      
       

        $expense_categories = ExpenseCategory::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
         $rwas = Rwa::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
       //   $users = User::whereHas('roles', function($query) {
        //    return $query->where('id', '!=', 1);
     //   })->get();
         
        return view('admin.expenses.create', compact('expense_categories','rwas'));
    }
 function  fetchsch(Request $request)
    {

        $rid = $request->get('rid');
         $cid = $request->get('cid');

          $userData['data']  = Expense::raw('expense_categories')->join('expense_categories', function($join) use ($rid, $cid){

$bal=0;
        $join->on('expenses.expense_category_id', '=', 'expense_categories.id')->where('rwa_id', '=', $rid)->where('balance', '!=', $bal)->where('salesman_id', '=', $cid); })->get();

 
      

    echo json_encode($userData);


   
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

        return redirect()->route('admin.expenses.index');
    }

    public function edit(Expense $expense)
    {
        abort_if(Gate::denies('expense_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expense_categories = ExpenseCategory::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $expense->load('expense_category', 'created_by');

        return view('admin.expenses.edit', compact('expense_categories', 'expense'));
    }



    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $expense->update($request->all());

        return redirect()->route('admin.expenses.index');
    }

    public function show(Expense $expense)
    {
        abort_if(Gate::denies('expense_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expense->load('expense_category', 'created_by');

        return view('admin.expenses.show', compact('expense'));
    }

    public function destroy(Expense $expense)
    {
        abort_if(Gate::denies('expense_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expense->delete();

        return back();
    }

    public function massDestroy(MassDestroyExpenseRequest $request)
    {
        Expense::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
