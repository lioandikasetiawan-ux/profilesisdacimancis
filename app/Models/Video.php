<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'description',
        'youtube_link',
        'author',
        'status',
        'published_at',
        'is_pinned'
        ];


    public function getYoutubeId()
    {

        if (preg_match('/live\/([a-zA-Z0-9_-]+)/', $this->youtube_link, $matches)) {
            return $matches[1];
        }


        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $this->youtube_link, $matches);

        return $matches[1] ?? null;
    }


    public function getThumbnail()
    {
        $id = $this->getYoutubeId();

        return $id ? "https://img.youtube.com/vi/$id/hqdefault.jpg" : asset('images/default-thumb.jpg');
    }
}
