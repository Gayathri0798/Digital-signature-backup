<?php

require 'alt_autoload.php-dist';

        $location = 'ZF2M_9007000254.pdf';
        $parser = new \Smalot\PdfParser\Parser();
        $pdf = $parser->parseFile($location);
		
		$pages = $pdf->getPages();
        
		//echo count($pages);
		$page_number = 0;
		
		foreach ($pages as $page)
        {			
			$page_number++;
			
			//echo '<br>================= Page No.'.$page_number.'=================<br>';
			$dataTm = $page->getDataTm();
			echo("<pre>");
			//print_r($dataTm);
			echo("</pre>");
			foreach ($dataTm as $value) 
			{
				$text = trim($value[1]);
				//if($text == 'AUTHORISED SIGNATORY')
				//if($text == 'SPECIAL INSTRUCTION :')
				if($text == 'For BYK India Private Limited')
				{
					echo 'Text Found. X = '.$value[0][4].' Y = '.$value[0][5].'<br>';
				}
			}
				
		}
		
		//echo $dataTm[0][1]; // A Simple PDF File
		//echo $dataTm[0][0][4]; // 57.375
		//echo $dataTm[0][0][5]; // 722.28
		
?>