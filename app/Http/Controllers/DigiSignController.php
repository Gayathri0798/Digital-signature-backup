<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\DigiSign;
use ZipArchive; 
//use Config;

class DigiSignController extends Controller
{
    
	public function index(Request $request)
    {	
		$signatures = DB::table('signatures')->get();		
		return view('digisign.document-create', compact('signatures'));
    }
	
	public function show(Request $request)
    {	
		$data = DigiSign::where('id_code', $request->id)->first();

		$merge_result =  unserialize($data->merge_result); 
		
		return view('digisign.document-show', compact('merge_result'));
    }
	
	public function ListDigitalDocuments(Request $request)
    {						
		$activity_owner = auth()->user();
				
		$DigitalDocuments = DB::table('digital_documents');
		
		$DigitalDocuments->select('digital_documents.*');
		
		$DigitalDocuments->where('user_id', $activity_owner->id);
		
		$DigitalDocuments->orderBy('created_at', 'desc');
				
		try 
		{			
			$MyDigitalDocuments = $DigitalDocuments->get();
			return view('digisign.my-documents', compact('MyDigitalDocuments'));
		}
		catch (\Exception $e) 
		{			
			return redirect('/')->with('error', "Error : ".$e->getMessage());
		}

    }	
    	
	public function store(Request $request)
    {			
		$activity_owner = auth()->user();
		
		$pdf_count = request('pdf_count');
		$pdf = '';
		
		// Check if Create or Edit as this store() function is common for both
		$edit = 0;
		
		if($request->input('id'))
		{
			$edit = 1;
		}
		
		// Sanitize Request Data
				
		$signature_visibility = $request['signature_visibility'];
		if($signature_visibility == 0)
		{
			$signature_visibility = 'bladder'; // bladder = hidden; anything else is visible
		}
		
		$background_logo = $request['background_logo'];
		if($background_logo == "1")
		{
			$background_logo = "yes";
		}
		else
		{
			$background_logo = "no";
		}
		
		$custom_page_no = 0;
		if(intval($request['custom_page_no']) > 0)
		{
			$custom_page_no = intval($request['custom_page_no']);
		}
		
		$y_coordinate = $request['y_coordinate'];
		
		$firstCharacter = substr($y_coordinate, 0, 1);
		
		if($firstCharacter != '-')
		{
			$y_coordinate = '-'.$y_coordinate;
		}
				
		// End Sanitize Request Data
		
		$signature_name = $request['signature_name'];
		$signature_password = $request['signature_password'];
		
		if($signature_name == 'emudra.pfx')
		{
			//$signature_password = 'emudhra';
		}
		
		// Get Signature password from DB
		
		try 	
		{
			$signature = DB::table('signatures')
							->where('signature_file_name', '=', $signature_name)
							->first();		
			if($signature)
			{
				$signature_password = decrypt_string($signature->signature_password);
			}
			else
			{
				return redirect()->back() ->withInput()->with('error', "Error : Could not get password for signature file - ".$signature_name);
			}
			
		}
		catch (\Exception $e) 
		{	
			$logsArray = array(
						'log_name'        => 'Signature Exception',
						'log_description' => $e->getMessage(),
						'log_type'		  => 'error',
						'action_by'       =>  $activity_owner->id,
						'action_on'		  =>  0
					);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Exception : ".$e->getMessage());			
		}
		catch(\Error $e) 
		{			
			$logsArray = array(
						'log_name'        => 'Signature Error',
						'log_description' => $e->getMessage(),
						'log_type'		  => 'error',
						'action_by'       =>  $activity_owner->id,
						'action_on'		  =>  0
					);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
		} 
		catch(\Throwable $e) 
		{			
			$logsArray = array(
						'log_name'        => 'Signature Throwable Error',
						'log_description' => $e->getMessage(),
						'log_type'		  => 'error',
						'action_by'       =>  $activity_owner->id,
						'action_on'		  =>  0
					);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Throwable Error : ".$e->getMessage());
		}	
		
		// End Get Signature password from DB
						
		$parameters = (object) array(
		
		'pdf_name' => $pdf,
		'signature_type' => 'pfx',
		'signature_name' => $request['signature_name'],
		'key_name' => '',
		'signature_password' => $signature_password,
		'signature_page_option' => $request['signature_page_option'],
		'custom_page_no' => $custom_page_no,
		'x_coordinate' => $request['x_coordinate'],
		'y_coordinate' => $y_coordinate,
		'signature_visibility' => $signature_visibility, 
		'background_logo' => $background_logo,
		'doc_title' => $request['document_title'],
		'doc_subject' => $request['document_subject'],
		'doc_author' => $request['document_author'],
		'doc_producer' => $request['document_producer'],
		'doc_creator' => $request['document_creator'],
		'doc_keywords' => $request['document_keywords'],
		'reason' => $request['signature_reason'],
		'location' => $request['signature_location'],
		'contact' => ''		
		
		);	
		
		
		if($pdf_count == 0)
		{
		
		// ************** Start Multiple File Upload **************
		
		$file_list = request('file_list');
		$file_list = rtrim($file_list, '|');
		$file_list_arr = explode("|", $file_list);
		$file_list_original = '';
		$file_list_merged = '';
		
		// Edit case - Copy previously uploaded file from pdf to temp folder					
		
		try 	
		{
			if($edit == 1)
			{	
				foreach($file_list_arr as $file) 
				{
					$file = trim($file);					
					copy(config("custom.folderPdf").''.$file, config("custom.folderPdf").'temp/'.$file);					
				}
			}			
		}
		catch (\Exception $e) 
		{	
			$logsArray = array(
	         	 		'log_name'        => 'Store File Exception',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Exception : ".$e->getMessage());			
		}
		catch(\Error $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Store File Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
		} 
		catch(\Throwable $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Store File Throwable Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Throwable Error : ".$e->getMessage());
		}
		
		// End Edit case - Copy previously uploaded file from pdf to temp folder					
		
		// Loop Multiple Files
				
		$FileListLogsArray = array();
		$i = 0;
		
		foreach($file_list_arr as $file) 
		{
			$file = trim($file);
			if($edit == 0)
			{
				$file_prefix = request('file_prefix');
				$pdf = $file_prefix.'-'.$file;						
			}
			else
			{
				$pdf = $file;				
			}
			
			$parameters->pdf_name = $pdf;
			
			try 	
			{
				$MergeResult = MergeSignature($parameters);
				
			}
			catch (\Exception $e) 
			{	
				//$FileListlogsArray [$i]["file_name"]= $file;
				//$FileListlogsArray [$i]["status"]= 'Error';
				//$FileListlogsArray [$i]["description"]= $e->getMessage();
				$MergeResult['status'] = 'Failure';
				$MergeResult['description'] = $e->getMessage();
			}
			catch(\Error $e) 
			{			
				$MergeResult['status'] = 'Failure';
				$MergeResult['description'] = $e->getMessage();
			} 
			catch(\Throwable $e) 
			{			
				$MergeResult['status'] = 'Failure';
				$MergeResult['description'] = $e->getMessage();
			}
			
			if($MergeResult['status'] == "Failure")
			{	
				// unlink does not work in many cases as file is locked by process. Hence kept in temp.
				//unlink(config("custom.folderPdf").'/temp/'.$pdf);
				
				$FileListlogsArray [$i]["file_name"]= $file;
				$FileListlogsArray [$i]["status"]= 'Error';
				$FileListlogsArray [$i]["description"]= 'Signature Merge Error : '.$MergeResult['description'];				
			}
			else
			{
				// Move original file from temp to pdf folder
				rename(config("custom.folderPdf").'/temp/'.$pdf, config("custom.folderPdf").'/'.$pdf);
				$path_parts = pathinfo($pdf);
				$file_list_merged .= $path_parts['filename'] . '_signed' . '.' . $path_parts['extension'].'|';
				$file_list_original .= $pdf.'|';
				$FileListlogsArray [$i]["file_name"]= $file;
				$FileListlogsArray [$i]["status"]= 'Success';
				$FileListlogsArray [$i]["description"]= '';	
				
			}
			$i++;
		}	// End foreach	
		
		// End Loop Multiple Files
		
		$file_list_merged = rtrim($file_list_merged, '|');
		$file_list_original  = rtrim($file_list_original, '|');
		// All ok 
				
		try
		{					
			if($edit == 0)
			{
				$DigiSignDocument = DigiSign::create([
					
					'user_id'      		  => $activity_owner->id,
					'title'      		  => $request['title'],
					'pdf_original'		  => $file_list_original,
					'pdf_signed'   		  => $file_list_merged,
					'signature_type'      => "sign type",
					'signature_name' 	  => $signature_name,
					'key_name'      	  => "key name",					
					'signature_password'  => "",
					'signature_page_option' => $request['signature_page_option'],		
					'custom_page_no'      => $request['custom_page_no'],
					'x_coordinate'        => $request['x_coordinate'],
					'y_coordinate'        => $request['y_coordinate'],
					'signature_visibility' => $request['signature_visibility'],					
					'background_logo'     => $request['background_logo'],
					'document_title'     	  => $request['document_title'],
					'document_subject'      	  => $request['document_subject'],
					'document_author'      	  => $request['document_author'],
					'document_producer'        => $request['document_producer'],
					'document_creator'      	  => $request['document_creator'],
					'document_keywords'        => $request['document_keywords'],
					'signature_reason'      		  => $request['signature_reason'],
					'signature_location'      	  => $request['signature_location'],
					'merge_status'        => $MergeResult['status'],
					'merge_description'   => $MergeResult['description'],
					'pdf_count'   => $pdf_count,
					'merge_result'   => serialize($FileListlogsArray),
					]);
					
				$id_code = encrypt_string($DigiSignDocument->id);
				
				$DigiSignDocument->update(['id_code' => $id_code]);		
				
			}
			else
			{
				$id = decrypt_string($request->input('id'));
				
				$DigiSignDocument = DigiSign::find($id);
			
				if($DigiSignDocument)
				{										
					$DigiSignDocument->user_id    = $activity_owner->id;
					$DigiSignDocument->title       = $request['title'];	
					$DigiSignDocument->pdf_original      = $file_list_original;
					$DigiSignDocument->pdf_signed      = $file_list_merged;
					$DigiSignDocument->signature_type       = 'sign type';	
					$DigiSignDocument->signature_name       = $request['signature_name'];	
					$DigiSignDocument->key_name       = 'key name';	
					$DigiSignDocument->signature_password       = '';	
					$DigiSignDocument->signature_page_option       = $request['signature_page_option'];	
					$DigiSignDocument->custom_page_no       = $request['custom_page_no'];	
					$DigiSignDocument->x_coordinate       = $request['x_coordinate'];	
					$DigiSignDocument->y_coordinate       = $request['y_coordinate'];	
					$DigiSignDocument->signature_visibility       = $request['signature_visibility'];	
					$DigiSignDocument->background_logo       = $request['background_logo'];	
					$DigiSignDocument->document_title       = $request['document_title'];	
					$DigiSignDocument->document_subject       = $request['document_subject'];	
					$DigiSignDocument->document_author       = $request['document_author'];	
					$DigiSignDocument->document_producer       = $request['document_producer'];	
					$DigiSignDocument->document_creator       = $request['document_creator'];	
					$DigiSignDocument->document_keywords       = $request['document_keywords'];	
					$DigiSignDocument->signature_reason       = $request['signature_reason'];	
					$DigiSignDocument->signature_location       = $request['signature_location'];	
					$DigiSignDocument->merge_status       = $MergeResult['status'];
					$DigiSignDocument->merge_description       = $MergeResult['description'];	
					$DigiSignDocument->merge_result       = serialize($FileListlogsArray);					
					//$DigiSignDocument->updated_at      = date('Y-m-d H:i:s');
					$DigiSignDocument->save();
				}
				else
				{
					return redirect('/my-documents')->with('error', "Error : Document does not exist");								
				}				
			}							
			
		}
		catch (\Exception $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Store Exception',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Exception : ".$e->getMessage());			
		}
		catch(\Error $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Store Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
		} 
		catch(\Throwable $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Store Throwable Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Throwable Error : ".$e->getMessage());
		}
		
		// Log the activity
		
		$msg = 'Created Digital Document - '.$request['title'];		
		if($edit == 1)
		{
			$msg = 'Updated Digital Document - '.$request['title'];
		}		
		$logsArray = array(
	         	 		'log_name'        => 'Portal',
	                    'log_description' => $msg,
              			'log_type'		  => 'user',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  $DigiSignDocument->id
	         		);
	    log_activity($logsArray);
		
		// End Log the activity
		
		if($edit == 1)
		{
			$id_code = $request->input('id');
			return redirect('/success/'.$id_code)->with('success', 'Document Updated Successfully!')->with('successMessage', $FileListlogsArray );
			exit();
		}
		else
		{
			return redirect('/success/'.$id_code)->with('success', 'Signature Merge Completed')->with('successMessage', $FileListlogsArray );
			exit();
		}
		
		// ************** End Multiple File Upload **************			
		}
		
		// ************** Start Single File Upload **************			
		
		$this->validate(request(), [
            'title' => 'required',
            'signature_page_option'    => 'required', 
			'x_coordinate' => 'required',
			'y_coordinate' => 'required',
			'signature_name' => 'required',
			],
			[
				'title.required'  => 'Title field is required',				
			]		
		);
		
		// Store Uploaded File 
		
		$pdf = '';
		$pdf_signed = '';
		$pdf_old = '';
		
		try 	
		{
			if($edit == 1)
			{
				$pdf_signed = $request->input('pdf_signed');				
				$pdf = $request->input('pdf_original');
				$pdf_old = $pdf;
				
				if($request->hasFile('file'))
				{
					$file = $request->file('file');
					$destinationPath = config("custom.folderPdf").'/temp';
					
					$pdf = time()."_".$activity_owner->id."_".$file->getClientOriginalName();
					$file->move($destinationPath, $pdf);
				}
				else
				{
					// Copy previously uploaded file from pdf to temp folder					
					copy(config("custom.folderPdf").''.$pdf, config("custom.folderPdf").'temp/'.$pdf);
				}												
			}
			else
			{
				$file = $request->file('file');
				$destinationPath = config("custom.folderPdf").'/temp';
				
				if ($file) 
				{
					$pdf = time()."_".$activity_owner->id."_".$file->getClientOriginalName();
					$file->move($destinationPath, $pdf);					
				}				
			}			
						
		}
		catch (\Exception $e) 
		{	
			$logsArray = array(
	         	 		'log_name'        => 'Store File Exception',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Exception : ".$e->getMessage());			
		}
		catch(\Error $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Store File Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
		} 
		catch(\Throwable $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Store File Throwable Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Throwable Error : ".$e->getMessage());
		}
		
		// End Store Uploaded File
		
		$parameters->pdf_name = $pdf;
		
		try 	
		{
			$MergeResult = MergeSignature($parameters);
			
		}
		catch (\Exception $e) 
		{	
			$logsArray = array(
	         	 		'log_name'        => 'Merge Exception',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Exception : ".$e->getMessage());			
		}
		catch(\Error $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Merge Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
		} 
		catch(\Throwable $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Merge Throwable Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Throwable Error : ".$e->getMessage());
		}
		
		if($MergeResult['status'] == "Failure")
		{	
			// unlink does not work in many cases as file is locked by process. Hence kept in temp.
			//unlink(config("custom.folderPdf").'/temp/'.$pdf);
			
			$logsArray = array(
	         	 		'log_name'        => 'Merge Failure',
	                    'log_description' => 'Signature Merge Error : '.$MergeResult['description'],
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
		
			return redirect()->back() ->withInput()->with('error', "Signature Merge Error : ".$MergeResult['description']);			
		}
		
		// All ok 
		
		// Move original file from temp to pdf folder
		rename(config("custom.folderPdf").'/temp/'.$pdf, config("custom.folderPdf").'/'.$pdf);
		
		if($edit == 1)
		{
			if($request->hasFile('file'))
			{
				if (file_exists(config("custom.folderMergedPdf").'/'.$pdf_signed)) 
				{
					unlink(config("custom.folderMergedPdf").'/'.$pdf_signed);					
				}
				if (file_exists(config("custom.folderPdf").'/'.$pdf_old)) 
				{						
					unlink(config("custom.folderPdf").'/'.$pdf_old);
				}				
			}			
		}				

		$path_parts = pathinfo($pdf);
		$pdf_merged = $path_parts['filename'] . '_signed' . '.' . $path_parts['extension'];
				
		try
		{					
			if($edit == 0)
			{
				$DigiSignDocument = DigiSign::create([
					
					'user_id'      		  => $activity_owner->id,
					'title'      		  => $request['title'],
					'pdf_original'		  => $pdf,
					'pdf_signed'   		  => $pdf_merged,
					'signature_type'      => "sign type",
					'signature_name' 	  => $signature_name,
					'key_name'      	  => "key name",					
					'signature_password'  => "",
					'signature_page_option' => $request['signature_page_option'],		
					'custom_page_no'      => $request['custom_page_no'],
					'x_coordinate'        => $request['x_coordinate'],
					'y_coordinate'        => $request['y_coordinate'],
					'signature_visibility' => $request['signature_visibility'],					
					'background_logo'     => $request['background_logo'],
					'document_title'     	  => $request['document_title'],
					'document_subject'      	  => $request['document_subject'],
					'document_author'      	  => $request['document_author'],
					'document_producer'        => $request['document_producer'],
					'document_creator'      	  => $request['document_creator'],
					'document_keywords'        => $request['document_keywords'],
					'signature_reason'      		  => $request['signature_reason'],
					'signature_location'      	  => $request['signature_location'],
					'merge_status'        => $MergeResult['status'],
					'merge_description'   => $MergeResult['description']
					
					]);
					
				$id_code = encrypt_string($DigiSignDocument->id);
				
				$DigiSignDocument->update(['id_code' => $id_code]);		
				
			}
			else
			{
				$id = decrypt_string($request->input('id'));
				
				$DigiSignDocument = DigiSign::find($id);
			
				if($DigiSignDocument)
				{										
					$DigiSignDocument->user_id    = $activity_owner->id;
					$DigiSignDocument->title       = $request['title'];	
					$DigiSignDocument->pdf_original      = $pdf;
					$DigiSignDocument->pdf_signed      = $pdf_merged;
					$DigiSignDocument->signature_type       = 'sign type';	
					$DigiSignDocument->signature_name       = $request['signature_name'];	
					$DigiSignDocument->key_name       = 'key name';	
					$DigiSignDocument->signature_password       = '';	
					$DigiSignDocument->signature_page_option       = $request['signature_page_option'];	
					$DigiSignDocument->custom_page_no       = $request['custom_page_no'];	
					$DigiSignDocument->x_coordinate       = $request['x_coordinate'];	
					$DigiSignDocument->y_coordinate       = $request['y_coordinate'];	
					$DigiSignDocument->signature_visibility       = $request['signature_visibility'];	
					$DigiSignDocument->background_logo       = $request['background_logo'];	
					$DigiSignDocument->document_title       = $request['document_title'];	
					$DigiSignDocument->document_subject       = $request['document_subject'];	
					$DigiSignDocument->document_author       = $request['document_author'];	
					$DigiSignDocument->document_producer       = $request['document_producer'];	
					$DigiSignDocument->document_creator       = $request['document_creator'];	
					$DigiSignDocument->document_keywords       = $request['document_keywords'];	
					$DigiSignDocument->signature_reason       = $request['signature_reason'];	
					$DigiSignDocument->signature_location       = $request['signature_location'];	
					$DigiSignDocument->merge_status       = $MergeResult['status'];
					$DigiSignDocument->merge_description       = $MergeResult['description'];					
					//$DigiSignDocument->updated_at      = date('Y-m-d H:i:s');
					$DigiSignDocument->save();
				}
				else
				{
					return redirect('/my-documents')->with('error', "Error : Document does not exist");								
				}				
			}
		}
		catch (\Exception $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Store Exception',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Exception : ".$e->getMessage());			
		}
		catch(\Error $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Store Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Error : ".$e->getMessage());
		} 
		catch(\Throwable $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Store Throwable Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			return redirect()->back() ->withInput()->with('error', "Throwable Error : ".$e->getMessage());
		}
		
		$msg = 'Created Digital Document - '.$request['title'];
		
		if($edit == 1)
		{
			$msg = 'Updated Digital Document - '.$request['title'];
		}
		
		$logsArray = array(
	         	 		'log_name'        => 'Portal',
	                    'log_description' => $msg,
              			'log_type'		  => 'user',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  $DigiSignDocument->id
	         		);

	    log_activity($logsArray);
				
		if($edit == 1)
		{
			$id_code = $request->input('id');
			return redirect('/success/'.$id_code)->with('success', 'Document Updated Successfully!');
			
		}
		else
		{
			return redirect('/success/'.$id_code)->with('success', 'e-Signed Document Created Successfully!');
		}
		
    }
	
	public function downloadDocument(Request $request)
	{		
		$activity_owner = auth()->user();
		
		$type = $request->segment(2);
		$id = $request->id;		
		$id = decrypt_string($id);
		$filepath = "";
		
		try 	
		{
			$file = DB::table('digital_documents')
					  ->where('id', '=', $id)					 
					  ->select('pdf_count','pdf_original','pdf_signed')->first();
			
			$pdf_count = $file->pdf_count;
			
			if($type == 'signed')
			{
				$pdf = $file->pdf_signed;
				$filepath = config('custom.folderMergedPdf').$pdf;
			}
			else
			{
				$pdf = $file->pdf_original;
				$filepath = config('custom.folderPdf').$pdf;
			}
		
		}
		catch (\Exception $e) 
		{			
			$logsArray = array(
	         	 		'log_name'        => 'Download Exception',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			//echo $e->getMessage();
		}
		catch(\Error $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Download Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			//echo $e->getMessage();
		} 
		catch(\Throwable $e) 
		{
			$logsArray = array(
	         	 		'log_name'        => 'Download Throwable Error',
	                    'log_description' => $e->getMessage(),
              			'log_type'		  => 'error',
	                    'action_by'       =>  $activity_owner->id,
	                    'action_on'		  =>  0
	         		);

			log_activity($logsArray);
			
			//echo $e->getMessage();
		}
				
		$fileServer = config('custom.file_server');
		
		if ($fileServer == "remote")
		{
			// development pending
			
			$fileURL = config('custom.dms_url').'pdf/'.$file;
			$cURL = curl_init($fileURL);
			curl_setopt_array($cURL, [
				CURLOPT_RETURNTRANSFER => 1,
				CURLOPT_FILE           => fopen("uploads/temp/$file", "w+"),
				CURLOPT_USERAGENT      => $_SERVER["HTTP_USER_AGENT"]
			]);

			$data = curl_exec($cURL);
			curl_close($cURL);
			$filepath = "uploads/temp/" . $file;			
		}

		// Process download
		if($pdf_count == 1)
		{
			if(file_exists($filepath)) 
			{
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
				header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
				header('Expires: 0');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');
				header('Content-Length: ' . filesize($filepath));
				flush(); // Flush system output buffer
				readfile($filepath);

				if ($fileServer == "remote")
				{
					// Delete temp file
					unlink($filepath);
				}
				die();
			} 
			else 
			{
				//http_response_code(404);
				abort(404,'Page not found');
				die();
			}		
			die("Invalid file name!");		
		}
		else
		{
			if($type == 'signed')
			{					
				$filepath = config('custom.folderMergedPdf');
				$zipname = time().'_signed_pdf.zip';
			}
			else
			{					
				$filepath = config('custom.folderPdf');	
				$zipname = time().'_original_pdf.zip';
			}
			
			$file_list_arr = explode("|", $pdf);
			
			$files = array();
			foreach($file_list_arr as $PdfFile) 
			{				
				array_push($files,$filepath.$PdfFile);
			}
									
			//$files = array('uploads/','uploads/1628661226-sample 03.pdf','uploads/1628661227-sample 04.pdf');
			
			$zip = new ZipArchive;
			$zip->open($zipname, ZipArchive::CREATE);
			foreach ($files as $fileZip) {
			  $zip->addFile($fileZip);
			  //echo $fileZip;
			  //echo '<br>';
			}
			$zip->close();
			
			///Then download the zipped file.
			header('Content-Type: application/zip');
			header('Content-disposition: attachment; filename='.$zipname);
			header('Content-Length: ' . filesize($zipname));
			readfile($zipname);
			if (file_exists($zipname)) 
			{
				unlink($zipname);
			}
		}
		
	}
	
	public function exportData(Request $request)
    {	
		$user = auth()->user();
		$user_ype = $user->user_type;
		
		$digital_documents = DB::table('digital_documents');
						
		if($user_ype == "front")
		{
			$digital_documents->where('user_id', auth()->user()->id);
				
		}
		
		$digital_documents->select('digital_documents.*');							
		$digital_documents->orderBy('digital_documents.created_at', 'desc');
						
		try 
		{			
			$documents = $digital_documents->get()->toArray();			
			 $documents_array[] = array('Record Unique ID', 'Reference Title','Signature Reason','Location','Created at');
			 foreach($documents as $document)
			 {
			  $documents_array[] = array(
			   'Record Unique ID'  => $document->id,
			   'Reference Title'    => $document->title,
			   'Signature Reason'   => $document->signature_reason,
			   'Location'    => $document->signature_location,
			   'Created at'   => $document->created_at,			   
			  );
			 }
			 
			$filename = "digital_documents_data_" . date('Y-m-d') . ".csv";
			 
			header("Content-type: text/csv");
			header("Content-Disposition: attachment; filename=$filename");
			header("Pragma: no-cache");
			header("Expires: 0");

			$output = fopen("php://output", "w");
			foreach ($documents_array as $row) {
				fputcsv($output, $row);
			}
			fclose($output);
			
			exit();

		}
		catch (\Exception $e) 
		{			
			echo $e->getMessage();
			exit();
		}

    }
		
    public function editDocument($id)
    {	
		$id = decrypt_string($id);			
		$document  = DigiSign::find($id);
		$signatures = DB::table('signatures')->get();		
		
		if($document)
		{						  
			return view('digisign.document-edit', compact('document','signatures'));			
		}
		else
		{
			return redirect('/my-documents')->with('error', 'Document does not exist!');
		}
		
    }
	
}