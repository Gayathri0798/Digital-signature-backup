<?php
/**
 * Created by PhpStorm.
 * User: 1
 * Date: 4/11/2019
 * Time: 5:53 PM
 */

namespace App\Http\Controllers\Auth;


use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ExpiredPasswordController
{
    
    public function showPasswordExpirationForm(Request $request){
        		
		session_start();
		$password_expired_id = $_SESSION["password_expired_id"];
        
		if(!isset($password_expired_id))
		{
            return redirect('/login');
        }		
		
        return view('auth.passwordExpiration');
    }
    
    
    public function postPasswordExpiration(Request $request){
        
		session_start();
		echo $password_expired_id = $_SESSION["password_expired_id"];
		//$password_expired_id = $request->session()->get('password_expired_id');
        
		if(!isset($password_expired_id)){
            return redirect('/login');
        }

        $user = User::find($password_expired_id);


         if(!Hash::check($request->get('current-password'), $user->password))
        {
            //echo 'Matched';
            return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
        }
        
        if(strcmp($request->get('current-password'), $request->get('new-password')) == 0){
            //Current password and new password are same
            return redirect()->back()->with("error","New Password cannot be same as your current password. Please choose a different password.");
        }

        $ch_pass = DB::table('settings')
                    ->select('*')
                    //->where('created_by_user_id','=',Auth::id())
                    ->first();
        if(isset($ch_pass)){
          $page = $ch_pass->password_length;
        }
        else{
            $page = 6;
        } 

        $validatedData = $request->validate([
            'current-password'   => 'required', 
            'new-password'        => 'required|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/|min:'.$page,
            'new-password_confirmation'    => 'required|same:new-password',
        ],
            ['new-password.regex' => 'Your password must be '.$page.' characters long. Should contain at least one lowercase letter, one uppercase letter, one numeric digit, and one special character.']
        );

        //Change Password

         $token_id = rand(100000, 999999)."".csrf_token();

         $new_password     = Hash::make($request->get('new-password'));
          // write code to update password
          $update_password = DB::table('users')
                                  ->where('id', $password_expired_id)
                                  ->update(['password' => $new_password, 
                                            'remember_token' => $token_id,
                                             'password_changed_at' => Carbon::now() ]);
          $data_pwd = array(
                            'user_id'          => $password_expired_id,
                            "password"         => $new_password,
                            "created_at" => Carbon::now()
                          );
          DB::table('password_history')->insert($data_pwd);

      /*  $user->password = bcrypt($request->get('new-password'));
        $user->save();

        //Update password updation timestamp
        $user->passwordSecurity->password_updated_at = Carbon::now();
        $user->passwordSecurity->save();*/
		
        return redirect('/login')->with("status","Password changed successfully, You can now login !");
    }


}