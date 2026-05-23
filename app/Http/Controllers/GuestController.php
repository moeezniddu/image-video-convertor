<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;

class GuestController extends Controller
{

    public function guest_home(Request $request)
    {


       if(empty(session('images')))
       {
         $images = [];
         $request->session()->put('images', $images);
       }
       else
       {
        foreach (session('images') as $image) {
           $filepath = $image;
            if (Storage::exists($filepath)) {
                // remove file
                Storage::delete($filepath);
                $images = session('images');
                \array_splice($images, $request->id, 1);
                Session::put('images', $images);
              }
        }

       }
        return view('home', [
          'images' => session('images')
        ]);
    }

    public function upload(Request $request)
    {

     // set max file upload limit to 25MB
      ini_set('upload_max_filesize', '1G');
      ini_set('post_max_size', '1G');
      ini_set('max_input_time', 30000);
      ini_set('max_execution_time', 30000);


      $validated = Validator::make($request->all(), [
        'file' => 'required',
        'file.*' => 'mimes:jpeg,jpg,png,gif,webp|max:1048000'
      ]);
      if ($validated->fails()) {
        return response()->json([
          'message' => $validated->errors()->first(),
        ], 400);
      }
      foreach ($request->file('file') as $file) {
        $origional_formate = strtolower($file->getClientOriginalExtension());
        $image_path = Storage::putFileAs('guest/images', $file, time() . $file->getClientOriginalName(), 'public');

        $data = getimagesize(Storage::path($image_path));

        $image = Image::make(Storage::path($image_path));

        if ($data[1] > $data[0]) {
          if ($data[1] > 720)
            $image->resize($data[0], 720, function ($constraint) {
              $constraint->aspectRatio();
            });
          if ($data[0] > 1280)
            $image->resize(1280, 720, function ($constraint) {
              $constraint->aspectRatio();
            });

          $image->resizeCanvas(1280, 720,  'center', false, '#000000');
        } else {
          $image->resize(1280, 720);
        }
        $image->save(Storage::path($image_path));
        $request->session()->push('images', $image_path);

    }
    return response()->json([
      'message' => 'File uploaded successfully',
    ], 200);
    }

  public function download(Request $request)
  {
    $filepath = session('images')[$request->id];
    $filename = explode('/', $filepath);
    $filepath = Storage::path($filepath);

    $headers = [
      'Content-Type' => 'image/png',
    ];
    return response()->download($filepath, end($filename), $headers);
  }

  public function remove(Request $request)
  {
    try {
      $filepath = session('images')[$request->id];
     if (Storage::exists($filepath)) {
        // remove file
        Storage::delete($filepath);
        $images = session('images');
        \array_splice($images, $request->id, 1);
        Session::put('images', $images);

      }
      Alert::alert('Success', 'Image has been removed!', 'success');
      return redirect()->back();
    } catch (\Exception $th) {
      Alert::alert('Error', '$th->getMessage()', 'error');
      return redirect()->back();
    }
  }

  public function gallery(Request $request)
  {
      $images = count(session('images'));
      $card_body = '<div class="row">';
      for($image =0; $image<$images; $image++)
      {
            $card_body .= '
            <div class="col-sm-2 mb-3">
                <img src="'.Storage::url(session('images')[$image]).'" class="card-img-top " alt="..." width="18px" height="150px">
                <div class="row">
                    <div class="container text-center">
                      <a href="/guest/download/' . $image . '" class="btn btn-outline-success waves-effect mx-0 my-1 px-2 py-1">
                      <span class="tf-icons ti ti-download m-0 p-0" style="font-size:15px; font-weight:bold"></span></a>

                    </div>
                </div>
            </div>';
       }
      $card_body .= '</div>';
      return response()->json([
        'message' => 'File uploaded successfully',
        'card_body' => $card_body
      ], 200);
  }


}
