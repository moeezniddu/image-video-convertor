<?php

namespace App\Http\Controllers;

use Image;
use Throwable;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Media;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreMediaRequest;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\UpdateMediaRequest;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Input\Input;

class MediaController extends Controller
{
  public function manage(){
    $user = Auth::user();
    if (!$user->hasRole([User::ADMIN])) {
        abort(403);
    }
    $breadcrumbs = [
        ['link' => "/dashboard", 'name' => "Dashboard"],  ['name' => "Users"]
    ];
    return view('admin.uploads.index', [
        'breadcrumbs' => $breadcrumbs
    ]);
  }

  public function media(){
    try{
    $medias = Media::all();
    return DataTables::of($medias)
        ->addColumn('action', function ($media) {
            return '<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#removeModel'.$media->id.'" >Delete</button>
            ' . $this->remove($media);
          //  <a href="/admin/users/edit/'.$media->id.'" class="btn btn-primary waves-effect">Edit</a>


        })
        ->editColumn('created_at', function ($media) {
            return Carbon::parse($media->created_at)->format('d-m-Y');
        })
        ->make(true);
    }catch (Throwable $th) {
        throw $th;
    }
}


public function remove($media){

  return view('admin.uploads.delete', [
      'media' => $media
  ]);

}

public function delete(Request $request){
  $user = Auth::user();
  if (!$user->hasRole([User::ADMIN])) {
      abort(403);
  }

  $media = Media::find($request->id);
  $media = Media::where('id', $request->input('id'))->delete();
  if(!empty($media->path))
  {
      if (Storage::exists($media->path)) {
        Storage::delete($media->path);
      }
  }
  Alert::alert('Success', 'Media has been deleted!', 'success');
  return redirect()->back();
}

}
