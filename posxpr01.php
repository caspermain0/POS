<?php
include('func.php');
$sid=$_GET["sid"];
$t="PAGOS A PROVEEDORES";
$nmes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$me=$_SESSION["mes"];
$di=$_SESSION["dia"];
$an=$_SESSION["ano"];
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
			<BR>
	<?
	//$fecf=$an."-".$me."-".$di;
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
	$fecf=$tman."-".$tmme."-".$tmdi;
	$feci=$an."-".$me."-1";
	$query = "SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001)-1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
	if($row['f4']==$fecf)
	{
		impdat2("ESTE CUADRE DE VENTAS YA FUE IMPRESO Y GUARDADO",5,1);
	}else{
		impdat2("RECIBOS PENDIENTES POR PAGAR",4,0);
		$query = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>'$feci' AND f5<='$fecf' ORDER BY f5";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			impdat2("NO HAY NINGUN PAGO PENDIENTE",3,0);
		}
		else
		{
			$g=0;
			impdat2("HAGA CLICK SOBRE EL RECIBO QUE QUIERE PAGAR :",3,0);
			?>
			<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#decbad>
					<TH WIDTH=20% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						FECHA PAGO
						</FONT>
					</TH>
					<TH WIDTH=10% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						No. VALE
						</FONT>
					</TH>
					<TH WIDTH=35% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						PROVEEDOR
						</FONT>
					</TH>
					<TH WIDTH=8% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						T.P.
						</FONT>
					</TH>
					<TH WIDTH=27% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						VALOR
						</FONT>
					</TH>
				</TR>
			<?
			$g=1;
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$tm1="<A HREF=\"posxprp1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"cuadro1\">";
				?>
				<TR VALIGN=TOP BGCOLOR=#FFFFFF>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo $row['f5'];?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo $row['f2'];
						?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo $row['f3'];?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo $row['f7'];?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo "$ ".number_format($row['f4'],2);?>
						</A></FONT>
					</TD>
				</TR>
				<?
			}?>
			</TABLE>
			<?
		}
		?>
		<BR>
		<BR>
		<BR>
		<?
		impdat2("PAGOS EFECTUADOS",4,0);
		$query = " SELECT * FROM pvcv0001 WHERE f1=(SELECT max(f1) FROM pvcv0001);";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
		$fcv=$row['f3'];
		$query = "SELECT pvcv0004.f1,pvcv0004.f2,pvcv0004.f3,pvcv0004.f4,pvcv0002.f2 AS f5 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f2>='$fcv' AND pvcv0004.f5=pvcv0002.f1 ORDER BY pvcv0004.f1";
		$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
		$rows = pg_num_rows($result);
		if($rows==0)
		{
			impdat2("NO HAY NINGUN PAGO A PROVEEDORES",3,0);
		}
		else
		{
			impdat2("HAGA CLICK SOBRE EL PAGO QUE QUIERE MODIFICAR :",3,0);
			$g=1;
			?>
			<TABLE WIDTH=95% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=TOP bgcolor=#decbad>
					<TH WIDTH=20% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						FECHA PAGO
						</FONT>
					</TH>
					<TH WIDTH=15% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						No. VALE
						</FONT>
					</TH>
					<TH WIDTH=30% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						FORMA PAGO
						</FONT>
					</TH>
					<TH WIDTH=35% align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						VALOR
						</FONT>
					</TH>
				</TR>
			<?
			$vtot=0;
			for ($i=0; $i<$rows; $i++)
			{
				$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				$vtot+=$row['f3'];
				$tm1="<A HREF=\"posxprm1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"cuadro1\">";
				?>
				<TR VALIGN=TOP BGCOLOR=#FFFFFF>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo $row['f2'];?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo $row['f5'];
						?>
						</A></FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						if($row['f4']=='E')
						{
							echo "EFECTIVO";
						}else{
							echo "CONSIGNACION";
						}
						?>
						</A></FONT>
					</TD>
					<TD align=RIGHT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $tm1;
						echo "$ ".number_format($row['f3'],2);?>
						</A></FONT>
					</TD>
				</TR>
				<?
			}?>
			<TR VALIGN=TOP bgcolor=#cdffd5>
				<TD align=RIGHT COLSPAN=3>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					TOTAL
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo "$ ".number_format($vtot,2);
					?>
					</FONT>
				</TD>
			</TR>
			</TABLE>
			<?
		}
		?>
		<BR>
		<BR>
		<BR>
		<?
		if($rows<25)
		{
			impdat2("REGISTRAR PAGO NO PROGRAMADO EN LA OFICINA",4,0);
			$tmp1="<FORM NAME=\"form1\" ACTION=\"posxprn1.php?sid=".$sid."\" method=\"POST\">";
			print $tmp1;?>
			<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						No. VALE :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<INPUT TYPE=TEXT NAME="d4" SIZE=15 MAXLENGTH=15 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						BENEFICIARIO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<INPUT TYPE=TEXT NAME="d5" SIZE=30 MAXLENGTH=30 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						VALOR :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<INPUT TYPE=TEXT NAME="d6" SIZE=15 MAXLENGTH=15 STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
					</TD>
				</TR>
				<TR VALIGN=LEFT>
					<TD WIDTH=30% align=LEFT>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
						FORMA PAGO :
						</FONT>
					</TD>
					<TD WIDTH=70% align=LEFT>
						<SELECT NAME="d7" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
							<OPTION VALUE="E" SELECTED>EFECTIVO
							<OPTION VALUE="C" >CONSIGNACION
						</SELECT>
					</TD>
				</TR>
			</TABLE>
			<BR>
			<P ALIGN=CENTER>
			<INPUT TYPE="submit" value="GRABAR">
			</P>
			</FORM>
			<script type="text/javascript"><!--
			document.form1.d4.focus();
			//--></script>
			<?
		}
	}
	pg_close($connection);
	?>
	</TD>
	</TR>
	</TABLE>
	<?
}
include('footer.html');
?>
