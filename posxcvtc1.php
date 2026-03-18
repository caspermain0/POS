<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$mesm = array("EN","FB","MR","AB","MY","JN","JL","AG","SP","OC","NV","DC");
$sid=$_GET["sid"];
$t="CUADRE DE VENTAS";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$cv=$_SESSION["cv"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
$tm1="<A HREF=\"posxcvcc1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm2="<A HREF=\"posxprc01.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm3="<A HREF=\"posxcvbc1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm4="<A HREF=\"posxcvrc1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm5="<A HREF=\"posxcbpc1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm6="<A HREF=\"posxcqpc1.php?sid=".$sid."\" TARGET=\"cuadro1\">";
$tm7="<A HREF=\"posxcvtc2.php?sid=".$sid."\" TARGET=\"principal\">";
$g=0;
?>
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
	$query = "SELECT * FROM pvcv0001 WHERE f1='$cv'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
	$cuadre = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$feci=$cuadre['f3'];
	$fecf=$cuadre['f4'];
	?>
	<TABLE WIDTH=95% BORDER=0 CELLPADDING=2 CELLSPACING=5 ALIGN=CENTER>
	<TR VALIGN=TOP bgcolor=#91cfff>
		<TH valign=CENTER WIDTH=70% >
			<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
				CUADRE DE VENTAS<BR>
				<?echo "DE ".$mesm[substr($feci,5,2)-1]."/".substr($feci,8,2)."/".substr($feci,0,4)."     A     ".$mesm[substr($fecf,5,2)-1]."/".substr($fecf,8,2)."/".substr($fecf,0,4)?>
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
		$query = "SELECT * FROM pvmv0001 WHERE f13='$cv'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vcaj+=$row['f10'];
		}
		$query = "SELECT * FROM pvmv0003 WHERE f8='$cv'";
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
		$query = "SELECT * FROM pvcv0006 WHERE f4='$cv'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$cons+=$row['f2'];
		}
		$stot+=$cons;
		cambcol($g);
		if($cons==0){
			$tm1="";
		}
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
		
		$tmdi=substr($fecf,8,2)+1;
		$tmme=substr($fecf,5,2);
		$tman=substr($fecf,0,4);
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

		$query = "SELECT pvcv0004.f3 AS f3 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$cv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci' AND pvcv0002.f5<='$fecf2' AND pvcv0004.f2='$fecf'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f3'];
		}
		$stot+=$tot;
		cambcol($g);
		$tmx=$tm2;
		if($tot==0){
			$tmx="";
		}
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tmx;?>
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
		$query = "SELECT * FROM pvcv0008 WHERE f6='$cv'";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tot+=$row['f3'];
		}
		$stot+=$tot;
		cambcol($g);
		if($tot==0){
			$tm3="";
		}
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
		$query = "SELECT * FROM pvcv0009 WHERE f4='$cv'";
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
		if($tot==0){
			$tm4="";
		}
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
		$query = "SELECT * FROM pvcv0002 WHERE f5>'$feci' AND f5<='$fecf2' ORDER BY f5";
		//$query = "SELECT pvcv0002.f4 AS f4 FROM pvcv0002,pvcv0004 WHERE pvcv0002.f5>'$feci' AND pvcv0002.f5<='$fecf2' AND ( (pvcv0002.f1=pvcv0004.f5 AND NOT pvcv0004.f2='$fecf') OR NOT pvcv0002.f6=0)";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			if($row['f6']==0)
			{
				$id=$row['f1'];
				$query2 = "SELECT * FROM pvcv0004 WHERE f5='$id'";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				if($row2['f2']!=$fecf)
				{
					$tot+=$row['f4'];
				}
			}else{
				$tot+=$row['f4'];
			}
		}
		$stot+=$tot;
		$recp=$tot;
		cambcol($g);
		$tmx=$tm2;
		if($tot==0){
			$tmx="";
		}
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tmx;?>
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
		$query = "SELECT * FROM pvcv0005 WHERE f3 AND f5='$cv'";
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
		if($tot==0){
			$tm5="";
		}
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
		$query = "SELECT pvcv0004.f3 AS f3 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$cv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5<='$feci'";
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
		$tmx=$tm2;
		if($tot==0){
			$tmx="";
		}
		?>
				<TD align=CENTER WIDTH=55%>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tmx;?>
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
		$query = "SELECT * FROM pvcv0005 WHERE NOT f3 AND f5='$cv'";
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
		if($tot==0){
			$tm6="";
		}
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
		<TD align=CENTER>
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
							<?echo "$ ".number_format($cuadre['f5'],2)?>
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
							<?echo "$ ".number_format($cuadre['f6'],2)?>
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
							<?echo "$ ".number_format($cuadre['f7'],2)?>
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
							ACUMULADO OFICINA
						</FONT>
					</TD>
				</TR>
				<?cambcol($g);?>
					<TD align=CENTER WIDTH=100%>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
							<?echo "$ ".number_format($cuadre['f10'],2)?>
						</FONT>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<BR>
			<?
			$query = "SELECT max(f1) AS f1 FROM pvcv0001";
			$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
			$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
			if(($cuadre['f1']+1==$row['f1'])and($cuadre['f8']==1))
			{?>
				<P ALIGN=CENTER>
				<?print $tm7;?><IMG SRC="imagenes/recycler2.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
				<BR>
				<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">AUTORIZACION<BR>REIMPRESION</FONT>
				</A></P>
			<?
			}
			?>
		</TD>
	</TR>
	</TABLE>
	<?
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
