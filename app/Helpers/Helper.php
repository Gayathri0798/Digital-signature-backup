<?php

require_once __DIR__ . '\DigiSignLibrary\LuxxPDF\Autoload.php';

if (!function_exists('encrypt_string')) {
    
    function encrypt_string($string)
    {			
		$ciphering = "BF-CBC"; 
		$options = 0;

		// Use OpenSSl encryption method 
		$iv_length = openssl_cipher_iv_length($ciphering); // 8
		
		// Use random_bytes() function which gives 
		// randomly 8 digit values 
		//$encryption_iv = random_bytes($iv_length); 		
		// Or user custom salt 
		$encryption_iv = "veNdoR20"; // 8 bytes secret salt 
		
		$encryption_key = openssl_digest($encryption_iv, 'MD5', TRUE); // Computes a digest hash value 

		// Encryption of string process starts 
		$encrypted_string = openssl_encrypt($string, $ciphering, 
				$encryption_key, $options, $encryption_iv);;
				
		return $encrypted_string;
    }
}
 
if (!function_exists('decrypt_string')) {
     
    function decrypt_string($encrypted_string)
    {
        // Decryption of string process starts 
		
		$ciphering = "BF-CBC";		
		$options = 0; 
		$iv_length = openssl_cipher_iv_length($ciphering);		
		$encryption_iv = "veNdoR20"; // 8 bytes secret salt 
		
		//  Encryption_key used while encrypting string
		$encryption_key = openssl_digest($encryption_iv, 'MD5', TRUE); 

		// Descrypt the string 
		$decrypted_string = openssl_decrypt ($encrypted_string, $ciphering, 
					$encryption_key, $options, $encryption_iv); 
					
		return $decrypted_string;

    }
}

if(!function_exists('log_activity')){
	
	function log_activity($logsArray)
	{		
		$db2 = \DB::connection('sql_logs');
        $log = $db2->table('activity_logs')->insert(
				[
                    'log_name'        => $logsArray['log_name'],
                    'log_description' => $logsArray['log_description'],
                    'log_type'        => $logsArray['log_type'],
                    'action_by'       => $logsArray['action_by'],
                    'action_on'		  => $logsArray['action_on'],
					'ip_address'	  => getUserIpAddress()
                ]
				);	
	}
}

if(!function_exists('getUserIpAddress')){
	
	function getUserIpAddress(Request $request = null) : string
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
}


