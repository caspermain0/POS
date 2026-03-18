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
$t="MODIFICAR CAJAS MECANICAS";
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
	$w=0;
	$d1=$_POST["d1"];//ID PVMV0003
	$d2=$_POST["d2"];//NO. CAJA
	$d3=$_POST["d3"];//VALOR VENTA TOTAL
	$d4=$_POST["d4"];//NO. REPOSICION
	$d5=$_POST["d5"];//CAJERA
	$b1=$_POST["b1"];//CAJERA
	if($b1=="ACEPTAR")
	{
		if((is_numeric($d2))and(is_numeric($d3))and(is_numeric($d4))and(is_numeric($d5)))
		{
			$query = "SELECT * FROM pvmv0003 WHERE f3=$d2 AND f4=$d1 AND NOT f1=$d1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
			$rows = pg_num_rows($result);
			if($rows!=0)
			{
				$tm="ESTA CAJA YA ESTA CREADA EN ESTA FECHA";
			}else{
				$query = "SELECT * FROM pvpr0001 WHERE f1=$d5";
				$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
				$rows = pg_num_rows($result);
				if($rows==0)
				{
					$tm="NO EXISTE ESTE CODIGO DE CAJERA";
				}else{
					$w=1;
					$query = "UPDATE pvmv0003 SET f3=$d2,f5=$d3,f6=$d4,f7=$d5 WHERE f1=$d1";
					$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
					$tm="SE MODIFICO CORRECTAMENTE LA CAJA MECANICA";
				}
			}
		}else{
			$tm="NO DIGITO CORRECTAMENTE ALGUN DATO";
		}
	}
	else
	{
		$w=1;
		$tm="";
	}
	pg_close($connection);
	if($w==0)
	{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxvve1.php?sid=".$sid."&d1=".$d1."\">";
	}else
	{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxvvm1.php?sid=".$sid."\">";
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0"><BR><BR><BR>
	<?
	impdat($tm,4,1);
	include('footer.html');
}
?>
