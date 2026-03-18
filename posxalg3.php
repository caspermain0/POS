<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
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
	$t="LISTA DE ALMUERZOS DE ".$d1;
	vinculos($t);
	$b1=$_POST["b1"];
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxal01.php?sid=".$sid."\">";
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	if($b1!="CANCELAR")
	{
		$d1=$_GET["d1"];
		$query = "SELECT * FROM pvcm0001 WHERE NOT f3";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
  		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$f1=$row['f1'];
			$query = "SELECT * FROM pvcm0002 WHERE f3='$d1' AND f6='ALMUERZOS'";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$query = "INSERT INTO pvcm0002 VALUES (nextval('pvcm0002_f1_seq'),'$f1','$d1','PERSONAL ONLY','DOCUMENTO ADJUNTO','ALMUERZOS','0')";
				$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
			}
		}
		else
		{
			$query = "SELECT * FROM pvct0000";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$al=$row['f1'];
			$query = "INSERT INTO pvcm0001 VALUES (nextval('pvcm0001_f1_seq'),'$al','n')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
			$query = "SELECT * FROM pvcm0001 WHERE NOT f3";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			$f1=$row['f1'];
			$query = "INSERT INTO pvcm0002 VALUES (nextval('pvcm0002_f1_seq'),'$f1','$d1','PERSONAL ONLY','DOCUMENTO ADJUNTO','LISTAS','0')";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
		}
		$query = "SELECT * FROM pvcm0002 WHERE f3='$d1' AND f6='ALMUERZOS'";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados ".$query);
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$f1=$row['f1'];
		$query = "SELECT * FROM pvcm0003 WHERE f1 ='$d1' ORDER BY f7;";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion ".$query);
		$rows = pg_num_rows($result);
		$tot=0;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$cod=$row['f7'];
			$a="r".$cod;
			$rec=$_POST["$a"];
			$b="hs".$cod;
			$hs=$_POST["$b"];
			$c="he".$cod;
			$he=$_POST["$c"];
			$query2 = "UPDATE pvcm0003 SET f3='$hs',f4='$he',f5='$rec',f6='$f1' WHERE f1 ='$d1' AND f7='$cod'";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion ".$query);
			if($rec==1)
			{
				$tot+=$row['f2'];
			}
		}
		$query2 = "UPDATE pvcm0002 SET f7='$tot' WHERE f1 ='$f1'";
		$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion ".$query);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>
