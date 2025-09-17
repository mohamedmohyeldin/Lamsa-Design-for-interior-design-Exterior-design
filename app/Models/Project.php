<?php

namespace App\Models;

use App\Traits\Files\HasFile;
use App\Traits\Files\HasFiles;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory, Translatable, HasFile, HasFiles;

    protected $table = 'projects';

    protected $guarded = [];

    protected $appends = ['image','image1', 'image2', 'image3', 'image4'];

    public $translatedAttributes = ['title'];

    public $timestamps = true;

    // Scopes start
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
    // Scopes end

    // relations start
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // relations end

    // accessors & Mutator start
    public function getImageAttribute()
    {
        $image = $this->files->where('type', 'image')->first();
        return $image ? $image->path : asset('uploads/default_image.png');
    }

    public function getImage1Attribute()
    {
        $image = $this->files->where('type', 'image1')->first();
        return $image ? $image->path : null;
    }

    public function getImage2Attribute()
    {
        $image = $this->files->where('type', 'image2')->first();
        return $image ? $image->path : null;
    }

    public function getImage3Attribute()
    {
        $image = $this->files->where('type', 'image3')->first();
        return $image ? $image->path : null;
    }

    public function getImage4Attribute()
    {
        $image = $this->files->where('type', 'image4')->first();
        return $image ? $image->path : null;
    }


    public function getActive()
    {
        return $this->status == 1 ? __('words.active') : __('words.inactive');
    }
    // accessors & Mutator end
}
