<?php

namespace App\Http\Controllers;

use App\Models\Services;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    
    public function Index(){
        return view('admin.settings.sliders', [
            'sliders' => Slider::latest()->get()
        ])
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }
    public function CreateSlider(){
        return view('admin.settings.create_sliders')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function StoreSlider(Request $request){
 
        $request->validate([
            'image' => 'nullable',
            'content' => 'nullable',
            'title' => 'nullable',
        ]);
        if($request->file('image')){
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $fileName = time().'.'.$ext;
            $image->move('images',$fileName);
    }
 
        $data = [
            'image' =>   $fileName,
            'content' => $request->content,
            'title' =>  $request->title,
        ];

        Slider::create($data);
        \Session::flash('alert', 'success');
        \Session::flash('alert', 'Slider Added Successfully');
        return back();
    }

   
    public function EditSlider($slug){
        $slider = Slider::where('slug', $slug)->firstOrFail();
        return view('admin.settings.edit_sliders',['slider'  => $slider])
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function UpdateSlider(Request $request, $slug){

        $sl = Slider::where('slug', $slug)->firstOrFail();
        
        if($request->file('image')){
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $name = pathinfo($image, PATHINFO_FILENAME);
            $fileName = $name.time().'.'.$ext;
            $image->move('images',$fileName);
    }else{
        $fileName = $sl->image;
    }
        $data = [
            'image' =>  $fileName,
            'content' => $request->content,
            'title' =>  $request->title,
        ];
         $sl->fill($data)->save();
        \Session::flash('alert', 'success');
        \Session::flash('alert', 'Slider Updated Successfully');
        return back();
    }

    public function DeleteSlider($slug){
        $slider = Slider::where('slug', $slug)->firstOrFail();
        if($slider){
            $slider->delete();
            \Session::flash('alert', 'error');
            \Session::flash('alert', 'Slider Deleted Successfully');
            return back();
        }
        \Session::flash('alert', 'error');
        \Session::flash('alert', 'Somthing went wrong');
        return back();
    }

    public function ActivateSlider($slug){
        $slid = Slider::where('slug', $slug)->firstOrFail();
        $slid->update(['status' => 1]);
        \Session::flash('alert', 'success');
        \Session::flash('alert', 'Slider Activated Successfully');
        return back();
    }
    
    public function DeactivateSlider($slug){
        $slid = Slider::where('slug', $slug)->firstOrFail();
        $slid->update(['status' => null]);
        \Session::flash('alert', 'error');
        \Session::flash('alert', 'Slider Deactivated Successfully');
        return back();
    }
}
