<?php
	$hos="localhost";
	$dbn="pos";
	$use="postgres";
	$pas="postgres";
	$connection = @pg_connect ("host=$hos dbname=$dbn user=$use password=$pas");
	if(!$connection)
		{
		$t=" NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn.", POR FAVOR REVISE Y VUELVA A INGRESAR";
		impmess($t,3);
		exit();
		}
?>
