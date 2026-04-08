<?php

require 'alt_autoload.php-dist';

        $location = 'ZF2M_9007000254.pdf';
        $parser = new \Smalot\PdfParser\Parser();
        $pdf = $parser->parseFile($location);
		
		/*
		$details  = $pdf->getDetails();
 
		// Loop over each property to extract values (string or array).
		foreach ($details as $property => $value) {
			if (is_array($value)) {
				$value = implode(', ', $value);
			}
			echo $property . ' => ' . $value . "\n";
		}
		*/		
        
		$pages = $pdf->getPages();
        /*
		//echo count($pages);
		$page_number = 0;
		
		foreach ($pages as $page)
        {			
			$page_number++;
			
			echo '<br>================= Page No.'.$page_number.'=================<br>';
			$dataTm = $page->getDataTm();
			echo("<pre>");
			//print_r($dataTm);
			echo("</pre>");
			foreach ($dataTm as $value) 
			{
				$text = trim($value[1]);
				//if($text == 'AUTHORISED SIGNATORY')
				if($text == 'SPECIAL INSTRUCTION :')
				{
					echo 'Text Found. X = '.$value[0][4].' Y = '.$value[0][5].'<br>';
				}
			}
				
		}
		*/
		
		// For individual single page
		$page = $pages[0];
		
		$dataTm = $page->getDataTm();
		
		//echo $dataTm[0][1]; // A Simple PDF File
		//echo $dataTm[0][0][4]; // 57.375
		//echo $dataTm[0][0][5]; // 722.28
		$dataTm = $page->getDataTm();
		echo("<pre>");
		print_r($dataTm);
		echo("</pre>");	
		

		// Below not working	
		$i = 1;
        foreach ($pages as $page)
        {
            if ($page->getText(null, 'Simple')) {
                $coordinates = $page->getText(null, 'Simple', true);
				//print_r($coordinates);
                //echo 'Found it (in pspoints...) on x coordinates: ' . $coordinates['x'] . ' and y coordinates ' . $coordinates['y'] . ' on page ' . $i;
            }            
            $i++;
        }
?>