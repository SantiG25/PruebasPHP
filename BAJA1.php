<html>
<head>
<title>BAJA1</title>


</head>
<body>

<?php
		
		$dni = $_REQUEST['dni'];
		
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
			$sql="SELECT * FROM alumnos where dni='$dni'";
			$resultado=pg_query($sql);	
			
			if ($reg = pg_fetch_array($resultado))
			{
				pg_query ("delete from alumnos where dni= '$dni'");
				echo "Se efectuo el borrado del alumno correctamente";	
				pg_close($conectado);			
			}
			else
			{
				echo "El DNI no existe o fue escrito incorrectamente";	
			}
		
		
		}

	
?>

</body>
</html>


