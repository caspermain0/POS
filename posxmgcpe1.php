<?php
include('func.php');
$sid=$_GET["sid"];
$t="ELIMINAR CAMBIO DE PRECIO DE MERCANCIA ALMACEN";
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
if($e==1)
{
	impdat("NO DIGITO UN DATO VALIDO",5,1);
}
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$query = "SELECT * FROM pvcp0001 where f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$f1=$row['f1'];
	$f3=$row['f3'];
	$query2 = "SELECT * FROM pvprov01 where f1=$f3";
	$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
	$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
	impdat($t,5,0);
	impdat("ESTA SEGURO QUE DESEA ELIMINAR ESTE CAMBIO DE PRECIO  ?",4,0);
	$tmp1="<FORM ACTION=\"posxmgcpe2.php?sid=".$sid."&d1=$d1\" method=\"POST\">";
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
				<?echo $row['f3']." - ".$row2['f2']?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				ARTICULO :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo $row['f4']?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				REFERENCIA :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo $row['f5']?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				SECCION :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo $row['f6']?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				CANTIDAD :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo number_format($row['f7'])?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO ANTERIOR :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "$ ".number_format($row['f8'])?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO NUEVO :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "$ ".number_format($row['f9'])?>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<P ALIGN=CENTER>
	<INPUT NAME="b1" TYPE="submit" value="ELIMINAR"><INPUT NAME="b1" TYPE="submit" value="CANCELAR">
	</form>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<?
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
