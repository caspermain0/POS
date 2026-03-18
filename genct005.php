<?php
	$hos="192.168.1.1";
	$dbn="nom";
	$use="postgres";
	$pas="postgres";
	$connection5 = @pg_connect ("host=$hos dbname=$dbn user=$use password=$pas");
	if(!$connection5)
		{
		$t=" NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn.", POR FAVOR REVISE Y VUELVA A INGRESAR";
		impmess($t,3);
		exit();
		}
?>
