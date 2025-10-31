<?php include_once "inc/codigo_inicializacion.php"; ?>

<?php define("TITULO_PAGINA", "Otra página de contenido ...");?>

<?php // con esta invocación se genera el HTML que aparece al COMIENZO de todas las páginas (plantilla) ?>
<?php cabeceraPlantilla();?>

	<div class="container">
		El contenido exclusivo de esta otra página, se incluiría aquí ...
	</div>

<?php // con esta invocación se genera el HTML que aparece al FINAL de todas las páginas (plantilla) ?>
<?php piePlantilla();?>
<?php include_once "inc/codigo_finalizacion.php"; ?>
