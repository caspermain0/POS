<?php
include('func.php');
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$t="CUADRE DE VENTAS";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$me=$_SESSION["mes"];
$di=$_SESSION["dia"];
$an=$_SESSION["ano"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm1="<A HREF=\"posxcvc1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm2="<A HREF=\"posxpr01.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm3="<A HREF=\"posxcvb1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm4="<A HREF=\"posxcvr1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm5="<A HREF=\"posxcbp1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm6="<A HREF=\"posxcqp1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm7="<A HREF=\"posxcvt2.php?sid=".$sid."\" TARGET=\"principal\">";
$g=0;
?>
	<META http-equiv="refresh" content="5">
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat2("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	$fecf=$an."-".$me."-".$di;
	$query = "SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001)-1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f4']==$fecf)
	{
		impdat("ESTE CUADRE DE VENTAS YA FUE IMPRESO Y GUARDADO",5,1);
	}else{
		$query = "SELECT max(f3) AS f1 FROM pvcv0001";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$feci=$row['f1'];
	?>
	<TABLE WIDTH=95% BORDER=0 CELLPADDING=2 CELLSPACING=5 ALIGN=CENTER>
	<TR VALIGN=TOP bgcolor=#91cfff>
		<TH valign=CENTER WIDTH=70% >
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				CUADRE DE VENTAS<BR>
				<?echo "DE ".$mesm[substr($feci,5,2)-1]."/".substr($feci,8,2)."/".substr($feci,0,4)."     A     ".$mesm[$me-1]."/".$di."/".$an?>
			</FONT>
		</TH>
		<TH valign=CENTER WIDTH=30% >
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				DIFERENCIAS
			</FONT>
		</TH>
	</TR>
	<TR VALIGN=TOP>
		<TD align=CENTER>
		<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<?
		$vcaj=0;
		$query = "SELECT * FROM pvmv0001 WHERE f4>='$feci' AND f4<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vcaj+=$row['f10'];
		}
		$query = "SELECT * FROM pvmv0003 WHERE f4>='$feci' AND f4<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vcaj+=$row['f5'];
		}
		$query = "SELECT * FROM pvvn0001 WHERE f4>='$feci' AND f4<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vcaj+=$row['f15']-$row['f18'];
		}
		cambcol($g);
		$g0=$vcaj;
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						VENTAS CAJAS
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($vcaj,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					G0
					</FONT>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<?
		$g=1;
		$stot=0;
		$cons=0;
		$query = "SELECT * FROM pvcv0006 WHERE f3>='$feci' AND f3<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$cons+=$row['f2'];
		}
		$stot+=$cons;
		cambcol($g);
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;?>
						CONSIGNACIONES
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($cons,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
		<?
		$tot=0;
		$query = "SELECT pvcv0004.f3 AS f3 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f2>='$feci' AND pvcv0004.f2<='$fecf' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f3'];
		}
		$stot+=$tot;
		cambcol($g);
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm2;?>
						PAGOS A PROVEEDORES
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
		<?
		$tot=0;
		$query = "SELECT * FROM pvcv0008 WHERE f5>='$feci' AND f5<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f3'];
		}
		$stot+=$tot;
		cambcol($g);
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm3;?>
						BONOS - DOLARES Y OTROS
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
		<?
		$tot=0;
		$query = "SELECT * FROM pvcv0009 WHERE f3>='$feci' AND f3<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f2'];
		}
		$stot+=$tot;
		cambcol($g);
		$g1=$stot;
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm4;?>
						RED MULTICOLOR
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
			<TR VALIGN=TOP BGCOLOR=#c9ffd3>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						SUBTOTAL
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($stot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					G1
					</FONT>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<?
		$g=2;
		$stot=0;
		$tot=0;

		$tmdi=$di+1;
		$tmme=$me;
		$tman=$an;
		if(!checkdate($tmme,$tmdi,$tman))
		{
			$tmdi=1;
			$tmme++;
			if(!checkdate($tmme,$tmdi,$an))
			{
				$tmme=1;
				$tman++;
			}
		}
		$fecf2=$tman."-".$tmme."-".$tmdi;

		$query = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>'$feci' AND f5<='$fecf2'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f4'];
		}
		$stot+=$tot;
		$recp=$tot;
		cambcol($g);
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm2;?>
						RECIBOS PENDIENTES
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
		<?
		$tot=0;
		$query = "SELECT * FROM pvcv0005 WHERE f3 AND f4>='$feci' AND f4<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f2'];
		}
		$stot+=$tot;
		$camp=$tot;
		cambcol($g);
		$g2=$stot;
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm5;?>
						CAMBIO PENDIENTE
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
			<TR VALIGN=TOP BGCOLOR=#c9ffd3>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						SUBTOTAL
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($stot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					G2
					</FONT>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<?
		$g=3;
		$stot=0;
		$tot=0;
		$query = "SELECT pvcv0004.f3 AS f3 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f2>='$feci' AND pvcv0004.f2<='$fecf' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5<='$feci'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f3'];
		}
		$stot+=$tot;
		$recqp=$tot;
		cambcol($g);
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm2;?>
						REC.QUE PENDIENTES
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
		<?
		$tot=0;
		$query = "SELECT * FROM pvcv0005 WHERE NOT f3 AND f4>='$feci' AND f4<='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f2'];
		}
		$stot+=$tot;
		$camqp=$tot;
		cambcol($g);
		$g3=$stot;
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm6;?>
						CAM. QUE PENDIENTE
					</A></FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($tot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
				</TD>
			</TR>
			<TR VALIGN=TOP BGCOLOR=#c9ffd3>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						SUBTOTAL
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=35%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($stot,2);?>
					</FONT>
				</TD>
				<TD align=RIGHT WIDTH=10%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					G3
					</FONT>
				</TD>
			</TR>
		</TABLE>
		<BR>
		<?$g=4;?>
		<TABLE WIDTH=70% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#ffcdcd>
				<TD align=CENTER WIDTH=100%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						CUADRE DEL DIA (G0-(G1+G2))
					</FONT>
				</TD>
			</TR>
			<?cambcol($g);?>
			<TD align=CENTER WIDTH=100%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?
						$cd=$g0-($g1+$g2);
						echo "$ ".number_format($cd,2);
					?>
					</FONT>
				</TD>
			</TR>
		</TABLE>
		</TD>
		<?
		$query = "SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001)-1";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$tme=substr($row['f3'],5,2)+0;
		if($tme!=$me)
		{
			$row=array('0');
		}
		?>
		<TD align=CENTER>
			<BR>
			<BR>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#ffcdcd>
					<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							ACUMULADO DIARIO
						</FONT>
					</TD>
				</TR>
				<?cambcol($g);?>
				<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							<?echo "$ ".number_format($row['f5']+$cd,2)?>
						</FONT>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#ffcdcd>
					<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							REC.PENDIENTES - REC.Q.PENDIENTES
						</FONT>
					</TD>
				</TR>
				<?cambcol($g);?>
				<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							<?echo "$ ".number_format($row['f6']+$recp-$recqp,2)?>
						</FONT>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#ffcdcd>
					<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							CAM.PENDIENTE - CAM.Q.PENDIENTE
						</FONT>
					</TD>
				</TR>
				<?cambcol($g);?>
					<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							<?echo "$ ".number_format($row['f7']+$camp-$camqp,2)?>
						</FONT>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<P ALIGN=CENTER>
			<?print $tm7;?><IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
			<BR>
			<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">GRABAR E IMPRIMIR</FONT>
			</A></P>
		</TD>
	</TR>
	</TABLE>
	<?
	}
	pg_close($connection);
}
?>
</BODY>
</HTML>
<?
function cambcol($g)
{
	switch($g)
	{
		case 0:
			echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
			break;
		case 1:
			echo "<TR VALIGN=TOP BGCOLOR=#dddeff>";
			break;
		case 2:
			echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
			break;
		case 3:
			echo "<TR VALIGN=TOP BGCOLOR=#dddeff>";
			break;
		case 4:
			echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
			break;
	}
}
?>
