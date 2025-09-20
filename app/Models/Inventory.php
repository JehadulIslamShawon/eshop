<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    public function rel_to_size(){
        return $this->belongsTo(Size::class,'size_id', 'id');
    }
    public function rel_to_color(){
        return $this->belongsTo(Color::class,'color_id', 'id');
    }
}
