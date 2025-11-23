<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Post extends Model
{

    use HasFactory;
    //

    /**
     * @var string
     */
    protected $table = 'posts';

    public function fetchAll() 
    {
        // DB::enableQueryLog();
        // $rec = 'mi%ta';
        // $ds = DB::table($this->table);
        $ds = Post::orderBy('id', 'DESC');
        // $ds->where('name', 'like', '%mita%');
        return $ds->paginate(5, ['id', 'name', 'category', 'content']);
    }

    protected function casts() : array
    {
        return [

        ];
    }

    protected function name() : Attribute
    {
        return Attribute::make(function (string $outVal) : string {
            return ucfirst($outVal);
        }, function (string $inputVal) : string {
            return strtolower($inputVal);
        });
    }

    public function getRouteKeyName() : string 
    {
        return 'id';
    }
}
