<?php
include('func.php');
$sid=$HTTP_GET_VARS["sid"];
$t="PAGOS A PROVEEDORES";
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$cv=$HTTP_SESSION_VARS["cv"];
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
	$query = "SELECT * FROM pvcv0001 WHERE f1='$cv'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
	$cuadre = pg_fetch_array($result, 0, PGSQL_ASSOC);
	$feci=$cuadre['f3'];
	$fecf=$cuadre['f4'];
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
	impdat2("PAGOS A PROVEEDORES",4,0);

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


	$query = "SELECT pvcv0004.f2 AS f2,pvcv0004.f3 AS f3,pvcv0004.f4 AS f4,pvcv0004.f5 AS f5,pvcv0002.f2 AS f6 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$cv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5>'$feci' AND pvcv0002.f5<='$fecf2'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion".$query);
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat2("NO HAY NINGUN PAGO A PROVEEDORES",4,1);
	}
	else
	{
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
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;
					echo $row['f2'];?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;
					echo $row['f6'];
					?>
					</FONT>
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
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;
					echo "$ ".number_format($row['f3'],2);?>
					</FONT>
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
	$tm=0;
	$g=0;
	impdat2("RECIBOS PENDIENTES POR PAGAR",4,0);
	//$query = "SELECT pvcv0002.f2,pvcv0002.f3,pvcv0002.f4,pvcv0002.f5,pvcv0002.f7 FROM pvcv0002,pvcv0004 WHERE pvcv0002.f5>'$feci' AND pvcv0002.f5<='$fecf2' AND pvcv0002.f1=pvcv0004.f5 AND NOT (pvcv0004.f2='$fecf' OR pvcv0002.f6=0)";
	$query = "SELECT * FROM pvcv0002 WHERE f5>'$feci' AND f5<='$fecf2' ORDER BY f5";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat2("NO QUEDO NINGUN PAGO PENDIENTE",3,0);
	}
	else
	{
		for ($i=0; $i<$rows; $i++)
		{
			$a=0;
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			if($row['f6']==0)
			{
				$id=$row['f1'];
				$query2 = "SELECT * FROM pvcv0004 WHERE f5='$id'";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a borrar esta informacion");
				$row2 = pg_fetch_array($result2, 0, PGSQL_ASSOC);
				if($row2['f2']!=$fecf)
				{
					$a=1;
				}
			}else{
				$a=1;
			}
			if($a==1)
			{
				if($tm==0)
				{
					$tm=1;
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
				}
				?>
				<TR VALIGN=TOP BGCOLOR=#FFFFFF>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $row['f5'];?>
						</FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $row['f2'];?>
						</FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $row['f3'];?>
						</FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo $row['f7'];?>
						</FONT>
					</TD>
					<TD align=CENTER>
						<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
						<?echo "$ ".number_format($row['f4'],2);?>
						</FONT>
					</TD>
				</TR>
				<?
			}
		}
		?>
		</TABLE>
		<?
	}
	?>
	<BR>
	<BR>
	<BR>
	<?
	impdat2("RECIBOS QUE ESTABAN PENDIENTES",4,0);
	$query = "SELECT pvcv0004.f2 AS f2,pvcv0004.f3 AS f3,pvcv0004.f4 AS f4,pvcv0004.f5 AS f5 FROM pvcv0004,pvcv0002 WHERE pvcv0004.f6='$cv' AND pvcv0004.f5=pvcv0002.f1 AND pvcv0002.f5<='$feci'";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat2("NO PAGO NINGUN RECIBO QUE ESTABA PENDIENTE",3,0);
	}
	else
	{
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
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;
					echo $row['f2'];?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;
					echo $row['f5'];
					?>
					</FONT>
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
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
					<?echo $tm1;
					echo "$ ".number_format($row['f3'],2);?>
					</FONT>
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
	pg_close($connection);
	?>
	</TD>
	</TR>
	</TABLE>
	<?
}
include('footer.html');
?>
