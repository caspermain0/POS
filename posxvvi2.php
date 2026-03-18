<?php
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$t="IMPRIMIR VOLANTE DE VENTAS";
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
?></HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" 
topmargin="0" leftmargin="0">
	<BR>
	<?
	$d1=$_POST["d1"];//FECHA
	$vtot1=0;
	$vtot2=0;
	$vtot3=0;
	impdat($t,5,1);
	impdat($mes[substr($d1,5,2)-1]." ".substr($d1,8,2)." DE ".substr($d1,0,4),5,0);
	$query = "SELECT pvmv0001.f3 AS f1,pvmv0001.f6 AS f2,pvmv0001.f7 AS f3,pvmv0001.f8 AS f4,pvmv0001.f9 AS f5,pvmv0001.f10 AS f6,pvmv0001.f11 AS f7,pvmv0001.f12 AS f8,pvpr0001.f2 AS f9,pvpr0001.f3 AS f10 from pvmv0001 left outer join pvpr0001 on (pvmv0001.f12=pvpr0001.f1 ) WHERE pvmv0001.f4='$d1' ORDER BY pvmv0001.f3;";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("CAJAS REGISTRADORAS",4,0);
		$g=1;?>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=6% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=20% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VENTA
					</FONT>
				</TH>
				<TH WIDTH=6% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					REPOS
					</FONT>
				</TH>
				<TH WIDTH=8% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					HrINICIO
					</FONT>
				</TH>
				<TH WIDTH=8% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					HrCIERRE
					</FONT>
				</TH>
				<TH WIDTH=6% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					TRANS
					</FONT>
				</TH>
				<TH WIDTH=6% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					APCAJ
					</FONT>
				</TH>
				<TH WIDTH=8% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					Cd.CAJ
					</FONT>
				</TH>
				<TH WIDTH=32% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					NOMBRES
					</FONT>
				</TH>
			</TR><?
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$ncaj[$i]=$row['f1'];
			$vtot1+=$row['f6'];
			cambcol();
			?>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f1'];?></FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f6'],2)?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f7']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f2']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f3']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f4']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f5']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f8']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo rtrim($row['f9'])." ".rtrim($row['f10'])?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?></TABLE>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP>
				<TD WIDTH=100%>
					<TABLE ALIGN=CENTER WIDTH=100% BORDER=0 CELLPADDING=2 CELLSPACING=0>
						<TR VALIGN=TOP bgcolor=#cdffd5>
							<TD WIDTH=23% align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo "SbT :"?><B>
									<?echo "$ ".number_format($vtot1,2)?></B>
								</FONT>
							</TD>
							<TD WIDTH=77% align=RIGHT>
							</TD>
						</TR>
					</TABLE>
				</TD>
			</TR>
		</TABLE><BR><BR><?
	}
	$query = "SELECT pvvn0001.f3 AS f1,pvvn0001.f6 AS f2,pvvn0001.f7 AS f3,pvvn0001.f8 AS f4,pvvn0001.f9 AS f5,pvvn0001.f15 AS f6,pvvn0001.f10 AS f7,pvvn0001.f11 AS f8,pvpr0001.f2 AS f9,pvpr0001.f3 AS f10, pvvn0001.f17 as f11, pvvn0001.f18 as f12 from pvvn0001 left outer join pvpr0001 on (pvvn0001.f11=pvpr0001.f1 ) WHERE pvvn0001.f4='$d1' ORDER BY pvvn0001.f3;";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("CAJAS P.O.S.",4,0);
		$g=1;?>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=5% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VENTA NETA
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					IMP.BOLSA
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					AJ CAMBIO
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VEN.TOTAL AJUS.
					</FONT>
				</TH>
				<TH WIDTH=5% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					REPOS
					</FONT>
				</TH>
				<TH WIDTH=5% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					HrINICIO
					</FONT>
				</TH>
				<TH WIDTH=5% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					HrCIERRE
					</FONT>
				</TH>
				<TH WIDTH=5% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					TRANS
					</FONT>
				</TH>
				<TH WIDTH=5% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					APCAJ
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					Cd.CAJ
					</FONT>
				</TH>
				<TH WIDTH=20% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					NOMBRES
					</FONT>
				</TH>
			</TR><?
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$ncaj[$i]=$row['f1'];
			$vtot3+=$row['f6']-$row['f12'];
			cambcol();
			?>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f1'];?></FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f6']-$row['f11'],2)?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f11'],2)?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f12'],2)?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f6']-$row['f12'],2)?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f7']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f2']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f3']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f4']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f5']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f8']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo rtrim($row['f9'])." ".rtrim($row['f10'])?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?></TABLE>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP>
				<TD WIDTH=100%>
					<TABLE ALIGN=CENTER WIDTH=100% BORDER=0 CELLPADDING=2 CELLSPACING=0>
						<TR VALIGN=TOP bgcolor=#cdffd5>
							<TD WIDTH=23% align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo "SbT :"?><B>
									<?echo "$ ".number_format($vtot3,2)?></B>
								</FONT>
							</TD>
							<TD WIDTH=77% align=RIGHT>
							</TD>
						</TR>
					</TABLE>
				</TD>
			</TR>
		</TABLE><BR><BR><?
	}
	$query = "SELECT pvmv0003.f3 AS f1,pvmv0003.f5 AS f2,pvmv0003.f6 AS f3,pvmv0003.f7 AS f4,pvpr0001.f2 AS f5,pvpr0001.f3 AS f6 FROM pvmv0003,pvpr0001 WHERE pvmv0003.f4='$d1' AND pvmv0003.f7=pvpr0001.f1 ORDER BY pvmv0003.f3";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("CAJAS MECANICAS",4,0);
		$g=1;?>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=25% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VENTA
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					REPOS
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					Cd.CAJ
					</FONT>
				</TH>
				<TH WIDTH=45% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					NOMBRES
					</FONT>
				</TH>
			</TR><?
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot2+=$row['f2'];
			cambcol();
			?>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f1'];?></FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f2'],2)?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f3']?>
					</FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f4']?>
					</FONT>
				</TD>
				<TD align=LEFT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo rtrim($row['f5'])." ".rtrim($row['f6'])?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?>
		</TABLE>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP>
				<TD WIDTH=100%>
					<TABLE ALIGN=CENTER WIDTH=100% BORDER=0 CELLPADDING=2 CELLSPACING=0>
						<TR VALIGN=TOP bgcolor=#cdffd5>
							<TD WIDTH=35% align=RIGHT>
								<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
									<?echo "SUBTOTAL :"?><B>
									<?echo "$ ".number_format($vtot2,2)?></B>
								</FONT>
							</TD>
							<TD WIDTH=65% align=RIGHT>
							</TD>
						</TR>
					</TABLE>
				</TD>
			</TR>
		</TABLE><BR><BR><?
	}
	$vtot=$vtot1+$vtot2+$vtot3;
	?>
	<P ALIGN=CENTER>
	<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=5>
	<B>VALOR TOTAL :  <?echo number_format($vtot,2)?></B>
	</FONT>
	</P>
	<?
	$idv="____".substr($d1,5,2).substr($d1,8,2).substr($d1,2,2);
	$query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$idv' AND f9=1 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("DEVOLUCIONES",4,0);
		?>
		<TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#FFDDDD>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No.TRANS
					</FONT>
				</TH>
				<TH WIDTH=40% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR
					</FONT>
				</TH>
			</TR><?
		$vtot3=0;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot3+=$row['f8'];
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo substr($row['f1'],2,2);?></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f2']?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f8'],2)?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?>
			<TR VALIGN=TOP bgcolor=#cdffd5>
				<TD WIDTH=60% align=RIGHT COLSPAN=2>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "TOTAL DEV.:"?>
					</FONT>
					</TD>
				<TD WIDTH=65% align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
     					<B><?echo "$ ".number_format($vtot3,2)?></B>
					</FONT>
				</TD>
			</TR>
		</TABLE><BR><BR><?
	}
	$query = "SELECT * FROM pvvn0006 WHERE f2 LIKE '$idv' ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("NOTAS DEBITO - DEVOLUCIONES POR MAYOR VALOR PAGADO",4,0);
		?>
		<TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#FFDDDD>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No.Doc
					</FONT>
				</TH>
				<TH WIDTH=40% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR
					</FONT>
				</TH>
			</TR><?
		$vtot4=0;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot4+=$row['f8'];
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo substr($row['f2'],2,2);?></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f1']?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f8'],2)?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?>
			<TR VALIGN=TOP bgcolor=#cdffd5>
				<TD WIDTH=60% align=RIGHT COLSPAN=2>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "TOTAL NOTAS DEBITO:"?>
					</FONT>
					</TD>
				<TD WIDTH=65% align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
     					<B><?echo "$ ".number_format($vtot4,2)?></B>
					</FONT>
				</TD>
			</TR>
		</TABLE><BR><BR><?
	}
	$query = "SELECT t1.*,t2.f8 FROM pvvn0005 as t1, pvvn0002 as t2 WHERE t1.f2 LIKE '$idv' and t1.f1=t2.f1 ORDER BY t2.f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("FACTURAS ANULADAS",4,0);
		?>
		<TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#FFDDDD>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No.FAC   
					</FONT>
				</TH>
				<TH WIDTH=40% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR
					</FONT>
				</TH>
			</TR><?
		$vtot5=0;
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$vtot5+=$row['f8'];
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo substr($row['f1'],2,2);?></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f1']?>
					</FONT>
				</TD>
				<TD align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "$ ".number_format($row['f8'],2)?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?>
			<TR VALIGN=TOP bgcolor=#cdffd5>
				<TD WIDTH=60% align=RIGHT COLSPAN=2>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo "TOTAL TRANS. ANULADAS:"?>
					</FONT>
					</TD>
				<TD WIDTH=65% align=RIGHT>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
     					<B><?echo "$ ".number_format($vtot5,2)?></B>
					</FONT>
				</TD>
			</TR>
		</TABLE><BR><BR><?
	}
	$query = "SELECT * FROM pvvn0004 WHERE f2 LIKE '$idv' ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
		impdat("FACTURAS REIMPRESAS",4,0);
		?>
		<TABLE WIDTH=35% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#FFDDDD>
				<TH WIDTH=30% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					CAJA
					</FONT>
				</TH>
				<TH WIDTH=70% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No.Fac
					</FONT>
				</TH>				
			</TR><?
		for($i=0;$i<$rows;$i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			?>
			<TR VALIGN=TOP BGCOLOR=#FFFFFF>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo substr($row['f2'],2,2);?></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $row['f1']?>
					</FONT>
				</TD>
			</TR>
			<?
		}
		?>
		</TABLE><BR><BR><?
	}
	$query = "SELECT pvvn0001.f3 AS caj,pvvn0003.* from pvvn0001, pvvn0002, pvvn0003 WHERE pvvn0001.f4='$d1' AND pvvn0001.f1=pvvn0002.f2 AND pvvn0002.f1=pvvn0003.f1 AND pvvn0003.f4=0 ORDER BY pvvn0001.f3,pvvn0003.f1;";
	$result = pg_query($connection, $query) or die("No tiene acceso a esto o datos duplicados");
	$rows = pg_num_rows($result);
	if($rows!=0)
	{
	  $vtot = 0;
	  impdat("VENTA DE BONOS",4,0);
	  ?>
	  <TABLE WIDTH=50% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		  <TR VALIGN=TOP bgcolor=#FFDDDD>
			  <TH WIDTH=10% align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  CAJA
				  </FONT>
			  </TH>
			  <TH WIDTH=30% align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  No.FAC
				  </FONT>
			  </TH>
			   <TH WIDTH=20% align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  BONO
				  </FONT>
			  </TH>
			   <TH WIDTH=10% align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  CANT
				  </FONT>
			  </TH>
			   <TH WIDTH=30% align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  VALOR TOTAL
				  </FONT>
			  </TH>				
		  </TR><?
	  for($i=0;$i<$rows;$i++)
	  {
		  $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
		  $vtot+=$row['f8'];      
		  ?>
		  <TR VALIGN=TOP BGCOLOR=#FFFFFF>
			  <TD align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  <?echo $row['caj'];?></FONT>
			  </TD>
			  <TD align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  <?echo $row['f1']?>
				  </FONT>
			  </TD>
			  <TD align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  <?echo "$ ".number_format($row['f7'],0,',','.')?>
				  </FONT>
			  </TD>
			  <TD align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  <?echo number_format($row['f5'],0,',','.')?>
				  </FONT>
			  </TD>
			  <TD align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  <?echo "$ ".number_format($row['f8'],0,',','.')?>
				  </FONT>
			  </TD>
		  </TR>
		  <?
	  }
	  ?>
	  <TR VALIGN=TOP bgcolor=#cdffd5>
			  <TH COLSPAN=4 align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  TOTAL BONOS
				  </FONT>
			  </TH>
			   <TH WIDTH=30% align=CENTER>
				  <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
				  <?echo "$ ".number_format($vtot,0,',','.')?>
				  </FONT>
			  </TH>				
		  </TR>
	  </TABLE><BR><BR><?
	}
	?>
	<TABLE WIDTH=30% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
		<TR VALIGN=TOP>
			<TH WIDTH=50% align=center>
				<?print "<A HREF=\"posxvvi3.php?sid=".$sid."&d1=".$d1."\" TARGET=\"_top\">";?>
				<IMG SRC="imagenes/printer3.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
				</A>
			</TH>
			<TH WIDTH=50% align=center>
				<?print "<A HREF=\"posxvvi1.php?sid=".$sid."\" TARGET=\"central\">";?>
				<IMG SRC="imagenes/fileclose.png" NAME="Imagen3" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0>
				</A>
			</TH>
		</TR>
		<TR VALIGN=TOP>
			<TD align=center>
				<?print "<A HREF=\"posxvvi3.php?sid=".$sid."&d1=".$d1."\" TARGET=\"_top\">";?>
				<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">IMPRIMIR VOLANTES Y ENVIAR INFORMACION</FONT>
				</A>
				<BR><BR>
			</TD>
			<TD align=center>
				<?print "<A HREF=\"posxvvi1.php?sid=".$sid."\" TARGET=\"central\">";?>
				<FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">CANCELAR</FONT>
				</A>
				<BR><BR>
			</TD>
		</TR>
	</TABLE>
	<?
	pg_close($connection);
	include('footer.html');
}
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