if (!function_exists('MergeSignature')) {
	
	function MergeSignature($parameters)
		{
			
			$fileServer  = "local"; // remote or local
			$folderPdf       = 'pdf/temp/';
			$folderCert      = 'pdf_signature/';
			$folderKey       = 'pdf_signature/';
			$pathforpdfstore = "pdf_merged/";

			$Pdf       = $parameters->pdf_name;			
            $sign_type = strtolower($parameters->signature_type);
            $signature = $parameters->signature_name;
            $key       = $parameters->key_name;
            $sign_pass = $parameters->signature_password;
            $page_no   = $parameters->signature_page_option;
            $custom_pg = $parameters->custom_page_no;
            $x_cor     = $parameters->x_coordinate;
            $y_cor     = $parameters->y_coordinate;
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
            $thecontact   = $parameters->contact; 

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
			else { 

			// Extra Validations
			
			$extPdf = pathinfo($Pdf, PATHINFO_EXTENSION);
			if(strtolower($extPdf) != 'pdf')
			{
				$status         = 'inputValidationError';
                $description    = "Invalid PDF file";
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
			
			if($page_no != 'F' && $page_no != 'L' && $page_no != 'ALL' && $page_no != 'CUSTOM')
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
				$custom_pg = 1;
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
				
			if($Pdf == 'sample_file_for_signature_test.pdf')
			{
				$folderPdf       = '';				
			}
			
			// End Extra Validations 
				
                if($fileServer == "local")
				{
                	$ip = "";
					$user = "";
					$password = "";
					$remoteBasePath = "";

                }
				else if ($fileServer == "remote") 
				{
                	$ip = "";
					$user = "";
					$password = "";
					$remoteBasePath = "/home/test/public_html/webservice/";
                }
				
				$keyFile = 0;
				
				if(!empty($key) && $key != '' && $key != '?') 
				{
					$keyFile = 1;
				}
					
				if ($fileServer == "remote") 
				{
					$connection = new Net_SFTP($ip);
					if (!$connection->login($user, $password)) 
					{
						$status         =  "Error";
						$description    = "Login Failed";
						return $message = array('status'  => $status, 'description' => $description);					
					}
					else
					{
						/*
						// For testing only
						$status         =  "Success";
						$description    = "Login OK";
						return $message = array('status'  => $status, 'description' => $description);
						*/
					}
				}
				else
				{
					// For testing only
					/*
					$status         =  "Success";
					$description    = "Remote".$fileServer;
					return $message = array('status'  => $status, 'description' => $description);
					*/				
				}
														
				// Pull files from Remote Server to Local Disk if applicable
				
				$fileRemotePdf = $remoteBasePath .$folderPdf. $Pdf;
				$fileLocalPdf = $folderPdf . $Pdf;			
				if ($fileServer == "remote")
				{
					if(!$connection->get($fileRemotePdf, $fileLocalPdf))
					{	
						$status         =  "Failure";
						$description    = "PDF file not found on remote server";
						return $message = array('status'  => $status, 'description' => $description);						
					}
				}
				
				if(!file_exists($fileLocalPdf))
				{
					$status         =  "Failure";
					$description    = "PDF file not found on local server";
					return $message = array('status'  => $status, 'description' => $description);							
				}
								
				$fileRemoteCert = $remoteBasePath .$folderCert. $signature;
				$fileLocalCert = $folderCert . $signature;			
				
				if ($fileServer == "remote")
				{
					if(!$connection->get($fileRemoteCert, $fileLocalCert))
					{
						unlink($fileLocalPdf);			
						$status         =  "Failure";
						$description    = "Signature file not found on remote server";
						return $message = array('status'  => $status, 'description' => $description);
					}
				}	
				
				if(!file_exists($fileLocalCert))
				{
					//unlink($fileLocalPdf);
					$status         =  "Failure";
					$description    = "Signature file not found on local server";
					return $message = array('status'  => $status, 'description' => $description);							
				}			
										
				if($keyFile == 1) 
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
					
				// Merge Digital Signaure function here	

if(!defined('SIGNATURE_BOX_WIDTH')) 
{
   define('SIGNATURE_BOX_WIDTH', 250);
}
if(!defined('SIGNATURE_BOX_HEIGHT')) 
{
   define('SIGNATURE_BOX_HEIGHT', 60);
}						
if(!defined('SIGNATURE_LOGO_OPACITY')) 
{
   define('SIGNATURE_LOGO_OPACITY', .2);
}



// Test Merge

$errorrow    = ""; // Error Message

//$name        = pathinfo($Pdf, PATHINFO_FILENAME)."_signed_".date("Y-m-d H-i-s"); //Name of generated pdf; 	
$name        = pathinfo($Pdf, PATHINFO_FILENAME)."_signed"; 	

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
$optradio    = $parameters->signature_visibility; // This option checks if signature is to be Affixed in the Pdf at a Particular location or just attached to the SIgnature Panel [Be default Signature will get placed at coordinates defined and if you want to attach to only the Panel use  "bladder"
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

//Location for the Background PDF File Template [Logonew.pdf]
//$backlogourl = 'C:\wamp64\www\digital-signature\etr-digisign-gui\app\Helpers\digisign-fonts\logo.pdf'; 
$backlogourl = 'logo.pdf'; // put this file at root folder of public url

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
//$backfonturl     = '\digisign-fonts\dejavu-fonts-ttf-2.37\ttf\DejaVuSerif.ttf';//$backfonturl; //Location for the Background font File Template '/fonts/dejavu-fonts-ttf-2.37/ttf/DejaVuSans.ttf'
//$backfonturl     = '\digisign-fonts\dejavu-fonts-ttf-2.37\ttf\DejaVuSerifCondensed.ttf';
$backfonturl     = '\digisign-fonts\Raleway\static\Raleway-MediumItalic.ttf';

// create a Http writer
$writer          = new LuxxPDF_Core_Writer_File($pathforpdfstore.$name.'.pdf');

//$thtcount=countPages($myurl); // Count page number in a Pdf
$pdftext         = file_get_contents($myurl);
$thtcount        = preg_match_all("/\/Page\W/", $pdftext, $dummy);
$thypage         = $thtcount;

if($thypage == 1)
{	
	$optpage = "pageone"; // 05 March EY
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
        SIGNATURE_BOX_WIDTH, // width
        SIGNATURE_BOX_HEIGHT // height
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



//$url = 'https://freetsa.org/tsr';

// create a new timetamp module with the chosen TSA
//$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
//$tsModule->setNonce(true);

// set the timestamp module
//$signer->setTimestampModule($tsModule);
	
	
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
        SIGNATURE_BOX_WIDTH, // width
        SIGNATURE_BOX_HEIGHT // height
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

   
//$url = 'https://freetsa.org/tsr';

// create a new timetamp module with the chosen TSA
//$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
//$tsModule->setNonce(true);

// set the timestamp module
//$signer->setTimestampModule($tsModule);
	
	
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
        SIGNATURE_BOX_WIDTH, // width
        SIGNATURE_BOX_HEIGHT // height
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



//$url = 'https://freetsa.org/tsr';

// create a new timetamp module with the chosen TSA
//$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
//$tsModule->setNonce(true);

// set the timestamp module
//$signer->setTimestampModule($tsModule);
	
	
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
    SIGNATURE_BOX_WIDTH,                            // Width - 180 points
    SIGNATURE_BOX_HEIGHT                            // Height - 50 points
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
//$url = 'https://freetsa.org/tsr';

// create a new timetamp module with the chosen TSA
//$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
//$tsModule->setNonce(true);

// set the timestamp module
//$signer->setTimestampModule($tsModule);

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

//$url = 'https://freetsa.org/tsr';

// create a new timetamp module with the chosen TSA
//$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
//$tsModule->setNonce(true);

// set the timestamp module
//$signer->setTimestampModule($tsModule);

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

//$url = 'https://freetsa.org/tsr';


// create a new timetamp module with the chosen TSA
//$tsModule = new LuxxPDF_Signer_Timestamp_Module_Rfc3161_Curl($url);

// set nonce usage to true (the nonce is used to verify the timestamp server response when no local clock is available)
//$tsModule->setNonce(true);

// set the timestamp module
//$signer->setTimestampModule($tsModule);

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
								
				// Push converted pdf to remote server
				if ($fileServer == "remote")
				{
					if(!$connection->put($remoteBasePath .'merged_pdf/'.$Pdf, 'pdf_merged/'. $Pdf, NET_SFTP_LOCAL_FILE))
					{						
						unlink($fileLocalPdf);
						unlink($fileLocalCert);
						unlink('pdf_merged/'.$Pdf);	
						if($keyFile == 1) 
						{
							unlink($fileLocalKey);						
						}
						$status         =  "Failure";
						$description    = "Merged pdf could not be uploaded to remote server for file : ".$Pdf;
						return $message = array('status'  => $status, 'description' => $description);
					}
				}
					
				//unlink($fileLocalPdf); //  uncomment this 
				
				if ($fileServer == "remote")
				{					
					unlink($fileLocalCert);					
					if($keyFile == 1) 
					{
						unlink($fileLocalKey);						
					}
					unlink('pdf_merged/'.$Pdf);	
					
					$connection->delete($remoteBasePath .$folderPdf.$Pdf, false); // false = non-recursive delete		
					//$connection->delete($remoteBasePath .'digital_signature/'.$signature, false); 
					if($keyFile == 1) 
					{
						//$connection->delete($remoteBasePath .'digital_signature/'.$key, false);									
					}				
				}	
								
				$status         =  "Success";
				$description    = "Signature merged successfully for file : " .$Pdf." at ".date("h_i_A");
				return $message = array('status'  => $status, 'description' => $description);
					
			}			
		}



}

