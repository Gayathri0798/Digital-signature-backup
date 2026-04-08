<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB;
use Carbon\Carbon;
use App\User;
use Auth;
use Redirect;

class SessionsController extends Controller
{	
	
    public function index()
    {
        
    }
   
    public function create()
    {
        $setting = DB::table('settings')->select('*')->first();
        return view('pages.login', compact('setting'));		
    }
	    
    public function store(Request $request)
    {   		
	    try 
		{
		
		// Captcha check start
		
		if($request->isCaptcha)
		{
			$captchaErr = 0;
			$cookie_name = "captchaCK";
			if(!isset($_COOKIE[$cookie_name])) 
			{
			  //echo "Cookie named '" . $cookie_name . "' is not set!";
			  $captchaErr = 1;
			} 
			else 
			{
			  //echo "Cookie '" . $cookie_name . "' is set!<br>";		  
				if($_POST['captcha'] != $_COOKIE[$cookie_name])
				{
					$captchaErr = 1;
				}
			}
			
			if($captchaErr == 1)
			{
				return back()->withErrors([
						'message' => 'Captcha code entered is incorrect. Please try again.'
					]);
			}
		
		}
		
		// Captcha check end
				
		$remember = ($request->remember) ? true : false;
		$loginValue = $request->email;
		if (filter_var($loginValue, FILTER_VALIDATE_EMAIL)) {
		    $credentials = ['email' => $loginValue, 'password' => $request->password];
		} else {
		    $credentials = ['name' => $loginValue, 'password' => $request->password];
		}
		
		if (auth()->attempt($credentials, $remember) == false) 
		{		
			/*
			Lock user after unsuccessful attempts functionality has been paused 
			
			DB::table('users')
                  ->where('email', $request->email)
                  ->update(["password_count"=>($data->password_count)+1]);
						
			return redirect('/login')->withErrors([
                        'message' => 'You entered wrong Password'
                    ]);	
			*/
			
			return back()->withErrors([
                'message' => 'The email or password is incorrect. Please try again.'
            ]);			
					
		}
			
		
		if(auth()->check())
		{			
			$this->loginChecks($request);			
			return redirect()->to('/');		
			
		}
		else
		{
			return redirect('/login')->withErrors([
                        'message' => 'Something went wrong. Please try again'
                    ]);						
		}				
			
		}
		catch (\Exception $e) 
		{			
			$errMsg = "Error ".$e->getMessage();
			return redirect('/login')->withErrors([
                        'message' => $errMsg
                    ]);	
			//return redirect('/login')->with('error', "Error : ".$e->getMessage());
		}

    }
	
	function loginChecks(Request $request)
	{		
		$htmlTop = '<body style="background-color:#DCF2F5">				 
					<div style="margin-top:160px;color:red;font-size:18px;font-weight:bold;">
					<center>';
		
		$htmlBottom = '
		</center><div></body>';
		
		$data = DB::table('users')
                            ->select('*') 
                           ->where('email', $request->email)
                           ->orWhere('name', $request->email)
                           ->first();
		
		if(empty($data)) 
		{			
			return redirect('/login')->withErrors([
                        'message' => 'You entered wrong email or username.'
                    ]);
		}
		if($data->status == 0)
		{				
			auth()->logout();
			
			$errMsg = "Your account is inactive. Please contact Portal Admin to activate your account.";
			echo $htmlTop;
			echo $errMsg;
			echo '<br><br><a href="/login" style="color:blue;">Back</a>';
			echo $htmlBottom;
			exit();		
			
			// Redirect does not work
			return redirect('/login/error/inactive')->withErrors([
						'message' => 'Your account is inactive. Please contact Portal Admin to activate your account.'
					]);
			exit();						
		}
		
		if($data->is_locked == 1)
		{				
			auth()->logout();
			
			$errMsg = "Your account is locked. Please contact Portal Admin to unlock your account.";
			echo $htmlTop;
			echo $errMsg;
			echo '<br><br><a href="/login" style="color:blue;">Back</a>';
			echo $htmlBottom;
			exit();		
			
			// Redirect does not work
			return redirect('/login/error/inactive')->withErrors([
						'message' => 'Your account is inactive. Please contact Portal Admin to activate your account.'
					]);
			exit();						
		}
		
		$setting = DB::table('settings')->select('*')->first();
		
		$exp_days = 60;
		$lock_count = 5;
		
		if(isset($setting))
		{
            $exp_days = $setting->password_duration;
			$lock_count = $setting->password_count_block;
        }
		
		$password_changed_at = new Carbon(($data->password_changed_at) ? $data->password_changed_at : $data->created_at);
		
		if ( Carbon::now()->diffInDays($password_changed_at)>= $exp_days)
		{   
			//auth()->logout(); 
			session_start();
			$_SESSION["password_expired_id"] = $data->id;
			
			$errMsg = "Your Password is expired.";
			echo $htmlTop;
			echo $errMsg;
			echo '<br><br><a href="/passwordExpiration" style="color:blue;">Change your password</a>';
			echo $htmlBottom;
			exit();		
			
			// Redirect does not work
			return redirect('/login/error/password')->withErrors([
						'message' => 'Your Password is expired.'
					]);
			exit();            
        }		
						
		if($data->password_count >= $lock_count)
		{
			DB::table('users')
					->where('email', $request->email)
					->update(["is_locked" => 1]);
			
			auth()->logout(); 
			
			$errMsg = "Your account has been locked because you entered wrong credentials more than ".$lock_count." times. Please contact Portal Admin to unlock.";
			echo $htmlTop;
			echo $errMsg;
			echo '<br><br><a href="/login" style="color:blue;">Back</a>';
			echo $htmlBottom;
			exit();		
			
			// Redirect does not work			
			return redirect('/login/error/locked')->withErrors([
						'message' => 'Your account has been locked because you entered wrong credentials more than '.$lock_count.' times. Please contact Portal Admin to unlock.'
					]);	
			exit();
		}
		
		if(auth()->check())
		{	
			$client_ip = $this->getOriginalClientIp();  
			
			$portal_user = DB::table('users') 
					->where('id', $data->id)
					->update(['is_logged_in' => 1, 'password_count' => 0, 'last_login_ip' => $client_ip, 'last_login_at' => Carbon::now()]);
		}
	}

    //getOriginalClientIp() is a custom function.
    //it is used in admin panel for in session management module.
    function getOriginalClientIp(Request $request = null) : string
    {
        $request = $request ?? request();
        $xForwardedFor = $request->header('x-forwarded-for');
        if (empty($xForwardedFor)) {
            // Si está vacío, tome la IP del request.
            $ip = $request->ip();
        } else {
            // Si no, viene de API gateway y se transforma para usar.
            $ips = is_array($xForwardedFor) ? $xForwardedFor : explode(', ', $xForwardedFor);
            $ip = $ips[0];
        }
        return $ip;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
        
	public function destroy()
    {
		if(!empty(auth()->user()))
		{
			DB::table('users') 
                ->where('id', auth()->user()->id)
                ->update( ['is_logged_in' => 0, 'user_logout' => 0, 
                    'last_logout_at' => Carbon::now()] );		
			
		}
		
		auth()->logout();        
		return redirect()->to('/login');			
        
    }

}