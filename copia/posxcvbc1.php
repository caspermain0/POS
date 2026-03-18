<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="BONOS - DOLARES Y OTROS";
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
	$query = "SELECT * FROM pvcv0008 WHERE f6='$cv'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat2("NO HAY NINGUN BONOS - DOLARES - OTROS",4,1);
	}
	else
	{
		$vtot=0;
		$g=0;
		?>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#decbad>
				<TH WIDTH=25% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					FECHA
					</FONT>
				</TH>
				<TH WIDTH=15% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					TIPO
					</FONT>
				</TH>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					DENOMINACION
					</FONT>
				</TH>
				<TH WIDTH=30% align=CENTER>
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
			$vtot+=$row['f3'];
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f5'];?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f4'];?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f2'];?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f3'],2);?>
					</FONT>
				</TD>
			</TR>
			<?
		}?>
		<TR VALIGN=TOP bgcolor=#cdffd5>
			<TD align=RIGHT COLSPAN=3>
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
		</TD>
	</TR>
</TABLE>
	<?
	pg_close($connection);
}
include('footer.html');
?>
