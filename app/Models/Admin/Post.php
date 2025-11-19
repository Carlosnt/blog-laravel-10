<?php

namespace App\Models\Admin;

use App\Models\Admin\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{
    use HasFactory;
    protected $appends = ['cover'];

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'user_id',
        'title',
        'url',
        'image',
        'description',
        'image_description',
        'author',
        'instagram_author',
        'about_author',
        'views',
        'status'
    ];

    protected function cover(): Attribute
    {
        return new Attribute(
            get: function (){
                if(!empty($this->attributes['image'])){
                    return Storage::url($this->attributes['image']);
                }
                return asset('back/assets/images/no-image.png');
            }
        );
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
