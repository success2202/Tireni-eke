<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Session;
use App\Models\PrivacyPolicy;
use App\Models\TermsCondition;
class SettingsController extends Controller
{
    //

    public function Index(){
       
        return view('admin.settings.index')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function Testimonials(){
       
        return view('admin.settings.testimonials', [
            'testimony' => Testimonial::latest()->get()
        ])
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function Socials(){
       
        return view('admin.settings.socials')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function Abouts(){
       
        return view('admin.settings.abouts');
       
    }


    public function CreateTestimonial(){
        return view('admin.settings.add_testimony')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function StoreTestimonial(Request $request){
        $request->validate([
            'name' => 'required',
            'content' => 'required'
        ]);
        $req = [
            'name' => $request->name,
            'content' => $request->content
        ];

        $ttm = Testimonial::create($req);
        if($ttm){
            Session::flash('alert', 'success');
            Session::flash('message', 'Testimonial Added Successfully');
            return back();
        }else{
            Session::flash('alert', 'error');
            Session::flash('message', 'Request failed, try again later');
            return back();
        }
    }
    

    public function EditTestimonial($slug){
        return view('admin.settings.edit_testimony', [
            'testimonial' => Testimonial::where('slug', $slug)->firstOrFail()
        ])
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function UpdateTestimonial(Request $request, $slug){
        $data = [
            'name' => $request->name,
            'content' => $request->content
        ];
        $testim = Testimonial::where('slug', $slug)->firstOrFail();
        $testim->fill($data)->save();
        Session::flash('alert', 'success');
        Session::flash('message', 'Testimonial updated Successfully');
        return back(); 

    }

    public function DeleteTestimonial($slug){
        $testim = Testimonial::where('slug', $slug)->firstOrFail();
        if($testim){
            $testim->delete();
            Session::flash('alert', 'error');
            Session::flash('message', 'Testimonial deleted Successfully');
            return back();
        }
        Session::flash('alert', 'error');
        Session::flash('message', 'Something went wrong, try again');
        return back();
    
    }

    public function UpdateSocials(Request $request){

        $data = [
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'linkedIn' => $request->linkedIn,
        ];
        $testim = Setting::first();
        $testim->fill($data)->save();
        Session::flash('alert', 'success');
        Session::flash('message', 'Testimonial updated Successfully');
        return back();
    }

    public function UpdateSettings(Request $request){

      
        $data = [
            'site_name' => $request->site_name,
            'site_phone' => $request->site_phone,
            'site_email' => $request->site_email,
            'address' => $request->address,
            'opening_hours' => $request->opening_hours,
            'about' => $request->about_us
        ];

        if($request->file('image')){
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $fileName = 'logo'.'.'.$ext;
            $image->move('assets',$fileName);
            $data['logo'] = $fileName;
        }
        $settings = Setting::first();
        $settings->fill($data)->save();
        Session::flash('alert', 'success');
        Session::flash('message', 'Testimonial updated Successfully');
        return back();
    }

    public function UserAccount(){
        $user = User::where('id', auth()->user()->id)->first();
        return view('admin.settings.account', ['user' => $user])
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function UpdateAccount(Request $request){
        $data = [];
        if($request->name){
            $data['name'] = $request->name;
        }
        if($request->email){
            $data['email'] = $request->email;
        }
          if($request->phone){
            $data['phone'] = $request->phone;
        }
        if($request->password){
            $data['password'] = bcrypt($request->password);
        } 
        $user = User::where('id', auth()->user()->id)->first();
      $ss =   $user->fill($data)->save();
      if($ss){
        Session::flash('alert', 'success');
        Session::flash('message', 'Details Updated Successfully');
        return back();
      }else{
        Session::flash('alert', 'error');
        Session::flash('message', 'Request not completed, Nothing changed ');
        return back();

      }
    }



    public function PrivacyPolicy(){
        $privacypolicy = PrivacyPolicy::first();
        return view('admin.privacy.index')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings')
        ->with('privacypolicy',  $privacypolicy);
    }

    public function PrivacyPolicyCreate(){
        $privacypolicy = PrivacyPolicy::first();
        return view('admin.privacy.create')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings')
        ->with('privacypolicy',  $privacypolicy);
    }

    public function PrivacyPolicyStore(Request $request){
        $data = [
            'content' => $request->content,
        ];
    
        $record = PrivacyPolicy::firstOrCreate([], $data);
    
        Session::flash('alert', 'success');
        Session::flash('message', 'Privacy and Policy created Successfully');
        return back();
    }

    public function PrivacyPolicyEdit($slug){
        $privacypolicy = PrivacyPolicy::where('slug', $slug)->firstOrFail();
        return view('admin.privacy.edit')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings')
        ->with('privacypolicy',  $privacypolicy);
    }

    public function PrivaprivacyUpdate(Request $request, $slug)
    {
       
        $privacypolicy = PrivacyPolicy::where('slug', $slug)->firstOrFail();
       
        $privacypolicy->content = $request->input('content');
       
        $privacypolicy->save();
        Session::flash('alert', 'success');
        Session::flash('message', 'Privacy policy updated Successfully');
        return redirect()->route('admin.settings.privacyPolicy');
    }

    public function PrivacyPolicyDelete($slug){
        $record = PrivacyPolicy::where('slug', $slug)->firstOrFail();
        if($record){
            $record->delete();
            Session::flash('alert', 'error');
            Session::flash('alert', 'Record Deleted Successfully');
            return back();
        }
        Session::flash('alert', 'error');
        Session::flash('alert', 'Somthing went wrong');
        return back();
    }

    public function TermsConditions(){
        $termscondition = TermsCondition::first();
        return view('admin.termsConditions.index')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings')
        ->with('termscondition',  $termscondition);
    }

    public function  TermsConditionsCreate(){
        return view('admin.termsConditions.create')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings');
    }

    public function TermsConditionsStore(Request $request){
        $data = [
            'content' => $request->contnet,
        ];
    
        TermsCondition::firstOrCreate([], $data);
        Session::flash('alert', 'success');
        Session::flash('message', 'Terms and Conditions created Successfully');
        return back();
    }

    public function TermsConditionsEdit($slug){
        $termsConditions = TermsCondition::where('slug', $slug)->firstOrFail();
        return view('admin.termsConditions.edit')
        ->with('bheading', 'Website Settings')
        ->with('breadcrumb', 'Website Settings')
        ->with('termsConditions',  $termsConditions);
    }

    public function TermsConditionsUpdate(Request $request, $slug)
    {  
        $record = TermsCondition::where('slug', $slug)->firstOrFail();
        $record->contnet = $request->input('content');
        $record->save();
        Session::flash('alert', 'success');
        Session::flash('message', 'Terms Conditions updated Successfully');
        return redirect()->route('admin.settings.termsConditions');
    }

    public function TermsConditionsDelete($slug){
        $record = TermsCondition::where('slug', $slug)->firstOrFail();
        if($record){
            $record->delete();
            Session::flash('alert', 'error');
            Session::flash('alert', 'Record Deleted Successfully');
            return back();
        }
        Session::flash('alert', 'error');
        Session::flash('alert', 'Somthing went wrong');
        return back();
    }
}
