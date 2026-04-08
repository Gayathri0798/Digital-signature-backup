<?php

    ini_set("soap.wsdl_cache_enabled", "0");
	
	date_default_timezone_set('Asia/Kolkata');	
	require_once('../../app/Helpers/DigiSignLibrary/LuxxPDF/Autoload.php');	
	require ('../../vendor/autoload.php');
	
	$wsdlUrl = __DIR__ . '/Signature.wsdl';
	
	define('DB_SERVER', '127.0.0.1');
	define('DB_USER', 'dbadmin');
	define('DB_PASSWORD', 'DB@12345');
	define('DB_NAME', 'digisign_qa_logs');
	define('DB_MASTER_NAME', 'digisign_qa');	
	define('FILE_SERVER', 'local'); // remote / local / NFS / binary
	define('TIMESTAMPSERVICE', '0'); // 1 is ON. Public Internet Access Required
	
	define('CLIENT_ID', 4);
	define('SIGNATURE_LOGO_OPACITY', .7);
	
	// No configurable part below except AUTO Position feature
	
    class Server{

        protected $class_name = '';
				
        public function __construct($class_name)
        {
            $this->class_name = $class_name;			
        }
		
        public function AuthHeader($Header)
        {			
			//if($Header->username == 'foo' && $Header->password == 'bar')
            //   $this->authenticated = true;
        }

        public function log($method_name,$data)
        {
            $filename = 'logs/'.date("Y-m-d").'-log.txt';
            $handle = fopen($filename, 'a+');
            fwrite($handle, date("l dS of F Y h:i:s A").' - '.$_SERVER['REMOTE_ADDR']."\r\n".$method_name."\r\n".print_r($data,true));
            fclose($handle);			
        }

        public function __call($method_name, $parameters)
        {	
			if($_SERVER['PHP_AUTH_USER'] == 'digisign' && $_SERVER['PHP_AUTH_PW'] == 'PRMs@p0821')
			{
				$this->log($method_name,$parameters); //  log
			}
			else
			{
				//http_response_code(401);
				header('WWW-Authenticate: Basic realm="Digital Signature Authentication"');
				header("HTTP/1.1 401 Unauthorized");
				echo '401 Unauthorized';
				exit;
			}
			
			if(!method_exists($this->class_name, $method_name )) return 'Method '.$method_name.' not found'; // methot exist check
            return call_user_func_array(array($this->class_name, $method_name ), $parameters); //call method
        }
    }

    class Signature {
        public function DigitalSignature ($parameters)
        {  
			$pdf_base64_signed = 'NA';
			
			try 	
			{
				$message = self::ProcessFiles($parameters);	
				// comment above line & uncomment below to test only API consume part without signature merge
				//$status         = 'Test Message';
                //$description    = "Test Message Description ";				
				//return ['status' => $status, 'description' => $description, 'pdf_base64_signed' => '123'];
			}
			catch (\Exception $e) 
			{				
				$status = 'F';
				$description = $e->getMessage();
				return self::DigitalSignatureResponse($status, $description, $pdf_base64_signed, $parameters);
			}
			catch(\Error $e) 
			{	
				$status = 'F';
				$description = $e->getMessage();
				return self::DigitalSignatureResponse($status, $description, $pdf_base64_signed, $parameters);
			} 
			catch(\Throwable $e) 
			{			
				$status = 'F';
				$description = $e->getMessage();
				return self::DigitalSignatureResponse($status, $description, $pdf_base64_signed, $parameters);
			}
			
			$status = $message['status'];
			$description = $message['description'];			
			
			if (array_key_exists("pdf_base64_signed",$message))
			{
				$pdf_base64_signed = $message['pdf_base64_signed'];
			}

			// Do not store pdf content in log database
			unset($parameters->pdf_base64);
						
			if($status == 'Success')
			{
				$status = 'S';
			}
			else if($status == 'Failure')
			{
				$status = 'F';
			}
			else if($status == 'inputValidationError')
			{
				$status = 'V';
			}
			
            return self::DigitalSignatureResponse($status, $description, $pdf_base64_signed, $parameters);
        }

        public function DigitalSignatureResponse ($status, $description, $pdf_base64_signed, $parameters)
        {            
			// Insert log in Database			
			
			// Create connection
			$conn = new mysqli(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
			// Check connection
			if ($conn->connect_error) 
			{
			  $description = $conn->connect_error;
			}
			
			$log_name = 'SAP';
			$log_description = $description;
			$log_type = 'api';
			$action_by = '0';
			$action_on = '0';
			$ip_address = $_SERVER['REMOTE_ADDR'];			
			$parameters_str = serialize($parameters);
			
			if($status == 'F' || $status == 'V')
			{
				$log_type = 'error';
				$log_name = 'Merge Error';					
				$log_description = $log_name. ' : '.$description;
				if($status == 'V')
				{
					$log_name = 'Validation Error';
					$log_description = 'Input Validation Error : '.$description;
				}			
			}
			else if($status == 'S')
			{
				$log_description = 'Success : '.$description;
				
				/*
				// For PHV
				if(strlen($parameters->key_name) > 500 )
				{
					$log_description = "Signature merged successfully for file : " .$parameters->pdf_name;
					$parameters_str = '';				
				}
				else if(trim(strtolower($parameters->key_name == 'signed_pdf')) )
				{
					$log_description = 'Base64 string of signed pdf sent successfully for file - '.$parameters->pdf_name;
					$parameters_str = '';				
				}
				*/
			}
			
			$sql = "INSERT INTO activity_logs 
			(log_name,log_description,log_type,log_parameters,action_by ,action_on,ip_address)
			VALUES ('$log_name','$log_description','$log_type','$parameters_str', '$action_by','$action_on','$ip_address')";

			if ($conn->query($sql) === TRUE) 
			{
			  //echo "New record created successfully";
			} else 
			{
			  //$description = $conn->error.' - '.$sql;			  
			}
			
			$conn->close();
			
			return ['status' => $status, 'description' => $description, 'pdf_base64_signed' => $pdf_base64_signed];
        }
		
		
		public function ProcessFiles($parameters)
		{			
			$fileServer  = FILE_SERVER;
			$folderPdf       = 'pdf/';
			$folderCert      = '../pdf_signature/';
			$folderKey       = '../pdf_signature/';
			$pathforpdfstore = "pdf_merged/";
			
			$Pdf       = trim($parameters->pdf_name);			
            $sign_type = strtolower($parameters->signature_type);
            $signature = strtolower(trim($parameters->signature_name));
            $key       = trim($parameters->key_name);
            $sign_pass = trim($parameters->signature_password);
			$PdfBase64 = trim($parameters->pdf_base64);
			$page_count = trim($parameters->pdf_page_count);
						
			if($signature == 'emudra.pfx')
			{
				//$sign_pass = 'emudhra';
			}
			
			// Get Signature Password from DB - EY 10 Aug 2021. Already in Try-Catch.
			
			$conn = new mysqli(DB_SERVER, DB_USER, DB_PASSWORD, DB_MASTER_NAME);						
			$query = "SELECT signature_password FROM signatures WHERE signature_file_name =?";
			$stmt = $conn->prepare($query);
			$stmt->bind_param("s", $signature);
			$stmt->execute();
			$result = $stmt->get_result();
			
			if($result->num_rows > 0)
			{
				$sign_pass = $result->fetch_row()[0] ?? false;	
				$ciphering = "BF-CBC";		
				$options = 0; 
				$iv_length = openssl_cipher_iv_length($ciphering);		
				$encryption_iv = "veNdoR20"; // 8 bytes secret salt 
				$encryption_key = openssl_digest($encryption_iv, 'MD5', TRUE); 			
				$sign_pass = openssl_decrypt ($sign_pass, $ciphering,$encryption_key, $options, $encryption_iv);				
			}
			else
			{
				$status         = 'inputValidationError';
                $description    = "Signature file - ".$signature." not found on server. Please rechek the name.";
				return $message = array('status'  => $status, 'description' => $description);
			}			
				
            $page_no   = $parameters->signature_page_option;
            $custom_pg = $parameters->custom_page_no;
			
			/* discarded 06 Sep 2021			
			$page_arr = explode('/', $custom_pg); // SAP can send value as 3/5 where 5 is total page count 
			$custom_pg = $page_arr[0];
			if(!empty($page_arr[1]))
			{
				$page_count = $page_arr[1];
			}
			*/			
			
			// Special Case for C 1
			if(CLIENT_ID == 1 && $key == 'AUTO')
			{				
				$page_no = 'AUTO';
				$custom_pg = 1;
			}			
            
			$x_cor     = $parameters->x_coordinate;
            $y_cor     = $parameters->y_coordinate;
				
			if($page_no == 'AUTO')
			{
				$x_cor     = 1;
				$y_cor     = 1;			
			}
			
			$firstCharacter = substr($y_cor, 0, 1);
			
			if($firstCharacter != '-')
			{
				$y_cor = '-'.$y_cor;
			}
			
            $bglogo    = strtolower($parameters->background_logo); 

			//Edit Pdf metadata
			$docTitle    = $parameters->doc_title; 
			$docSubject  = $parameters->doc_subject; 
			$docAuthor   = $parameters->doc_author; 
			$docProducer = $parameters->doc_producer; 
			$docCreator  = $parameters->doc_creator; 
			$docKeywords = $parameters->doc_keywords; 

			//Edit Sinature Metadata
            $reason    = $parameters->reason; 
            $location  = $parameters->location; 
            $contact   = $parameters->contact; 
			
			// Custom Settings
			$signature_box_width = 220;
			$signature_box_height = 50;	
				
			if(CLIENT_ID == 2)
			{				
				$signature_box_width = 190;
				$signature_box_height = 42;
			}
			else if(CLIENT_ID == 4)
			{				
				$signature_box_width = 145;
				$signature_box_height = 35;
				
				$output_type = strtolower(substr($Pdf, 0, 5));
				
				if($output_type == 'zds6_')
				{
					$signature_box_width = 135;
					$signature_box_height = 25;				
				}
				
			}
			
			// Special Case for PHV
			if(CLIENT_ID == 3)
			{
				$PdfBase64 = $key;
				
				if($fileServer == 'binary' && $key == 'signed_pdf')
				{
					if(!file_exists($pathforpdfstore.$Pdf))
					{
						$status         =  "Failure";
						$description    = "PDF file not found on server - ".$Pdf;
						return $message = array('status'  => $status, 'description' => $description);							
					}
					else
					{
						// Convert signed pdf to base64 & send as response
						$pdf_content_b64 = chunk_split(base64_encode(file_get_contents($pathforpdfstore.$Pdf)));
						$description = $pdf_content_b64;					
						$status         =  'Success';				
						return $message = array('status'  => $status, 'description' => $description);					
					}
				}
			}
			// End Special Case for PHV
			
            if(empty($Pdf) || $Pdf == '' || $Pdf == '?') {
					$status         = 'inputValidationError';
					$description    = "pdf_name is required";
					return $message = array('status'  => $status, 'description' => $description);
            }else if(empty($sign_type) || $sign_type == '' || $sign_type == '?') {
					$status         = 'inputValidationError';
					$description    = "Signature Type is required";
					return $message = array('status'  => $status, 'description' => $description);
            }else if(empty($signature) || $signature == '' || $signature == '?') {
                    $status         = 'inputValidationError';
                    $description    = "signature_name is required";
					return $message = array('status'  => $status, 'description' => $description);
            }else if(empty($page_no) || $page_no == '' || $page_no == '?') {
                    $status         = 'inputValidationError';
                    $description    = "signature_page_option is required";
					return $message = array('status'  => $status, 'description' => $description);
            }else if(empty($x_cor) || $x_cor == '' || $x_cor == '?') {
                    $status         = 'inputValidationError';
                    $description    = "x_coordinate is required";
					return $message = array('status'  => $status, 'description' => $description);
            }else if(empty($y_cor) || $y_cor == '' || $y_cor == '?') {
                    $status         = 'inputValidationError';
                    $description    = "y_coordinate is required";
					return $message = array('status'  => $status, 'description' => $description);
            }
			else if(!is_numeric($page_count) || $page_count < 1)
			{
				$status         = 'inputValidationError';
				$description    = "Invalid page_count ";
				return $message = array('status'  => $status, 'description' => $description);
			}
			else 
			{ 

			// Extra Validations
			
			$extPdf = pathinfo($Pdf, PATHINFO_EXTENSION);
			if(strlen(trim($Pdf)) < 5)
			{
				$status         = 'inputValidationError';
                $description    = "Invalid PDF file name - ".$Pdf;
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			if(strtolower($extPdf) != 'pdf')
			{
				$status         = 'inputValidationError';
                $description    = "Invalid PDF file name - ".$Pdf;
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			if($sign_type != 'crt' && $sign_type != 'pfx' && $sign_type != 'pem' )
			{
				$status         = 'inputValidationError';
                $description    = "Invalid signature_type";
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			$extCert = pathinfo($signature, PATHINFO_EXTENSION);
			
			if($sign_type == 'crt')
			{				
				if(strtolower($extCert) != 'crt')
				{
					$status         = 'inputValidationError';
					$description    = "Invalid signature_name for crt";
					return $message = array('status'  => $status, 'description' => $description);
				}				
			}
			else if($sign_type == 'pfx')
			{				
				if(strtolower($extCert) != 'pfx')
				{
					$status         = 'inputValidationError';
					$description    = "Invalid signature_name for pfx";
					return $message = array('status'  => $status, 'description' => $description);
				}				
			}
			else if($sign_type == 'pem')
			{				
				if(strtolower($extCert) != 'pem')
				{
					$status         = 'inputValidationError';
					$description    = "Invalid signature_name for pem";
					return $message = array('status'  => $status, 'description' => $description);
				}				
			}	
			
			if($page_no != 'F' && $page_no != 'L' && $page_no != 'ALL' && $page_no != 'CUSTOM' && $page_no != 'AUTO')
			{
				$status         = 'inputValidationError';
                $description    = "Invalid signature_page_option. Allowed options are F/L/ALL/CUSTOM ";
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			if($page_no == 'CUSTOM')
			{
				if(!is_numeric($custom_pg) || $custom_pg < 1)
				{
					$status         = 'inputValidationError';
					$description    = "Invalid custom_page_no";
					return $message = array('status'  => $status, 'description' => $description);
				}				
			}
			else
			{
				$custom_pg = 0;
			}
			
			if(!is_numeric($x_cor))
			{
				$status         = 'inputValidationError';
				$description    = "Invalid x_coordinate";
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			if(!is_numeric($y_cor))
			{
				$status         = 'inputValidationError';
				$description    = "Invalid y_coordinate";
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			if($bglogo != 'yes' && $bglogo != 'no')
			{
				$status         = 'inputValidationError';
                $description    = "Invalid background_logo value. Allowed options are Yes/No";
				return $message = array('status'  => $status, 'description' => $description);
			}
			
			// End Extra Validations 
						
			
			// File Server Set Up
			
			if($fileServer == 'NFS')
			{			
				//e.g. : <pdf_name>/E01_125/pdf/test.pdf</pdf_name>, <pdf_name>/Q01_100/pdf/test.pdf</pdf_name> etc.
				
				$PdfNFS       = $Pdf;
				$Pdf = substr($PdfNFS, strrpos($PdfNFS, '/') + 1);
				$FolderNFS = str_replace($Pdf,"",$PdfNFS);
				$folderPdf       = '../../../../../../sap-shared'.$FolderNFS;				
				$pathforpdfstore = $folderPdf.'../pdf_merged/';				
			}
			else if($fileServer == 'binary')
			{				
				if(strlen($PdfBase64) > 3)
				{
					try 	
					{						
						$pdf_decoded = base64_decode ($PdfBase64);
						//Write data back to pdf file
						$pdfNew = fopen ($folderPdf.$Pdf,'w');
						fwrite ($pdfNew,$pdf_decoded);
						//close output file
						fclose ($pdfNew);
						
						// Check if pdf is corrupted
					
						$fileLocalPdf = $folderPdf . $Pdf;			
						
						$fileTocheck = file($fileLocalPdf);
						$endfile= trim($fileTocheck[count($fileTocheck) - 1]);
						$n="%%EOF";	
						if ($endfile === $n) 
						{
							//echo "good";
						} else 
						{
							//echo "corrupted";
							$status         =  "Failure";
							$description    = "Invalid Base64 string provided for file - ".$Pdf;
							return $message = array('status'  => $status, 'description' => $description);							
						}				
						
					}
					catch (\Exception $e) 
					{				
						$status         =  'Failure';
						$description    = "Invalid Base64 string provided for file - ".$Pdf;
						return $message = array('status'  => $status, 'description' => $description);					
					
					}
					catch(\Error $e) 
					{	
						$status         =  'Failure';
						$description    = "Invalid Base64 string provided for file - ".$Pdf;
						return $message = array('status'  => $status, 'description' => $description);					
						
					} 
					catch(\Throwable $e) 
					{			
						$status         =  'Failure';
						$description    = "Invalid Base64 string provided for file - ".$Pdf;
						return $message = array('status'  => $status, 'description' => $description);					
					}
										
				}
				else
				{
					$status         =  'Failure';
					$description    = "Invalid Base64 string provided for file - ".$Pdf;
					return $message = array('status'  => $status, 'description' => $description);					
					
				}
			}
			
			// End File Server Set Ups
			
			
                if($fileServer == "local")
				{
                	$ip = "";
					$user = "";
					$password = "";
					$remoteBasePath = "";

                }
				else if ($fileServer == "remote") 
				{
                	$ip = "10.178.235.14";
					$user = "eyftpuser";
					$password = "HIKftp@123";
					$remoteBasePath = "/";
                }
				
				$keyFile = 0;
				
				if(!empty($key) && $key != '' && $key != '?') 
				{
					//$keyFile = 1; // Key file will never be on remote server
				}
					
				if ($fileServer == "remote") 
				{
					$ftpConn = ftp_ssl_connect($ip);
					$login = ftp_login($ftpConn,$user,$password);
					
					if ((!$ftpConn) || (!$login)) 
					{
						$status         =  "Failure";
						$description    = "Login Failed";
						return $message = array('status'  => $status, 'description' => $description);					
					}
					else
					{
						ftp_pasv($ftpConn, true);
						
						/*
						// For testing only
						$status         =  "Success";
						$description    = "Login OK";
						return $message = array('status'  => $status, 'description' => $description);
						*/
					}
				}
														
				// Pull files from Remote Server to Local Disk if applicable
								
				$fileLocalPdf = $folderPdf . $Pdf;			
				
				if ($fileServer == "remote")
				{
					$fileRemotePdf = $remoteBasePath .$folderPdf. $Pdf;
					
					if (!ftp_get($ftpConn, $fileLocalPdf, $fileRemotePdf, FTP_ASCII))  
					{
						$status         =  "Failure";
						$description    = "PDF file not found on remote server";
						return $message = array('status'  => $status, 'description' => $description);						
					}					
				}
				
				if(!file_exists($fileLocalPdf))
				{
					$status         =  "Failure";
					$description    = "PDF file not found on server";
					return $message = array('status'  => $status, 'description' => $description);							
				}
								
				//$fileRemoteCert = $remoteBasePath .$folderCert. $signature; // certificate will never be on remote
				$fileLocalCert = $folderCert . $signature;			
				
				if ($fileServer == "remote")
				{
					/*
					if(!$connection->get($fileRemoteCert, $fileLocalCert))
					{
						unlink($fileLocalPdf);			
						$status         =  "Failure";
						$description    = "Signature file not found on remote server";
						return $message = array('status'  => $status, 'description' => $description);
					}
					*/
				}	
				
				if(!file_exists($fileLocalCert))
				{
					//unlink($fileLocalPdf);
					$status         =  "Failure";
					$description    = "Signature file not found on local server";
					return $message = array('status'  => $status, 'description' => $description);							
				}			
										
				if($keyFile == 1) // set to 0
				{						
					$fileLocalKey   = $folderKey . $key;	
					$fileRemoteKey = $remoteBasePath .$folderKey. $key;
					
					if ($fileServer == "remote")
					{
						if(!$connection->get($fileRemoteKey, $fileLocalKey))
						{		
							unlink($fileLocalPdf);			
							unlink($fileLocalCert);
							
							$status         =  "Failure";
							$description    = "Signature Key file not found on remote server";
							return $message = array('status'  => $status, 'description' => $description);
						}
					}
					
					if(!file_exists($fileLocalKey))
					{
						//unlink($fileLocalPdf);
						//unlink($fileLocalCert);
						$status         =  "Failure";
						$description    = "Signature Key file not found on local server";
						return $message = array('status'  => $status, 'description' => $description);							
					}						
				}
				
				// End Pull files from Remote Server to Local Disk
				
				// AUTO Position feature - Get X & Y cords dynamically 
				
				if($page_no == 'AUTO')
				{
					$parser = new \Smalot\PdfParser\Parser();
					$pdf = $parser->parseFile($fileLocalPdf);
					
					$pages = $pdf->getPages();
					
					$page_count = count($pages);
					$page_number = 0;
					
					// Default Values
					$search_text = 'NO-AUTO-SET'; // == is case sensitive
					$x_cor_left_margin = 0;
					$x_cor_right_margin = 0;
					$y_cor_top_margin = 0;
					$y_cor_bottom_margin = 0;					
					$page_height = 792;
					
					$AutoSignArray = array();
					$AutoSignMultiPage = 0;
					
					if(CLIENT_ID == 1)
					{
						$search_text = 'Authorised Signatory';
						$x_cor_left_margin = 70;
						$x_cor_right_margin = 40;
						$y_cor_top_margin = 0;
						$y_cor_bottom_margin = 65;					
						$page_height = 842;
					}
					else if(CLIENT_ID == 2)
					{
						$search_text = 'AUTHORISED SIGNATORY';
						$x_cor_left_margin = 0;
						$x_cor_right_margin = 40;
						$y_cor_top_margin = 0;
						$y_cor_bottom_margin = 0;					
						$page_height = 792;
					}
					else if(CLIENT_ID == 3)
					{
						$search_text = 'SIGNATORY';						
						$x_cor_left_margin = 0;
						$x_cor_right_margin = 115;
						$y_cor_top_margin = 0;
						$y_cor_bottom_margin = 90;					
						$page_height = 595;
						
						$output_type = strtolower(substr($Pdf, 0, 5));
						
						if($output_type == 'zbaf_')
						{
							$search_text = 'Authorised Signatory';						
							$x_cor_left_margin = 0;
							$x_cor_right_margin = 105;
							$y_cor_top_margin = 0;
							$y_cor_bottom_margin = 80;					
							$page_height = 595;
						}
						else if($output_type == 'zm92_')
						{
							$search_text = 'AUTHORIZED SIGNATORY';						
							$x_cor_left_margin = 260;
							$x_cor_right_margin = 0;
							$y_cor_top_margin = 0;
							$y_cor_bottom_margin = 45;					
							$page_height = 842;
						}
						else if($output_type == 'zrdj_')
						{
							$search_text = 'Authorised Signatory';						
							$x_cor_left_margin = 0;
							$x_cor_right_margin = 115;
							$y_cor_top_margin = 0;
							$y_cor_bottom_margin = 90;					
							$page_height = 595;
						}
					}
					else if(CLIENT_ID == 4)
					{
						$search_text = 'SIGNATORY';						
						$x_cor_left_margin = 0;
						$x_cor_right_margin = 115;
						$y_cor_top_margin = 0;
						$y_cor_bottom_margin = 90;					
						$page_height = 595;
						
						$output_type = strtolower(substr($Pdf, 0, 5));
						
						if($output_type == 'zed3_')
						{
							$search_text = 'For PGP GLASS PRIVATE';						
							$x_cor_left_margin = 0;
							$x_cor_right_margin = 6;
							$y_cor_top_margin = 7;
							$y_cor_bottom_margin = 0;					
							$page_height = 842;
						}
						
					}
					
					foreach ($pages as $page)
					{			
						$page_number++;
						$AutoSignArray[$page_number]["x_cord"]= 0;
						$AutoSignArray[$page_number]["y_cord"]= 0;
						
						//echo '<br>================= Page No.'.$page_number.'=================<br>';
						$dataTm = $page->getDataTm();
						//echo("<pre>");
						//print_r($dataTm);
						//echo("</pre>");
						foreach ($dataTm as $value) 
						{
							$text = trim($value[1]);
							//if($text == $search_text)
							if(strpos($text, $search_text) !== false) 
							{
								//echo 'Text Found. X = '.$value[0][4].' Y = '.$value[0][5].'<br>';
								$x_cor     = $value[0][4];
								$y_cor     = $value[0][5];
								$x_cor = $x_cor - $x_cor_right_margin + $x_cor_left_margin;
								$y_cor = $page_height - $y_cor + $y_cor_top_margin - $y_cor_bottom_margin;
								$y_cor = '-'.$y_cor;
								
								$AutoSignArray [$page_number]["x_cord"]= $x_cor;
								$AutoSignArray [$page_number]["y_cord"]= $y_cor;						
								$AutoSignMultiPage++;
								$custom_pg = $page_number;
								$page_no == 'CUSTOM'; // AUTO is sub-version of CUSTOM only
								
								//$status         =  $output_type;
								//$description    = 'Text Found. X = '.$x_cor.' Y = '.$y_cor;
								//return $message = array('status'  => $status, 'description' => $description);								
							}
						}						
					}
					
					if($x_cor == 1 || $y_cor == 1)
					{
						$status         =  "F";
						$description    = 'Signature position not found in PDF file for text - '.$search_text;
						return $message = array('status'  => $status, 'description' => $description);							
					}
					
					if($AutoSignMultiPage > 1)
					{
						$page_no = 'ALL'; // AUTO is modified for ALL pages // 27 Sep 2021												
					}				
					
				}
				
				// End Get X & Y cords dynamically 
					
					
				// Merge Digital Signaure function here	
				
				// Test Merge

$errorrow    = ""; // Error Message

//$name        = pathinfo($Pdf, PATHINFO_FILENAME)."_signed_".date("Y-m-d H-i-s"); //Name of generated pdf; 	
$name        = pathinfo($Pdf, PATHINFO_FILENAME); 	

$xcord       = $x_cor; //"200";
$ycord       = $y_cor ;//"-600";
//$optsign     = "ladderk"; // [ If PFX 'cbladderk' | if crt/key combo then 'ladderk' | if pem/pem combo 'bladderk'] If PFX then Key file is not required 

/***** Page number input pass to configurable changes ***/
if($sign_type == 'pfx'){
		$optsign = "cbladderk";
}else if($sign_type == 'crt'){
		$optsign = "ladderk";
}else if($sign_type == 'pem'){
		$optsign = "bladderk";
}
//$optsign = "cbladderk";

$pfxpassword = $sign_pass; //"orange"; //$pfxpassword; //If the signature file has a password [By default it is blank
$optradio    = ""; // This option checks if signature is to be Affixed in the Pdf at a Particular location or just attached to the SIgnature Panel [Be default Signature will get placed at coordinates defined and if you want to attach to only the Panel use  "bladder"
$optup       = "";
//$optpage     = $page_no; //'allpages'; // pageone [First Page] | pageall[Specific Page] | pagelast[Last Page] | allpages[All pages] [Option to choose page numbers]
/***** Page number input pass to configurable changes ***/
if($page_no == 'F'){
		$optpage = "pageone";
}else if($page_no == 'L'){
		$optpage = "pagelast";
}else if($page_no == 'ALL'){
		$optpage = "allpages";
}else if($page_no == 'CUSTOM'){
		$optpage = "pageall";
}

$pno         = $custom_pg; //0;
//$backlogo  = 'backlogou'; // If you want attach a background logo to a signature put value "backlogou"  else put "bbacklogou"

/***** Background logo input pass to configurable changes ***/
if($bglogo == 'yes'){
	$backlogo  = 'backlogou';
}else{
	$backlogo  = 'bbacklogou';
}

$backlogourl = '../logo.pdf'; //Location for the Background PDF File Template

//Edit Pdf metadata
/*$docTitle    = 'aaaa';//$docuTitle;
$docSubject  = 'bbbb';//$docuSubject;
$docAuthor   = 'cccc';//$docuAuthor;
$docProducer = 'dddd';//$docuProducer;
$docCreator  = 'ffff';//$docuCreator;
$docKeywords = 'ggggg';//$docuKeywords;*/

//Edit Sinature Metadata
/*$reason      = "testreason";
$location    = "location";
$thecontact  = "0123456789";*/


/****** No configurable part below *******/

$myurl           = $folderPdf.$Pdf;
$myurlc          = $folderCert.$signature;
$myurlk          = $folderKey.$key;

$suserPassword   = ''; // ?? unused
$optupdf         = ''; // ?? unused. for file upload option file / url = ladderup / bladderup
$backfont        = 'backfontu';//$backfont ;// If you want attach a background logo to a signature put value "backfontu"  else put "bbackfontu"
$backfonturl     = '\fonts\Raleway\static\Raleway-MediumItalic.ttf';


// create a Http writer
$writer          = new LuxxPDF_Core_Writer_File($pathforpdfstore.$name.'.pdf');

//$thtcount=countPages($myurl); // Count page number in a Pdf. Does not work in some cases. Get count from SAP in such cases
$pdftext         = file_get_contents($myurl);
$thtcount        = preg_match_all("/\/Page\W/", $pdftext, $dummy);
$thypage         = $thtcount;

if($page_count != 0 && $page_count != '') // count from SAP
{
	$thypage = $thtcount = $page_count;
}
														
if($thypage == 1)
{	
	$optpage = "pageone"; // 05 March 2020  EY
}
	
if($optpage == "pageone")
{
	$pno = 1;
}
else if($optpage == "pageall")
{
	$pno = $pno ;		
}
else if($optpage == "pagelast")
{
	$pno = $thypage;
}

if($optpage == "allpages")
{
	//$myurlc = $signature; 
	if($optsign == "cbladderk")
	{
	}
	else
	{
		//$myurlk = $key; 
	}

$finaleWriter = $writer;

// create the main reader
$reader       = new LuxxPDF_Core_Reader_File($myurl);

//$signatureCount = 4;

if($optsign == "ladderk")
{
for ($i = 1; $i <= $thypage; $i++) {
    // if it is the last signature, read from the previous writer and output to the final writer
    if ($i == $thypage) {
        $reader = new LuxxPDF_Core_Reader_String($writer);
        $writer = $finaleWriter;
    // it its a not the first and not the last signature read from the previous writer and create a new one
    } elseif ($i != 1) {
        $reader = new LuxxPDF_Core_Reader_String($writer);
        $writer = new LuxxPDF_Core_Writer_String();
    // the first signature should read from the main reader and write to the temporary string writer
    } else {
        $writer = new LuxxPDF_Core_Writer_String();
    }

    // create a document instance
    $document = LuxxPDF_Core_Document::load($reader, $writer);
	

// get the info helper object
$info = $document->getInfo();

// We want to update the XMP metadata package automatically
$info->setSyncMetadata();

// Set some info properties
$info->setTitle($docTitle);
$info->setSubject($docSubject);
$info->setAuthor($docAuthor);
$info->setProducer($docProducer);
$info->setCreator($docCreator);
$info->setKeywords($docKeywords);
//$t=time();
// Set a custom property
$info->setCustomMetadata('Data1', 'Document-Id: 1234');
$info->setCustomMetadata('Valid-Until', date("Y-m-d",strtotime('+5 year')));


if($optradio=="bladder")
{}
else
{
    // Add signature field
    // Below will affect nothing // EYTEST 12 Feb 2021
	$field = LuxxPDF_Signer_SignatureField::add(
        $document,
        'Signature', // field name
        $i, // page number
        LuxxPDF_Signer_SignatureField::POSITION_LEFT_TOP, // position
        ['x' => $xcord, 'y' => $ycord], // translate
        $signature_box_width, // width
        $signature_box_height // height
    );

}
// now let's create a signer instance
    $signer = new LuxxPDF_Signer($document,'auth');
	$signer->setSignatureContentLength(100000);

    // set some signature properies
    // set some signature properties
	$signer->setReason($reason);
	$signer->setLocation($location);
	$signer->setContactInfo($thecontact);
	//$pfxpass = $pfxpassword; 
    $signer->setSignatureFieldName($field->getQualifiedName());
    $pfxpass = $pfxpassword;



    // create an OpenSSL module instance
    $module = new LuxxPDF_Signer_Signature_Module_OpenSsl();
	
	
    // pass the certificate ...
	$module->setCertificate(file_get_contents($myurlc));
// ...and private key to the module7
	$module->setPrivateKey([file_get_contents($myurlk), $pfxpass /* no password */]);


if(TIMESTAMPSERVICE == 1)
{
	$url = 'https://freetsa.org/tsr';

	// create a new timetamp module with the chosen TSA
	$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

	// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
	$tsModule->setNonce(true);

	// set the timestamp module
	$signer->setTimestampModule($tsModule);	
}
	
	
if($optradio=="bladder")
{}
else
{
    // create a Signature appearance
    $visibleAppearance = new LuxxPDF_Signer_Signature_Appearance_Dynamic($module);
	
	if($backfont == "backfontu")
  {  $font = new LuxxPDF_Core_Font_Type0_Subset(
    $document,
    __DIR__ . $backfonturl
);
// set the font
$visibleAppearance->setFont($font);  }
if($backlogo == "backlogou")
  {
// choose a document to get the background from and convert the art box to an xObject
    $backgroundDocument = LuxxPDF_Core_Document::loadByFilename($backlogourl);
    $xObject = $backgroundDocument->getCatalog()->getPages()->getPage(1)->toXObject($document, LuxxPDF_Core_PageBoundaries::ART_BOX);

    // set the background with 10% opacity
    $visibleAppearance->setBackgroundLogo($xObject, SIGNATURE_LOGO_OPACITY);
  }
  
    // Attach the visible appearance to the signer instance
    $signer->setAppearance($visibleAppearance);
}
    // sign the document with the use of the module
    try
{
$signer->sign($module);

}
catch(Exception $e) {
 // echo 'Message: ' .$e->getMessage();
 $errorrow="Private key does not match certificate or issue related to private key";
 $status         =  "Failure";
 $description    = $e->getMessage();
 return $message = array('status'  => $status, 'description' => $description);							
						
}
}
}
elseif($optsign=="cbladderk")
{
for ($i = 1; $i <= $thypage; $i++) {
    
	// AUTO feature with Multiple pages EY TEST 24 Sep 2021
	//first check if $i exists in array if not skip for loop using continue;
	// else pick x & y from array
	//$xcord = 410;
	//$ycord = -730;
	if (isset($AutoSignArray)) 
	{	
		if($AutoSignArray[$i]["x_cord"] != 0 && $AutoSignArray[$i]["y_cord"] != 0)
		{			
			$xcord = $AutoSignArray[$i]["x_cord"];			
			$ycord = $AutoSignArray[$i]["y_cord"];			
		}
		else
		{
			// exclude signature on page where keyword is not found
			//continue; // file gets corrupted
			//$optradio = "bladder"; // gets some error for function call
			$xcord = 900;
			$ycord = 900;			
		}
	}
	
	// if it is the last signature, read from the previous writer and output to the final writer
    if ($i == $thypage) {
        $reader = new LuxxPDF_Core_Reader_String($writer);
        $writer = $finaleWriter;
    // it its a not the first and not the last signature read from the previous writer and create a new one		
		
    } elseif ($i != 1) {
        $reader = new LuxxPDF_Core_Reader_String($writer);
        $writer = new LuxxPDF_Core_Writer_String();
    // the first signature should read from the main reader and write to the temporary string writer
    } else {
        $writer = new LuxxPDF_Core_Writer_String();		
    }

    // create a document instance
    $document = LuxxPDF_Core_Document::load($reader, $writer);
	
	// get the info helper object
$info = $document->getInfo();

// We want to update the XMP metadata package automatically
$info->setSyncMetadata();

// Set some info properties
$info->setTitle($docTitle);
$info->setSubject($docSubject);
$info->setAuthor($docAuthor);
$info->setProducer($docProducer);
$info->setCreator($docCreator);
$info->setKeywords($docKeywords);
//$t=time();
// Set a custom property
$info->setCustomMetadata('Data1', 'Document-Id: 1234');
$info->setCustomMetadata('Valid-Until', date("Y-m-d",strtotime('+5 year')));

if($optradio=="bladder")
{}
else
{
    // Add signature field
	// Below will affect ALL page option // EYTEST 12 Feb 2021
    $field = LuxxPDF_Signer_SignatureField::add(
        $document,
        'Signature', // field name
        $i, // page number
        LuxxPDF_Signer_SignatureField::POSITION_LEFT_TOP, // position
        ['x' => $xcord, 'y' => $ycord], // translate
        $signature_box_width, // width
        $signature_box_height // height
    );

}
// now let's create a signer instance
    $signer = new LuxxPDF_Signer($document,'auth');
	$signer->setSignatureContentLength(100000);

    // set some signature properies
    // set some signature properties
	$signer->setReason($reason);
	$signer->setLocation($location);
	$signer->setContactInfo($thecontact);
	$pfxpass = $pfxpassword; 
    $signer->setSignatureFieldName($field->getQualifiedName());
$pfxpass = $pfxpassword;

// read certificate and private key from the PFX file
$pkcs12 = [];
$pfxRead = openssl_pkcs12_read(
    file_get_contents($myurlc),
    $pkcs12,
    $pfxpass 
);
// error handling
if (false === $pfxRead) {
   $errorrow='The certificate could not be read.The Pfx and password combo might be wrong';
   $status         =  "Failure";
   $description    = "The certificate could not be read.The Pfx and password combo might be wrong";
   return $message = array('status'  => $status, 'description' => $description);							
	//die();
}
else
{
// create an OpenSSL module instance
$module = new LuxxPDF_Signer_Signature_Module_OpenSsl();
// pass the certificate ...
$module->setCertificate($pkcs12['cert']);
// ...and private key to the module
$module->setPrivateKey($pkcs12['pkey']);

// pass extra certificates if included in the PFX file
if (isset($pkcs12['extracerts']) && count($pkcs12['extracerts'])) {
    $tmpPath = LuxxPDF_Core_Writer_TempFile::createTempFile(join("\n", $pkcs12['extracerts']));
    $module->setExtraCertificates($tmpPath);
}


if(TIMESTAMPSERVICE == 1)
{
	$url = 'https://freetsa.org/tsr';

	// create a new timetamp module with the chosen TSA
	$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

	// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
	$tsModule->setNonce(true);

	// set the timestamp module
	$signer->setTimestampModule($tsModule);
}
	
if($optradio=="bladder")
{}
else
{
    // create a Signature appearance
    $visibleAppearance = new LuxxPDF_Signer_Signature_Appearance_Dynamic($module);
if($backfont == "backfontu")
  {  $font = new LuxxPDF_Core_Font_Type0_Subset(
    $document,
    __DIR__ . $backfonturl
);
// set the font
$visibleAppearance->setFont($font);  }
if($backlogo == "backlogou")
  {
// choose a document to get the background from and convert the art box to an xObject
    $backgroundDocument = LuxxPDF_Core_Document::loadByFilename($backlogourl);
    $xObject = $backgroundDocument->getCatalog()->getPages()->getPage(1)->toXObject($document, LuxxPDF_Core_PageBoundaries::ART_BOX);

    // set the background with 10% opacity
    $visibleAppearance->setBackgroundLogo($xObject, SIGNATURE_LOGO_OPACITY);
  }
    // Attach the visible appearance to the signer instance
    $signer->setAppearance($visibleAppearance);
}
    // sign the document with the use of the module
    $signer->sign($module);
	
}
}
}
elseif($optsign=="bladderk")
{
for ($i = 1; $i <= $thypage; $i++) {
    // if it is the last signature, read from the previous writer and output to the final writer
    if ($i == $thypage) {
        $reader = new LuxxPDF_Core_Reader_String($writer);
        $writer = $finaleWriter;
    // it its a not the first and not the last signature read from the previous writer and create a new one
    } elseif ($i != 1) {
        $reader = new LuxxPDF_Core_Reader_String($writer);
        $writer = new LuxxPDF_Core_Writer_String();
    // the first signature should read from the main reader and write to the temporary string writer
    } else {
        $writer = new LuxxPDF_Core_Writer_String();
    }

    // create a document instance
    $document = LuxxPDF_Core_Document::load($reader, $writer);
	

	// get the info helper object
$info = $document->getInfo();

// We want to update the XMP metadata package automatically
$info->setSyncMetadata();

// Set some info properties
$info->setTitle($docTitle);
$info->setSubject($docSubject);
$info->setAuthor($docAuthor);
$info->setProducer($docProducer);
$info->setCreator($docCreator);
$info->setKeywords($docKeywords);
//$t=time();
// Set a custom property
$info->setCustomMetadata('Data1', 'Document-Id: 1234');
$info->setCustomMetadata('Valid-Until', date("Y-m-d",strtotime('+5 year')));

if($optradio=="bladder")
{}
else
{
    // Add signature field
	// Below will affect nothing // EYTEST 12 Feb 2021
    $field = LuxxPDF_Signer_SignatureField::add(
        $document,
        'Signature', // field name
        $i, // page number
        LuxxPDF_Signer_SignatureField::POSITION_LEFT_TOP, // position
        ['x' => $xcord, 'y' => $ycord], // translate
        $signature_box_width, // width
        $signature_box_height // height
    );

}
// now let's create a signer instance
    $signer = new LuxxPDF_Signer($document,'auth');
	$signer->setSignatureContentLength(100000);

    // set some signature properies
    // set some signature properties
	$signer->setReason($reason);
	$signer->setLocation($location);
	$signer->setContactInfo($thecontact);
	$pfxpass = $pfxpassword; 
    $signer->setSignatureFieldName($field->getQualifiedName());
$pfxpass = $pfxpassword;



    // create an OpenSSL module instance
    $module = new LuxxPDF_Signer_Signature_Module_OpenSsl();
	
	
    // pass the certificate ...
   	$module->setCertificate(file_get_contents($myurlc));
// ...and private key to the module7
	$module->setPrivateKey([file_get_contents($myurlk), $pfxpass /* no password */]);


if(TIMESTAMPSERVICE == 1)
{
	$url = 'https://freetsa.org/tsr';

	// create a new timetamp module with the chosen TSA
	$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

	// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
	$tsModule->setNonce(true);

	// set the timestamp module
	$signer->setTimestampModule($tsModule);
}

	
if($optradio=="bladder")
{}
else
{
    // create a Signature appearance
    $visibleAppearance = new LuxxPDF_Signer_Signature_Appearance_Dynamic($module);

  if($backfont == "backfontu")
  {  $font = new LuxxPDF_Core_Font_Type0_Subset(
    $document,
    __DIR__ . $backfonturl
);
// set the font
$visibleAppearance->setFont($font);  }
if($backlogo == "backlogou")
  {
// choose a document to get the background from and convert the art box to an xObject
    $backgroundDocument = LuxxPDF_Core_Document::loadByFilename($backlogourl);
    $xObject = $backgroundDocument->getCatalog()->getPages()->getPage(1)->toXObject($document, LuxxPDF_Core_PageBoundaries::ART_BOX);

    // set the background with 10% opacity
    $visibleAppearance->setBackgroundLogo($xObject, SIGNATURE_LOGO_OPACITY);
  }
    // Attach the visible appearance to the signer instance
    $signer->setAppearance($visibleAppearance);
}
    // sign the document with the use of the module
    try
{
$signer->sign($module);

}
catch(Exception $e) {
 // echo 'Message: ' .$e->getMessage();
 $errorrow="Private key does not match certificate or issue related to private key";
 $status         =  "Failure";
 $description    = $e->getMessage();
 return $message = array('status'  => $status, 'description' => $description);							
}
}
}
}
else
{
if($thtcount == 0)
{
    $errorrow= "This pdf is corrupt. Try a fresh pdf";
    //unlink($myurl);
	$status         =  "Failure";
	$description    = $errorrow;
	return $message = array('status'  => $status, 'description' => $description);							
}
elseif($pno > $thypage)
{
   $errorrow= "This pdf has only ".$thypage." pages so enter any number less than or equal to the page number";
    //unlink($myurl);
	$status         =  "Failure";
	$description    = $errorrow;
	return $message = array('status'  => $status, 'description' => $description);
}
else
{

// load document by filename
$document = LuxxPDF_Core_Document::loadByFilename($myurl, $writer);

// get the info helper object
// get the info helper object
$info = $document->getInfo();

// We want to update the XMP metadata package automatically
$info->setSyncMetadata();

// Set some info properties
$info->setTitle($docTitle);
$info->setSubject($docSubject);
$info->setAuthor($docAuthor);
$info->setProducer($docProducer);
$info->setCreator($docCreator);
$info->setKeywords($docKeywords);
//$t=time();
// Set a custom property
$info->setCustomMetadata('Data1', 'Document-Id: 1234');
$info->setCustomMetadata('Valid-Until', date("Y-m-d",strtotime('+5 year')));

// create a signer instance for the document
$signer = new LuxxPDF_Signer($document, 'auth');
$signer->setSignatureContentLength(100000);

if($optradio=="bladder")
{}
else
{
// add a field with the name "Signature" to the top left of page 1
// Below will affect First page option // EYTEST 12 Feb 2021
$signer->addSignatureField(
    'Signature',                    // Name of the signature field
    $pno,                              // put appearance on page 1
    LuxxPDF_Signer_SignatureField::POSITION_LEFT_TOP,
    array('x' => $xcord, 'y' => $ycord),   // Translate the position (x 50, y -80 -> 50 points right, 80 points down)
    $signature_box_width,                            // Width - 180 points
    $signature_box_height                              // Height - 50 points
);
}
// set some signature properties
$signer->setReason($reason);
$signer->setLocation($location);
$signer->setContactInfo($thecontact);
$pfxpass = $pfxpassword; 

  //$myurlc = $signature;  
  
  if($optsign=="ladderk")
{

//$myurlk = $key;
// create an OpenSSL module instance
$module = new LuxxPDF_Signer_Signature_Module_OpenSsl();
// set the sign certificate
//$module->setCertificate(file_get_contents('certificate.pem'));
// set the private key for the sign certificate
//$module->setPrivateKey(array(file_get_contents('private-key.pem'), 'password'));
$module->setCertificate(file_get_contents($myurlc));
// ...and private key to the module7
$module->setPrivateKey([file_get_contents($myurlk), $pfxpass /* no password */]);
//var_dump($module) ;
//var_dump($signer);

if(TIMESTAMPSERVICE == 1)
{
	$url = 'https://freetsa.org/tsr';

	// create a new timetamp module with the chosen TSA
	$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

	// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
	$tsModule->setNonce(true);

	// set the timestamp module
	$signer->setTimestampModule($tsModule);
}

if($optradio=="bladder")
{}
else
{
// create a Signature appearance
$visibleAppearance = new LuxxPDF_Signer_Signature_Appearance_Dynamic($module);
// create a font instance for the signature appearance

if($backfont == "backfontu")
  {  $font = new LuxxPDF_Core_Font_Type0_Subset(
    $document,
    __DIR__ . $backfonturl
);
// set the font
$visibleAppearance->setFont($font);  }
if($backlogo == "backlogou")
  {
// choose a document to get the background from and convert the art box to an xObject
    $backgroundDocument = LuxxPDF_Core_Document::loadByFilename($backlogourl);
    $xObject = $backgroundDocument->getCatalog()->getPages()->getPage(1)->toXObject($document, LuxxPDF_Core_PageBoundaries::ART_BOX);

    // set the background with 10% opacity
    $visibleAppearance->setBackgroundLogo($xObject, SIGNATURE_LOGO_OPACITY);
  }

// define the appearance
$signer->setAppearance($visibleAppearance);
}
//var_dump($module);
// sign the document
try
{
	//echo "ddddddddddddd";
	//var_dump($signer);
$signer->sign($module);

//echo "chompa";
/*
if (file_exists($writer))
{
	header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename='.basename($writer));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($writer));
    ob_clean();
    flush();
    readfile($writer);
    exit;
}*/

}
catch(Exception $e) {
 // echo 'Message: ' .$e->getMessage();
 $errorrow="Private key does not match certificate or issue related to private key";
 $status         =  "Failure";
 $description    = $e->getMessage();
 return $message = array('status'  => $status, 'description' => $description);							
}




}
elseif($optsign=="cbladderk")
{
   
// read certificate and private key from the PFX file
$pkcs12 = [];

$pfxRead = openssl_pkcs12_read(
    file_get_contents($myurlc),
    $pkcs12,
    $pfxpass 
);
// error handling
if (false === $pfxRead) {
   $errorrow='The certificate could not be read.The Pfx and password combo might be wrong';
    //die();
	$status         =  "Failure";
	$description    = $errorrow;
	return $message = array('status'  => $status, 'description' => $description);
}
else
{
// create an OpenSSL module instance
$module = new LuxxPDF_Signer_Signature_Module_OpenSsl();
// pass the certificate ...
$module->setCertificate($pkcs12['cert']);
// ...and private key to the module
$module->setPrivateKey($pkcs12['pkey']);

// pass extra certificates if included in the PFX file
if (isset($pkcs12['extracerts']) && count($pkcs12['extracerts'])) {
    $tmpPath = LuxxPDF_Core_Writer_TempFile::createTempFile(join("\n", $pkcs12['extracerts']));
    $module->setExtraCertificates($tmpPath);
}

if(TIMESTAMPSERVICE == 1)
{
	$url = 'https://freetsa.org/tsr';

	// create a new timetamp module with the chosen TSA
	$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

	// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
	$tsModule->setNonce(true);

	// set the timestamp module
	$signer->setTimestampModule($tsModule);
}

if($optradio=="bladder")
{}
else
{
// create a Signature appearance
$visibleAppearance = new LuxxPDF_Signer_Signature_Appearance_Dynamic($module);
// create a font instance for the signature appearance

if($backfont == "backfontu")
  {  $font = new LuxxPDF_Core_Font_Type0_Subset(
    $document,
    __DIR__ . $backfonturl
);
// set the font
$visibleAppearance->setFont($font);  }
if($backlogo == "backlogou")
  {
// choose a document to get the background from and convert the art box to an xObject
    $backgroundDocument = LuxxPDF_Core_Document::loadByFilename($backlogourl);
    $xObject = $backgroundDocument->getCatalog()->getPages()->getPage(1)->toXObject($document, LuxxPDF_Core_PageBoundaries::ART_BOX);

    // set the background with 10% opacity
    $visibleAppearance->setBackgroundLogo($xObject, SIGNATURE_LOGO_OPACITY);
  }

// define the appearance
$signer->setAppearance($visibleAppearance);
}
// sign the document
$signer->sign($module);

}





    
}
elseif($optsign=="bladderk")
{
//$myurlk = $key;

  // create an OpenSSL module instance
$module = new LuxxPDF_Signer_Signature_Module_OpenSsl();
// pass the certificate ...
$module->setCertificate(file_get_contents($myurlc));
// ...and private key to the module
$module->setPrivateKey([file_get_contents($myurlk), $pfxpass /* no password */]); 

if(TIMESTAMPSERVICE == 1)
{
	$url = 'https://freetsa.org/tsr';

	// create a new timetamp module with the chosen TSA
	$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

	// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
	$tsModule->setNonce(true);

	// set the timestamp module
	$signer->setTimestampModule($tsModule);

}


if($optradio=="bladder")
{}
else
{
// create a Signature appearance
$visibleAppearance = new LuxxPDF_Signer_Signature_Appearance_Dynamic($module);
// create a font instance for the signature appearance

if($backfont == "backfontu")
  {  $font = new LuxxPDF_Core_Font_Type0_Subset(
    $document,
    __DIR__ . $backfonturl
);
// set the font
$visibleAppearance->setFont($font);  }
if($backlogo == "backlogou")
  {
// choose a document to get the background from and convert the art box to an xObject
    $backgroundDocument = LuxxPDF_Core_Document::loadByFilename($backlogourl);
    $xObject = $backgroundDocument->getCatalog()->getPages()->getPage(1)->toXObject($document, LuxxPDF_Core_PageBoundaries::ART_BOX);

    // set the background with 10% opacity
    $visibleAppearance->setBackgroundLogo($xObject, SIGNATURE_LOGO_OPACITY);
  }

// define the appearance
$signer->setAppearance($visibleAppearance);
}
// sign the document
try
{
$signer->sign($module);

}
catch(Exception $e) {
 // echo 'Message: ' .$e->getMessage();
 $errorrow="Private key does not match certificate or issue related to private key";
 $status         =  "Failure";
 $description    = $e->getMessage();
 return $message = array('status'  => $status, 'description' => $description);							
}





    
}
  
  
  








//unlink($myurl);

}


}

//echo 'Complete - '.time();
				// End Test Merge
				
				/*
				if (!copy($fileLocalPdf, 'pdf_merged/'. $Pdf)) 
				{
					if ($fileServer == "remote")
					{
						unlink($fileLocalPdf);
						unlink($fileLocalCert);
						if($keyFile == 1) 
						{
							unlink($fileLocalKey);
						}				
					}
					
					$status         =  "Failure";
					$description    = "Signature merge failed for file : ".$Pdf;
					return $message = array('status'  => $status, 'description' => $description);
				}
				*/
				
				$pdf_content = 'NA';
				
				// Push converted pdf to remote server
				if ($fileServer == "remote")
				{					
					if (!ftp_put($ftpConn, $remoteBasePath .'pdf_merged/'.$Pdf, $pathforpdfstore.$Pdf, FTP_BINARY ))					
					{						
						unlink($fileLocalPdf);
						//unlink($fileLocalCert);
						unlink($pathforpdfstore.$Pdf);	
						if($keyFile == 1) 
						{
							unlink($fileLocalKey);						
						}
						$status         =  "Failure";
						$description    = "Merged pdf could not be uploaded to remote server for file : ".$Pdf;
						return $message = array('status'  => $status, 'description' => $description);
					}
				}
									
				//unlink($fileLocalPdf); // Uncomment if required
				
				if ($fileServer == "remote")
				{					
					//unlink($fileLocalCert);					
					if($keyFile == 1) 
					{
						unlink($fileLocalKey);						
					}
					
					unlink($pathforpdfstore.$Pdf);
					
					ftp_delete($ftpConn, $remoteBasePath .'pdf/'.$Pdf);
					
					if($keyFile == 1) 
					{
						//$connection->delete($remoteBasePath .'digital_signature/'.$key, false);									
					}				
				}	
								
				$status         =  "Success";
				$description    = "Signature merged successfully for file : " .$Pdf;
				$pdf_base64_signed = "";
				if($fileServer == 'binary')
				{
					// Convert signed pdf to base64 & send as response
					$pdf_base64_signed = chunk_split(base64_encode(file_get_contents($pathforpdfstore.$Pdf)));					
				}
				
				return $message = array('status'  => $status, 'description' => $description, 'pdf_base64_signed' => $pdf_base64_signed);
					
			}			
		}	
		
    }

    class in {

    }

    $Service = new Server('Signature');
		
    $classmap=[
        'in' => 'in'
    ];
    $server = new SOAPServer($wsdlUrl, array(
        'soap_version' => SOAP_1_2,
        'style' => SOAP_RPC,
        'use' => SOAP_LITERAL,
        'classmap'=>$classmap
    ));
    $server->setObject($Service);
    //$server->setClass('Calculator');	
    $server->handle();