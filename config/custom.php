<?php

use Illuminate\Support\Facades\Config;

return [

    'site_url' => 'http://localhost:8080',
	
	'environment' => 'dev', // local / dev / production
	
	'site_name' => 'Digital Signature Solution',
    'site_version' => '1.0.08.12.20',
	'css_version' => 1.0,
	'js_version' => 1.0,
	
	'folderPdf' => 'pdf/',
	'folderCert' => 'pdf_signature/',
	'folderKey' => 'pdf_signature/',
	'folderMergedPdf' => 'pdf_merged/',
		
	'file_max_size' => 2, // in MB
			
	'support_team_email' => 'etsams20@gmail.com',
	
	'mail_host' => 'smtp.gmail.com',
	'mail_protocol' => 'tls',
	'mail_port' => '587',
	'mail_user' => '',	
	'mail_password' => '',
	'mail_from_name' => 'Digital Signature Portal',	
	
	/*** SMS **/	
	'smssetting' => 'off', // on or off 
	'smsapiKey'  => urlencode('i6uwkbYxIzI-EzT'),
			
	'file_server' => 'local', // remote or local or nfs
	'dms_ip' => '',
	'dms_url' => '',
	'dms_user' => '',	
	'dms_password' => '',
	'dms_path' => '/home/public_html/',	

];