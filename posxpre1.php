<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="ELIMINAR PAGO A PROVEEDOR";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$me=$_SESSION["mes"];
$di=$_SESSION["dia"];
$an=$_SESSION["ano"];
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
		<?
	$query = "SELECT * FROM pvcv0002 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$g=0;
	impdat("ESTA SEGURO QUE DESEA ELIMINAR EL SIGUIENTE VALE DE PROVEEDOR ?",4,1);
	$tmp1="<FORM ACTION=\"posxpre2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<BR>
	<TABLE WIDTH=70% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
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
				FECHA PAGO :
				</FONT>
			</TD>
      <TD WIDTH=70% align=LEFT>
        <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
        <?echo $row['f5']?>
        </FONT>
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
?>
