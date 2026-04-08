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
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Mail;

class AdminController extends Controller
{
	
    public function index(Request $request)
    {
		     
    }
   	
    public function users()
    {	
		$users = DB::table('users')
							->whereNull('deleted_at')
							->where('id', '<>' ,1)
							->orderBy('created_at', 'desc')
							->get();
		$type = 'Users';
				
		return view('admin.users-list', compact('users', 'type'));      
    }
	
	   /**
     * Display a active user listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function activeUsers()
    {				
		$users = DB::table('users')
							->where('status', '=', 1)
							->where('id', '<>' ,1)
							->whereNull('deleted_at')
							->orderBy('created_at', 'desc')
							->get();
		$type = 'Active Users';
			
		return view('admin.users-list', compact('users', 'type'));      
    }

     /**
     * Display a Inactive users listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function inactiveUsers()
    {	
			
		$users = DB::table('users')
							->where('status', '=', 0)
							->whereNull('deleted_at')
							->orderBy('created_at', 'desc')
							->get();
		$type = 'Inactive Users';
			
		return view('admin.users-list', compact('users', 'type'));      
    }
	
	public function adminUsers()
    {
		$users = DB::table('users')
							->where('user_type', '=', 'admin')
							->where('id', '<>' ,1)
							->whereNull('deleted_at')
							->orderBy('created_at', 'desc')
							->get();
		$type = 'Admin Users';
			
		return view('admin.users-list', compact('users', 'type'));      
			
    }

     /**
     * Display a Deleted users listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function deletedUsers()
    {	
			
			$users = DB::table('users')
								//->where('id', '<>', 1)
								->where('deleted_at', '<>', 'Null')
								->orderBy('deleted_at', 'desc')
								->get();

			$type = 'Deleted Users';
				
			return view('admin.users-list', compact('users', 'type'));      
    }


      /**
     * Display a Online users listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function onlineUsers()
    {	
			
			$users = DB::table('users')
								->where('id', '<>', 1)
								->where('is_logged_in', 1)
								->whereNull('deleted_at')
								->orderBy('deleted_at', 'desc')
								->get();

			$type = 'Online Users';
				
			return view('admin.users-list', compact('users', 'type'));      
    }
	
	   /**
     * Display a Offline users listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function offlineUsers()
    {	
			
			$users = DB::table('users')
								->where('id', '<>', 1)
								->where('is_logged_in', 0)
								->where('status', 1)
								->whereNull('deleted_at')
								->orderBy('deleted_at', 'desc')
								->get();

			$type = 'Offline Users';
				
			return view('admin.users-list', compact('users', 'type'));      
    }

    /**
     * Display a Locked users listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function lockedUsers()
    {	
			
			$users = DB::table('users')
								->where('id', '<>', 1)
								->where('is_locked', 1)
								->where('status', 1)
								->whereNull('deleted_at')
								->orderBy('created_at', 'desc')
								->get();

			$type = 'Locked Users';
				
			return view('admin.users-list', compact('users', 'type'));      
    }
		
	public function updateSettings(Request $request)
	{
  
		$activity_owner = auth()->user();
		
		 $this->validate(request(), [
				'link_expire'                  => 'required|numeric',
				'password_length'              => 'required|numeric',
				'password_duration'            => 'required|numeric',
				'password_count_block'         => 'required|numeric'

			],
			[
				'numeric' => 'Please enter numeric value.'
			]
		  );
		  
		$id = 1;
		$setting = Setting::find($id);
		
		$setting->password_link_expire = $request->get('link_expire');
		$setting->password_length      = $request->get('password_length');
		$setting->password_duration    = $request->get('password_duration');
		$setting->password_count_block = $request->get('password_count_block');
		$setting->captcha = $request->get('captcha');
		$setting->updated_at = Carbon::now();
		$setting->updated_by = $activity_owner->id;
		$update = $setting->save();
		
		if ($update)
		{
			 return redirect('/settings')->with('success', 'Settings Updated Successfully.');			 
		}
		else
		{			
			return redirect('/settings')->with('error', 'Error occurred while updating settings. Please try again.');			
		}

	}

	//Activity Logs Listing
	public function activityLogs()
	{	
		$db1 = env("DB_DATABASE", "");
		$config = app('config')->get('database');		
		$db2 = $config['connections']['sql_logs']['database'];

		$activities = \DB::table($db2.'.activity_logs')
		->leftjoin($db1.'.users', $db1.'.users.id', '=', $db2.'.activity_logs.action_by')
		->where('log_type', '<>', 'error')
		->where('action_by', '<>', 1)
		->select($db2.'.activity_logs.*', $db1.'.users.name as activity_owner')
		->orderBy($db2.'.activity_logs.id', 'desc')
		->get();
		
		return view('admin.activity-logs', compact('activities'));    
	}
	
	public function errorLogs()
	{	
		$db1 = env("DB_DATABASE", "");
		$config = app('config')->get('database');		
		$db2 = $config['connections']['sql_logs']['database'];

		$activities = \DB::table($db2.'.activity_logs')
		->leftjoin($db1.'.users', $db1.'.users.id', '=', $db2.'.activity_logs.action_by')
		->where('log_type', '=', 'error')
		->where('action_by', '<>', 1)
		->select($db2.'.activity_logs.*', $db1.'.users.name as activity_owner')
		->orderBy($db2.'.activity_logs.id', 'desc')
		->get();
		return view('admin.error-logs', compact('activities'));    
	}
	
	public function uploadSignature(Request $request)
    {
		$this->validate(request(), [            
            'file'   => 'required:|max:'.config('custom.file_max_size')*1000,	
			'signature_password' => 'required'
			],
			[
				'file.required'  => 'Signature File is required',
				'signature_password.required'  => 'Signature Password is required',				
				'file.max'  => 'Signature file size exceeds the maximum allowed size of '.config("custom.file_max_size").' MB'				
			]		
		);
		
		if($request->hasFile('file'))
		{
			$file = $request->file('file');
			$signature_password = $request->input('signature_password');
			$signature_password = encrypt_string($signature_password);
			//$signature_password = decrypt_string($signature_password);
			
			$activity_owner = auth()->user();
			
			$destinationPath = config("custom.folderCert");
			
			$signature = $file->getClientOriginalName();
			
			$signatureDB = DB::table('signatures')
							->where('signature_file_name', '=', $signature)
							->first();
		
			if($signatureDB)
			{
				return redirect()->back() ->withInput()->with('error', "Error : Signature File with name ".$signature." already exists");				
			}
			
			try 	
			{					
				$file->move($destinationPath, $signature);
					
				$parameters = (object) array(
	
				'pdf_name' => 'sample_file_for_signature_test.pdf',
				'signature_type' => 'pfx',
				'signature_name' => $signature,
				'key_name' => '',
				'signature_password' => decrypt_string($signature_password),
				'signature_page_option' => 'F',
				'custom_page_no' => '',
				'x_coordinate' => 200,
				'y_coordinate' => -300,
				'signature_visibility' => "1",
				'background_logo' => 'Yes',
				'doc_title' => 'Test',
				'doc_subject' => 'Test Subject',
				'doc_author' => 'Test Author',
				'doc_producer' => 'Test Producer',
				'doc_creator' => 'Test Creator',
				'doc_keywords' => 'Test Keyword',
				'reason' => 'Test Reason',
				'location' => 'Mumbai',
				'contact' => ''		
				
				);	

				$MergeResult = MergeSignature($parameters);
				
				if($MergeResult['status'] == "Failure")
				{					
					if(file_exists($destinationPath.$signature))
					{
						unlink($destinationPath.$signature);
					}
					return redirect()->back() ->withInput()->with('error', "Signature Merge Error : ".$MergeResult['description']);			
				}
				else
				{						
					DB::table('signatures')->insert(
									['signature_file_name' => $signature, 'signature_password' => $signature_password, 'added_by' => $activity_owner->id ]
								);					
				}
					
			}
			catch (\Exception $e) 
			{
				if(file_exists($destinationPath.$signature))
				{
					unlink($destinationPath.$signature);
				}
				return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());			
			}
			catch(\Error $e) 
			{
				if(file_exists($destinationPath.$signature))
				{
					unlink($destinationPath.$signature);
				}
				return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
			}
			catch(\Throwable $e) 
			{
				if(file_exists($destinationPath.$signature))
				{
					unlink($destinationPath.$signature);
				}
				return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
			}
			
			$logsArray = array(
	         	 		'log_name'        => 'Admin',
	                    'log_description' => 'Uploaded signature  - '.$signature,
              			'log_type'		  => 'admin',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
		
			return redirect('/admin/upload-signature/')->with('success', 'Digital Signature Uploaded Successfully!');
		}
		
	}
	
	public function deleteSignature(Request $request)
    {				
		$id = $request->id;
		$activity_owner = auth()->user();
		
		$signature = DB::table('signatures')
							->where('id', '=', $id)
							->first();
		
		if($signature)
		{
			echo $file = $signature->signature_file_name;			
			echo $destinationPath = config("custom.folderCert");
			
			try 	
			{
				DB::table('signatures')->delete($id);
				if(file_exists($destinationPath.$file))
				{					
					unlink($destinationPath.$file);					
				}
			}
			catch (\Exception $e) 
			{				
				return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());			
			}
			catch(\Error $e) 
			{				
				return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
			}
			catch(\Throwable $e) 
			{				
				return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
			}
			
			$logsArray = array(
	         	 		'log_name'        => 'Admin',
	                    'log_description' => 'Deleted signature  - '.$file,
              			'log_type'		  => 'admin',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect('/admin/upload-signature/')->with('success', 'Digital Signature Deleted Successfully!');
			
		}
		else
		{
			return redirect()->back() ->withInput()->with('error', "Error : File not found");
		}
		
	}
	
	
}
