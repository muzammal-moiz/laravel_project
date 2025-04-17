<?php

namespace App\Http\Controllers;
use App\Models\register;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index(){
        $users=register::all(); // ya database may say data read karny kay liay use ho ta hy.
        // dd($users); dd() ya ik developer mode hota hay data ko check kar nay kay liay.
        return view('index',compact('users')); // compact ka function ham use karty hy frontend par data lay jany kay lia.
    }

// insert Record in database
    public function insert(Request $data){
      $user = new register(); //database may table ka name hota hy is may new kay bad
      $user->fullname=$data->input('fname');    
      $user->email=$data->input('email');
      $user->password=$data->input('password');
      $user->save();
      return redirect()->back();
    }
// delete record in database
    public function delete($id){
        $user =register::find($id);
        $user->delete();
        return redirect()->back();
      }

      // find id record in database
    public function update($id){
        $user =register::find($id);
        return view('update',compact('user'));
      
        // return redirect()->back();
      }

// update record id jo id a rahi hy
      public function updates(Request $data){
        $user =register::find($data->input('id'));
        $user->fullname=$data->input('fname');    
        $user->email=$data->input('email');
        $user->password=$data->input('password');
        $user->save();
        return redirect('/');
      }
}