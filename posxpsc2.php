<?
include('func.php');
$cargo=array("ADMINISTRADOR","ARCHIVO","ASEADORA","AUXILIAR","CAJERA","CARPINTERO","CELADOR","COMPRAS","CONDUCTOR","CONTADOR",
"DECORADOR","EMPACADORA","GERENTE DE COMPRAS","GERENTE GENERAL","INTENDENTE","JEFE DEPOSITO","JEFE PERSONAL","JEFE SECCION",
"JEFE TIPOGRAFIA","MANTENIMIENTO","MENSAJERO","OPERARIO","PUBLICIDAD","RECEPCION","REVISORA","SECRETARIA","SISTEMAS","SUPERVISORA",
"VIGILANTE","JEFE TELAS","SUBJEFE","SENA2","OBRERO","VENDEDOR","JEFE DECORADOR","JEFE MANTENIM.","ASISTENTE","ELECTRICISTA");
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");

$t="CONSULTA DE PERSONAL";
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

	$d1=$_POST["d1"];//0 ALFABETICO - 1 POR CARGO - 2 POR SECCION - 3 POR PISO
	$d2=$_POST["d2"];//CARGO
	$d3=$_POST["d3"];//SECCION
	$d4=$_POST["d4"];//PISO
	$d5=$_POST["d5"];//CODIGO
	$d6=$_POST["d6"];//FIJOS
	$d7=$_POST["d7"];//EXTRAS
	$a=0;
	if(($d6==1)or($d7==1))
	{
		if($d5=="")//NO POR CODIGO
		{
			switch($d1)
			{
				case 0:
					$a=1;
					$tit="CONSULTA PERSONAL - POR ORDEN ALFABETICO";
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm ORDER BY pvpr0001.f3";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f1<2000 ORDER BY pvpr0001.f3";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f1>2000 ORDER BY pvpr0001.f3";
					}
					break;
				case 1:
					$a=1;
					$tit="CONSULTA PERSONAL - ".$cargo[$d2-1];
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f5=$d2 ORDER BY pvpr0001.f1";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f5=$d2 AND pvpr0001.f1<2000 ORDER BY pvpr0001.f1";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvpr0001.f5=$d2 AND pvpr0001.f1>2000 ORDER BY pvpr0001.f1";
					}
					break;
				case 2:
					$a=1;
					$tit="CONSULTA PERSONAL - POR SECCION";
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f2=$d3 ORDER BY pvpr0001.f1";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f2=$d3 AND pvpr0001.f1<2000 ORDER BY pvpr0001.f1";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f2=$d3 AND pvpr0001.f1>2000 ORDER BY pvpr0001.f1";
					}
					break;
				case 3:
					$a=1;
					$tit="CONSULTA PERSONAL - POR PISO ".$d4;
					if($d6==1)
					{
						if($d7==1)
						{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f3=$d4 ORDER BY f3";
						}else{
							$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f3=$d4 AND pvpr0001.f1<2000 ORDER BY pvpr0001.f3";
						}
					}else{
						$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f6=$alm AND pvprub01.f3=$d4 AND pvpr0001.f1>2000 ORDER BY pvpr0001.f3";
					}
					break;
			}
		}else{
			if(is_numeric($d5)and($d5>0))
			{
				$a=1;
				$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND  pvpr0001.f1 ='$d5' AND pvpr0001.f6=$alm ";
				$tit="CONSULTA PERSONAL";
			}
		}
	}
	if($a==1)
	{
		tabla($query,$connection,$tit,$cargo,$sid,$d1,$d2,$d3,$d4,$d5,$d6,$d7);
	}else{
		$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxpsc1.php?sid=".$sid."\">";
		print $tm1;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR><BR><BR><BR><BR>
		<?
		impdat("NO DIGITO UN DATO VALIDO",5,0);
	}
	?>
	</BODY>
	</HTML>
	<?
	pg_close($connection);
}
include('footer.html');
function tabla($query,$connection,$tit,$cargo,$sid,$d1,$d2,$d3,$d4,$d5,$d6,$d7)
{
	$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
	$rows = pg_num_rows($result);
	if($rows>0)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat($tit,5,1);
		?>
		<TABLE WIDTH=80% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=10%>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CODIGO</B></FONT></P>
				</TH>
				<TH WIDTH=40%>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>NOMBRE</B></FONT></P>
				</TH>
				<TH WIDTH=20%>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CARGO</B></FONT></P>
				</TH>
				<TH WIDTH=15%>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>SECCION</B></FONT></P>
				</TH>
				<TH WIDTH=15%>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>PISO</B></FONT></P>
				</TH>
			</TR>
		<?
		$g=1;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$ccar=$row['f5'];
			cambcol($g);
			$g=($g==1)?0:1;
			?>
				<TD ALIGN=CENTER>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row['f1']?></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo rtrim($row['f3'])." ".rtrim($row['f2'])?></FONT></P>
				</TD>
				<TD ALIGN=CENTER>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $cargo[$ccar-1]?></FONT></P>
				</TD>
				<TD ALIGN=CENTER>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?
					if( ($row['f7']=="")or($row['f7']==0) )
					{
						echo "-";
					}else{
						echo $row['f7'];
					}
					?>
					</FONT></P>
				</TD>
				<TD ALIGN=CENTER>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?
					if(($row['f8']=="")or($row['f8']==0))
					{
						echo "-";
					}else{
						echo $row['f8'];
					}
					?>
					</FONT></P>
				</TD>
			</TR>
			<?
		}
		?>
		</TABLE>
		<?
		$tm1="<A HREF=\"posxpsr2.php?sid=".$sid."&d1=".$d1."&d2=".$d2."&d3=".$d3."&d4=".$d4."&d5=".$d5."&d6=".$d6."&d7=".$d7."\" TARGET=\"central\">";
		?>
		<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/printer3.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
		<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Imprimir Consulta</FONT></A>
		</P>
		<?
	}else{
		$tm1="<META http-equiv=\"refresh\" content=\"1; URL=posxpsc1.php?sid=".$sid."\">";
		print $tm1;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR><BR><BR><BR><BR>
		<?
		impdat("NO HAY RESULTADOS EN SU BUSQUEDA",5,0);
	}
}
function cambcol($g)
{
	if($g==1)
	{
		echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
	}else{
		echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
	}
}
?>
