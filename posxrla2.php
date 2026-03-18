<?
include('func.php');
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$d1=$_POST["d1"];
$t="ACTUALIZACION DE DATOS";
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
	if(is_numeric($d1))
	{
		if(strlen($d1)>4)
		{
			?>
			</HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
			<BR>
			<?
			$query = "SELECT * FROM pvpr0003 WHERE f1='$d1'";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxrla1.php?sid=".$sid."\">";
				print $tm1;
				?>
				</HEAD>
				<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
				<BR>
				<?
			}else{
				$pc=userpc($alm);
				$bat="sudo -u ".$pc." rm /home/".$pc."/snap*";
				exec($bat);
				impdat($t,5,0);
				$g1=$d1;
				$tmp1="<FORM ACTION=\"posxrla3.php?sid=".$sid."&g1=".$g1."\" method=\"POST\">";
				print $tmp1;
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$d1=$row['f2'];
				$d2=$row['f3'];
				$d3=$row['f5'];
    				?>
				<TABLE WIDTH=25% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER>
						<TD WIDTH=100% colspan = 2>
							<?
								$tmp1="<IMG SRC=\"fotos/".$g1.".jpeg\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
								print $tmp1;
							?>
						</TD>
					</TR>
					<TR>
						<TD ALIGN=LEFT WIDTH=50%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							NOMBRES :
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?
								$tmp="<INPUT type = TEXT name=\"d1\" value=\"".$d1."\" STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">";
								echo $tmp;
							?>
							</FONT></FONT></FONT></P>
						</TD>
					</TR>
					<TR>
						<TD ALIGN=LEFT WIDTH=50%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							APELLIDOS :
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?
								$tmp="<INPUT type = TEXT name=\"d2\" value=\"".$d2."\" STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">";
								echo $tmp;
							?>
							</FONT></FONT></FONT></P>
						</TD>
					</TR>
					<TR>
						<TD ALIGN=LEFT WIDTH=50%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							TELEFONO :
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?
								$tmp="<INPUT type = TEXT name=\"d3\" value=\"".$d3."\" STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt\">";
								echo $tmp;
							?>
							</FONT></FONT></FONT></P>
						</TD>
					</TR>
				</TABLE>
				<P ALIGN=CENTER><FONT COLOR="#d50000">
				SI DESEA ACTUALIZAR LA FOTO POR FAVOR TOMELA ANTES DE DAR CLICK EN ACEPTAR<BR>
				<P ALIGN=CENTER><FONT COLOR="#d50000"><input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
				<input type="submit" name="b1" value="CANCELAR"></FONT></P>
				</form>
				<?
			}
		}else{
			$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrla1.php?sid=".$sid."\">";
			echo $tmp;
			?>
			</HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
			<BR>
			<?
		}
	}else{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxrla1.php?sid=".$sid."\">";
		echo $tmp;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
	}
	pg_close($connection);
}
include('footer.html');
?>