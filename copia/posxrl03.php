<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c1=$HTTP_SESSION_VARS["c1"];
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CONTROL DE HORARIO";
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
	$d1=$_POST["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$d4=$_POST["d4"];
	$b1=$_POST["b1"];
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrl01.php?sid=".$sid."\">";
	echo $tmp;
	if($b1==ACEPTAR)
	{
		$hora=date("H:i:s",time());
		if($d2==0)
		{
			$fecha=date("Y-m-d",time());
			$query = "INSERT INTO pvpr0002 VALUES (nextval('pvpr0002_f1_seq'),'$fecha', '$d1', '$c1', '$hora','0:0:0','n','$d3')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$query = "UPDATE pvpr0003 SET f4 = f4 +1 WHERE f1 = '$d1' ";
			$result = @pg_query($connection, $query);
		}
		else
		{
			$query3 = "UPDATE pvpr0002 SET f6='$hora',f7='y' WHERE f1 = $d2";
			$result3 = pg_query($connection, $query3) or die("No tiene acceso a borrar esta informacion");
		}
		if( (is_numeric($d4)) and ($d4>100000) )
		{
			$query3 = "UPDATE pvpr0004 SET f4=$d4 WHERE f1 = $d1";
			$result3 = pg_query($connection, $query3) or die("No tiene acceso a borrar esta informacion");
		}
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

