<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
$t="ENVIO DE CAJAS A BODEGA";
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
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15 FROM pvmg0001,pvsc0001,pvpr0001 WHERE pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1 AND pvmg0001.f7 AND pvmg0001.f8=0 ORDER BY pvmg0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat("NO HAY NINGUNA CAJA PENDIENTE POR ENVIAR A LA BODEGA",5,1);
	}else{
		impdat($t,5,1);
		?>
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
				<TH WIDTH=23% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					Seccion
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=6% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					Cd.Res
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=26% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					Responsable
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=6% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					TtUnd
					</FONT></FONT></FONT>
				</TH>
				<TH WIDTH=20% ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					Valor/Total
					</FONT></FONT></FONT>
				</TH>
			</TR>
		<?
		$g=1;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$caj=$row['f1'];
			$query2 = "SELECT * FROM pvmg0002 WHERE f8=$caj";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
			$rows2 = pg_num_rows($result2);
			$un=0;
			$vtot=0;
			for($j=0;$j<$rows2;$j++)
			{
				$row2 = pg_fetch_array($result2, $j, PGSQL_ASSOC);
				$un+=$row2['f5'];
				$tmp=$row2['f5']*$row2['f6'];
				$vtot+=$tmp;
			}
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
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $row['f1']?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $mesm[substr($row['f5'],5,2)-1]."/".substr($row['f5'],8,2)."/".substr($row['f5'],0,4)?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $row['f3']?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=LEFT>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo substr($row['f13'],0,25)?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $row['f4']?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=LEFT>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo substr(rtrim($row['f15'])." ".rtrim($row['f14']),0,23)?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=CENTER>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $un?>
					</FONT></FONT></FONT>
				</TD>
				<TD ALIGN=RIGHT>
					<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo number_format($vtot,2)?>
					</FONT></FONT></FONT>
				</TD>
			</TR>
			<?
		}
		?>
		<TR VALIGN=TOP bgcolor=#cdffd5>
			<TD align=LEFT WIDTH=100% COLSPAN=9>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				TOTAL CAJAS ENVIADAS : <?echo $rows?>
				</FONT>
			</TD>
		</TR>
		</TABLE>
		<P ALIGN=CENTER>
		<?print "<A HREF=\"posxmge2.php?sid=".$sid."\" TARGET=\"central\">";?>
		<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
		<BR>
		<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">GRABAR E IMPRIMIR</FONT>
		</A></P>
		<?
	}
	pg_close($connection);
}
include('footer.html');
?>
