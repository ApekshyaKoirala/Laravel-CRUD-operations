<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
   public function login(Request $request){
    $incomingFields=$request->validate(
      [
        'loginname'=>'required',
        'loginpassword'=>'required'
        ]
    );

    if(Auth::attempt(['name'=>$incomingFields['loginname'],'password'=>$incomingFields['loginpassword']])){
      $request->session()->regenerate();
      return redirect('/');
    }
     
     dd($incomingFields, Auth::attempt([
    'name' => $incomingFields['loginname'],
    'password' => $incomingFields['loginpassword']
]));

       return back()->withErrors([
        'loginname' => 'Invalid credentials.']);
   }
 

    public function register(Request $request){
        $incomingFields = $request->validate([
            'name' => ['required', 'min:3', Rule::unique('users','name')],
            'email' => ['required','email', Rule::unique('users','email')],
            'password' => ['required', 'min:3', 'max:200']
        ]);
       
        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        Auth::login($user);
        return redirect('/');   
         return 'hello from our controller';
    }

    public function logout(Request $request){
        Auth::logout();
        // Clear session to "logout" user
        $request->session()->forget('user_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
