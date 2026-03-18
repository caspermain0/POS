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
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
	?></BODY>
	</HTML>
	<?
}
else
{
	$d1=$_GET["d1"];//ID PVMV0003
	$query = "SELECT * FROM pvmv0003 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	impdat($t,5,0);
	$tmp1="<FORM ACTION=\"posxvve2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=LEFT>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FECHA :
				</FONT>
			</TD>
			<TD WIDTH=50% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $row['f4']?>
				</FONT>
				</TD>
			</TR>
			<TR VALIGN=LEFT>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No. CAJA :
					</FONT>
				</TD>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?
					$tm="<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"".$row['f3']."\"SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
					echo $tm;
					?>
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=LEFT>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR VENTA TOTAL :
					</FONT>
				</TD>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?
					$tm="<INPUT TYPE=TEXT NAME=\"d3\" VALUE=\"".$row['f5']."\"SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
					echo $tm;
					?>
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=LEFT>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No. REPOSICION :
					</FONT>
				</TD>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?
					$tm="<INPUT TYPE=TEXT NAME=\"d4\" VALUE=\"".$row['f6']."\"SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
					echo $tm;
					?>
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=LEFT>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJERA :
					</FONT>
				</TD>
				<TD WIDTH=50% align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?
					$tm="<INPUT TYPE=TEXT NAME=\"d5\" VALUE=\"".$row['f7']."\"SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
					echo $tm;
					?>
					</FONT>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<BR>
		<P ALIGN=CENTER>
		<?
			$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
			print $tmp1;
		?>
			<INPUT TYPE="submit" name ="b1" value="ACEPTAR">
			<INPUT TYPE="submit" name ="b1" value="CANCELAR">
		</form>
	<?
	pg_close($connection);
	include('footer.html');
}
?>
