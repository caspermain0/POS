<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="VENTAS POR RED MULTICOLOR";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$cv=$HTTP_SESSION_VARS["cv"];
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
	<BR>
	<?
	$query = "SELECT * FROM pvcv0009 WHERE f4='$cv' ORDER BY f3,f2";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat2("NO HAY NINGUNA VENTA POR RED MULTICOLOR",3,1);
	}
	else
	{
		$vtot=0;
		$g=0;
		?>
		<TABLE WIDTH=80% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#DECBAD>
				<TH WIDTH=40% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					FECHA
					</FONT>
				</TH>
				<TH WIDTH=60% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR
					</FONT>
				</TH>
			</TR>
		<?
		$g=1;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot+=$row['f2'];
			$tm1="<A HREF=\"posxrmm1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"cuadro1\">";
			?>
			<TR VALIGN=TOP bgcolor=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f3'];?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f2'],2);?>
					</FONT>
				</TD>
			</TR>
			<?
		}?>
		<TR VALIGN=TOP bgcolor=#cdffd5>
			<TD align=RIGHT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				TOTAL
				</FONT>
			</TD>
			<TD align=RIGHT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo "$ ".number_format($vtot,2);
				?>
				</FONT>
			</TD>
		</TR>
		</TABLE>
		<?
	}
	?>
	<BR>
	<BR>
	<BR>
		</TD>
	</TR>
</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
?>
