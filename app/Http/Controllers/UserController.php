<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\User;
use App\Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Session;
use Carbon\Carbon;
use Mail;
use App\Role;
use App\RolePermission;

class UserController extends Controller
{
  
    public function index(Request $request)
    {		
		$user_type = $request->type;
				
		$users = DB::table('users')				
						->select('users.*', 'companies.company_name')
						->leftJoin('companies', function($join)
						{
						   $join->on('users.company', '=', 'companies.id');
						})						
						->where('users.user_type', '=', $user_type)
						->whereNull('users.deleted_at')
						->orderBy('users.created_at', 'desc')
						->get();
				
		return view('admin.users', compact('users'));      
    }
   
    public function create(Request $request)
    {
		$user_type = $request->type;
		$activity_owner = auth()->user();
		
		$company_list = DB::table('companies')
						   ->whereNull('deleted_at')
						   ->where('is_active', 1)						   
						   ->get();

		$role_list     = DB::table('roles')
							->where('user_type', $user_type)
							->whereNull('deleted_at')
							->get();

		return view('admin.user-create', compact('company_list', 'role_list'));
        
    }

    
    public function store(Request $request)
    {
    	$name      = $request['name'];
    	$user_type = $request['user_type'];
		$activity_owner = auth()->user();
				
		$this->validate(request(), [
            'name' => ['required', 
        		 Rule::unique('users')->where(function ($query) use($name,$user_type) {
          			 return $query->where('name', $name)->where('user_type', $user_type)->whereNull('deleted_at');
        	 })
        ],
            'email'        => 'required|email|unique:users',
            'company'      => 'required',
			'password' => 'required|confirmed'
            //'mobile_number'=> 'required|numeric|digits:10|starts_with:7,8,9',
            //'role'		   => 'required'

        ]);
		
		try 
		{					
			$user = User::create([
						'name'         => $name,
						'email'        => $request['email'],
						'company'      => $request['company'],
						'phone'        => $request['mobile_number'],
						'user_type'    => $user_type,
						'status'       => 1,
						'password' => $request['password'],
						'created_by'   => $activity_owner->id,
						'created_at'   => date("Y-m-d H:i:s")
						]);		
		/*
			foreach($request['role'] as $role)
				{				
					DB::table('role_user')
							 ->insert(['role_id' => $role, 
							 		   'user_id' => $user->id,
							 		   'created_at' => date("Y-m-d H:i:s")]);
				}				
		*/
		
		}
		catch (\Exception $e) 
		{			
			return redirect('/users/'.$user_type)->with('error', "Error : ".$e->getMessage());
		}  

		$logsArray = array(
	         	 		'log_name'        => 'USER',
	                    'log_description' => 'Created User  - '.$name,
              			'log_type'		  => 'admin',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  $user->id
	         		);

	    log_activity($logsArray);
		
		return redirect('/users/'.$user_type)->with('success', 'User Created Successfully!');
		
		
    }

    public function show($id)
    {
      
    }

    public function edit(Request $request)
    {  		
		$user_type = $request->type;
		$id = $request->id;
		$activity_owner = auth()->user();	
		
		try 
		{					
			$User = User::find($id);
			$company_list = DB::table('companies')
						   ->whereNull('deleted_at')
						   ->where('is_active', 1)						   
						   ->get();

			$role_list     = DB::table('roles')
						->where('user_type', $user_type)
						->whereNull('deleted_at')
						->get();
			
			if($User)
			{					
				return view('admin.user-edit', compact('User', 'company_list', 'role_list'));								
			}
			else
			{
				return redirect('/users/'.$user_type)->with('error', "Error : User does not exist");				
			}
			
		}
		catch (\Exception $e) 
		{			
			return redirect('/users/'.$user_type)->with('error', "Error : ".$e->getMessage());
		}
		
    }


