<?php
include('func.php');
$cargo=array("ADMINISTRADOR","ARCHIVO","ASEADORA","AUXILIAR","CAJERA","CARPINTERO","CELADOR","COMPRAS","CONDUCTOR","CONTADOR",
"DECORADOR","EMPACADORA","GERENTE DE COMPRAS","GERENTE GENERAL","INTENDENTE","JEFE DEPOSITO","JEFE PERSONAL","JEFE SECCION",
"JEFE TIPOGRAFIA","MANTENIMIENTO","MENSAJERO","OPERARIO","PUBLICIDAD","RECEPCION","REVISORA","SECRETARIA","SISTEMAS","SUPERVISORA",
"VIGILANTE","JEFE TELAS","SUBJEFE","SENA2","OBRERO","VENDEDOR","JEFE DECORADOR","JEFE MANTENIM.","ASISTENTE","ELECTRICISTA");
$sid=$HTTP_GET_VARS["sid"];
$t="REPORTES DE EMPLEADOS";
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
	impdat($t,5,0);
	$tmp1="<FORM ACTION=\"posxpsr2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=2 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=CENTER COLSPAN=2>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				<INPUT type = checkbox name="d6" value=1 CHECKED> PERSONAL FIJO
				<INPUT type = checkbox name="d7" value=1 CHECKED> PERSONAL EXTRA
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER >
			<TD WIDTH=20% align=LEFT>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif">
				<FONT SIZE=4>Personal : </FONT><FONT SIZE=3>
				</FONT></FONT></FONT>
			</TD>
			<TD WIDTH=80% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				<INPUT type = radio name="d1" value=0 CHECKED> Alfabetico
				</FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER >
			<TD WIDTH=20% align=LEFT>
				<P></P>
			</TD>
			<TD WIDTH=80% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				<INPUT type = radio name="d1" value=1 > Por Cargo
				</FONT>
				<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<OPTION VALUE=0 SELECTED>--
				<?
				for($i=1;$i<=count($cargo);$i++)
				{
					$tmp="<OPTION VALUE=".$i.">".$i." - ".$cargo[$i-1];
					echo $tmp;
				}
				?>
				</SELECT>
			</TD>
		</TR>
		<TR VALIGN=CENTER >
			<TD WIDTH=20% align=LEFT>
				<P></P>
			</TD>
			<TD WIDTH=80% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				<INPUT type = radio name="d1" value=2 > Por Seccion
				</FONT>
				<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					<OPTION VALUE=0 SELECTED>--
				<?
				$query = "SELECT * FROM pvsc0001 ORDER BY f1";
				$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
				$rows = pg_num_rows($result);
				for($i=0;$i<$rows;$i++)
				{
					$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
					if($row['f2']!="")
					{
						$tmp="<OPTION VALUE=".$row['f1'].">".$row['f1']." - ".$row['f2'];
						echo $tmp;
					}
				}
				?>
				</SELECT>
			</TD>
		</TR>
		<TR VALIGN=CENTER >
			<TD WIDTH=20% align=LEFT>
				<P></P>
			</TD>
			<TD WIDTH=80% align=LEFT>
				<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				<INPUT type = radio name="d1" value=3 > Por Piso
				</FONT>
				<INPUT TYPE=TEXT NAME="d4" SIZE=4 MAXLENGTH=2 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=LEFT COLSPAN=2>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				Busqueda Exclusiva por Codigo :
				</FONT></FONT></FONT>
				<INPUT TYPE=TEXT NAME="d5" SIZE=6 MAXLENGTH=4 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<input type="hidden" name="d8" value=1>
	<P ALIGN=CENTER>
	<INPUT TYPE="submit" value="ACEPTAR">
	</form>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<BR>
	<?
	pg_close($connection);
}
include('footer.html');
function mes($t)
{
	$s=$t;
	if($t<10)
	{
		$s="0".$t;
	}
	return $s;
}
?>
