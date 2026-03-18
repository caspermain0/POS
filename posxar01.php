<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="Documentos";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR><BR><BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$query = "SELECT * FROM pvar0001 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat2("NO HAY NINGUN ARCHIVO GRABADO",5,1);
	}else {
		impdat("DOCUMENTOS",5,1);
	?>
	<TABLE WIDTH=60% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP bgcolor=#91cfff>
			<TH WIDTH=20%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>ARCHIVO</B></FONT></FONT></FONT
				</P>
			</TH>
			<TH WIDTH=80%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>DESCRIPCION</B></FONT></FONT></FONT
				</P>
			</TH>			
		</TR>
		<?
		$g=1;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tm1="<A HREF=\"archivos/".$row['f2']."\" TARGET=\"central\">";
			$tm=($g==1)?"<TR VALIGN=TOP BGCOLOR=#FFFFFF>":"<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
			echo $tm;
			$g=($g==1)?0:1;
			?>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $tm1;
					echo $row['f2'];?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $tm1;
					echo $row['f3'];?>
					</FONT></FONT></FONT></P>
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
?>
