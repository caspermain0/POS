<?
include('func.php');
$connection = pg_connect ("host='localhost' dbname='pos' user='aa01' password='3107777'");
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$a=1;
	$t="CONSULTA";
	vinculos($t);
	$query = "SELECT * FROM pvpr0001 WHERE f1>=2000 ORDER BY f6,f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
	$rows = pg_num_rows($result);
	impdat("PERSONAL SIN FOTO",5,1);
	?>
	<TABLE WIDTH=80% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP bgcolor=#91cfff>
			<TH WIDTH=9%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>No.</B></FONT></FONT></FONT>
				</P>
			</TH>
			<TH WIDTH=9%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>C.COSTO</B></FONT></FONT></FONT>
				</P>
			</TH>
			<TH WIDTH=9%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>CODIGO</B></FONT></FONT></FONT>
				</P>
			</TH>
			<TH WIDTH=9%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>IDENT.</B></FONT></FONT></FONT>
				</P>
			</TH>
			<TH WIDTH=41%>
				<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>NOMBRE</B></FONT></FONT></FONT>
				</P>
			</TH>
		</TR>
	<?
	$g=1;
	$no=0;
	for ($i=0; $i<$rows; $i++)
	{
		$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		$ced=$row['f4'];
		$s=shell_exec("ls /srv/www/htdocs/pos/fotos/".$ced.".jpeg");
		if($s=="")
		{
			if($g==1)
			{
				echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
				$g=0;
			}
			else
			{
				echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
				$g=1;
			}
			$no++;
			?>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $no?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $row['f6']?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $row['f1']?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $ced?>
					</FONT></FONT></FONT></P>
				</TD>
				<TD ALIGN=LEFT>
					<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
					<?echo $row['f2']." ".$row['f3']?>
					</FONT></FONT></FONT></P>
				</TD>
			</TR>
			<?
		}
	}
	?>
	</TABLE>
	<?
	pg_close($connection);
}
include('footer.html')
?>
