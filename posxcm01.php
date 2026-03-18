<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="CAJA MENOR";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm2="<A HREF=\"posxcmc1.php?sid=".$sid."\" TARGET=\"central\">";
$tm3="<A HREF=\"posxcmr1.php?sid=".$sid."\" TARGET=\"central\">";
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
	?>
	<TABLE WIDTH=97% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=4 CELLSPACING=5 ALIGN=CENTER>
		<TR VALIGN=TOP>
			<TD WIDTH=70%>
			<?
			$query = "SELECT * FROM pvcm0001 WHERE NOT f3";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat2("NO HAY NINGUN GASTO EN ESTA CAJA",5,1);
			}
			else
			{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$cc=$row['f1'];
				impdat2("CAJA MENOR No. ".$cc,5,1);
				impdat2("HAGA CLICK EN EL ELEMENTO PARA MODIFICARLO",3,0);
				$query2 = "SELECT * FROM pvcm0002 WHERE f2='$cc' ORDER BY f3,f7";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				?>
				<TABLE WIDTH=100% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=TOP bgcolor=#91cfff>
						<TH WIDTH=15%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>FECHA</B></FONT></FONT></FONT
							</P>
						</TH>
						<TH WIDTH=25%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>BENEFICIARIO</B></FONT></FONT></FONT
							</P>
						</TH>
						<TH WIDTH=25%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>IDENTIFICACION</B></FONT></FONT></FONT>
							</P>
						</TH>
						<TH WIDTH=25%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>CONCEPTO</B></FONT></FONT></FONT>
							</P>
						</TH>
						<TH WIDTH=10%>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>VALOR</B></FONT></FONT></FONT>
							</P>
						</TH>
					</TR>
				<?
				$g=1;
				$tot=0;
				for ($i=0; $i<$rows2; $i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$tm1="";
					if(($row2['f6']!="ALMUERZOS")or($row2['f6']!="LISTAS"))
					{
						$tm1="<A HREF=\"posxcmm1.php?sid=".$sid."&d1=".$row2['f1']."\" TARGET=\"central\">";
					}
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
					?>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $tm1;
							echo $row2['f3'];?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $tm1;
							echo $row2['f4'];?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $tm1;
							echo $row2['f5'];?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $tm1;
							echo $row2['f6'];?>
							</FONT></FONT></FONT></P>
						</TD>
						<TD ALIGN=RIGHT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
							<?echo $tm1;
							echo number_format($row2['f7']);
							$tot+=$row2['f7'];
							?>
							</FONT></FONT></FONT></P>
						</TD>
					</TR>
					<?
				}
				?>
				<TR VALIGN=TOP BGCOLOR=#c9ffd3>
					<TD ALIGN=RIGHT COLSPAN=4>
							<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
							TOTAL</FONT></P>
					</TD>
					<TD ALIGN=RIGHT>
						<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo number_format($tot)?>
						</FONT></P>
					</TD>
				</TR>
				</TABLE>
				<BR><BR>
				<TABLE WIDTH=100% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
					<TR VALIGN=TOP>
						<TD WIDTH=50% ALIGN=CENTER>
							<P ALIGN=CENTER><?print $tm3;?><IMG SRC="imagenes/printer3.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
							<?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Imprimir Caja Menor</FONT></A>
							</P>
						</TD>
						<TD WIDTH=50% ALIGN=CENTER>
							<P ALIGN=CENTER><?print $tm2;?><IMG SRC="imagenes/3floppy2.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
							<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Cerrar Caja Menor</FONT></A>
							</P>
						</TD>
					</TR>
				</TABLE>
				<?
			}
			?>
			</TD>
			<TD WIDTH=30%>
			<?
			impdat2("INSERTAR NUEVO GASTO",5,0);
			$tmp1="<FORM ACTION=\"posxcm02.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			?>
			<TABLE WIDTH=100% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>FECHA :</FONT></P>
					</TD>
					<TD WIDTH=70%>

						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<SELECT NAME="d5" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$m=date("n",time());
						for ($i=1; $i<=12; $i++)
						{
							if($i==$m)
							{
								$tmp="<OPTION VALUE=".$i." SELECTED>".$mes[$i-1];
							}else{
								$tmp="<OPTION VALUE=".$i." >".$mes[$i-1];
							}
							print $tmp;
						}
						?>
						</SELECT>
						<SELECT NAME="d6" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$d=date("j",time());
						for ($i=1; $i<=31; $i++)
						{
							if($i==$d)
							{
								$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
							}else{
								$tmp="<OPTION VALUE=".$i." >".$i;
							}
							print $tmp;
						}
						?>
						</SELECT>
						DE
						<SELECT NAME="d7" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$a=date("Y",time());
						$b=$a-1;
						$tmp="<OPTION VALUE=".$b." >".$b;
						print $tmp;
						$tmp="<OPTION VALUE=".$a." SELECTED>".$a;
						print $tmp;
						?>
						</SELECT>


					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>BENEFICIARIO :</FONT></P>
					</TD>
					<TD WIDTH=70%>
						<INPUT TYPE=TEXT NAME="d1" SIZE=20 MAXLENGTH=20 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>IDENTIFICACION :</FONT></P>
					</TD>
					<TD WIDTH=70%>
						<INPUT TYPE=TEXT NAME="d2" SIZE=12 MAXLENGTH=11 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>CONCEPTO :</FONT></P>
					</TD>
					<TD WIDTH=70%>
						<INPUT TYPE=TEXT NAME="d3" SIZE=20 MAXLENGTH=20 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>VALOR :</FONT></P>
					</TD>
					<TD WIDTH=70%>
						<INPUT TYPE=TEXT NAME="d4" SIZE=10 MAXLENGTH=10 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" value="AGREGAR GASTO">
			</form>
			<BR>
			<BR>
			<BR>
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
