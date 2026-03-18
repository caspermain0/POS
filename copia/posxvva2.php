<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="AUTORIZACION DE REIMPRESION DE VOLANTE";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
	?></BODY>
	</HTML>
	<?
}
else
{
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxvva1.php?sid=".$sid."\">";
	$d1=$_POST["d1"];//DIA
	$d2=$_POST["d2"];//MES
	$d3=$_POST["d3"];//ANO
	$d4=$_POST["d4"];//CLAVE
	almacen();
	$alm=cadena($alm,2);
	$cla=((date("Y",time())*360)+(date("m",time())*30*date("d",time()))).$alm;
	if($d4==$cla)
	{
		$fec=$d3."-".$d2."-".$d1;
		$query = "UPDATE pvct0002 SET f7=2 WHERE f1='$fec'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$tm="SE AUTORIZO A REIMPRIMIR VOLANTE DE ".$mes[$d2-1]." ".$d1." DE ".$d3;
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxvvi1.php?sid=".$sid."\">";
	}else{
		$tm="NO DIGITO CORRECTAMENTE LA CLAVE";
	}
	pg_close($connection);
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?impdat($tm,4,1);?>
	</BODY>
	</HTML>
	<?
}
?>
