<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$t="MODIFICAR PAGOS A PROVEEDORES";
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
	$d1=$_GET["d1"];//ID pvcv0002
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
		<?
	$query = "SELECT pvcv0004.f1,pvcv0004.f2,pvcv0004.f3,pvcv0004.f4,pvcv0002.f2 AS f5 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f1=$d1 AND pvcv0004.f5=pvcv0002.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$g=0;
	$tmp1="<FORM ACTION=\"posxprm2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<BR>
	<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				No. VALE :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo $row['f5']?>
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FECHA PAGO:
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?
				$query2 = " SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001);";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				if($row2['f3']<$row['f2'])
				{
					$fec1=$row['f2'];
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
						if($i==substr($row['f2'],5,2))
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
						if($i==substr($row['f2'],5,2))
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
						if($i==substr($row['f2'],5,2))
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
						if($i==substr($row['f2'],8,2))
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
						if($i==substr($row['f2'],8,2))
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
						if($i==substr($row['f2'],8,2))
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
					if($i==substr($row['f2'],0,4))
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
				VALOR PAGO :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				<?echo number_format($row['f3'],2)?>
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=LEFT>
			<TD WIDTH=30% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				FORMA PAGO :
				</FONT>
			</TD>
			<TD WIDTH=70% align=LEFT>
				<SELECT NAME="d5" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
					if($row['f4']=='E')
					{
						?><OPTION VALUE='E' SELECTED>EFECTIVO
						<OPTION VALUE='C'>CONSIGNACION<?
					}else{
						?><OPTION VALUE='E'>EFECTIVO
						<OPTION VALUE='C' SELECTED>CONSIGNACION<?
					}
				?>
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
	<INPUT TYPE="submit" name ="b1" value="ELIMINAR PAGO">
	</P>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" name ="b1" value="CANCELAR">
	</P>
	</FORM>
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

