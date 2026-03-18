<?
	$hos="192.168.1.1";
	$dbn="ped";
	$use="postgres";
	$pas="postgres";
	$connection4 = @pg_connect ("host=$hos dbname=$dbn user=$use password=$pas");
	if(!$connection4)
		{
		$t=" NO HAY CONEXION A LA BASE DE DATOS -- ".$dbn.", POR FAVOR REVISE Y VUELVA A INGRESAR";
		impmess($t,3);
		exit();
		}
?>