    public function update(Request $request)
    {
    	$name      = $request->get('name');
    	$user_type = $request->get('user_type');
    	$id        = $request->get('id');

		$this->validate(request(), [
            'name' => ['required', 
        		 Rule::unique('users')->where(function ($query) use($name,$user_type, $id) {
          			 return $query->where('name', $name)
          			 			  ->where('user_type', $user_type)
								  ->whereNull('deleted_at')
          			 			  ->where('id', '<>', $id);
        	 })
        ],           
			'email'        => 'required|email|unique:users,email,'.$request->id,
			'company'      => 'required',
			'password' => 'confirmed',
            //'mobile_number'=> 'required|numeric|digits:10|starts_with:7,8,9',
			//'role'		   => 'required'
        ]);
		
		$activity_owner = auth()->user();
		        		

		try 
		{
			$User = User::find($id);
			
			if($User)
			{										
					if(trim($request->get('password') != ""))
					{
						$User->password = $request->get('password');			
					}
					
					$User->name            = $name;
					$User->email           = $request->get('email');					
					$User->company         = $request->get('company');	
					$User->phone           = $request->get('mobile_number');		
					$User->is_locked       = $request->get('is_locked');	
					$User->password_count  = ($request->get('is_locked')) ? $User->password_count:0;
					$User->updated_at      = date('Y-m-d H:i:s');
					$User->updated_by      = $activity_owner->id;
					$User->save();
					/*
					DB::table('role_user')
							->where('user_id', '=', $id)
							->delete();
					
					foreach($request['role'] as $role)
					{				
						DB::table('role_user')
								->insert(['role_id'   => $role, 
										 'user_id'    => $id,
										 'created_at' => date('Y-m-d H:i:s')]);
					}
					*/
			}
			else
			{
				return redirect('/users/'.$user_type)->with('error', "Error : User does not exist");				
			}			

		}
		catch (\Exception $e) 
		{			
			return redirect('/users/'.$user_type)->with('error', "Error : ".$e->getMessage());
		}
	
		$logsArray = array(
	         	 		'log_name'        => 'USER',
	                    'log_description' => 'Updated User - '.$name,
              			'log_type'		  => 'admin',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  $id
	         		);

	    log_activity($logsArray);

		return redirect('/users/'.$user_type)->with('success', 'User Updated Successfully!');
		
    }
	
