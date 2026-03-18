<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="CAMBIOS PENDIENTES";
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
	<TR VALIGN=TOP bgcolor=#91cfff>
		<TD WIDTH=100% align=CENTER COLSPAN=2>
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				CAMBIO QUE ESTABA PENDIENTE
			</FONT>
		</TD>
	</TR>
	<TR VALIGN=CENTER>
		<TD WIDTH=100% align=CENTER>
	<?
	$query = "SELECT * FROM pvcv0005 WHERE NOT f3 AND f5='$cv' ORDER BY f4,f2";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		$vtot=0;
		?>
		<TABLE WIDTH=85% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=50% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					FECHA
					</FONT>
				</TH>
				<TH WIDTH=50% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR
					</FONT>
				</TH>
			</TR>
		<?
		$g=1;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot+=$row['f2'];
			cambcol();
			?>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f4'];?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f2'],2);?>
					</FONT>
				</TD>
			</TR><?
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
		<BR>
		<?
	}
	?>
		</TD>
	</TR>
	</TABLE>
	<BR><BR>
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
