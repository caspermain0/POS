<?
include('func.php');
include ('genct001.php');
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
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
	$d1=$_POST["d1"];//BONO
	$b1=$_POST["b1"];//BOTON
	$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmgcm1.php?sid=".$sid."\">";
	if($b1=="ACEPTAR")
	{
	  $iva = 0;
	  $biva = 0;
	  $vtot = 0;
	  $query2 = "SELECT sum(t1.f8) AS val,t3.f3 as iva FROM pvvncm02 as t1,pvsc0001 as t2,pviv0001 as t3 WHERE t1.f1=$d1 AND t1.f4=t2.f1 AND t2.f3=t3.f1 group by t3.f3;";
	  $result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados $query2");
	  $rows2 = pg_num_rows($result2);
	  for($i=0;$i<$rows2;$i++)
	  {
		  $row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
		  $vtot+=$row2['val'];
		  $iva+=round($row2['val']*$row2['iva']);
		  $biva+=round($row2['val']*(1-$row2['iva']));
	  }
	  if($vtot>0)
	  {
	    $query = "UPDATE pvvncm01 SET f7=$vtot,f8=$iva,f9=$biva,f11='t' WHERE f1=$d1";
	    $result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");

		//CONSULTA SI EL CLIENTE TRAJO FACTURA O NO
		$query3 = "SELECT * FROM pvvncm01 WHERE f1=$d1 AND (f4 LIKE '%NO%' OR f4 LIKE '%FACT%' OR f4 LIKE '%TIENE%')";
	    $result3 = pg_query($connection, $query3) or die("No tiene acceso a esto o datos duplicados");
		$rows3 = pg_num_rows($result3);
		if ($rows3==1)
		{
			//AQUI VA LA GRABACION EN cbdevmec
			$ide="222222222222";
			$prn="CONSUMIDOR";$pra="FINAL";
			$tpi="13";
			$dgv="";
			$drc="CL 59 8 47";
			$cel="6012127777";
			$em1="contabilidad@almacenesonly.com";
			$fec=date("Y-m-d",time());
			$nitf="860036892";

			$query4 = "SELECT max(f1) as f1 FROM pvct0000";
			$result4 = pg_query($connection, $query4) or die("No tiene acceso a esto o datos duplicados");
			$row4 = pg_fetch_array($result4, 0, PGSQL_ASSOC);
			$x16 = $row4['f1'];

			$query5 = "INSERT INTO cbdevmec VALUES (default,$tpi,'$ide','','','$prn','','$pra','',169,23,256,'$drc','$cel','$em1',$x16,'0','0','2','$fec','$nitf',null,'','0',1,1,$vtot,'0','$d1')";
			$result5 = pg_query($connection1, $query5) or die("No se pudo grabar el bono sin referencia a FE en cbdevmec $query5");

			$query6 = "SELECT * FROM cbdevmec WHERE f29='$d1'";
			$result6 = pg_query($connection1, $query6) or die("No se pudo consultar el consecutivo f1 del bono $d1 - $query6");
			$row6 = pg_fetch_array($result6, 0, PGSQL_ASSOC);
			$csc_bon = $row6['f1'];

			$query7 = "SELECT * FROM pvvncm02 WHERE f1=$d1";
			$result7 = pg_query($connection, $query7) or die("No se pudo consultar el contenido del bono para grabarlo en contablidad - $query7");
			$rows7 = pg_num_rows($result7);
			if ($rows7>0)
			{
				for($j=0;$j<$rows7;$j++)
				{
					$row7 = pg_fetch_array($result7, $j, PGSQL_ASSOC);
					$csc_art = $row7['f2'];
					$vendedor = $row7['f3'];
					$seccion = $row7['f4'];
					$cantidad = $row7['f5'];
					$producto = $row7['f6'];
					$valor_unitario = $row7['f7'];
					$valor_total = $row7['f8'];
					$almacen = $row7['f9'];

					$query8 = "SELECT f3 FROM prodsecc WHERE f1=$seccion and f2=$producto";
					$result8 = pg_query($connection, $query8) or die("No se pudo consultar la descripción del artículo para grabar en devnofac");
					$row8 = pg_fetch_array($result8, 0, PGSQL_ASSOC);
					$descripcion = $row8['f3'];

					$query9 = "INSERT INTO devnofac VALUES (default, $csc_bon, $seccion, $producto, $cantidad, $valor_unitario, $valor_total,'$descripcion')";
					$result9 = pg_query($connection1, $query9) or die("No se pudo grabar el contenido del bono $d1 en devnofac $query9");
				}
			}

		}

		


	  }
	}
	echo $tmp;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	  //echo $query;
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html')
?>

