<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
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
		if(strlen($d1)<=4)
		{
			$query = "SELECT pvpr0001.f1,pvpr0001.f2,pvpr0001.f3,pvpr0001.f4,pvpr0001.f5,pvpr0001.f6,pvprub01.f2 AS f7,pvprub01.f3 AS f8 FROM pvpr0001,pvprub01 WHERE pvpr0001.f1=pvprub01.f1 AND pvpr0001.f1='$d1'";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxpsa1.php?sid=".$sid."\">";
				print $tm1;
				?>
				</HEAD>
				<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
				<BR>
				<?
			}
			else
			{
				?>
				</HEAD>
				<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
				<BR>
				<?
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$cc=$row['f6'];
				$query2 = "SELECT * FROM pvct0000";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				$alm=$row2['f1'];
				if($cc==$alm)
				{
					impdat($t,5,0);
					$tmp1="<FORM ACTION=\"posxpsa3.php?sid=".$sid."&g1=".$d1."\" method=\"POST\">";
					print $tmp1;
					$n=$row['f2']." ".$row['f3'];
					$d1=$row['f7'];
					$d2=$row['f8'];
					?>
					<TABLE WIDTH=25% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan = 2>
								<?
									$tmp1="<IMG SRC=\"fotos/".$row['f4'].".jpeg\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan = 2>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $n?></FONT></FONT></FONT></P>
							</TD>
						</TR>
						<TR>
							<TD ALIGN=LEFT WIDTH=50%>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								SECCION :
								</FONT></FONT></FONT></P>
							</TD>
							<TD ALIGN=LEFT>
								<SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
								<?
									$query3 = "SELECT * FROM pvsc0001 ORDER BY f1";
									$result3 = pg_query($connection, $query3) or die("No tiene acceso a esta informacion");
									$rows3 = pg_num_rows($result3);
									for ($i=0; $i<$rows3; $i++)
									{
										$row3 = pg_fetch_array($result3, $i, PGSQL_ASSOC);
										$s=$row3['f1'];
										$n=$s." - ".$row3['f2'];
										if($d1==$s)
										{
											$tmp="<OPTION VALUE=".$s." SELECTED>".$n;
										}
										else
										{
											$tmp="<OPTION VALUE=".$s." >".$n;
										}
										print $tmp;
									}
								?>
							</SELECT>
							</FONT></FONT></FONT></P>
							</TD>
						</TR>
						<TR>
							<TD ALIGN=LEFT WIDTH=50%>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								PISO :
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
					</TABLE>
					<P ALIGN=CENTER><FONT COLOR="#d50000"><input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
					<input type="submit" name="b1" value="CANCELAR"></FONT></P>
					</form>
					<?
				}
				else
				{
					impdat("NO TIENE PERMITIDO CAMBIAR ESE CODIGO",5,0);
				}
			}
		}else{
			$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxpsa1.php?sid=".$sid."\">";
			print $tm1;
			?>
			</HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
			<BR>
			<?
		}
	}
	else
	{
		$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxpsa1.php?sid=".$sid."\">";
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