	public function changeStatus($id)
    {
			$user = User::find($id);
			$activity_owner = auth()->user();

			if($user->remember_token == '') {
				$remember_token = rand(100000, 999999)."".csrf_token();
				DB::table('users')
				  		->where('id', $id)				 		
					    ->update(['remember_token' => $remember_token]);  
			}else{
				$remember_token = $user->remember_token;
			}
			
			if ($user->status == 0)
			{
			  $siteurl          = URL::to("/");
			  $data['email']    = $user->email;
			  $data['name']     = $user->name;
			  $data['link']     = $siteurl.'/set-password/'.$remember_token;

			  $setting  = DB::table('settings')
			  				->where('id', 1)
			  				->first();
			  $data['password_link_expire'] = $setting->password_link_expire;
			
		    //First send mail then only user is activated from list   
		    //mail start
	  	    try {
				
				if(config('custom.mail_password') != '')
				{
					Mail::send('emails.set_password_mail',$data,  function ($m) use ($data) {
						$m->from(config('custom.mail_user'), config('custom.mail_from_name'));
						$m->to($data['email'])->subject('Digital Signature Portal User Activation');
						});
				}			    
						
				User::where('id', $id)->update(array('status' => 1, 'activated_at' => Carbon::now()));

				
						$logsArray = array(
					         	 		'log_name'        => 'USER',
					                    'log_description' => 'Activated User - '.$user->name,
				              			'log_type'		  => 'admin',
					                    'action_by'       =>  $activity_owner->id,
					                    'action_on'		  =>  $id
					         		);

					    log_activity($logsArray);

				 return response()->json([
					'message' => 'Record Activated successfully!'
				]);  
				
			   //mail end
			    } catch (\Exception $e) {
				  //   Debug via
				 // echo  $e->getMessage();die;
				    return response()->json([
					'message' => 'Could not activate the record. Pleas try again.'.$e->getMessage()
					]);
				}
				
			} else
			{            
				 $data['email']    = $user->email;
			 	 $data['name']     = $user->name;

			    //First send mail then only user is activated from list   
			    //mail start
		  	    try {
					
					if(config('custom.mail_password') != '')
					{
						Mail::send('emails.user_dectivation_mail',$data,  function ($m) use ($data) {
							$m->from(config('custom.mail_user'), config('custom.mail_from_name'));
							$m->to($data['email'])->subject('Digital Signature Portal User Deactivation');
							});
					}

					DB::table('users')
					  		->where('id', $id)					  		
					  		->update(['status' => 0]);

					$logsArray = array(
					         	 		'log_name'        => 'USER',
					                    'log_description' => 'Deactivated User - '.$user->name,
				              			'log_type'		  => 'admin',
					                    'action_by'       =>  $activity_owner->id,
					                    'action_on'		  =>  $id
					         		);

					 log_activity($logsArray);

					 return response()->json([
						'message' => 'Record Deactivated Successfully!'
					]); 

				   //mail end
				    } catch (\Exception $e) {
					    // Debug via $e->getMessage();
					    return response()->json([
						'message' => 'Could not deactivate the record. Please try again.'
						]);					   
					}
				}	
	}
	
    
	// Used in web.php
	public function updateUser(Request $request)
    {
      
        $input            = $request->all();
        $name             = $input['name'];
        $mobile_number    = $input['mobile_number'];
        $new_password     = $input['password'];
        $current_password = $input['current_password'];
        $user             = DB::Table('users')
                              ->where('email', $input['email'])->first(); 
        $userId           = $user->id;
        $checkPass        = $user->password;

         if(!Hash::check($current_password, $user->password))
        {
            //echo 'Matched';
            return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
        }
        
        if(strcmp($current_password, $new_password) == 0){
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

     $this->validate(request(), [
            'name'                  => 'required',            
            'mobile_number'         => 'required|numeric|digits:10|starts_with:7,8,9',
            'current_password'      => 'required'
          ]

      );

     if(trim($new_password != "")){
        $this->validate(request(), [
            'password'              => 'regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/|min:'.$page,
            'confirm_password'      => 'same:password',        
            ],
            ['password.regex' => 'Your password must be minimum '.$page.' characters long. Should contain at least one lowercase letter, one uppercase letter, one numeric digit, and one special character.']

        );
        $count = $this->checkPassword($new_password, $userId);
    }else{
       $count = 0;
    }

if($count == 0){     
    try 
    {
      $User = User::find($userId);
    
      if($User)
      {
        $User->name  =  $name;
        $User->phone =  $mobile_number;
        
        if(trim($new_password != ""))
        {
          $User->password = $new_password;  

           $data_pwd = array(
                            'user_id'          => $userId,
                            "password"         => Hash::make($new_password),
                            "created_at"       => Carbon::now()
                          );
            DB::table('password_history')->insert($data_pwd);    
        }
            
        $User->updated_at = date('Y-m-d H:i:s');
        $User->updated_by = $User->id;
        $update_user      = $User->save();       
      }

      if($update_user){
        $siteurl = URL::to("/");
        $data['email'] = $User->email;
        $data['name'] = $User->name;
        $data['link'] = $siteurl;
         
          try {
		  if(config('custom.mail_password') != '')
		  {
			Mail::send('emails.success_password_set_mail',$data,  function ($m) use ($data) {
                    $m->from(config('custom.mail_user'), config('custom.mail_from_name'));
                    $m->to($data['email'])->subject('Digital Signature Portal Password has been Reset');
                    });   
		  }
           
           //mail end 
          } catch (\Exception $ex) {
                Session::flash('error', 'Error :'.$ex); 
         }  
       }
      
    }
    catch (\Exception $e) 
    {     
      return redirect('/profile/')->with('error', "Error : ".$e->getMessage());
    }
    
    return redirect('/profile/')->with('success', 'Profile updated successfully.');   
	
}else{ 
          $error_password = "Sorry this Password is already exists. Please use other password.";
          return redirect('/profile/')->with('error', "Error : ".$error_password);
     
      }
  }

    public function destroy(Request $request)
    {    		
		$activity_owner = auth()->user();		
		$user_type = $request->type;
		$id = $request->id;
				
		try 
		{		
			$User = User::find($id);
			
			if($User)
			{
				$User->delete();				
			}
			else
			{
				return redirect('/users/'.$user_type)->with('error', "Error : User does not exist");				
			}		
			
		}
		catch (\Exception $e) 
		{			
			return redirect('/users/'.$user_type)->with('error', "Error : ".$e->getMessage());
		}
	
		$logsArray = array(
     	 		'log_name'        => 'USER',
                'log_description' => 'Deleted User - '.$User->name,
      			'log_type'		  => 'admin',
                'action_by'       =>  $activity_owner->id,
                'action_on'		  =>  $id
     		);

	    log_activity($logsArray);
		return redirect('/users/'.$user_type)->with('success', 'User Deleted Successfully');
    
    }

  
      /**
     * Change Password of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function setPassword($token)
    {		
        if (Session::has('authorization'))
		{
			Auth::logout();
        }
		
        $user = DB::table('users')
                ->select('*')
                ->where('remember_token',$token)
                ->first();

		$setting  = DB::table('settings')
					->where('id', 1)
					->first();

        $password_link_expire = $setting->password_link_expire;
        			
		if($user) 
		{  
			$fromdate      = Carbon::now();
			$todate        = $user->activated_at;
			if($todate)
			{
				$to            = Carbon::createFromFormat('Y-m-d H:s:i', $todate);
				$from          = Carbon::createFromFormat('Y-m-d H:s:i', $fromdate);
				$diff_in_hours = $to->diffInDays($from);

				if($diff_in_hours > $password_link_expire)
				{			 
					Session::flash('error', 'User Activation Link Expired. Please contact Portal Admin.');
					return redirect('/login');
				}			
			}
						
		}
		else 
		{ 
		  Session::flash('error', 'Link expired'); 
		  return redirect('/login');
		}
		
        return view('set_password', compact('user') );
        
    }




  public function updatesetPassword(Request $request)
    {
        $input            = $request->all();
        $new_password     = Hash::make($input['new_password']);
        $confirm_password = $input['confirm_password'];  
        $token_hidden     = $input['token_hidden']; 
        $user             = DB::Table('users')
                              ->where('email', $input['email'])->first(); 
        $userId           = $user->id;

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

       // $page = 6;
        $request->validate([
            'email'               => 'required',
            'new_password'        => 'required|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{6,}$/|min:'.$page,
            'confirm_password'    => 'required|same:new_password',
        ],
            ['new_password.regex' => 'Your password must be minimum '.$page.' characters long. Should contain at least one lowercase letter, one uppercase letter, one numeric digit, and one special character.']

      );
  

        $count = $this->checkPassword($input['new_password'], $userId);

        if($count == 0){ 
          $token_id = rand(100000, 999999)."".csrf_token();
          // write code to update password
          $update_password = DB::table('users')
                                  ->where('id',$userId)
                                  ->update(['password' => $new_password, 
                                            'remember_token' => $token_id ]);
          $data_pwd = array(
                            'user_id'          => $userId,
                            "password"         => $new_password,
                            "created_at" => Carbon::now()
                          );
          DB::table('password_history')->insert($data_pwd);

          if ($update_password) {
              $siteurl = URL::to("/");
              $data['email'] = $user->email;
              $data['name'] = $user->name;
              $data['link'] = $siteurl;
         
          try {
			 
			if(config('custom.mail_password') != '')
			{
				Mail::send('emails.success_password_set_mail',$data,  function ($m) use ($data) {
                    $m->from(config('custom.mail_user'), config('custom.mail_from_name'));
                    $m->to($data['email'])->subject('Digital Signature Portal Password has been Reset');
                    }); 
				//mail end				
			}
           
          } catch (\Exception $ex) {
                Session::flash('error', 'Error :'.$ex); 
                return redirect('/login');
         }  
           //Session::flash('message', 'New password set successfully. Use new password to login');   
           
             Session::flash('password-success', 'New password set successfully. Use new password to login.'); 
                return redirect('/login');
          }
       

     }
     else
     { 
          $error_password = "Sorry this Password already exists. Please use other password.";
          return redirect('/set-password/'.$token_hidden)->with('error', $error_password);
     
      }

    }

    //function check password history
    public function checkPassword($password, $userid){
      $count = 0;
	  return $count; // 25 Feb 2021 Not needed 
	  
      $password_limit = 1;
     
      $user_password = DB::table('password_history')
                              ->where('user_id',$userid)
                              ->limit($password_limit)
                              ->orderby('id','desc')
                              ->get();


      foreach($user_password as $user){
        if(Hash::check($password, $user->password)){
          $count = count($user_password);

        }
      }
      return $count;
      
    }
  


    /*
    Function name : Forgot Password
    Set password for user
    */
    public function forgot_password(Request $request)
    {  
        $response = array(); 
        $input = $request->all();
        $email = $input['email']; 
        $user = User::where('email', $email)->first();
        if(empty($user)){
            Session::flash('error', 'Invalid User!'); 
            return redirect('/forgot-password');
        } 
          $remember_token = rand(100000, 999999)."".csrf_token();
          $update_password = DB::table('users')
          ->where('email',$email)
          ->update(['remember_token' => $remember_token]);
         
          $siteurl          = URL::to("/");
          $data['email']    = $user->email;
          $data['name']     = $user->name;
          $data['link']     = $siteurl.'/set-password/'.$remember_token;

          $setting  = DB::table('settings')
                        ->where('id', 1)
                        ->first();
                      //  print_r($setting);die;
          $data['password_link_expire'] = $setting->password_link_expire;
        
         $users =  DB::table('users')
                    ->where('id', $user->id)
                    ->update(['email_verified_at'=>Carbon::now()]);

          //mail start
          try {
			 
			if(config('custom.mail_password') != '')
			{
				Mail::send('emails.set_forgot_password_mail',$data,  function ($m) use ($data) {
                    $m->from(config('custom.mail_user'), config('custom.mail_from_name'));
                    $m->to($data['email'])->subject('Digital Signature Portal Password Reset');
                    }); 
			}
           
           Session::flash('password-success', 'Reset Password link sent to your registered email account.');
            return redirect("/forgot-password"); 
          } catch (\Exception $ex) {
            //return "We've got errors!";
            Session::flash('error', 'Could not send Password Reset Email.Please try again after some time.');
            return redirect("/forgot-password");
        }  
    }
	
	public function listRoles(Request $request)
    {		
		$roles = Role::orderBy('id','desc')->get();
		return view('admin.role.roles', compact('roles'));  
    }
	
	public function createRole(Request $request)
    {
		return view('admin.role.role-create');        
    }
	
	public function storeRole(Request $request)
    {

    $activity_owner = auth()->user();
		$this->validate(request(), [
            'role_name'   => 'required',            
            'user_type'   => 'required'			
        ]);
				
		
		try 
		{					
			$role = Role::create([
						'name' => $request['role_name'],
						'description'    => $request['description'],
						'user_type'   => $request['user_type'],						
						'created_at'   => date("Y-m-d H:i:s")
						]);
							
			
			// Insert Permissions
			
			$data = [];

			if($request['user_type'] == "supplier")
			{
				if($request['sup_mod_invoice'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "invoice",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['sup_mod_invoice_upload'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "upload",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					
				}			
			}			
			else if($request['user_type'] == "buyer")
			{
				if($request['buy_mod_invoice'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "invoice",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['buy_mod_invoice_accept'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "accept",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['buy_mod_invoice_reject'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "reject",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['buy_mod_invoice_complete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "complete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
				}			
			}
			else if($request['user_type'] == "admin")
			{
				if($request['admin_mod_supplier'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "supplier",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_supplier_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_supplier_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_supplier_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_supplier_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_supplier
				
				if($request['admin_mod_buyer'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "buyer",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_buyer_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_buyer_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_buyer_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_buyer_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_buyer
				
				if($request['admin_mod_super'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "superuser",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_super_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_super_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_super_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_super_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_super
				
				
				if($request['admin_mod_admin'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "admin",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_admin_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_admin_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_admin_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_admin_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_admin
				
				if($request['admin_mod_roles'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "roles",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_roles_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "roles",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_roles_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "roles",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_roles_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "roles",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End admin_mod_roles
				
				
				if($request['admin_mod_company'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "company",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_company_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "company",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_company_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "company",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_company_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "company",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End company_mod_company
				
				
				if($request['admin_mod_team'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "team",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_team_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "team",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_team_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "team",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_team_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "team",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End company_mod_team
				
				if($request['admin_mod_rss'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "rss",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_rss_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "rss",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_rss_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "rss",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_rss_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "rss",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End company_mod_rss
				
				if($request['admin_mod_setting'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "setting",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_settings_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "setting",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					
				} // End admin_mod_setting


				
			}
			else if($request['user_type'] == "superuser")
			{
				if($request['super_mod_invoice'])
				{					
					$data[] = [
						'role_id' => $role->id,
						'object' => "invoice",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['super_mod_invoice_accept'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "accept",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['super_mod_invoice_reject'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "reject",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['super_mod_invoice_complete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "complete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
				}
			}
			
			RolePermission::insert($data); // Eloquent approach
			
			
		}
		catch (\Exception $e) 
		{			
			return redirect('/admin/roles')->with('error', "Error : ".$e->getMessage());
		}  
		
    $logsArray = array(
                'log_name'        => 'ROLE',
                'log_description' => 'Role Created - '.  $request['role_name'],
                'log_type'        => 'admin',
                'action_by'       =>  $activity_owner->id,
                'action_on'       =>  $role->id
              );

    log_activity($logsArray);

		return redirect('/admin/roles')->with('success', 'Role Created Successfully!');		
		
    }
	
	public function editRole($id)
    {  			
		try 
		{					
			
			$Role = Role::find($id);
															
			$error = 0;
			
			if($Role)
			{			
				$RolePermissions = RolePermission::where('role_id',$id)->get();
				return view('admin.role.role-edit', compact('Role','RolePermissions'));				
								
			}
			else
			{
				$error = 1;
			}
			if($error == 1)
			{
				return redirect('/admin/roles')->with('error', "Error : Role does not exist");				
			}
			
		}
		catch (\Exception $e) 
		{			
			return redirect('/admin/roles')->with('error', "Error : ".$e->getMessage());
		}
		
		
    }
	
	public function updateRole(Request $request)
    {
    	$id = $request->get('id');
		  $request->get('role_name');

      $activity_owner = auth()->user();
		
		$this->validate(request(), [
            'role_name'   => 'required',         
            'user_type'   => 'required'			
        ]);
		
		try 
		{
			$Role = Role::find($id);
			
			if($Role)
			{				
				$Role->name    = $request->get('role_name');
				$Role->description       = $request->get('description');	
				$Role->user_type      = $request->get('user_type');					
				$Role->updated_at      = date('Y-m-d H:i:s');
				$Role->save();					
					
			// Insert Permissions
			
			$res=RolePermission::where('role_id',$id)->forceDelete();
			
			$role = Role::find($id);
			
			$data = [];

			if($request['user_type'] == "supplier")
			{
				if($request['sup_mod_invoice'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "invoice",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['sup_mod_invoice_upload'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "upload",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					
				}			
			}			
			else if($request['user_type'] == "buyer")
			{
				if($request['buy_mod_invoice'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "invoice",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['buy_mod_invoice_accept'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "accept",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['buy_mod_invoice_reject'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "reject",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['buy_mod_invoice_complete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "complete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
				}			
			}
			else if($request['user_type'] == "admin")
			{
				if($request['admin_mod_supplier'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "supplier",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_supplier_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_supplier_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_supplier_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_supplier_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "supplier",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_supplier
				
				if($request['admin_mod_buyer'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "buyer",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_buyer_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_buyer_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_buyer_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_buyer_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "buyer",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_buyer
				
				if($request['admin_mod_super'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "superuser",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_super_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_super_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_super_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_super_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "superuser",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_super
				
				
				if($request['admin_mod_admin'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "admin",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_admin_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_admin_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_admin_activate'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "activate",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_admin_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "admin",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
					
				} // End admin_mod_admin
				
				if($request['admin_mod_roles'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "roles",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_roles_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "roles",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_roles_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "roles",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_roles_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "roles",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End admin_mod_roles
				
				
				if($request['admin_mod_company'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "company",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_company_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "company",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_company_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "company",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_company_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "company",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End company_mod_company
				
				
				if($request['admin_mod_team'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "team",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_team_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "team",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_team_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "team",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_team_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "team",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End company_mod_team
				
				if($request['admin_mod_rss'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "rss",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_rss_create'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "rss",
							'operation' => "create",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_rss_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "rss",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['admin_mod_rss_delete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "rss",
							'operation' => "delete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}		
					
				} // End company_mod_rss
				
				if($request['admin_mod_setting'])
				{
					$data[] = [
						'role_id' => $role->id,
						'object' => "setting",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['admin_mod_setting_edit'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "setting",
							'operation' => "edit",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					
				} // End admin_mod_setting


				
			}
			else if($request['user_type'] == "superuser")
			{
				if($request['super_mod_invoice'])
				{					
					$data[] = [
						'role_id' => $role->id,
						'object' => "invoice",
						'operation' => "view",
						'created_at' => date("Y-m-d H:i:s")
					];
					
					if($request['super_mod_invoice_accept'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "accept",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['super_mod_invoice_reject'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "reject",
							'created_at' => date("Y-m-d H:i:s")
						];
					}
					if($request['super_mod_invoice_complete'])
					{
						$data[] = [
							'role_id' => $role->id,
							'object' => "invoice",
							'operation' => "complete",
							'created_at' => date("Y-m-d H:i:s")
						];
					}					
				}
			}
			
			RolePermission::insert($data); // Eloquent approach
			
			
			}
			else
			{
				return redirect('/admin/roles')->with('error', "Error : Role does not exist");								
			}			

		}
		catch (\Exception $e) 
		{			
			return redirect('/admin/roles')->with('error', "Error : ".$e->getMessage());
		}

    $logsArray = array(
                'log_name'        => 'ROLE',
                'log_description' => 'Role Updated - '. $request->get('role_name'),
                'log_type'        => 'admin',
                'action_by'       =>  $activity_owner->id,
                'action_on'       =>  $id
              );

    log_activity($logsArray);
		
		return redirect('/admin/roles')->with('success', 'Role Updated Successfully!');
		
    
    }
	
	public function destroyRole($id)
    {
		try 
		{					
			$Role = Role::find($id);
			$error = 0;
			$activity_owner = auth()->user();

			if($Role)
			{
				$Role->delete();
				$res=RolePermission::where('role_id',$id)->delete();
				DB::table('role_user')->where('role_id', $id)->delete(); // Hard Delete as no Model difined

			}
			else
			{
				$error = 1;
			}
			
			if($error == 1)
			{
				return redirect('/admin/roles')->with('error', "Error : Role does not exist");				
			}
			
		}
		catch (\Exception $e) 
		{			
			return redirect('/admin/roles')->with('error', "Error : ".$e->getMessage());
		}

    $logsArray = array(
                'log_name'        => 'ROLE',
                'log_description' => 'Role Deleted - '.$Role->name,
                'log_type'        => 'admin',
                'action_by'       =>  $activity_owner->id,
                'action_on'       =>  $id
              );

    log_activity($logsArray);
		
		return redirect('/admin/roles')->with('success', 'Role deleted!');
    
    }
	
	public function showProfile()
	{
		$setting  = DB::table('settings')->where('id', 1)->first();
		$num    = $setting->password_length;		
		return view('pages.profile', compact('num'));      
	}
	
}
