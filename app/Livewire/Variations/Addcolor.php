<?php

namespace App\Livewire\Variations;

use Livewire\Component;
use App\Models\Color;

class Addcolor extends Component
{
    // #[Validate('required')]
    public $color;
    //  #[Validate('required', message: 'Please fill out your color code.')]
    public $color_code;
     public $ucolor;
    public $ucolor_code;
    protected $rules = [
        'color' => 'required|string|max:255',
        'color_code' => 'required',
    ];
//    color insert
    public function color_insert(){
        $this->validate();
        Color::create([
            'color' => $this->color,
            'user_id' => auth()->id(),
            'color_code' => $this->color_code,
            'created_at' => now(),
        ]);
        $this->reset();
        session()->flash('success_color', 'color Successfully Added.');
    }
//    color update
    public function color_update( $id){
        Color::find($id)->update([
            'color' => $this->ucolor,
            'color_code' => $this->ucolor_code,
            'updated_at' => now(),
        ]);
        // $this->reset();
    }
    // color update end

    // color edit for id

    public function edit_color($id){
         $editcolors= Color::where('id',$id)->first();
         $this->ucolor = $editcolors->color;
         $this->ucolor_code = $editcolors->color_code;



    }

   // color edit for id

    // color update
    // delete color start
    public function delete_color($id){
        Color::find($id)->delete();
    }
    // delete color end


    public function render()
    {
        // $colors= Color::all();
        $colors = Color::where('user_id', auth()->id())->latest()->get();
        return view('livewire.variations.addcolor', compact('colors'));
    }
}


