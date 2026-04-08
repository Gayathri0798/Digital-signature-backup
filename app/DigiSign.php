<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DigiSign extends Model
{
    protected $table = 'digital_documents';
		
	protected $fillable = [
        'title', 'user_id', 'pdf_original', 'pdf_signed', 'signature_type', 'signature_name','key_name',
		'signature_password','signature_page_option','custom_page_no','x_coordinate','y_coordinate',
		'signature_visibility','background_logo','document_title','document_subject','document_author','document_producer',
		'document_creator','document_keywords','signature_reason','signature_location','merge_status','merge_description',
		'id_code', 'created_at', 'updated_at', 'pdf_count', 'merge_result'
    ];	
	
}
