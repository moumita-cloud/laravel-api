<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    //
    
    public function signup(Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:profiles,email',
            'phone' => 'required|size:10|unique:profiles,email',
            'password' => 'required',
            'image' => 'nullable|mimes:jpeg,png,jpg|file|size:512'

        ]);

        $file = $request->file('image');
        $imageName =null;
        if($file){
         $imageName = $file->store('images','public');
        }

        $profile = Profile::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'image' => $imageName,
        ]);

        return redirect()->route('loginview');

    }

    public function login(Request $request){
        $credential = $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);
        

        //$loginType = filter_var();
        if(Auth::attempt(['email' => $request->login, 'password' => $request->password]) || Auth::attempt(['phone' => $request->login, 'password' => $request->password])  ){
           echo 'login';
           //  return redirect()->route('dashboard');
        }else{
            echo __LINE__;
           // return back()->withErrors(['login'=>'Invalid Credential'])->withInput();
        }

        
    }

    public function dashboard(){
        $profile = Profile::all();

        return view('dashboard',compact('profile'));
    }
}
