<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="MODIFICAR ITEM DE CAJA MENOR";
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
<BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$d1=$_GET["d1"];//ID pvcm0002
	$query = "SELECT * FROM pvcm0002 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	?>
	<TABLE WIDTH=65% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER VALIGN=TOP>
	<TR VALIGN=CENTER bgcolor=#91cfff>
		<TD WIDTH=100% align=CENTER>
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $t?>
			</FONT>
		</TD>
	</TR>
	<TR VALIGN=CENTER>
		<TD WIDTH=100% align=CENTER>
		<BR>
		<?
			$g=0;
			$tmp1="<FORM ACTION=\"posxcmm2.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			?>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						FECHA :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$mes1=substr($row['f3'],5,2);
						for ($i=1; $i<=12; $i++)
						{
							if($i==$mes1)
							{
								$tmp="<OPTION VALUE=".$i." SELECTED>".$mes[$i-1];
								print $tmp;
							}else{
								$tmp="<OPTION VALUE=".$i.">".$mes[$i-1];
								print $tmp;
							}
						}?>
						</SELECT>
						<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$dia=substr($row['f3'],8,2);
						for ($i=1; $i<=31; $i++)
						{
							if($i==$dia)
							{
								$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
								print $tmp;
							}else{
								$tmp="<OPTION VALUE=".$i.">".$i;
								print $tmp;
							}
						}
						?>
						</SELECT>
						DE
						<SELECT NAME="d4" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$ano=substr($row['f3'],0,4);
						$tmp="<OPTION VALUE=".$ano." SELECTED>".$ano;
						print $tmp;
						$ano--;
						$tmp="<OPTION VALUE=".$ano.">".$ano;
						print $tmp;
						$ano=$ano+2;
						$tmp="<OPTION VALUE=".$ano.">".$ano;
						print $tmp;
						?>
						</SELECT>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						BENEFICIARIO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?$tm="<INPUT TYPE=TEXT NAME=\"d5\" VALUE=\"".$row['f4']."\"SIZE=30 MAXLENGTH=30 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
						echo $tm;
						?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						IDENTIFICACION :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?$tm="<INPUT TYPE=TEXT NAME=\"d6\" VALUE=\"".$row['f5']."\"SIZE=30 MAXLENGTH=30 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
						echo $tm;
						?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						CONCEPTO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?$tm="<INPUT TYPE=TEXT NAME=\"d7\" VALUE=\"".$row['f6']."\"SIZE=30 MAXLENGTH=30 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
						echo $tm;
						?>
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						VALOR :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<?$tm="<INPUT TYPE=TEXT NAME=\"d8\" VALUE=\"".$row['f7']."\"SIZE=15 MAXLENGTH=15 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
						echo $tm;
						?>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<?
			$tmp1="<input type=\"hidden\" name=\"d1\" value=".$d1." >\n";
			print $tmp1;
			?>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" name ="b1" value="GUARDAR CAMBIOS">
			<INPUT TYPE="submit" name ="b1" value="ELIMINAR ITEM">
			</P>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" name ="b1" value="CANCELAR">
			</P>
			</form>
		</TD>
	</TR>
</TABLE>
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

