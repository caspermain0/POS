<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="MODIFICAR ITEM DE CAJA MENOR";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$_POST["d1"];//ID PVCM0002
	$d2=$_POST["d2"];//MES
	$d3=$_POST["d3"];//DIA
	$d4=$_POST["d4"];//ANO
	$d5=$_POST["d5"];//BENEFICIARIO
	$d6=$_POST["d6"];//IDENTIFICACION
	$d7=$_POST["d7"];//CONCEPTO
	$d8=$_POST["d8"];//VALOR
	$b1=$_POST["b1"];//BOTON DE ACEPTAR
	$tm="";
	switch($b1)
	{
		case 'GUARDAR CAMBIOS':
			if( ($d5!="") and ($d6!="") and ($d7!="") and (is_numeric($d8)) and ($d8>0) )
			{
				$d5=strtoupper($d5);
				$d6=strtoupper($d6);
				$d7=strtoupper($d7);
				$fec=$d4."-".$d2."-".$d3;
				$query = "UPDATE pvcm0002 SET f3='$fec',f4='$d5',f5='$d6',f6='$d7',f7='$d8' WHERE f1=$d1";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE ACTUALIZO CORRECTAMENTE ESTE ITEM";
			}else{
				$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
			}
			break;
		case 'ELIMINAR ITEM':
			$query = "DELETE FROM pvcm0002 WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
			$tm="SE ELIMINO CORRECTAMENTE EL ITEM";
			break;
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxcm01.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>

