<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="CONSULTA DE DATOS";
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
	$tmp1="<FORM ACTION=\"posxrlc2.php?sid=".$sid."\" method=\"POST\">";
	print $tmp1;
	?>
	<TABLE WIDTH=40% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif">
				<FONT SIZE=4>PERSONAS :</FONT><FONT SIZE=3>
				<INPUT type = radio name="d8" value=0 > ACTIVOS
				<INPUT type = radio name="d8" value=1 CHECKED> TODOS
				<INPUT type = radio name="d8" value=2 > ASISTENCIA
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				MES :
				<SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
					$m = date("m",time());
					for ($i=1; $i<=12; $i++)
					{
						$t=mes($i);
						if($t==$m)
						{
							$tmp="<OPTION VALUE=".$t." SELECTED>".$t;
						}
						else
						{
							$tmp="<OPTION VALUE=".$t." >".$t;
						}
						print $tmp;
					}
				?>
				</SELECT>
				A&#209;O :
				<SELECT NAME="d2" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
					$m = date("Y",time());
					for ($i=2003; $i<=$m; $i++)
					{
						if($i==$m)
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
						}
						else
						{
							$tmp="<OPTION VALUE=".$i." >".$i;
						}
						print $tmp;
					}
				?>
				</SELECT>
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				DESDE DIA :
				<SELECT NAME="d3" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					<OPTION VALUE=1 SELECTED>1
				<?
					for ($i=2; $i<=31; $i++)
					{
						$tmp="<OPTION VALUE=".$i." >".$i;
						print $tmp;
					}
				?>
				</SELECT>
				HASTA :
				<SELECT NAME="d4" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				<?
					$d = date("d",time());
					for ($i=1; $i<=31; $i++)
					{
						if($i==$d)
						{
							$tmp="<OPTION VALUE=".$i." SELECTED>".$i;
						}
						else
						{
							$tmp="<OPTION VALUE=".$i." >".$i;
						}
						print $tmp;
					}
				?>
				</SELECT>
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
				IDENTIFICACION :
				<INPUT TYPE=TEXT NAME="d5" SIZE=12 MAXLENGTH=11 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
				</FONT></FONT></FONT>
			</TD>
		</TR>
		<TR VALIGN=CENTER>
			<TD WIDTH=100% align=center>
				<FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=3>
				<INPUT type = checkbox name="d6" value=1 CHECKED> FIJOS
				<INPUT type = checkbox name="d10" value=1 CHECKED> EXTRAS
				<INPUT type = checkbox name="d7" value=1 > VISITANTES
				<INPUT type = checkbox name="d9" value=1 > IMPULSADORES
				</FONT></FONT></FONT>
			</TD>
		</TR>
	</TABLE>
	<BR>
	<BR>
	<P ALIGN=CENTER>
		<input type="hidden" name="con" value=0>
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
