<?php
include('func.php');
include ('genct001.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$t="ANULAR BONO DE CAMBIO DE MERCANCIA";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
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
	if (!$connection1)
	{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		impdat("NO HAY CONEXION A LA BASE DE DATOS DE LA OFICINA. POR FAVOR REINICIE LA VPN, CIERRE SESIÓN Y VUELVA A INGRESAR ANTES DE GRABAR EL BONO",5,1);
	}
	$query = "SELECT * from pvct0002 where f1=current_date;";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f3']=='2000-01-01')
	{
		?>
		<BR><BR>
		<?
		impdat($t,5,0);
		$tmp1="<FORM ACTION=\"posxmgcmb2.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;
		?>
		<BR><BR>
		<TABLE WIDTH=30% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER bgcolor=#91cfff>
				<TD WIDTH=100% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CODIGO DE BONO A ANULAR
					</FONT>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% align=CENTER>
					<INPUT TYPE=TEXT NAME="d1" SIZE=8 MAXLENGTH=6 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 12pt">
				</TD>
			</TR>
		</TABLE>
		</BR>
		</BR>
		<?
		impdat3("RECUERDE ANULAR LOS BONOS QUE NO FUERON ENTREGADOS POR EL CLIENTE AL FINAL DEL DÍA, ES OBLIGATORIO QUE NO SE QUEDEN BONOS PENDIENTES POR ANULAR PARA EL DÍA SIGUIENTE",2,1);
		?>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" value="ACEPTAR">
		</P>
		</form>
		<?
	}else{
		impdat("YA ENVIO LA INFORMACION DE HOY Y NO PUEDE ANULAR BONOS",5,1);
	}
	pg_close($connection);
}
include('footer.html');
?>
