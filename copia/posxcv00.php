<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CREAR CUADRE DE VENTAS";
vinculos($t);
if(!$connection)
{
	$tm1="<META http-equiv=\"refresh\" content=\"0; URL=salir.php?sid=".$sid."\">";
	print $tm1;
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	</BODY>
	<?
}
else
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR><BR><BR><BR><BR>
	<?
	if(acceso($c3,8))
	{
		$f=date("Y-m-d",time());
		$query = "SELECT max(f3) AS f1 FROM pvcv0001";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		if($row['f1']<=$f)
		{
			impdat($t,5,0);
			$tmp1="<FORM ACTION=\"posxcvin.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			?><TABLE WIDTH=40% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP>
					<TD WIDTH=35% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						DESDE EL DIA :
						</FONT>
					</TD>
					<TD WIDTH=65% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?echo substr($row['f1'],8,2)." DE ".$nmes[substr($row['f1'],5,2)-1]." DE ".substr($row['f1'],0,4)?>
						</FONT>
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						HASTA EL DIA :
						</FONT>
					</TD>
					<TD align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						<?
						$fec1=$row['f1'];
						$fec2=date("Y-m-d",time());?>
						<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
						<?
						$dia1=substr($fec1,8,2);
						$dia2=substr($fec2,8,2);
						$mes1=substr($fec1,5,2);
						$mes2=substr($fec2,5,2);
						$ano1=substr($fec1,0,4);
						$ano2=substr($fec2,0,4);
						$tmp="<OPTION VALUE=".$dia1." SELECTED>".$dia1;
						print $tmp;
						if(($dia1>$dia2)or($mes1<$mes2)or($ano1<$ano2))
						{
							for ($i=$dia1+1; $i<=31; $i++)
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
								print $tmp;
							}
						}else{
							for ($i=$dia1+1; $i<$dia2; $i++)
							{
								$tmp="<OPTION VALUE=".$i." >".$i;
								print $tmp;
							}
						}
						?>
						</SELECT>
						DE <? echo $nmes[substr($fec1,5,2)-1]; ?>
						DE <? echo $ano1; ?>
					</TD>
				</TR>
			</TABLE>
			<P ALIGN=CENTER>
			<?echo "<INPUT TYPE=\"hidden\" name=\"d1\" value=\"".$mes1."\">"?>
			<?echo "<INPUT TYPE=\"hidden\" name=\"d3\" value=\"".$ano1."\">"?>
			<INPUT TYPE="submit" value="ACEPTAR">
			</P>
			</FORM>
			<?
		}else{
			?><BR><BR><BR>
			<?
			impdat("EN ESTE MOMENTO NO PUEDE ELABORAR NINGUN CUADRE",5,1);
		}
	}
	else
	{
		impdat("NO TIENE ACCESO A ESTE MODULO",5,1);
	}
	pg_close($connection);
}
?>
</HTML>
