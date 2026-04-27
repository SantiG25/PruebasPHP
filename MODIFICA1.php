<html>
<head>
<title>MODIFICA1</title>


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
			?>
			
			<form action= "MODIFICA2.php" method="post">

			<input type="hidden" name="dni" value="<?php echo $reg['dni'] ?>">
			<br>
			Editar NOMBRE:
			<input type="text" name="nombre" value="<?php echo $reg['nombre'] ?>">
			<br>

			<input type="submit" value="Modificar">
			</form>
			<?php
			}
			
		else
			{
				echo "El DNI no existe o fue escrito incorrectamente";	
			}
		}

	
?>

</body>
</html>


