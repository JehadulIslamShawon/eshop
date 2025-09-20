<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $guarded =[];

    function producttocategaroy (){
        return $this->HasOne(Category::class, 'id', 'category_id');
    }


}

