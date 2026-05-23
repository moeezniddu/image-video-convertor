<?php

namespace App\Http\Controllers;

use Exception;
use Throwable;
use App\Models\Media;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;

class ImagesController extends Controller
{

  public function manage()
  {
    $breadcrumbs = [
      ['link' => "/dashboard", 'name' => "Dashboard"],  ['name' => "Conversion"]
    ];
    $user = Auth::user();
    $images = $user->media()->where('media_type', '=', 'Image')->orderBy('id', 'DESC')->paginate(6);
    return view('admin.images.index', [
      'breadcrumbs' => $breadcrumbs,
      'images' => $images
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

    $user = Auth::user();


    foreach ($request->file('file') as $file) {

      $origional_formate = strtolower($file->getClientOriginalExtension());
      $image_path = Storage::putFileAs(Media::STORAGE_PATH, $file, time() . $file->getClientOriginalName(), 'public');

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

      $media = new Media();
      $media->path = $image_path;
      $media->media_type = 'Image';
      $media->original_resolution = $data[0] . 'x' . $data[1];
      $media->original_format = $origional_formate;
      $media->new_format =  $origional_formate;
      $media->user_id = $user->id;
      $media->save();
    }
    return response()->json([
      'message' => 'File uploaded successfully',
    ], 200);
  }
  private function formatBytes($bytes, $precision = 2)
  {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, $precision) . ' ' . $units[$pow];
  }

  // public function gallery(Request $request)
  // {
  //     $user = Auth::user();
  //     $images = $user->media()->where('media_type','=', 'Image')->paginate(12);
  //     $card_body = '<div class="row">';
  //     foreach($images as $image)
  //     {
  //           $card_body .= '
  //           <div class="col-sm-2 mb-3">
  //               <img src="'.asset($image->path).'" class="card-img-top " alt="..." width="18px" height="150px">
  //               <div class="row">
  //                   <div class="container text-center">
  //                     <a href="/conversion/images/download/' . $image->id . '" class="btn btn-outline-success waves-effect mx-0 my-1 px-2 py-1"><span class="tf-icons ti ti-download m-0 p-0" style="font-size:15px; font-weight:bold"></span></a>
  //                     <button class="btn btn-outline-danger waves-effect mx-0 my-1 px-2 py-1" data-bs-toggle="modal" data-bs-target="#removeModel' . $image->id . '"><span class="tf-icons ti ti-trash m-0 p-0" style="font-size:15px; font-weight:bold"></span></button>
  //                     ' . $this->remove_model($image) . '
  //                   </div>
  //               </div>
  //           </div>';
  //     }
  //     $card_body .= $images->links('pagination::bootstrap-5');
  //     $card_body .= '</div>';
  //     return response()->json([
  //       'message' => 'File uploaded successfully',
  //       'card_body' => $card_body
  //     ], 200);
  // }

  // public function remove_model($image)
  // {
  //     return '
  //     <form action="' . route('conversion.images.remove') . '" method="post">
  //             ' . csrf_field() . '
  //                 <input name="id" type="hidden" value="' . $image->id . '">
  //                 <div class="modal fade" id="removeModel' . $image->id . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  //                     <div class="modal-dialog">
  //                         <div class="modal-content">
  //                             <div class="modal-header">
  //                                 <h5 class="modal-title" id="exampleModalLabel">Remove Image</h5>
  //                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  //                             </div>
  //                             <div class="modal-body">
  //                             <h1 class="text-danger">Are you sure?</h1>

  //                             </div>
  //                             <div class="modal-footer">
  //                                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
  //                                 <button type="submit" class="btn btn-danger">Remove</button>
  //                             </div>
  //                         </div>
  //                     </div>
  //                 </div>
  //             </form>';
  // }

  public function remove(Request $request)
  {
    try {
      $media = Media::where('id', $request->input('id'))->first();

      if (Storage::exists($media->path)) {
        // remove file
        Storage::delete($media->path);
        $media = Media::where('id', $request->input('id'))->delete();
      }
      Alert::alert('Success', 'Image has been removed!', 'success');
      return redirect()->back();
    } catch (\Exception $th) {
      Alert::alert('Error', '$th->getMessage()', 'error');
      return redirect()->back();
    }
  }

  public function download(Request $request)
  {
    $media = Media::where('id', $request->id)->first();
    $filename = explode('/', $media->path);
    $filepath = Storage::path($media->path);

    $headers = [
      'Content-Type' => 'image/png',
    ];
    return response()->download($filepath, end($filename), $headers);
  }

  public function update(Request $request)
  {
    $media = Media::where('id', $request->id)->first();
    $value  = $request->value;
    $compress  = $request->compress;
    if ($compress)
      $quality = 9;
    else
      $quality = 7.5;
    $path = $media->path;
    $img_formate = strtolower($media->new_format);
    switch ($img_formate) {
      case 'gif':
        $img = imagecreatefromgif(public_path($path));
        break;
      case 'jpeg':
        $img = imagecreatefromjpeg(public_path($path));
        break;
      case 'jpg':
        $img = imagecreatefromjpeg(public_path($path));
        break;
      case 'webp':
        $img = imagecreatefromwebp(public_path($path));
        break;
      case 'png':
        $img = imagecreatefrompng(public_path($path));
        break;
    }
    if ($value == 0) {
      $img_formate = strtolower($media->new_format);
      if ($img_formate == 'jpeg' || $img_formate == 'jpg') {
        // $img = imagecreatefromjpeg($path);
        $image = imagejpeg($img, $path, $quality);
      }

      if ($img_formate == 'png') {
        // $img = imagecreatefrompng($path);
        $image = imagepng($img, $path, $quality);
      }

      if ($img_formate == 'gif') {
        // $img = imagecreatefromgif($path);
        $image = imagegif($img, $path, $quality);
      }

      if ($img_formate == 'webp') {
        // $img = imagecreatefromwebp($path);
        $image = imagewebp($img, $path, $quality);
      }
    } else {
      $dir = dirname($path) . "/";
      $name =  time();

      if ($value == 1) {
        @unlink($path);
        $path = $dir . $name . '.png';
        $image = imagepng($img, $path, $quality);
      } elseif ($value == 2) {
        @unlink($path);
        $path = $dir . $name . '.jpg';
        $image = imagejpeg($img, $path, $quality);
      } elseif ($value == 3) {
        @unlink($path);
        $path = $dir . $name . '.webp';
        $image = imagewebp($img, $path, $quality);
      } elseif ($value == 4) {
        @unlink($path);
        $path = $dir . $name . '.gif';
        $image = imagegif($img, $path, $quality);
      }
    }

    // $size = Storage::size(base_path().'/public/'.$path);
    // $new_resultion = $this->formatBytes($size);
    $new_format = explode(".", $path);
    $new_format = end($new_format);



    $media->path = $path;
    $media->media_type = 'Image';
    $media->new_format =  $new_format;
    // $media->new_resolution = $new_resultion;
    $media->save();

    return redirect()->back();

    // return response()->json([
    //     'message' => 'File uploaded successfully',
    //     'url' =>'abc'
    // ], 200);
  }

  public function portrait_landscape_conversion($src)
  {
    //  $src = imagecreatefromjpeg("path/to/image.jpg");
    // Get the dimensions of the original image
    $src_width = imagesx($src);
    $src_height = imagesy($src);

    // Swap the dimensions if the image is in landscape orientation
    if ($src_width > $src_height) {
      $temp = $src_width;
      $src_width = $src_height;
      $src_height = $temp;
    }

    // Create a new canvas with the correct dimensions
    $dst = imagecreatetruecolor($src_width, $src_height);

    // Copy and resize the image to the new canvas
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $src_width, $src_height, $src_width, $src_height);

    // Save the new image
    imagejpeg($dst, "path/to/newimage.jpg");
  }


