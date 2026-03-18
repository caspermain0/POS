<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="MODIFICAR BONOS - DOLARES";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$me=$HTTP_SESSION_VARS["mes"];
$di=$HTTP_SESSION_VARS["dia"];
$an=$HTTP_SESSION_VARS["ano"];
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
	$d1=$_GET["d1"];//ID pvcv0008
	?>
	<TABLE WIDTH=95% BORDER=0 CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER VALIGN=TOP>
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
	$query = "SELECT * FROM pvcv0008 WHERE f1=$d1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$g=0;
	$tmp1="<FORM ACTION=\"posxbdm2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FECHA :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?
				$query2 = " SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001);";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				if($row2['f3']<$row['f5'])
				{
					$fec1=$row['f5'];
				}else{
					$fec1=$row2['f3'];
				}
				$fec2=$an."-".$me."-".$di;?>
				<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
				$mes1=substr($fec1,5,2);
				$mes2=substr($fec2,5,2);
				if($mes1>$mes2)
				{
					for ($i=$mes1; $i<=12; $i++)
					{
						if($i==substr($row['f5'],5,2))
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$nmes[$i-1];
							print $tmp;
						}else{
							$tmp="<OPTION VALUE=".$i.">".$nmes[$i-1];
							print $tmp;
						}
					}
					for ($i=1; $i<=$mes2; $i++)
					{
						if($i==substr($row['f5'],5,2))
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$nmes[$i-1];
							print $tmp;
						}else{
							$tmp="<OPTION VALUE=".$i.">".$nmes[$i-1];
							print $tmp;
						}
					}
				}else{
					for ($i=$mes1; $i<=$mes2; $i++)
					{
						if($i==substr($row['f5'],5,2))
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$nmes[$i-1];
							print $tmp;
						}else{
							$tmp="<OPTION VALUE=".$i.">".$nmes[$i-1];
							print $tmp;
						}
					}
				}?>
				</SELECT>
				<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
				$dia1=substr($fec1,8,2);
				$dia2=substr($fec2,8,2);
				if($dia1>$dia2)
				{
					for ($i=$dia1; $i<=31; $i++)
					{
						if($i==substr($row['f5'],8,2))
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
							print $tmp;
						}else{
							$tmp="<OPTION VALUE=".$i.">".$i;
							print $tmp;
						}
					}
					for ($i=1; $i<=$dia2; $i++)
					{
						if($i==substr($row['f5'],8,2))
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
							print $tmp;
						}else{
							$tmp="<OPTION VALUE=".$i.">".$i;
							print $tmp;
						}
					}
				}else{
					for ($i=$dia1; $i<=$dia2; $i++)
					{
						if($i==substr($row['f5'],8,2))
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
							print $tmp;
						}else{
							$tmp="<OPTION VALUE=".$i.">".$i;
							print $tmp;
						}
					}
				}?>
				</SELECT>
				DE
				<SELECT NAME="d4" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
				$ano1=substr($fec1,0,4);
				$ano2=substr($fec2,0,4);
				for ($i=$ano1; $i<=$ano2; $i++)
				{
					if($i==substr($row['f5'],0,4))
					{
						$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
						print $tmp;
					}else{
						$tmp="<OPTION VALUE=".$i.">".$i;
						print $tmp;
					}
				}?>
				</SELECT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				DENOMINACION :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<?$tm="<INPUT TYPE=TEXT NAME=\"d5\" VALUE=\"".$row['f2']."\"SIZE=15 MAXLENGTH=15 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				echo $tm;
				?>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				VALOR :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<?$tm="<INPUT TYPE=TEXT NAME=\"d6\" VALUE=\"".$row['f3']."\"SIZE=15 MAXLENGTH=15 STYLE=\"color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt\">";
				echo $tm;
				?>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				TIPO :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<SELECT NAME="d7" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					<?switch($row['f4'])
					{
						case 'B':
							$tm="<OPTION VALUE=B SELECTED>BONOS";
							echo $tm;
							$tm="<OPTION VALUE=D >DOLARES";
							echo $tm;
							$tm="<OPTION VALUE=O >OTROS";
							echo $tm;
							break;
						case 'D':
							$tm="<OPTION VALUE=B >BONOS";
							echo $tm;
							$tm="<OPTION VALUE=D SELECTED>DOLARES";
							echo $tm;
							$tm="<OPTION VALUE=O >OTROS";
							echo $tm;
							break;
						case 'D':
							$tm="<OPTION VALUE=B >BONOS";
							echo $tm;
							$tm="<OPTION VALUE=D >DOLARES";
							echo $tm;
							$tm="<OPTION VALUE=O SELECTED>OTROS";
							echo $tm;
							break;
					}?>
				</SELECT>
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
	<INPUT TYPE="submit" name ="b1" value="ELIMINAR BONOS-DOLARES">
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

