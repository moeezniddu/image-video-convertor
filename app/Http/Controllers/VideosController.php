<?php

namespace App\Http\Controllers;
use App\Models\Media;
use App\Jobs\ProcessVideoJob;
use Illuminate\Http\Request;
use FFMpeg\Format\Video\X264;
use FFMpeg\Coordinate\Dimension;
use Illuminate\Support\Facades\Auth;
use FFMpeg\Filters\Video\VideoFilters;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;
use FFMpeg\Filters\Video\ResizenaPadFilter;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class VideosController extends Controller
{
  public function manage()
  {
    $breadcrumbs = [
        ['link' => "/dashboard", 'name' => "Dashboard"],  ['name' => "Video Conversion"]
    ];
    $user = Auth::user();
    $videos = $user->media()->where('media_type','=', 'Video')->orderBy('id', 'DESC')->paginate(6);
    return view('admin.videos.index', [
        'breadcrumbs' => $breadcrumbs,
        'videos' => $videos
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
      $user = Auth::user();
      $files = $request->file('file');
      foreach($files as $file)
      {
        $abc = $file->getClientOriginalName();
        $abc = pathinfo($abc, PATHINFO_FILENAME);
        $name = time() . $abc;
        $origional_formate = strtolower($file->getClientOriginalExtension());
        $path = Storage::putFileAs(Media::STORAGE_PATH_VIDEOS, $file, time() . time().time(), 'public');
        $media = new Media();
        $media->media_type = 'Video';
        $media->original_format = $origional_formate;
        $media->new_format =  'mp4';
        $media->user_id = $user->id;
        $media->save();
        ProcessVideoJob::dispatch($path, $user,$media);
      }
      return response()->json([
                'message' => 'File uploaded successfully',
            ], 200);
    }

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
          'Content-Type' => 'video/*',
      ];
      return response()->download($filepath, end($filename), $headers);
    }


}
