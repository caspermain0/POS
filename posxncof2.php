<?
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="GASTO - CAJA MENOR";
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
	$d1=$_GET["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxncof1.php?sid=".$sid."\">";
	echo $tmp;
	if(($d2=="0")or(!is_numeric($d3))or($d3<=0))
	{
		$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
	}else{
		$query = "SELECT * FROM pvncof01 WHERE NOT f3";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$f1=$row['f1'];
			$query = "INSERT INTO pvncof02 VALUES (default,'$f1','$d2',$d3,now(),$c1)";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados".$query);
		}
		else
		{
			$query = "SELECT * FROM pvct0000";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$al=$row['f1'];
			$query = "INSERT INTO pvncof01 VALUES (default,'$al','n')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados".$query);
			$query = "SELECT * FROM pvncof01 WHERE NOT f3";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$f1=$row['f1'];
			$query = "INSERT INTO pvncof02 VALUES (default,'$f1','$d2',$d3,now(),$c1)";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados".$query);
		}
		$tm="SE INSERTO CORRECTAMENTE LA NECESIDAD";
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<?impdat($tm,4,1)?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>
