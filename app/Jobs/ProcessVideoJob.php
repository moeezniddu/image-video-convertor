<?php

namespace App\Jobs;

use App\Models\Media;
use FFMpeg\Format\Video\X264;
use Illuminate\Bus\Queueable;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Filters\Video\VideoFilters;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Facades\Log;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

class ProcessVideoJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
  protected $path;
  protected $user;
  protected $media;

  /**
   * Create a new job instance.
   *
   * @return void
   */
  public function __construct($video_path, $user, $media)
  {
    Log::info('ProcessVideoJob');
    $this->path = $video_path;
    $this->user = $user;
    $this->media = $media;
  }
  /**
   * Execute the job.
   *
   * @return void
   */
  public function handle()
  {
    Log::info('ProcessVideoJob running');
    $video_dimensions = FFMpeg::open($this->path)
      ->getVideoStream()
      ->getDimensions();
    $new_path = $this->path . '.mp4';
    $lowBitrate = (new X264('libmp3lame'))->setKiloBitrate(400);

    $rat = round($video_dimensions->getWidth() / $video_dimensions->getHeight(), 4);

    if ($video_dimensions->getWidth() > $video_dimensions->getHeight() && $video_dimensions->getWidth()>1280 && $rat == 1.7778) {
      FFMpeg::open($this->path)
        ->addFilter(function (VideoFilters $filters) {
          $filters->resize(new Dimension(720, 1280));
        })
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
      $this->path = $new_path;
      $new_path = $this->path . '.mp4';
      $video_dimensions = FFMpeg::open($this->path)
      ->getVideoStream()
      ->getDimensions();
    }

    if ($video_dimensions->getHeight() < 720 && $video_dimensions->getWidth() < 1280 ) {
      FFMpeg::open($this->path)
        ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
    }

    elseif ($video_dimensions->getHeight() > $video_dimensions->getWidth() && $video_dimensions->getHeight() > 720) {
      $w = (720 / $video_dimensions->getHeight()) * $video_dimensions->getWidth() + 1;
      $h = 720;
      FFMpeg::open($this->path)
        ->addFilter(['-vf', 'scale=' . $w . ':' . $h])
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
      $this->path = $new_path;
      $new_path = $this->path . time() . '.mp4';
      FFMpeg::open($this->path)
        ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
    }

    elseif ($video_dimensions->getHeight() > $video_dimensions->getWidth() && $video_dimensions->getHeight() <= 720) {
      $new_path = $this->path . time() . '.mp4';
      FFMpeg::open($this->path)
        ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
    }

    elseif ($video_dimensions->getHeight() == 720 && $video_dimensions->getWidth() == 1280) {
      $new_path = $this->path . time() . '.mp4';
      FFMpeg::open($this->path)
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
    }


  elseif ($video_dimensions->getWidth() > $video_dimensions->getHeight() && $video_dimensions->getWidth()<=1280) {
      FFMpeg::open($this->path)
        ->addFilter(['-filter_complex', 'pad=1280:720:(ow-iw)/2:(oh-ih)/2'])
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
  }


  else{
      FFMpeg::open($this->path)
        ->addFilter(function (VideoFilters $filters) {
          $filters->resize(new Dimension(1280, 720));
        })
        ->export()
        ->toDisk('public')
        ->inFormat($lowBitrate)
        ->save($new_path);
      if (Storage::exists($this->path)) {
        Storage::delete($this->path);
      }
    }
    $this->media->status = 1;
    $this->media->path = $new_path;
    $this->media->original_resolution = $video_dimensions->getWidth() . 'x' . $video_dimensions->getHeight();
    $this->media->save();
    Log::info('ProcessVideoJob finished');
  }
}
