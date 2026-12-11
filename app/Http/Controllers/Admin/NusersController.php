<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Rwa;
use Session;
use App\Role;
use App\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NusersController extends Controller
{
    public function index()
    {
       
    }

    public function create()
    {
        abort_if(Gate::denies('nusers_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

      
       $rwas = Rwa::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
  

        return view('admin.nusers.create', compact('rwas'));
    }

    public function store(StoreUserRequest $request)
    {
        
        $user = User::create($request->all());
        $user->roles()->sync($request->input('roles', []));
        Redirect::to($request->request->get('http_referrer'));

     //   return redirect()->route('admin.expenses.create')->withSuccess('User Added Successfully');
    }

    public function edit(User $user)
    {
     /*   abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $roles = Role::all()->pluck('title', 'id');

        $user->load('roles');
         $rwas = Rwa::all()->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.users.edit', compact('roles', 'user','rwas')); */
    }

    public function update(UpdateUserRequest $request, User $user)
    {
       /*  $user->update($request->all());
        $user->roles()->sync($request->input('roles', []));

        return redirect()->route('admin.users.index'); */
    }

    public function show(User $user)
    {
    /*    abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->load('roles');

        return view('admin.users.show', compact('user')); */
    }

    public function destroy(User $user)
    {
    /*    abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->delete();

        return back(); */
    }

    public function massDestroy(MassDestroyUserRequest $request)
    {
     /*   User::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT); */
    }
}
