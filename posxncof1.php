<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="CAJA MENOR";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$c1=$_SESSION["c1"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm3="<A HREF=\"posxncoftip.php?sid=".$sid."&op=1\" TARGET=\"central\">";
$tm2="<A HREF=\"posxncoft1.php?sid=".$sid."\" TARGET=\"central\">";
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
	$tm = date("Y-m-d",strtotime("last Sunday"));
	$query = "SELECT * FROM pvncof01 WHERE f1 = (SELECT max(f1) FROM pvncof01) AND f3 AND f4>'$tm'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
	?>
	<TABLE WIDTH=97% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=4 CELLSPACING=5 ALIGN=CENTER>
		<TR VALIGN=TOP>
			<TD WIDTH=70%>
			<?
			$cc=0;
			$query = "SELECT * FROM pvncof01 WHERE NOT f3";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
			$rows = pg_num_rows($result);
			if($rows==0)
			{
				impdat2("NO HAY NINGUNA NECESIDAD GRABADA",5,1);
			}else{
				$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
				$cc=$row['f1'];
				$query2 = "SELECT t1.*,t2.f3 as f7 FROM pvncof02 as t1, pvnc0002 as t2 WHERE t1.f2='$cc' and t1.f3=t2.f1 ORDER BY t1.f5,t2.f3";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				if($rows2==0)
				{
					impdat2("NO HAY NINGUNA NECESIDAD GRABADA",5,1);
				}else{
					impdat2("NECESIDADES DE ALMACEN  CONSECUTIVO No. ".$cc,5,1);
					impdat2("HAGA CLICK EN EL ELEMENTO PARA MODIFICARLO",3,0);
					?>
					<TABLE WIDTH=100% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#91cfff>
							<TH WIDTH=20%>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>FECHA</B></FONT></FONT></FONT
								</P>
							</TH>
							<TH WIDTH=50%>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>ITEM</B></FONT></FONT></FONT
								</P>
							</TH>
							<TH WIDTH=30%>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>CANTIDAD</B></FONT></FONT></FONT>
								</P>
							</TH>
						</TR>
					<?
					$g=1;
					$tot=0;
					for ($i=0; $i<$rows2; $i++)
					{
						$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
						$tm1="<A HREF=\"posxncofm1.php?sid=".$sid."&d1=".$row2['f1']."\" TARGET=\"central\">";
						$tm=($g==1)?"<TR VALIGN=TOP BGCOLOR=#FFFFFF>":"<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
						echo $tm;
						$g=($g==1)?0:1;
						?>
							<TD ALIGN=LEFT>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								<?echo $tm1;
								echo $row2['f5'];?>
								</FONT></FONT></FONT></P>
							</TD>
							<TD ALIGN=LEFT>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								<?echo $tm1;
								echo $row2['f7'];?>
								</FONT></FONT></FONT></P>
							</TD>
							<TD ALIGN=LEFT>
								<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
								<?echo $tm1;
								echo $row2['f4'];?>
								</FONT></FONT></FONT></P>
							</TD>
						</TR>
						<?
					}
					?>
					</TABLE>
					<BR><BR>
					<TABLE WIDTH=100% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP>
							<TD WIDTH=50% ALIGN=CENTER>
								<P ALIGN=CENTER><?print $tm2;?><IMG SRC="imagenes/network2.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
								<?print $tm2;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Enviar Necesidades</FONT></A>
								</P>
							</TD>
							<TD WIDTH=50% ALIGN=CENTER>
								<P ALIGN=CENTER>
								</P>
							</TD>
						</TR>
					</TABLE>
					<?
				}
			}
			?>
			</TD>
			<TD WIDTH=30%>
			<?
		
			impdat2("INSERTAR NUEVA NECESIDAD",5,0);
			$tmp1="<FORM ACTION=\"posxncof2.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			echo "<INPUT TYPE=hidden NAME=\"d1\" value=\"".$cc."\">";
			?>
			<TABLE WIDTH=100% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>ITEM :</FONT></P>
					</TD>
					<TD WIDTH=70%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?
						$query3 = "SELECT * FROM pvnc0001 ORDER BY f1";
						$result3 = pg_query($connection, $query3) or die("No tiene acceso a esta informacion");
						$rows3 = pg_num_rows($result3);
						for ($i=0; $i<$rows3; $i++)
						{
							$row3 = pg_fetch_array($result3, $i, PGSQL_ASSOC);
							$n = $row3['f1'];
							$tipo[$n] = $row3['f2'];
						}
						$query3 = "SELECT * FROM pvnc0002 WHERE NOT f1 IN (SELECT f3 FROM pvncof02 WHERE f2=$cc ) ORDER BY f2,f3";
						$result3 = pg_query($connection, $query3) or die("No tiene acceso a esta informacion");
						$rows3 = pg_num_rows($result3);
						?>
						<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 10pt">
							<OPTION VALUE="0" SELECTED>SELECCIONE UNA
						<?
						$n=0;
						for ($i=0; $i<$rows3; $i++)
						{
							$row3 = pg_fetch_array($result3, $i, PGSQL_ASSOC);
							if($n!=$row3['f2'])
							{
								$n=$row3['f2'];
								$tmp="<OPTION VALUE=\"0\" >----".$tipo[$n]."----";
								print $tmp;
							}
							$tmp="<OPTION VALUE=".$row3['f1']." >".$row3['f3'];
							print $tmp;
						}
						?>
						</SELECT>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30%>
						<P ALIGN=LEFT><FONT COLOR=#555555 FACE="Lucidabright, serif" SIZE=4>CANTIDAD :</FONT></P>
					</TD>
					<TD WIDTH=70%>
						<INPUT TYPE=TEXT NAME="d3" SIZE=6 MAXLENGTH=5 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" value="AGREGAR NECESIDAD">
			</form>
			<BR>
			<BR>
			<BR>
			<?if ($c1==67){?>
                        <P ALIGN=CENTER><?print $tm3;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Solicitar Articulos Especiales Tipografia</FONT></A></P>
                        <?;}?>
			<BR>
			<BR>
			<BR>
			</TD>
		</TR>
	</TABLE>
	<?
	}else{
		impdat("YA ENVIO LAS NECESIDADES DE ESTA SEMANA",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>
