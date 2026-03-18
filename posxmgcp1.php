<?php
include('func.php');
$sid=$_GET["sid"];
$t="CAMBIO DE PRECIO DE MERCANCIA ALMACEN";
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
	impdat($t,5,0);
	$tmp1="<FORM ACTION=\"posxmgcp2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=35% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				COD. PROVEEDOR :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d1\" VALUE=\"$d1\" SIZE=6 MAXLENGTH=4 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				ARTICULO :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"$d2\" SIZE=20 MAXLENGTH=50 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				REFERENCIA :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d3\" VALUE=\"$d3\" SIZE=6 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				SECCION :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d4\" VALUE=\"$d4\" SIZE=6 MAXLENGTH=2 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				CANTIDAD :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d5\" VALUE=\"$d5\" SIZE=6 MAXLENGTH=4 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO ANTERIOR :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d6\" VALUE=\"$d6\" SIZE=15 MAXLENGTH=13 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO NUEVO :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "<INPUT TYPE=TEXT NAME=\"d7\" VALUE=\"$d7\" SIZE=15 MAXLENGTH=13 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">"?>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="ACEPTAR">
	</form>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<?
	$query = "SELECT * FROM pvcp0001 where f11=current_date";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows>0)
	{
	?>
	<TABLE WIDTH=85% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP bgcolor=#91cfff>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PROVEEDOR
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				ARTICULO
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				REFERENCIA
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				SECCION
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				CANTIDAD
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO ANTERIOR
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO NUEVO
				</FONT>
			</TH>
			<TH align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				 
				</FONT>
			</TH>
		</TR>
		<?
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$f1=$row['f1'];
			$f3=$row['f3'];
			$query2 = "SELECT * FROM pvprov01 where f1=$f3";
			$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
			$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
			$tm2="<A HREF=\"posxmgcpe1.php?sid=".$sid."&d1=".$f1."\" TARGET=\"central\"><IMG SRC=\"imagenes/editdelete.png\" WIDTH=16 HEIGHT=16 BORDER=0></A>";
	
			?>
			<TR VALIGN=CENTER>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $f3." - ".$row2['f2']?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f4']?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f5']?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f6']?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f7']?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo number_format($row['f8'])?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo number_format($row['f9'])?>
					</FONT>
				</TD>
				<TD align=center>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm2?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?>
	</TABLE>
	<?
	}
	pg_close($connection);
}
include('footer.html');
function mes($t)
{
	$s=$t;
	if($t<10)
	{
		$s="0".$t;
	}
	return $s;
}
?>
