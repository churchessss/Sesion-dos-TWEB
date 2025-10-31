<?php include_once "inc/codigo_inicializacion.php"; ?>

<!--?php define("TITULO_PAGINA", "Controlador personas");?-->

<?php 
if (array_key_exists('nuevaPersona', $_POST)) { 
	$nombre = comprobar_entrada($_POST["fNombre"]);
	$email = comprobar_entrada($_POST["fEmail"]);
	$website = comprobar_entrada($_POST["fWebsite"]);
	$comentario = comprobar_entrada($_POST["fComentario"]);
	$sexo = comprobar_entrada($_POST["fSexo"]);
	
	$resultado= nuevaPersona($conexionBD, $nombre, $email, $website, $comentario, $sexo);
	if ($resultado==OK)
		header ("Location: indice-personas.php?resultado=persona-added", true, 303);
	else
		header ("Location: indice-personas.php?resultado=persona-ko", true, 303);
	exit();
}

?>	

<!--?php cabeceraPlantilla();?-->

	<!--div class="contenido-principal">
		Este es el "controlador de personas" (no debería verse este mensaje)
	</div--> 

<!--?php // con esta invocación se genera el HTML que aparece al FINAL de todas las páginas (plantilla) ?-->
<!--?php piePlantilla();?-->
<?php include_once "inc/codigo_finalizacion.php"; ?>
