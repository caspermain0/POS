<?php
$hos_con="192.168.1.1";
	$dbn_con="con";
	$use_con="postgres";
	$pas_con="postgres";
  	$connection1 = @pg_connect ("host=$hos_con dbname=$dbn_con user=$use_con password=$pas_con");
	/*if(!$connection1)
		{
		echo " NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn_con.", POR FAVOR REVISE Y VUELVA A INGRESAR";
// 		impmess($t,3);
		exit();
		}*/



?>

 
