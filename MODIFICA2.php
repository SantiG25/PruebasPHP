<html>
<head>
<title>MODIFICA2</title>


</head>
<body>

<?php
		
		$dni = $_REQUEST['dni'];
		$nombre = $_REQUEST['nombre'];

		$host = "localhost";
		$port = "5432";
		$user = "postgres";
		$pass = "postgres";
		$dbname = "prog3";
		
		
		$conectado = pg_connect("host=$host port=$port user=$user password=$pass dbname=$dbname");
		if (!$conectado)
		{
			die('error conectando'. pg_error());
		}
		else
		{	
			$query = "UPDATE alumnos SET nombre='$nombre' where dni='$dni'";
			
			$registros=pg_query ($query);
			echo "Los Datos fueron Moficados con Exito!!";
			
			pg_close($conectado);
		}
?>

</body>
</html>


