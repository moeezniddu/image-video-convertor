<?php

namespace App\Models;

use FFMpeg\Coordinate\TimeCode;
use Intervention\Image\Facades\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
  use HasFactory;
  protected $fillable = ['user_id', 'path', 'type', 'status'];

  public const STORAGE_PATH = 'media/images';

  public const STORAGE_PATH_VIDEOS = 'media/videos';

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function getFullPathAttribute($value)
  {
    return Storage::url($this->attributes['path']);
  }
  public function getFullVideoPathAttribute()
  {

          $contents = FFMpeg::open($this->attributes['path'])
                          ->getFrameFromSeconds( 1)
                          ->export()
                          ->getFrameContents();
          return Image::make($contents)->encode('data-url');
  }
}