  // public function edit_model($image)
  // {
  //  <button class="btn  btn-outline-primary waves-effect mx-0 my-1 px-2 py-1" data-bs-toggle="modal" data-bs-target="#editModel' . $image->id . '"><span class="tf-icons ti ti-edit  m-0 p-0" style="font-size:15px; font-weight:bold"></span></button>
  // ' . $this->edit_model($image) . '

  //   $arr = ['PNG', 'JPG', 'WebP', 'GiF'];
  //   $img_formate = strtolower($image->new_format);
  //   if($img_formate == 'jpeg')
  //     $arr[1] = 'JPEG';

  //   $options = '<option value="0"></option>';
  //   for($i=1; $i<5; $i++)
  //   {
  //     if($img_formate != strtolower($arr[$i-1]) )
  //       $options .=  '<option value="'.$i.'">'.$arr[$i-1].'</option>';

  //   }
  //   return '
  //   <div class="modal fade" id="editModel' . $image->id . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  //     <form action="' . route('conversion.images.update') . '" method="post">
  //             ' . csrf_field() . '
  //                 <input name="id" type="hidden" value="' . $image->id . '">

  //                     <div class="modal-dialog">
  //                         <div class="modal-content">
  //                             <div class="modal-header">
  //                                 <h5 class="modal-title" id="exampleModalLabel">Edit Image</h5>
  //                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
  //                             </div>
  //                             <div class="modal-body">
  //                                 <img src="'.asset($image->path).'" class="img-fluid" alt="..." style="height:250px">
  //                                   <div class="form-check mt-3">
  //                                     <input class="form-check-input p-0" type="checkbox" value="1" name="compress" id="flexCheckDefault">
  //                                     <label class="form-check-label float-start" for="flexCheckDefault">Compress</label>
  //                                   </div>
  //                                   <div class="mt-3">
  //                                   <label for="exampleInputEmail1" class="form-label float-start">Image Extention</label>
  //                                   <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="'.$image->new_format.'">

  //                                 </div>

  //                                   <div class="form-group mt-3">
  //                                     <label class="form-check-label float-start" for="flexCheckDefault">Convert to</label>
  //                                       <select class="form-select" name="value">'.$options.'
  //                                       </select>
  //                                   </div>
  //                               </div>
  //                               <div class="modal-footer">
  //                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
  //                                   <button type="submit" class="btn btn-success">Edit</button>
  //                               </div>
  //                         </div>
  //                     </div>
  //     </form>
  //   </div>';
  // }

}
