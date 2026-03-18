<?
include('func.php');
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR ** $sid",5,1);
}
else
{
	$d1=$_POST["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$d4=$_POST["d4"];
	$d5=$_POST["d5"];
	$d6=$_POST["d6"];
	$d7=$_POST["d7"];
	$d8=$_POST["d8"];
	$d9=$_POST["d9"];
	$d10=$_POST["d10"];
	$con=$_POST["con"];
	$ccon=$con;
	$t="CONSULTA";
	vinculos($t);
	$fh1=$d2."-".$d1."-".$d3;
	$fh2=$d2."-".$d1."-".$d4;
	switch($d8)
	{
		case 0:
			$fh=date("Y-m-d",time());
			if($d5=="")
			{
				$n="I";
				if($d6==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d7==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d9==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d10==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				switch($n)
				{
					case 'I1111':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 ORDER BY f5";
						break;
					case 'I1101':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND NOT f8='I' ORDER BY f5";
						break;
					case 'I1011':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND NOT f8='V' ORDER BY f5";
						break;
					case 'I0111':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND (f8='I' OR f8='V' OR (f8='O' AND f3>2000)) ORDER BY f5";
						break;
					case 'I0011':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND (f8='I' OR (f8='O' AND f3>2000)) ORDER BY f5";
						break;
					case 'I0101':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND (f8='V' OR (f8='O' AND f3>2000)) ORDER BY f5";
						break;
					case 'I1001':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND f8='O' ORDER BY f5";
						break;
					case 'I1110':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND (f8='I' OR f8='V' OR (f8='O' AND f3<2000)) ORDER BY f5";
						break;
					case 'I1100':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND (f8='V' OR (f8='O' AND f3<2000)) ORDER BY f5";
						break;
					case 'I1010':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND (f8='I' OR (f8='O' AND f3<2000)) ORDER BY f5";
						break;
					case 'I0110':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND NOT f8='O' ORDER BY f5";
						break;
					case 'I0010':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND f8='I' ORDER BY f5";
						break;
					case 'I0100':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND f8='V' ORDER BY f5";
						break;
					case 'I1000':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND f8='O' AND f3<2000 ORDER BY f5";
						break;
					case 'I0001':
						$query = "SELECT * FROM pvpr0002 WHERE f2 ='$fh' AND NOT f7 AND f8='O' AND f3>2000 ORDER BY f5";
						break;
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				$ct1=tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$result,$rows,$connection,$sid,$con);
			}else{
				$z=0;
				$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2='$fh' AND NOT f7  AND f8='O' ORDER BY f2,f5";
				if(!is_numeric($d5))
				{
					$z=1;
					$d5=strtoupper($d5);
					$h1=substr($d5,0,1);
					$h2=substr($d5,1);
					$d5=0;
					if(($h1=='I')and(is_numeric($h2)))
					{
						$d5=$h2;
						$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2='$fh' AND f8='I' ORDER BY f2,f5";
					}
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows==0)
				{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}else{
					if($z==0)
					{
						if(strlen($d5)<=4)
						{
							$query2 = "SELECT * FROM pvpr0001 WHERE f1='$d5'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
						}
						else
						{
							$query2 = "SELECT * FROM pvpr0003 WHERE f1='$d5'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
						}
					}
					else
					{
						$query2 = "SELECT * FROM pvpr0004,pvprov01 WHERE pvpr0004.f1=$d5 AND pvpr0004.f3=pvprov01.f1";
						$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
						$row2 = pg_fetch_array($result2, 0);
						$n=$row2[1]." - ".substr($row2[4],0,25);
					}
					impdat("CONSULTA DE INGRESOS AL EDIFICIO",5,1);
					impdat($n,4,0);
					etabla2();
					echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
					$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
					ctabla2($row);
					?>
					</TABLE>
					<BR>
					<BR>
					<?
				}
			}
			break;
		case 1:
			if($d5==""){
				$n="I";
				if($d6==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d7==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d9==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d10==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				switch($n)
				{
					case 'I1111':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' ORDER BY f2,f5";
						break;
					case 'I1110':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR f8='V' OR (f8='O' AND f3<2000)) ORDER BY f2,f5";
						break;
					case 'I1101':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND NOT f8='I' ORDER BY f2,f5";
						break;
					case 'I1100':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='V' OR (f8='O' AND f3<2000)) ORDER BY f2,f5";
						break;
					case 'I1011':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND NOT f8='V' ORDER BY f2,f5";
						break;
					case 'I1010':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR (f8='O' AND f3<2000)) ORDER BY f2,f5";
						break;
					case 'I0111':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR f8='V' OR (f8='O' AND f3>2000)) ORDER BY f2,f5";
						break;
					case 'I0110':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND NOT f8='O' ORDER BY f2,f5";
						break;
					case 'I0011':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR (f8='O' AND f3>2000)) ORDER BY f2,f5";
						break;
					case 'I0010':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='I' ORDER BY f2,f5";
						break;
					case 'I0101':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='V' OR (f8='O' AND f3<2000)) ORDER BY f2,f5";
						break;
					case 'I0100':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='V' ORDER BY f2,f5";
						break;
					case 'I1001':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='O' ORDER BY f2,f5";
						break;
					case 'I1000':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='O' AND f3<2000 ORDER BY f2,f5";
						break;
					case 'I0001':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='O' AND f3>2000 ORDER BY f2,f5";
						break;
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				$ct1=tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$result,$rows,$connection,$sid,$con);
			}else{
				$z=0;
				$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2 >='$fh1' AND f2 <='$fh2' AND f8='O' ORDER BY f2,f5";
				if(!is_numeric($d5))
				{
					$z=1;
					$d5=strtoupper($d5);
					$h1=substr($d5,0,1);
					$h2=substr($d5,1);
					$d5=0;
					if(($h1=='I')and(is_numeric($h2)))
					{
						$d5=$h2;
						$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2 >='$fh1' AND f2 <='$fh2' AND f8='I' ORDER BY f2,f5";
					}
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows==0)
				{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}else{
					if($z==0)
					{
						if(strlen($d5)<=4)
						{
							$query2 = "SELECT * FROM pvpr0001 WHERE f1='$d5'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
						}
						else
						{
							$query2 = "SELECT * FROM pvpr0003 WHERE f1='$d5'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
						}
					}
					else
					{
						$query2 = "SELECT * FROM pvpr0004,pvprov01 WHERE pvpr0004.f1=$d5 AND pvpr0004.f3=pvprov01.f1";
						$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
						$row2 = pg_fetch_array($result2, 0);
						$n=$row2[1]." - ".substr($row2[4],0,25);
					}
					impdat("CONSULTA DE INGRESOS AL EDIFICIO",5,1);
					impdat($n,4,0);
					etabla2();
					$g=1;
					$ct1=0;
					for ($i=$con; $i<$con+100; $i++)
					{
						if($i<$rows)
						{
							$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
							if($g==1)
							{
								echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
								$g=0;
							}
							else
							{
								echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
								$g=1;
							}
							ctabla2($row);
						}
						else
						{
							$ct1=1;
						}
					}
					?>
					</TABLE>
					<BR>
					<BR>
					<?
					tabla3($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$con,$ct1,$sid,$connection);
				}
			}
			break;
		case 2:
			if($d5==""){
				$n="I";
				if($d6==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d7==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d9==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				if($d10==1)
				{
					$n.="1";
				}else{
					$n.="0";
				}
				switch($n)
				{
					case 'I1111':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' ORDER BY f2,f3,f5";
						break;
					case 'I1110':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' (f8='I' OR f8='V' OR (f8='O' AND f3<2000)) ORDER BY f2,f3,f5";
						break;
					case 'I1101':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND NOT f8='I' ORDER BY f2,f3,f5";
						break;
					case 'I1100':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='V' OR (f8='O' AND f3<2000)) ORDER BY f2,f3,f5";
						break;
					case 'I1011':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND NOT f8='V' ORDER BY f2,f3,f5";
						break;
					case 'I1010':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR (f8='O' AND f3<2000)) ORDER BY f2,f3,f5";
						break;
					case 'I0111':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR f8='V' OR (f8='O' AND f3>2000)) ORDER BY f2,f3,f5";
						break;
					case 'I0110':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND NOT f8='O' ORDER BY f2,f3,f5";
						break;
					case 'I0011':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='I' OR (f8='O' AND f3>2000)) ORDER BY f2,f3,f5";
						break;
					case 'I0010':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='I' ORDER BY f2,f3,f5";
						break;
					case 'I0101':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND (f8='V' OR (f8='O' AND f3<2000)) ORDER BY f2,f3,f5";
						break;
					case 'I0100':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='V' ORDER BY f2,f3,f5";
						break;
					case 'I1001':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='O' ORDER BY f2,f3,f5";
						break;
					case 'I1000':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='O' AND f3<2000 ORDER BY f2,f3,f5";
						break;
					case 'I0001':
						$query = "SELECT * FROM pvpr0002 WHERE f2 >='$fh1' AND f2 <='$fh2' AND f8='O' AND f3>2000 ORDER BY f2,f3,f5";
						break;
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query."-".$n);
				$rows = pg_num_rows($result);
				$ct1=tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$result,$rows,$connection,$sid,$con);
			}else{
				$z=0;
				$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2 >='$fh1' AND f2 <='$fh2' AND f8='O' ORDER BY f2,f5";
				if(!is_numeric($d5))
				{
					$z=1;
					$d5=strtoupper($d5);
					$h1=substr($d5,0,1);
					$h2=substr($d5,1);
					$d5=0;
					if(($h1=='I')and(is_numeric($h2)))
					{
						$d5=$h2;
						$query = "SELECT * FROM pvpr0002 WHERE f3='$d5' AND f2 >='$fh1' AND f2 <='$fh2' AND f8='I' ORDER BY f2,f5";
					}
				}
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows==0)
				{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}else{
					if($z==0)
					{
						if(strlen($d5)<=4)
						{
							$query2 = "SELECT * FROM pvpr0001 WHERE f1='$d5'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
						}
						else
						{
							$query2 = "SELECT * FROM pvpr0003 WHERE f1='$d5'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
						}
					}
					else
					{
						$query2 = "SELECT * FROM pvpr0004,pvprov01 WHERE pvpr0004.f1=$d5 AND pvpr0004.f3=pvprov01.f1";
						$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
						$row2 = pg_fetch_array($result2, 0);
						$n=$row2[1]." - ".substr($row2[4],0,25);
					}
					impdat("CONSULTA DE INGRESOS AL EDIFICIO",5,1);
					impdat($n,4,0);
					etabla2();
					$g=1;
					$ct1=0;
					
					for ($i=$con; $i<$con+100; $i++)
					{
						if($i<$rows)
						{
							$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
							if($g==1)
							{
								echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
								$g=0;
							}
							else
							{
								echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
								$g=1;
							}
							ctabla2($row);
						}
						else
						{
							$ct1=1;
						}
					}
					?>
					</TABLE>
					<BR>
					<BR>
					<?
					tabla3($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$con,$ct1,$sid,$connection);
				}
			}
			break;
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
function tabla1($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$result,$rows,$connection,$sid,$con)
{
	if(($d6==1)or($d7==1)or($d9==1)or($d10==1))
	{
		if($rows==0)
		{
			impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
		}
		else
		{
			$r=1;
			impdat("CONSULTA DE PERSONAS EN EL EDIFICIO",5,1);
			?>
			<TABLE WIDTH=80% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#91cfff>
					<TH WIDTH=11%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>FECHA</B></FONT></FONT></FONT
						</P>
					</TH>
					<TH WIDTH=9%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>C.COSTO</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=9%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>IDENT.</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=45%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>NOMBRE</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=13%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.ENTRADA</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=13%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.SALIDA</B></FONT></FONT></FONT>
						</P>
					</TH>
				</TR>
			<?
			$g=1;
			$ct1=0;
			$ant="";
			for ($i=$con; $i<$con+100; $i++)
			{
				if($i<$rows)
				{
					$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
					$t=$row['f8'];
					$id=$row['f3'];
					$a=0;
					switch($t)
					{
						case 'O':
							$query2 = "SELECT * FROM pvpr0001 WHERE f1='$id'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
							$cc=$row2['f6'];
							break;
						case 'V':
							$query2 = "SELECT * FROM pvpr0003 WHERE f1='$id'";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
							$n=$row2['f2']." ".$row2['f3'];
							$cc=0;
							break;
						case 'I':
							$query2 = "SELECT * FROM pvpr0004,pvprov01 WHERE pvpr0004.f1=$id AND pvpr0004.f3=pvprov01.f1";
							$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
							$row2 = pg_fetch_array($result2, 0);
							$n=$row2[1]." - ".substr($row2[4],0,25);
							$cc=0;
							break;
					}
					if($ant==$id)
					{
						if($g==1)
						{
							echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
						}else{
							echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
						}
					}else{
						$ant=$id;
						if($g==1)
						{
							echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
							$g=0;
						}else{
							echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
							$g=1;
						}
					}
					?>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $row['f2']?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $cc?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $id?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $n?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $row['f5']?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $row['f6']?>
							</FONT></FONT></FONT></P>
						</TD>
					</TR>
					<?
				}
				else
				{
					$ct1=1;
				}
			}
			?>
			</TABLE>
			<BR>
			<BR>
			<?
			tabla3($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$con,$ct1,$sid,$connection);
		}
	}
	return $ct1;
}
function etabla2()
{
	?>
	<TABLE WIDTH=70% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP bgcolor=#91cfff>
			<TH WIDTH=12%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>FECHA</B></FONT></FONT></FONT
				</P>
			</TH>
			<TH WIDTH=12%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>IDENT.</B></FONT></FONT></FONT>
				</P>
			</TH>
			<TH WIDTH=20%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.ENTRADA</B></FONT></FONT></FONT>
				</P>
			</TH>
			<TH WIDTH=20%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.SALIDA</B></FONT></FONT></FONT>
				</P>
			</TH>
		</TR>
		<?
}
function ctabla2($row)
{
	?>
		<TD ALIGN=LEFT>
			<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
			<?echo $row['f2']?>
			</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=LEFT>
			<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
			<?echo $row['f3']?>
			</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=LEFT>
			<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
			<?echo $row['f5']?>
			</FONT></FONT></FONT></P>
		</TD>
		<TD ALIGN=LEFT>
			<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
			<?echo $row['f6']?>
			</FONT></FONT></FONT></P>
		</TD>
	</TR>
	<?
}
function tabla3($d1,$d2,$d3,$d4,$d5,$d6,$d7,$d8,$d9,$d10,$con,$ct1,$sid,$connection)
{
	?>
	<TABLE WIDTH=100% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=50% align=center>
	<?
	if($con!=0)
	{
		$tmp1="<FORM ACTION=\"posxrlc2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d4\" value=".$d4." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d5\" value=".$d5." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d6\" value=".$d6." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d7\" value=".$d7." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d8\" value=".$d8." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d9\" value=".$d9." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d10\" value=".$d10." >\n";
		print $tmp1;
		$w=$con-100;
		$tmp1="<input type=\"hidden\" name=\"con\" value=".$w." >\n";
		print $tmp1;
		?>
		<INPUT TYPE="submit" value="ANTERIOR">
		</FORM>
		<?
	}
		?>
			</TD>
			<TD WIDTH=50% align=center>
		<?
	if($ct1==0)
	{
		$tmp1="<FORM ACTION=\"posxrlc2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d4\" value=".$d4." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d5\" value=".$d5." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d6\" value=".$d6." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d7\" value=".$d7." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d8\" value=".$d8." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d9\" value=".$d9." >\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d10\" value=".$d10." >\n";
		print $tmp1;
		$w=$con+100;
		$tmp1="<input type=\"hidden\" name=\"con\" value=".$w." >\n";
		print $tmp1;
		?>
		<INPUT TYPE="submit" value="SIGUIENTE">
		</FORM>
		<?
	}
	?>
			</TD>
		</TR>
	</TABLE>
	<?
}
?>
