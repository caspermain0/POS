<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$r1=$_POST["r1"];
$r2=$_POST["r2"];
$r3=$_POST["r3"];
if($r1=="")
{
	$r1=$_GET["r1"];
	$r2=$_GET["r2"];
	$r3=$_GET["r3"];
}
$t="LLEGADA DE CAJAS DE LA BODEGA - ".$mes[$r2-1]." ".$r1." DE ".$r3;
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR".$sid,5,1);
}
else
{
	$fec=date("Y-m-d",time());
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13 FROM pvmg0001,pvsc0001,pvmg0003 WHERE pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f7 AND pvmg0001.f9=1 AND pvmg0001.f10=pvmg0003.f1 AND NOT (pvmg0003.f3='$fec' OR pvmg0003.f3='2000-01-01') ORDER BY pvmg0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat("NO HA SOLICITADO NINGUNA CAJA A LA BODEGA",5,1);
	}else{
		impdat($t,5,1);
		impdat2("HAGA CLICK EN LA CAJA PARA REGISTRAR SU LLEGADA",3,0);
		?>
	<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
	<TR VALIGN=TOP>
		<TD WITDH=100% COLSPAN=2>
		<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=6% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					NCaja
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=12% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					FecElab
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=6% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					CdSec
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=26% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					Seccion
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=6% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					Cd.Res
					</FONT></FONT></FONT>
				</TH>
			</TR>
		<?
		$g=1;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tm1="<A HREF=\"posxmgl2.php?sid=".$sid."&d1=".$row['f1']."&r1=".$r1."&r2=".$r2."&r3=".$r3."\" TARGET=\"central\">";
			$caj=$row['f1'];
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
			?>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f1'];?>
					</A></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $mesm[substr($row['f5'],5,2)-1]."/".substr($row['f5'],8,2)."/".substr($row['f5'],0,4);?>
					</A></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f3'];?>
					</A></FONT>
				</TD>
				<TD ALIGN=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo substr($row['f13'],0,25);?>
					</A></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f4'];?>
					</A></FONT>
				</TD>
			</TR>
			<?
		}
		?>
		</TABLE>
	</TD>
	</TR>
	<?
	}
	?>
	</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
?>
