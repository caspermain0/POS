<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="AGREGAR EMPLEADO A LA LISTA DE ALMUERZOS";
$tm1="<A HREF=\"posxall1.php?sid=".$sid."\" TARGET=\"central\">";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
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
	$fh=date("Y-m-d",time());
	$query = "SELECT * FROM pvcm0002 WHERE f3='$fh' AND f6='ALMUERZOS'";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat($t." DE ".$fh,5,0);
		$tmp1="<FORM ACTION=\"posxal02.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=50%>
					<P ALIGN=RIGHT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>CODIGO :
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=50%>
					<INPUT TYPE=TEXT NAME="d1" SIZE=12 MAXLENGTH=11 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				</TD>
			</TR>
		</TABLE>
		<BR>
		<BR>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" value="ACEPTAR">
		</FORM>
		</P>
		<BR>
		<BR>
		<?
		$fh=date("Y-m-d",time());
		$query = "SELECT * FROM pvcm0003 WHERE f1 ='$fh'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		if($rows!=0)
		{
			?>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#91cfff>
					<TH WIDTH=5%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>No.</B></FONT></FONT></FONT
						</P>
					</TH>
					<TH WIDTH=9%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>CODIGO</B></FONT></FONT></FONT
						</P>
					</TH>
					<TH WIDTH=38%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>NOMBRE</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=9%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>RECIBIO</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=13%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.SALIDA</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=13%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>H.ENTRADA</B></FONT></FONT></FONT>
						</P>
					</TH>
					<TH WIDTH=13%>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3><B>VALOR</B></FONT></FONT></FONT>
						</P>
					</TH>
				</TR>
		<?
			$g=1;
			$tot=0;
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$cod=$row['f7'];
				$query2 = "SELECT * FROM pvpr0001 WHERE f1='$cod'";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				$n=$row2['f2']." ".$row2['f3'];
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
						<?echo $i+1?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=LEFT>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $cod?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=LEFT>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $n?>
						</FONT></FONT></FONT></P>
					</TD>
					<?
					$r=$row['f5'];
					if($r=="t")
					{
						$s="SI";
						$tot+=$row['f2'];
						$val=$row['f2'];
					}
					else
					{
						$s="NO";
						$val=0;
					}
					?>
					<TD ALIGN=LEFT>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $s?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=LEFT>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $row['f3']?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=LEFT>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo $row['f4']?>
						</FONT></FONT></FONT></P>
					</TD>
					<TD ALIGN=RIGHT>
						<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
						<?echo number_format($val)?>
						</FONT></FONT></FONT></P>
					</TD>
				</TR>
				<?
			}
			?>
				<TR VALIGN=TOP BGCOLOR=#c9ffd3>
					<TD ALIGN=RIGHT COLSPAN=6>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><B>TOTAL </B></FONT></FONT></FONT>
							</P>
					</TD>
					<TD ALIGN=RIGHT>
							<P><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4><B>
							<?echo number_format($tot)?></B></FONT></FONT></FONT>
							</P>
					</TD>
				</TR>
			</TABLE>
			<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/printer3.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
			<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Imprimir Lista de Almuerzos</FONT></A>
			</P>
			<?
		}
		pg_close($connection);
	}
	else
	{
		impdat("YA NO PUEDE AGREGAR A NADIE EN LA LISTA DE ALMUERZOS",5,1);
	}
}
include('footer.html');
?>
