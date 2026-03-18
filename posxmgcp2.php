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
$e=0;
$d1=$_POST["d1"];
$d2=$_POST["d2"];
$d3=$_POST["d3"];
$d4=$_POST["d4"];
$d5=$_POST["d5"];
$d6=$_POST["d6"];
$d7=$_POST["d7"];

if(is_numeric($d1))
{
	$query = "SELECT * FROM pvprov01 where f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	$e=($rows==0)?1:$e;
}else {
    $e=1;
}
$d2=strtoupper($d2);
$e=($d2=="")?1:$e;
$d3=strtoupper($d3);
$e=($d3=="")?1:$e;
if(is_numeric($d4))
{
	$query2 = "SELECT * FROM pvsc0001 WHERE f1=$d4";
	$result2 = pg_query($connection, $query2) or die("No tiene acceso a esto o datos duplicados");
	$rows2 = pg_num_rows($result2);
	$e=($rows2==0)?1:$e;
}else {
    $e=1;
}
$e=(!is_numeric($d5))?1:$e;
$e=(!is_numeric($d6))?1:$e;
$e=(!is_numeric($d7))?1:$e;
$tm = ($e==1)?"<META http-equiv=\"refresh\" content=\"3; URL=posxmgcp1.php?sid=".$sid."&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5&d6=$d6&d7=$d7\">":"";
echo $tm;
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if($e==1)
{
	impdat("NO DIGITO UN DATO VALIDO *$d1 +$query",5,1);
}
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
elseif($e==0)
{
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
	impdat($t,5,0);
	impdat("ESTA SEGURO QUE ESTA INFORMACION ES CORRECTA ?",4,0);
	$tmp1="<FORM ACTION=\"posxmgcp3.php?sid=".$sid."&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5&d6=$d6&d7=$d7\" method=\"POST\">";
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
				<?echo $d1." - ".$row['f2']?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				ARTICULO :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo $d2?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				REFERENCIA :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo $d3?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				SECCION :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo $d4." - ".$row2['f2']?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				CANTIDAD :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo number_format($d5)?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO ANTERIOR :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "$ ".number_format($d6)?>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=40% align=center>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				PRECIO NUEVO :
				</FONT>
			</TD>
			<TD WIDTH=60% align=left>
				<?echo "$ ".number_format($d7)?>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<P ALIGN=CENTER>
	<INPUT NAME="b1" TYPE="submit" value="GRABAR"><INPUT NAME="b1" TYPE="submit" value="CANCELAR">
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
