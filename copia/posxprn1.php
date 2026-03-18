<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$me=$HTTP_SESSION_VARS["mes"];
$di=$HTTP_SESSION_VARS["dia"];
$an=$HTTP_SESSION_VARS["ano"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CANCELACION DE PAGO A PROVEEDOR";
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
	$tmdi=$di+1;
	$tmme=$me;
	$tman=$an;
	if(!checkdate($tmme,$tmdi,$tman))
	{
		$tmdi=1;
		$tmme++;
		if(!checkdate($tmme,$tmdi,$an))
		{
			$tmme=1;
			$tman++;
		}
	}
	$fecf2=$tman."-".$tmme."-".$tmdi;
	$fecf1=$an."-".$me."-".$di;

	$d4=$_POST["d4"];//NO. VALE
	$d5=$_POST["d5"];//BENEFICIARIO
	$d6=$_POST["d6"];//VALOR
	$d7=$_POST["d7"];//FORMA PAGO
	if( (is_numeric($d4)) and ($d5!="") and (is_numeric($d6)) )
	{
		$d5=strtoupper($d5);
		$fec=$d3."-".$d1."-".$d2;
		$query = "INSERT INTO pvcv0002 VALUES(nextval('pvcv0002_f1_seq'),'$d4','$d5','$d6','$fecf2','$d6','$d7')";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$query = "INSERT INTO pvcv0004 VALUES(nextval('pvcv0004_f1_seq'),'$fecf1','$d6','$d7',(SELECT max(f1) FROM pvcv0002),'0')";
		$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
		$tm="SE INSERTO CORRECTAMENTE EL PAGO";
	}else{
		$tm="";
	}
	pg_close($connection);
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxpr01.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>

