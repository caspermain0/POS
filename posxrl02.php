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
$t="CONTROL DE HORARIO";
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
			$query = "SELECT * FROM pvpr0001 WHERE f1='$d1'";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxrl01.php?sid=".$sid."\">";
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
				impdat($t,5,0);
				$d3="O";
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$b1=$row['f2']." ".$row['f3'];
				$b2=$row['f4'];
				$fecha=date("Y-m-d",time());
				$query2 = "SELECT * FROM pvpr0002 WHERE NOT f7 AND f3='$d1' AND f2='$fecha' AND f8='O'";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				if($rows2==0)
				{
					$d2=0;
					?>
					<TABLE WIDTH=80% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
								<P align=center>
								<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif"><FONT size=4>INGRESAR
								</FONT></FONT></FONT></P>
							</TD>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"imagenes/forward.png\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"fotos/".$b2.".jpeg\" NAME=\"Imagen2\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33%>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan=3>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $b1?></FONT></FONT></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
				else
				{
					$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
					$d2=$row2['f1'];
					?>
					<TABLE WIDTH=80% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
								<P align=center>
								<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif"><FONT size=4>SALIR
								</FONT></FONT></FONT></P>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"fotos/".$b2.".jpeg\" NAME=\"Imagen2\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"imagenes/forward.png\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan=3>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $b1?></FONT></FONT></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
				$tmp1="<FORM NAME=\"form1\" ACTION=\"posxrl03.php?sid=".$sid."\" method=\"POST\">\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
				print $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
				print $tmp1;
				?>
				<input name="c1" MAXLENGTH=1 size=1>
				<P ALIGN=CENTER><FONT COLOR="#d50000"><input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
				<input type="submit" name="b1" value="CANCELAR"></FONT></P>
				</form>
				<script type="text/javascript"><!--
				document.form1.c1.focus();
				//--></script>
				<?
			}
		}
		else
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
				$pc=userpc($alm);
				$bat="sudo -u ".$pc." rm /home/".$pc."/snap*";
				exec($bat);
				impdat("INGRESAR NUEVO VISITANTE",5,0);
				$tmp1="<FORM NAME=\"form1\" ACTION=\"posxrl04.php?sid=".$sid."\" method=\"POST\">\n";
				print $tmp1;
				?>
				<TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=CENTER>
						<TD WIDTH=50%>
							<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>CEDULA :
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=50%>
							<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><?echo $d1?>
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
							<INPUT TYPE=TEXT NAME="d2" SIZE=25 MAXLENGTH=30 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=50%>
							<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>APELLIDOS :
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=50%>
							<INPUT TYPE=TEXT NAME="d3" SIZE=25 MAXLENGTH=30 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						</TD>
					</TR>
					<TR VALIGN=CENTER>
						<TD WIDTH=50%>
							<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>TELEFONO :
							</FONT></FONT></FONT>
							</P>
						</TD>
						<TD WIDTH=50%>
							<INPUT TYPE=TEXT NAME="d4" SIZE=10 MAXLENGTH=8 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						</TD>
					</TR>
				</TABLE>
				<P ALIGN=CENTER><FONT COLOR="#d50000">
				ANTES DE ACEPTAR POR FAVOR TOME LA FOTO<BR>
				<?
				$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
				print $tmp1;
				?>
				<input type="submit" name="b1" value="ACEPTAR">
				<input type="submit" name="b1" value="CANCELAR"></FONT></P>
				</form>
				<script type="text/javascript"><!--
				document.form1.d2.focus();
				//--></script>
				<?
			}
			else
			{
				?>
				</HEAD>
				<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
				<?
				$d3="V";
				impdat($t,5,0);
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$b1=$row['f2']." ".$row['f3'];
				$fecha=date("Y-m-d",time());
				$query2 = "SELECT * FROM pvpr0002 WHERE NOT f7 AND f3='$d1' AND f2='$fecha' AND f8='V'";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				if($rows2==0)
				{
					$d2=0;
					?>
					<TABLE WIDTH=80% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
								<P align=center>
								<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif"><FONT size=4>INGRESAR
								</FONT></FONT></FONT></P>
							</TD>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"imagenes/forward.png\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"fotos/".$d1.".jpeg\" NAME=\"Imagen2\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33%>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan=3>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $b1?></FONT></FONT></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
				else
				{
					$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
					$d2=$row2['f1'];
					?>
					<TABLE WIDTH=80% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
								<P align=center>
								<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif"><FONT size=4>SALIR
								</FONT></FONT></FONT></P>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"fotos/".$d1.".jpeg\" NAME=\"Imagen2\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"imagenes/forward.png\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan=3>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $b1?></FONT></FONT></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
				$tmp1="<FORM ACTION=\"posxrl03.php?sid=".$sid."\" method=\"POST\">\n";
				echo $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
				echo $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
				echo $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
				print $tmp1;
				?>
				<P ALIGN=CENTER><FONT COLOR="#d50000">
				<input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
				<input type="submit" name="b1" value="CANCELAR">
				</FONT></P>
				</form>
				<?
			}
		}
	}
	else
	{
		$d1=strtoupper($d1);
		$h1=substr($d1,0,1);
		$d1=substr($d1,1);
		if($h1=="I")
		{
			$query = "SELECT * FROM pvpr0004 WHERE f1=$d1";
			$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				$tm1="<META http-equiv=\"refresh\" content=\"0; URL=posxrl01.php?sid=".$sid."\">";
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
				impdat($t,5,0);
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$b1=$row['f2'];
				$b2=$row['f3'];
				$query2 = "SELECT * FROM pvprov01 WHERE f1=$b2";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				$b3=$row2['f2'];
				$fecha=date("Y-m-d",time());
				$query2 = "SELECT * FROM pvpr0002 WHERE NOT f7 AND f3='$d1' AND f2='$fecha' AND f8='I'";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				$tmp1="<FORM ACTION=\"posxrl03.php?sid=".$sid."\" method=\"POST\">\n";
				echo $tmp1;
				if($rows2==0)
				{
					$d2=0;
					?>
					<TABLE WIDTH=80% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
								<P align=center>
								<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif"><FONT size=4>INGRESAR
								</FONT></FONT></FONT></P>
							</TD>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"imagenes/forward.png\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
							<TD WIDTH=33% ALIGN=CENTER>
							<?
								if($row['f4']==0)
								{
								?>
								<IMG SRC="imagenes/actbd.gif" NAME="Imagen3" ALIGN=BOTTOM WIDTH=100% BORDER=0>
								<BR>
								<P ALIGN=CENTER>
								<FONT COLOR="GREY"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								No. DE CEDULA DE LA IMPULSADORA : <BR>(SIN COMAS NI PUNTOS)
								</FONT></FONT></FONT>
								</p>
								<INPUT TYPE=TEXT NAME="d4" SIZE=12 MAXLENGTH=8 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
								<?
								}else{
								$tmp1="<IMG SRC=\"fotos/".$row['f4'].".jpeg\" NAME=\"Imagen2\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
								print $tmp1;
								}
							?>
							</TD>
							<TD WIDTH=33%>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan=3>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $b1?>
								<BR>
								<?echo $b3?>
								</FONT></FONT></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
				else
				{
					$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
					$d2=$row2['f1'];
					?>
					<TABLE WIDTH=80% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33%>
								<P align=center>
								<FONT COLOR="GREY"><FONT FACE="LucidabRIGHT, serif"><FONT size=4>SALIR
								</FONT></FONT></FONT></P>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=33%>
							</TD>
							<TD WIDTH=33% ALIGN=CENTER>
							<?
							if($row['f4']==0)
							{
							?>
								<IMG SRC="imagenes/actbd.gif" NAME="Imagen3" ALIGN=BOTTOM WIDTH=100% BORDER=0>
								<BR>
								<P ALIGN=CENTER>
								<FONT COLOR="GREY"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								No. DE CEDULA DE LA IMPULSADORA : <BR>(SIN COMAS NI PUNTOS)
								</FONT></FONT></FONT>
								</p>
								<INPUT TYPE=TEXT NAME="d4" SIZE=12 MAXLENGTH=8 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
							<?
							}else{
							$tmp1="<IMG SRC=\"fotos/".$row['f4'].".jpeg\" NAME=\"Imagen2\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
							print $tmp1;
							}
							?>
							</TD>
							<TD WIDTH=33%>
								<?
									$tmp1="<IMG SRC=\"imagenes/forward.png\" NAME=\"Imagen1\" ALIGN=BOTTOM WIDTH=100% BORDER=0>\n";
									print $tmp1;
								?>
							</TD>
						</TR>
						<TR VALIGN=CENTER>
							<TD WIDTH=100% colspan=3>
								<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
								<?echo $b1?>
								<BR>
								<?echo $b3?>
								</FONT></FONT></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
				$d3="I";
				$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
				echo $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d2\" value=".$d2." >\n";
				echo $tmp1;
				$tmp1="<input type=\"hidden\" name=\"d3\" value=".$d3." >\n";
				print $tmp1;
				?>
				<P ALIGN=CENTER><FONT COLOR="#d50000">
				<input type="submit" name="b1" value="ACEPTAR" tabindex = "1">
				<input type="submit" name="b1" value="CANCELAR">
				</FONT></P>
				</form>
				<?
			}
		}
	}
	pg_close($connection);
}
include('footer.html');
?>
