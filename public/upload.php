<?php
$targetDir = 'pdf/temp/';
$prefix = $_POST['file_prefix'];

if ($_POST['request'] == "delete") 
{
	$fileName = $targetDir.$prefix.'-'.$_POST['name'];  
    if (file_exists($fileName)) 
	{
		unlink($fileName); 
	}
}
else
{
    if (!empty($_FILES)) 
	{
		$targetFile = $targetDir.$prefix.'-'. $_FILES['file2']['name'];
		move_uploaded_file($_FILES['file2']['tmp_name'],$targetFile);
	}
}

?>
