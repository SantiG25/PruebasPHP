<html>
<head>
<title>NUEVO1</title>
</head>
<body>

	      <?php
		
		
		$dni= $_REQUEST['dni'];
		$nombre= $_REQUEST['nombre'];
		
		$host = "localhost";
		$port = "5432";
		$user = "postgres";
		$pass = "postgres";
		$dbname = "prog3";
		
		//echo "ANTES CONEXION";
		
		
		
		try {
			$conectado = pg_connect("host=$host port=$port user=$user password=$pass dbname=$dbname");
			}
			catch(Exception $e)
			{
		 		echo $e->getmessage();  
			}
			
		try {  
			$sql="INSERT INTO alumnos (dni,nombre) VALUES('$dni','$nombre')";
			$resultado=pg_query($sql);
			echo "el alumno fue cargado con exito";
			}
			catch (Exception $p)
			{
		 		echo $p->getmessage();  
			}			
			
			
?>


</body>
</html>