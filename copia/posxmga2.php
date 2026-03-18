<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$HTTP_GET_VARS["sid"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CAMBIO DE PRECIO DE MERCANCIA GUARDADA";
vinculos($t);
if(!$connection)
{
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}else{
	almacen();
	$d1=$_POST["d1"];//# caja
	if($d1=="")
	{
		$d1=$_GET["d1"];//# caja
	}
	$query = "SELECT pvmg0001.f1,pvmg0001.f3,pvmg0001.f4,pvmg0001.f5,pvsc0001.f2 AS f13,pvpr0001.f2 AS f14,pvpr0001.f3 AS f15,pvmg0005.f3 AS f16 FROM pvmg0001,pvsc0001,pvpr0001,pvmg0005 WHERE pvmg0001.f12=pvmg0005.f1 AND pvmg0001.f1=$d1 AND pvmg0001.f3=pvsc0001.f1 AND pvmg0001.f4=pvpr0001.f1 AND NOT pvmg0001.f9=2";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		$tmp="<META http-equiv=\"refresh\" content=\"1; URL=posxmga1.php?sid=".$sid."\">";
		echo $tmp;
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR><BR><BR>
		<?
		impdat("ESTA CAJA NO EXISTE O YA ESTA DEVUELTA",5,1);
	}else{
		?>
		</HEAD>
		<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
		<BR>
		<?
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$m=substr($row['f16'],5,2);
		$d=substr($row['f16'],8,2);
		$a=substr($row['f16'],0,4);
		$paq=$row['f1'];
		impdat($t,5,1);
		?>
		<TABLE WIDTH=60% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=CENTER>
				<TD WIDTH=100% COLSPAN=2>
					<P ALIGN=CENTER><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<B>CAJA No.    </B><?echo $paq?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=30%>
					<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<B>SECCION      </B>
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=70%>
					<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $row['f3']." - ".$row['f13']?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=30%>
					<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<B>RESPONSABLE  </B>
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=70%>
					<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $row['f4']." - ".rtrim($row['f14'])." ".rtrim($row['f15'])?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
			<TR VALIGN=CENTER>
				<TD WIDTH=30%>
					<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<B>FECHA ENVIO  </B>
					</FONT></FONT></FONT>
					</P>
				</TD>
				<TD WIDTH=70%>
					<P ALIGN=LEFT><FONT COLOR="#555555"><FONT FACE="Lucidabright, serif"><FONT SIZE=4>
					<?echo $mes[$m-1]." ".$d." DE ".$a?>
					</FONT></FONT></FONT>
					</P>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<?
		$query = "SELECT * FROM pvmg0002 WHERE f8=$paq ORDER BY f1";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		$vtot=0;
		impdat2("CONTENIDO DE LA CAJA",4,0);
		impdat2("HAGA CLICK EN EL ELEMENTO PARA CAMBIARLE EL PRECIO",3,0);
		?>
		<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#decbad>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					PROV
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					REF
					</FONT>
				</TH>
				<TH WIDTH=36% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					DESCRIPCION
					</FONT>
				</TH>
				<TH WIDTH=12% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					CANT
					</FONT>
				</TH>
				<TH WIDTH=12% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					TALLA
					</FONT>
				</TH>
				<TH WIDTH=20% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					PRECIO
					</FONT>
				</TH>
			</TR>
		<?
		$g=1;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tm1="<A HREF=\"posxmga3.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"central\">";
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;echo $row['f2'];?>
					</A></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;echo $row['f3'];?>
					</A></FONT>
				</TD>
				<TD align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;echo $row['f4'];?>
					</A></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;echo $row['f5'];?>
					</A></FONT>
				</TD>
				<TD align=CENTER>
					<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;echo $row['f7'];?>
					</A></FONT></P>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;echo number_format($row['f6'],2);?>
					</A></FONT>
				</TD>
			</TR>
		<?
		}
		?>
		</TABLE>
		<BR>
	<?
	}
	?>
	</BODY>
	</HTML>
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
