<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="CUADRE DE VENTAS";
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c2=$HTTP_SESSION_VARS["c2"];
$c3=$HTTP_SESSION_VARS["c3"];
$c4=$HTTP_SESSION_VARS["c4"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$_POST["d1"];//clave
	$b1=$_POST["b1"];//boton
	if($b1=="ACEPTAR")
	{
		almacen();
		$alm=cadena($alm,2);
		$cla=((date("Y",time())*360)+(date("m",time())*30*date("d",time()))).$alm;
		if($d1==$cla)
		{
			$query = "SELECT max(f1) AS f1 FROM pvcv0001";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$mx=$row['f1'];
			$query = "DELETE FROM pvcv0001 WHERE f1=$mx";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$mx--;
			$query = "UPDATE pvcv0001 SET f4='2000-01-01' WHERE f1=$mx";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$query = "SELECT setval('pvcv0001_f1_seq',$mx)";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$tm="AUTORIZACION EXITOSA";
			$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxcv00.php?sid=".$sid."\">";
		}else{
			$tm="LA CLAVE NO ES CORRECTA";
			$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxcvinc.php?sid=".$sid."\">";
		}
	}else{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxcvinc.php?sid=".$sid."\">";
		$tm="";
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?
	impdat($tm,5,1);
	pg_close($connection);
}
include('footer.html');
?>
