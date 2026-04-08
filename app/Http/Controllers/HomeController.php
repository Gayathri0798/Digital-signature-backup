<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class HomeController extends Controller
{
    
	public function index(Request $request)
    {	
		if(auth()->user()->user_type == 'front')
		{
			$signatures = DB::table('signatures')->get();		
			return view('digisign.document-create', compact('signatures'));
		}
		else if(auth()->user()->user_type == 'admin')		
		{
			return view('admin.index');
		}
		else		
		{
			$signatures = DB::table('signatures')->get();		
			return view('digisign.document-create', compact('signatures'));	
		}
    }	

	public function testOutput()
	{
		// Test function to play around
				
		echo 'Laravel Encrypt Decrypt <br>';
		echo $encrypted = Crypt::encryptString('password here'); // Keeps changing
		echo '<br><br>';
		echo Crypt::decryptString($encrypted);
		echo '<br><br>';
		
		echo 'Custom Encrypt Decrypt <br>';
		echo $encrypted =  encrypt_string("Vendor@1234"); // Changes depending upon key used while encryption
		echo '<br><br>';
		echo decrypt_string($encrypted);
		
		
	}	
	
	
}
