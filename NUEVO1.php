<html>
<head>
<title>NUEVO1</title>
</head>
<body>

<?php
		
		
		$nombre= $_REQUEST['Nombre'];
		$apellido= $_REQUEST['Apellido'];
		
		$host = "localhost";
		$port = "5432";
		$user = "postgres";
		$pass = "admin123";
		$dbname = "Prog3";
		
		
			$conectado = pg_connect("host=$host port=$port user=$user password=$pass dbname=$dbname");
			if (!$conectado)
			{
				die('error conectando'. pg_last_error());
			}
			else
			{			
				$sql="INSERT INTO Alumnos (nombre) VALUES('$nombre','$apellido')";
				$resultado=pg_query($sql);
				
				echo "el alumno fue cargado con Exito";
				
				pg_close($conectado);
			}
?>


</body>
</html>