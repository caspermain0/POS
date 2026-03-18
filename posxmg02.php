<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"];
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
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmg01.php?sid=".$sid."\">";
	$query = "SELECT * FROM pvmg0001 WHERE f1=(SELECT max(f1) FROM pvmg0001)";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	$row = ($rows>0)?pg_fetch_array($result, 0, PGSQL_ASSOC):"";
	if(($row['f7']=="t")or($rows==0))
	{
		$d1=$_POST["d1"];//SECCION
		$d2=$_POST["d2"];//RESPONSABLE
		if( (is_numeric($d1)) and  (is_numeric($d2)) )
		{
			$query = "SELECT * FROM pvsc0001 WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows!=0)
			{
				$query = "SELECT * FROM pvpr0001 WHERE f1=$d2";
				$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$fec=date("Y-m-d",time());
					$query = "INSERT INTO pvmg0001 VALUES(nextval('pvmg0001_f1_seq'),(SELECT max(f1) FROM pvct0000),$d1,$d2,'$fec',$c1,'n','0','0','0','0','0','n')";
					$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
					$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmg03.php?sid=".$sid."\">";
				}
			}
		}
	}else{
		$tmp="<META http-equiv=\"refresh\" content=\"10; URL=posxmg03.php?sid=".$sid."\">";
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

