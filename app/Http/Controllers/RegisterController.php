<?php

namespace App\Http\Controllers;
use App\Models\ecommerces;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(){
      $registers=ecommerces::all(); // ya database may say data read karny kay liay use ho ta hy.
        // dd($registers); //dd() ya ik developer mode hota hay data ko check kar nay kay liay.
        return view('register',compact('registers')); //compact function data ko dosray page par lay jata hy
      }
      public function insertregister(Request $data){
        $register = new ecommerces();//database may table ka name hota hy is may new kay bad
        $register->fullname=$data->input('fname');
        $register->email=$data->input('email');
        $register->password=$data->input('password');
        // save image/file name into database
        $register->image=$data->file('file')->getClientOriginalName();
        //uploade file code into uploade folders jo public kay andar hy
        $data->file('file')->move('uploade/',$register->image);
        $register->save();
        return redirect()->back();
      }
      //deleteR 
      public function deleteR($idR){
        $registers=ecommerces::find($idR);
        $registers->delete();
        return redirect()->back();   
      }
      
       // find id record in database
      public function update_register($idR){
        $registers=ecommerces::find($idR);
        return view('update_register',compact('registers'));
      }
       // update record id jo id a rahi hy
       public function update_registerid(Request $data){
        $registers =ecommerces::find($data->input('ids'));
        $registers->fullname=$data->input('fname');
        $registers->email=$data->input('email');
        $registers->password=$data->input('password');
        // save image/file name into database
        $registers->image=$data->file('file')->getClientOriginalName();
        //uploade file code into uploade folders jo public kay andar hy
        $data->file('file')->move('uploade/',$registers->image);
        $registers->save();
        return redirect('/register');
      }
}