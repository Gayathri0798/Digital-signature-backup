<?PHP

namespace App\Http;

use PHPMailer\PHPMailer;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Config;

class Common {
 
   public function getName() {
        return 'Arjun';
    }
	
	
	public function sendEmail($to,$from,$cc,$bcc,$subject,$content)
	{		
		$mail             = new PHPMailer\PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPDebug  = 0; // debugging: 1 = errors and messages, 2 = messages only
		$mail->SMTPAuth   = true; // authentication enabled
		//$mail->AuthType = 'XOAUTH2';
		$mail->SMTPSecure = Config::get('custom.mail_protocol'); // SSL or TLS
		$mail->Host       = Config::get('custom.mail_host');
		
		if(Config::get('custom.mail_protocol') == "tls")
		{
			$mail->Port       = 587;
		}
		else if(Config::get('custom.mail_protocol') == "ssl")
		{
			$mail->Port       = 465;
		}						
		
		$mail->IsHTML(true);
		$mail->Username = Config::get('custom.mail_user');
		$mail->Password = Crypt::decryptString(Config::get('custom.mail_password'));
		$mail->SetFrom($from, "Portal Support");
		$mail->Subject = $subject;
		$mail->Body    = $content;		
		
		$arrTo = explode(';', $to);
		
		foreach($arrTo as $value) //loop over values
		{
			$mail->AddAddress($value);
		}
		
		if(strlen($cc) > 5)
		{
			$arrCC = explode(';', $cc);
			
			foreach($arrCC as $value) //loop over values
			{
				$mail->AddCC($value);
			}
		}
		
		if(strlen($bcc) > 5)
		{
			$arrBCC = explode(';', $bcc);
			
			foreach($arrBCC as $value) //loop over values
			{
				$mail->AddBCC($value);
			}
		}

		
		if ($mail->Send()) 
		{			
			return true;
		} 
		else 
		{			
			return false;			
		}
	}
	

    public static function getLastName() {
        return 'PHP';
    }
 
}

?>