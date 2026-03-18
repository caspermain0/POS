<?
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CONSULTAR CUADRE DE VENTAS";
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
	<BR><BR>
	<?
	if(acceso($c3,8))
	{
		impdat($t,5,0);
		$tmp1="<FORM ACTION=\"posxcvinc.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?><TABLE WIDTH=50% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP>
				<TD WIDTH=100% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					ESCOJA EL CUADRE QUE DESEA CONSULTAR
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=TOP>
				<TD WIDTH=100% align=CENTER>
					<SELECT NAME="d1" SIZE=10 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					<?
						$d=1;
						$m=date("m",time());
						$y=date("Y",time());
						$m--;
						if($m==0)
						{
							$m=12;
							$y--;
						}
						$f=$y."-".$m."-".$d;
						$query = "SELECT * FROM pvcv0001 WHERE f3>='$f' ORDER BY f1";
						$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
						$rows = pg_num_rows($result);
						for ($i=0; $i<$rows-1; $i++)
						{
							$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
							$f=" DE ".$mesm[substr($row['f3'],5,2)-1]." ".substr($row['f3'],8,2)." A ".$mesm[substr($row['f4'],5,2)-1]." ".substr($row['f4'],8,2);
							$d=$row['f1'];
							$tmp="<OPTION VALUE=".$d." >".$f;
							print $tmp;
						}
					?>
					</SELECT>
				</TD>
			</TR>
		</TABLE>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" value="ACEPTAR">
		</P>
		</FORM>
		<?
	}
	else
	{
		impdat("NO TIENE ACCESO A ESTE MODULO",5,1);
	}
	pg_close($connection);
}
?>
</HTML>
