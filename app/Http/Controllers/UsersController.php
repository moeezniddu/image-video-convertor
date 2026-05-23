<?php

namespace App\Http\Controllers;

use Throwable;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;


class UsersController extends Controller
{

  public function manage(){
    $user = Auth::user();
    if (!$user->hasRole([User::ADMIN])) {
        abort(403);
    }

    $breadcrumbs = [
        ['link' => "/dashboard", 'name' => "Dashboard"],  ['name' => "Users"]
    ];
    return view('admin.users.index', [
        'breadcrumbs' => $breadcrumbs
    ]);
}

public function create(){
  $user = Auth::user();
  if (!$user->hasRole([User::ADMIN])) {
      abort(403);
  }
    $breadcrumbs = [
        ['link' => "/admin/users/manage", 'name' => "Users"],  ['name' => "Add"]
    ];
    return view('admin.users.create', [
        'breadcrumbs' => $breadcrumbs
    ]);
}

public function save(Request $request){
    $user = Auth::user();
    if (!$user->hasRole([User::ADMIN])) {
        abort(403);
    }

    $validated = $request->validate([
        'first_name' => 'required|max:50',
        'last_name' => 'required|max:50',
        'email' => 'required',
        'password' => 'required|max:50',
    ]);

       try {
        $user = New User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        Alert::success('Success', 'User has been added!');
        return redirect()->route('admin.users.edit', $user->id);
    } catch (Throwable $th) {
      Alert::error('Error','Something went wrong');
      return redirect()->back();
        throw $th;
    }
}
public function users(){
    try{
    $users = User::all();
    return DataTables::of($users)
        ->addColumn('action', function ($user) {
            return '<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#removeModel'.$user->id.'" >Delete</button>
            <a href="/admin/users/edit/'.$user->id.'" class="btn btn-primary waves-effect">Edit</a>
            ' . $this->remove($user) . '
           ';

        })
        ->editColumn('created_at', function ($user) {
            return Carbon::parse($user->created_at)->format('d-m-Y');
        })
        ->make(true);
    }catch (\Throwable $th) {
        throw $th;
    }
}
public function edit($id){

    $usr = Auth::user();
    if (!$usr->hasRole([User::ADMIN])) {
        abort(403);
    }
    $user = User::where('id', $id)->first();
    return view('admin.users.edit', [
        'user' => $user

    ]);

}
public function update(Request $request){
    $usr = Auth::user();
    if (!$usr->hasRole([User::ADMIN])) {
        abort(403);
    }
    $validated = $request->validate([
        'first_name' => 'required|max:40',
        'last_name' => 'required|max:40',
    ]);
     $user = User::where('id', $request->id)->first();
     try {
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->save();
        Alert::success('Success', 'User has been updated!');
        return redirect()->back();
    } catch (\Throwable $th) {
      Alert::error('Error', 'Something went wrong!');
      return redirect()->back();
    }
}
public function remove($user){

    return view('admin.users.delete', [
        'user' => $user
    ]);

}
public function delete(Request $request){
  $user = Auth::user();
  if (!$user->hasRole([User::ADMIN])) {
      abort(403);
  }
    $user = User::find($request->id);
   if($request->id==Auth::user()->id){
    Alert::alert('Error', 'You can not delete yourself!', 'error');
    return redirect()->back();
     }else{
    $user->delete();
    Alert::alert('Success', 'User has been deleted!', 'success');
    return redirect()->back();
     }
}
}
