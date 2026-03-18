<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="CAMBIAR PRECIO";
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
<BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$_GET["d1"];//ID pvmg0002
	$query = "SELECT * FROM pvmg0002 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$t.=$row['f8'];
	?>
	<TABLE WIDTH=65% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER VALIGN=TOP>
	<TR VALIGN=CENTER bgcolor=#91cfff>
		<TD WIDTH=100% align=CENTER>
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $t?>
			</FONT>
		</TD>
	</TR>
	<TR VALIGN=CENTER>
		<TD WIDTH=100% align=CENTER>
		<BR>
		<?
			$g=0;
			$tmp1="<FORM ACTION=\"posxmga4.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			?>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						COD. PROVEEDOR :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?echo $row['f2'];?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						REFERENCIA :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?echo $row['f3'];?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						DESCRIPCION :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?echo $row['f4'];?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						TALLA :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?echo $row['f7'];?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						CANTIDAD :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?echo $row['f5'];?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						PRECIO PUBLICO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?$tm="<INPUT TYPE=TEXT NAME=\"d2\" VALUE=\"".$row['f6']."\"SIZE=10 MAXLENGTH=10 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
						echo $tm;
						?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						CONSECUTIVO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<INPUT TYPE=TEXT NAME="d3" SIZE=10 MAXLENGTH=10 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<?
			$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
			print $tmp1;
			$tmp1="<input type=\"hidden\" name=\"d4\" value=".$row['f8']." >\n";
			print $tmp1;
			?>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" name ="b1" value="GUARDAR CAMBIOS">
			<INPUT TYPE="submit" name ="b1" value="CANCELAR">
			</P>
			</form>
		</TD>
	</TR>
</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
function cambcol()
{
	global $g;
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

