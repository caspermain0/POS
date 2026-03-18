<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$connection2 = @pg_connect ("host=ss01 dbname=ped user=$user password=$pass");
$t="INSERCION DE RED MULTICOLOR";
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
	$b1=$_POST["b1"];//BOTON
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmg03.php?sid=".$sid."\">";
	if($b1=="GRABAR")
	{
		$sec=$_GET["sec"];//PROVEEDOR
		$d1=$_GET["d1"];//PROVEEDOR
		$d2=$_POST["d2"];//REFERENCIA
		//$d3=$_POST["d3"];//DESCRIPCION
		$d4=$_POST["d4"];//TALLA
		$d5=$_POST["d5"];//CANTIDAD
		$d6=$_POST["d6"];//PRECIO
		$d7=$_POST["d7"];//PAQUETE
		$tm="NO DIGITO CORRECTAMENTE ALGUN VALOR";
		if( (is_numeric($d1)) and ($d2!="") and (is_numeric($d5)) and ($d5>0) and (is_numeric($d6)) and ($d6>0) )
		{
			$query = "SET client_encoding ='LATIN1';";
			$result = pg_query($connection, $query);
			$query = "SET client_encoding ='UTF-8';";
			$result = pg_query($connection2, $query);
			$query = "SELECT f4 FROM pedrefer WHERE f1=$d1 AND trim(f3)='$d2' AND f6=$sec";
			$result = pg_query($connection2, $query) or die("Error in query: $query." .pg_last_error($connection));
			$rows = pg_num_rows($result);
			$tm=$query;
			if($rows!=0)
			{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$d2=strtoupper($d2);
				$d3=strtoupper(substr($row['f4'],0,40));
				if(!is_numeric($d4))
				{
					$d4=strtoupper($d4);
				}
				$query = "INSERT INTO pvmg0002 VALUES(nextval('pvmg0002_f1_seq'),'$d1','$d2','$d3','$d5','$d6','$d4','$d7')";
				$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
				$tm="SE INSERTO CORRECTAMENTE UN CONTENIDO A ESTE PAQUETE";
			}
		}
		pg_close($connection);
		$tmp="<META http-equiv=\"refresh\" content=\"5; URL=posxmg03.php?sid=".$sid."&d1=$d1\">";
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
}
include('footer.html');
?>


