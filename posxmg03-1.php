<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="GUARDAR MERCANCIA EN BODEGA";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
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
	impdat($t,4,1);
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15 FROM pvmg0001,pvsc0001,pvpr0001 WHERE pvmg0001.f1=(SELECT max(f1) FROM pvmg0001) AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$m=substr($row['f5'],5,2);
	$d=substr($row['f5'],8,2);
	$a=substr($row['f5'],0,4);
	$paq=$row['f1'];
	$sec=$row['f3'];
	$query = "SELECT * FROM pvmg0002 WHERE f8=$paq ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($d1=="")
	{
		$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmg03.php?sid=".$sid."\" method=\"POST\">";
	}else{
		$query2 = "SELECT f3,f4 FROM pedrefer WHERE f1=$d1 AND f6=$sec group by f3,f4 ORDER BY f3,f4";
		$result2 = pg_query($connection2, $query2) or die("No tiene acceso a esto o datos duplicados");
		$rows2 = pg_num_rows($result2);
		$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmgn1.php?sid=".$sid."&d1=$d1\" method=\"POST\">";
	}
	?>
	<TABLE WIDTH=95% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=20%>
				<P ALIGN=CENTER>
				<?print "<A HREF=\"posxmgmc1.php?sid=".$sid."\" TARGET=\"central\">";?>
				<IMG SRC="imagenes/kate.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
				<BR>
				<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">MODIFICAR</FONT>
				</A></P>
			</TD>
			<TD WIDTH=60%>
				<TABLE WIDTH=100% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% COLSPAN=2>
							<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>CAJA No.    </B><?echo $paq?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>SECCION      </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f3']." - ".$row['f13']?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>RESPONSABLE  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $row['f4']." - ".rtrim($row['f14'])." ".rtrim($row['f15'])?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=30%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<B>FECHA GRABACION  </B>
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=70%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
							<?echo $mes[$m-1]." ".$d." DE ".$a?>
							</FONT></FONT></FONT>
							</P>
						</TD>
					</TR>
				</TABLE>
			</TD>
			<TD WIDTH=20%>
				<?
				$query = "SELECT * FROM pvmg0002 WHERE f8=$paq ORDER BY f1";
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
				?>
					<P ALIGN=CENTER>
					<?print "<A HREF=\"posxmg04.php?sid=".$sid."\" TARGET=\"central\">";?>
					<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
					<BR>
					<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">GRABAR E IMPRIMIR</FONT>
					</A></P>
				<?
				}
				?>
			</TD>
		</TR>
	</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
?>
