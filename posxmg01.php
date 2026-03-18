<?php
include('func.php');
$sid=$_GET["sid"];
$t="NUEVA CAJA DE MERCANCIA";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$query = "SELECT f6 FROM pvct0000";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f6']=='t')
	{
		$query = "SELECT * FROM pvmg0001 WHERE f1=(SELECT max(f1) FROM pvmg0001)";
		$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
		$rows = pg_num_rows($result);
		$row = ($rows>0)?pg_fetch_array($result, 0, PGSQL_ASSOC):"";
		if(($row['f7']=="t")or($rows==0))
		{
			?>
			</HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
			<BR>
			<?
			impdat($t,5,0);
			$tmp1="<FORM NAME=\"form1\" ACTION=\"posxmg02.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;
			?>
			<TABLE WIDTH=30% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=CENTER>
					<TH WIDTH=100% COLSPAN=2>
						<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						CAJA No. <?echo "        ".$row['f1']+1?>
						</FONT></FONT></FONT>
						</P>
					</TH>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=60%>
						<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						SECCION :
						</FONT></FONT></FONT>
						</P>
					</TD>
					<TD WIDTH=40%>
						<INPUT TYPE=TEXT NAME="d1" SIZE=4 MAXLENGTH=2 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=CENTER>
					<TD WIDTH=60%>
						<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
						COD. RESPONSABLE :
						</FONT></FONT></FONT>
						</P>
					</TD>
					<TD WIDTH=40%>
						<INPUT TYPE=TEXT NAME="d2" SIZE=6 MAXLENGTH=4 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" value="ACEPTAR">
			</form>
			<script type="text/javascript"><!--
			document.form1.d1.focus();
			//--></script>
			<BR>
			<BR>
			<BR>
			<BR>
			<BR>
			<BR>
			<?
		}
		else
		{
			$tmp="<META http-equiv=\"refresh\" content=\"0; URL=posxmg03.php?sid=".$sid."\">";
			echo $tmp;
			?>
			</HEAD>
			<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
			<BR>
			<?
		}
	}else{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("ESTAMOS EN INVENTARIO Y NO PUEDE CREAR O ACTUALIZAR CAJAS",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>
