<?php

try {
	
	
	echo 'inicia proceso';

	echo '<br> continua proceso';
	
	throw new Exception('existio un error, provocado',0);
	
	echo '<br> continua proceso';
	
	}

	catch (Exception $e)
	{
		echo '<br>'.$e;
		
	}
	
?>