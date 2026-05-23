<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use FFMpeg\Format\Video\X264;
use Intervention\Image\Facades\Image;
use FFMpeg\Coordinate\Dimension;
use Illuminate\Support\Facades\Auth;
use FFMpeg\Filters\Video\VideoFilters;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use FFMpeg\Filters\Video\ResizenaPadFilter;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class GuestVideoController extends Controller
{
  public function manage(Request $request)
  {
     if(empty(session('videos')))
     {
       $videos = [];
       $request->session()->put('videos', $videos);
     }
     else
     {
      foreach (session('videos') as $video) {
         $filepath = $video;
          if (Storage::exists($filepath)) {
              // remove file
              Storage::delete($filepath);
              $videos = session('videos');
              \array_splice($videos, $request->id, 1);
              Session::put('videos', $videos);
            }
      }

     }
      return view('guest-video-convertor', [
        'videos' => session('videos')
      ]);
  }

  public function upload(Request $request)
  {
    $validated = Validator::make($request->all(), [
      'file' => 'required',
      'file.*' => 'file|mimetypes:video/*'
    ]);

    if ($validated->fails()) {
      return response()->json([
        'message' => $validated->errors()->first(),
      ], 400);
    }
    $files = $request->file('file');
    foreach($files as $file)
    {
      $abc = $file->getClientOriginalName();
      $abc = pathinfo($abc, PATHINFO_FILENAME);
      $name = time() . $abc;
      $origional_formate = strtolower($file->getClientOriginalExtension());
      $path = Storage::putFileAs('guest/videos', $file,  time().time(), 'public');
      $new_path = $this->processVideo($path);
      $request->session()->push('videos', $new_path);
    }
    return response()->json([
              'message' => 'File uploaded successfully',
          ], 200);
  }

public function download(Request $request)
{
  $filepath = session('videos')[$request->id];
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
    $filepath = session('videos')[$request->id];
   if (Storage::exists($filepath)) {
      // remove file
      Storage::delete($filepath);
      $videos = session('videos');
      \array_splice($videos, $request->id, 1);
      Session::put('videos', $videos);

    }
    Alert::alert('Success', 'Image has been removed!', 'success');
    return redirect()->back();
  } catch (\Exception $th) {
    Alert::alert('Error', '$th->getMessage()', 'error');
    return redirect()->back();
  }
}
public function video($path)
{
  $contents = FFMpeg::open($path)
  ->getFrameFromSeconds( 1)
  ->export()
  ->getFrameContents();
  return Image::make($contents)->encode('data-url');
}

public function gallery(Request $request)
{
    $videos = count(session('videos'));
    $card_body = '<div class="row">';
    for($video =0; $video<$videos; $video++)
    {
          $card_body .= '
          <div class="col-sm-2 mb-3">
          <div class="ratio ratio-16x9">
            <img src="'.$this->video(session('videos')[$video]).'" class="card-img-top">
            <img class="playOverlay" src="'.asset('assets/img/grey-play.png').'"  alt="">
          </div>
              <div class="row">
                  <div class="container text-center">
                    <a href="/guest/download-video/' . $video . '" class="btn btn-outline-success waves-effect mx-0 my-1 px-2 py-1">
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
public function processVideo($path)
{
  $video_dimensions = FFMpeg::open($path)
  ->getVideoStream()
  ->getDimensions();
$new_path = $path . '.mp4';
$lowBitrate = (new X264('libmp3lame'))->setKiloBitrate(400);

$rat = round($video_dimensions->getWidth() / $video_dimensions->getHeight(), 4);

if ($video_dimensions->getWidth() > $video_dimensions->getHeight() && $video_dimensions->getWidth()>1280 && $rat == 1.7778) {
  FFMpeg::open($path)
    ->addFilter(function (VideoFilters $filters) {
      $filters->resize(new Dimension(720, 1280));
    })
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
  $path = $new_path;
  $new_path = $path . '.mp4';
  $video_dimensions = FFMpeg::open($path)
  ->getVideoStream()
  ->getDimensions();
}

if ($video_dimensions->getHeight() < 720 && $video_dimensions->getWidth() < 1280 ) {
  FFMpeg::open($path)
    ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
}

elseif ($video_dimensions->getHeight() > $video_dimensions->getWidth() && $video_dimensions->getHeight() > 720) {
  $w = (720 / $video_dimensions->getHeight()) * $video_dimensions->getWidth() + 1;
  $h = 720;
  FFMpeg::open($path)
    ->addFilter(['-vf', 'scale=' . $w . ':' . $h])
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
  $path = $new_path;
  $new_path = $path . time() . '.mp4';
  FFMpeg::open($path)
    ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
}

elseif ($video_dimensions->getHeight() > $video_dimensions->getWidth() && $video_dimensions->getHeight() <= 720) {
  $new_path = $path . time() . '.mp4';
  FFMpeg::open($path)
    ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
}

elseif ($video_dimensions->getHeight() == 720 && $video_dimensions->getWidth() == 1280) {
  $new_path = $path . time() . '.mp4';
  FFMpeg::open($path)
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
}


elseif ($video_dimensions->getWidth() > $video_dimensions->getHeight() && $video_dimensions->getWidth()<=1280) {
  FFMpeg::open($path)
    ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
}


else{
  FFMpeg::open($path)
    ->addFilter(function (VideoFilters $filters) {
      $filters->resize(new Dimension(1280, 720));
    })
    ->export()
    ->toDisk('public')
    ->inFormat($lowBitrate)
    ->save($new_path);
  if (Storage::exists($path)) {
    Storage::delete($path);
  }
}
  return $new_path;
}

}
