<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // videos
        for ($i=0; $i<5; $i++)
        {
            $user = Media::create([
                  'id' => $i+1,
                  'user_id' => 2,
                  'path' => 'Media/Videos/Miss_Marcella_Stracke_1/'. str($i+1).'.mov',
                  'media_type' => 'video',
                  'new_format' => 'mp3',
                  'original_format' => 'mov',
                  'original_resolution' => 'hd',
                  'new_resolution' => '720p'
                 ]);

        }
//images
        for ($i=5; $i<10; $i++)
        {
            $user = Media::create([
                  'id' => $i+1,
                  'user_id' => 2,
                  'path' => 'Media/images/Miss_Marcella_Stracke_1/'. str($i+1).'.jpg',
                  'media_type' => 'Image',
                  'new_format' => 'jpg',
                  'original_format' => 'png',
                  'original_resolution' => '1mb',
                  'new_resolution' => '1kb'
                 ]);

        }
    }
}
