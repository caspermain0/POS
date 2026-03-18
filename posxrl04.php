<?
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="INGRESO NUEVO VISITANTE";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$_POST["d1"];
	$d2=$_POST["d2"];
	$d3=$_POST["d3"];
	$d4=$_POST["d4"];
	$b1=$_POST["b1"];
	$d2=strtoupper($d2);
	$d3=strtoupper($d3);
	if($b1==ACEPTAR)
	{
		$pc=userpc($alm);
		$bat="sudo -u ".$pc." mv /home/".$pc."/snap* /srv/www/htdocs/pos/fotos/".$d1.".jpeg";
		exec($bat);
		$query = "INSERT INTO pvpr0003 VALUES ('$d1', '$d2', '$d3','0','$d4')";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<TABLE WIDTH=25% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% colspan = 2>
					<?
						$tmp1="<IMG SRC=\"fotos/".$d1.".jpeg\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
						print $tmp1;
					?>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>CEDULA :
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><?echo $d1?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>NOMBRES :
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><?echo $d2?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>APELLIDOS :
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><?echo $d3?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>TELEFONO :
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><?echo $d4?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
		</TABLE>
		<?
		pg_close($connection);
		$tmp1="<FORM ACTION=\"posxrl05.php?sid=".$sid."\" method=\"POST\">\n";
		print $tmp1;
		$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
		print $tmp1;
		?>
		<P ALIGN=CENTER><FONT COLOR="#d50000"><input type="submit" name="b1" value="ACEPTAR">
		<input type="submit" name="b1" value="CANCELAR"></FONT></P>
		</form>
		<?
	}
	else
	{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrl01.php?sid=".$sid."\">";
		echo $tmp;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<?
	}
}
include('footer.html');
?>
