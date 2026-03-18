<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="CANCELACION DE PAGO A PROVEEDOR";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$me=$HTTP_SESSION_VARS["mes"];
$di=$HTTP_SESSION_VARS["dia"];
$an=$HTTP_SESSION_VARS["ano"];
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
	$d1=$_GET["d1"];//ID pvcv0002
	?>
	<TABLE WIDTH=95% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER VALIGN=TOP>
	<TR VALIGN=CENTER bgcolor=#91cfff>
		<TD WIDTH=100% align=CENTER>
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $t?>
			</FONT>
		</TD>
	</TR>
	<TR VALIGN=CENTER>
		<TD WIDTH=100% align=CENTER>
		<?
	$query = "SELECT * FROM pvcv0002 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$g=0;
	$tmp1="<FORM ACTION=\"posxprp2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<BR>
	<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				No. VALE :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $row['f2']?>
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FECHA PROGRAMADA :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $nmes[substr($row['f5'],5,2)-1]." ".substr($row['f5'],8,2)." DE ".substr($row['f5'],0,4)?>
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				VALOR PAGO :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo number_format($row['f6'],2)?>
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FORMA PAGO :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					<OPTION VALUE="E" SELECTED>EFECTIVO
					<OPTION VALUE="C" >CONSIGNACION
				</SELECT>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<?
	$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
	print $tmp1;
	?>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" name ="b1" value="ACEPTAR">
	<INPUT TYPE="submit" name ="b1" value="CANCELAR">
	</P>
	</FORM>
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
