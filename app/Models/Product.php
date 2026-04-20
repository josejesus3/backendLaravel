<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model {
    use HasFactory,SoftDeletes;
    protected $table = 'product';
    protected $fillable = [ 'name', 'description', 'precio', 'category_id' ];
    protected $hidden = [
        'updated_at',
        'created_at',
    ];
    //

    public function category() {
        return $this->belongsTo( Category::class );

    }
}
