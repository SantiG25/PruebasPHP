<?php

$edad =17;

try {
	
	if ($edad <18){
	throw new Exception('MENOR DE EDAD',0);
				  }
	else {echo "se guarda la informacion";}
	
	
	}

	catch (Exception $e)
	{
		echo '<br>'.$e->getmessage();
		
	}
	
?>