<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$HTTP_GET_VARS["sid"];
$g1=$HTTP_GET_VARS["g1"];
session_id($sid);
session_start();
$c3=$HTTP_SESSION_VARS["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
$t="CONSULTA DE VENTAS";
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
	almacen();
	$d1=$_POST["d1"];//TOTAL CAJAS - SECCIONES -  EMPLEADOS
	$d2=$_POST["d2"];//DIARIAS O MENSUALE
	$d3=$_POST["d3"];//DIA
	$d4=$_POST["d4"];//MES
	$d5=$_POST["d5"];//ANO
	$d6=$_POST["d6"];// CAJA PARA CONSULTA DETALLADA
	$d7=$_POST["d7"];// Numero de cajas
	if($d1=="")
	{
		$d1=$HTTP_SESSION_VARS["vncd1"];
		$d2=$HTTP_SESSION_VARS["vncd2"];
		$d3=$HTTP_SESSION_VARS["vncd3"];
		$d4=$HTTP_SESSION_VARS["vncd4"];
		$d5=$HTTP_SESSION_VARS["vncd5"];
		$d6=$HTTP_SESSION_VARS["vncd6"];
		$d7=$HTTP_SESSION_VARS["vncd7"];
	}else{
		$HTTP_SESSION_VARS["vncd1"]=$d1;
		$HTTP_SESSION_VARS["vncd2"]=$d2;
		$HTTP_SESSION_VARS["vncd3"]=$d3;
		$HTTP_SESSION_VARS["vncd4"]=$d4;
		$HTTP_SESSION_VARS["vncd5"]=$d5;
		$HTTP_SESSION_VARS["vncd6"]=$d6;
		$HTTP_SESSION_VARS["vncd7"]=$d7;
	}
	$d4=cadena($d4,2);
	$d3=cadena($d3,2);
	$f1=$d5."-".$d4."-".$d3;
	$f2=date("Y-m-d",time());
	if( ($d1==1) and ($f1==$f2) )
	{
		?>
		<META http-equiv="refresh" content="5">
		<?
	}
	?>
	</HEAD>
	<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
	<BR>
	<?
	if($d2==1)//DIARIAS
	{
		$f1=$d5.$d4.$d3;
		$f2=date("Ymd",time());
		$fh=$d5."-".$d4."-".$d3;
		$fven=cadena($d4,2).cadena($d3,2).substr($d5,2,2);
		$tit2=$mes[$d4-1]." ".$d3." DE ".$d5;
	}
	else
	{
		$fh1=$d5."-".$d4."-1";
		$dd=31;
		while(!checkdate($d4,$dd,$d5))
		{
			$dd--;
		}
		$fh2=$d5."-".$d4."-".$dd;
		$f1=$d5.$d4;
		$f2=date("Ym",time());
		$fven=cadena($d4,2)."__".substr($d5,2,2);
		$tit2=$mes[$d4-1]." DE ".$d5;
	}
	if($f1<=$f2)
	{
		switch($d1)
		{
			case 1:// ----------------  TOTAL CAJAS --------------------------
				if($d2==1)
				{
					$query = "SELECT * FROM pvmv0001 WHERE f4 ='$fh' ORDER BY f3";
					$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
					$rows = pg_num_rows($result);
					if($rows!=0)
					{
						$tit="TOTAL CAJAS - ".$mes[$d4-1]." ".$d3." DE ".$d5."  ALMACEN ".$alm;
						impdat($tit,5,1);
						?>
						<TABLE WIDTH=80% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
							<TR VALIGN=TOP bgcolor=#91cfff>
								<TH WIDTH=10%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CAJA No.</B></FONT></P>
								</TH>
								<TH WIDTH=13%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>HORA APE.</B></FONT></P>
								</TH>
								<TH WIDTH=13%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B><B>HORA CIE.</B></FONT></P>
								</TH>
								<TH WIDTH=12%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>No. TRANS</B></FONT></P>
								</TH>
								<TH WIDTH=12%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>No.ApCaj</B></FONT></P>
								</TH>
								<TH WIDTH=20%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VENTA TOTAL</B></FONT></P>
								</TH>
								<TH WIDTH=20%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>ESTADO</B></FONT></P>
								</TH>
							</TR>
						<?
						$j=0;
						$g=1;
						$tot=0;
						$camb=1;
						for($i=1;$i<=$d7;$i++)
						{
							cambcol();
							?>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $i?></FONT></P>
									</TD>
							<?
							$row['f3']=0;
							$row = @pg_fetch_array($result, $j, PGSQL_ASSOC);
							if($row['f3']==$i)
							{
								$tot+=$row['f10'];
								?>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row['f6']?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row['f7']?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row['f8']?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row['f9']?></FONT></P>
									</TD>
									<TD ALIGN=RIGHT>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo "$".number_format($row['f10'],2)?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
									<?
									if($row['f5']==1)
									{?>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>ABIERTA</FONT></P>
									<?
									}else{
									?>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>CERRADA Y TOTALIZADA</FONT></P>
									<?
									}?>
									</TD>
								</TR>
							<?
								$j++;
							}else
							{
								$query2 = "SELECT * FROM estcaj WHERE f1 ='$i'";
								$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
								$row2 = @pg_fetch_array($result2, 0, PGSQL_ASSOC);
							?>
								<TD ALIGN=CENTER>
									<P>-</P>
								</TD>
								<TD ALIGN=CENTER>
									<P>-</P>
								</TD>
								<TD ALIGN=CENTER>
									<P>-</P>
								</TD>
								<TD ALIGN=CENTER>
									<P>-</P>
								</TD>
								<TD ALIGN=RIGHT>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo "$".number_format(0,2)?></FONT></P>
								</TD>
								<TD ALIGN=CENTER>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3>
									<?
									$w=0;
									$ftmp=str_replace("-","",$row2['f2']);
									if($f1>$ftmp)
									{
										if($row2['f3']==1)
										{
											$w=1;
										}
									}
									if($w==0)
									{
										?>NO TRABAJO<?
									}else{
										?>NO TOTALIZADA EN <BR><?
										echo $mes[substr($row2['f2'],5,2)-1]." ".substr($row2['f2'],8,2)." DE ".substr($row2['f2'],0,4);
									}
									?>
									</FONT></P>
								</TD>
							</TR>
							<?
							}
						}
						?>
						</TABLE>
						<TABLE WIDTH=80% BORDER=0 CELLSPACING=0 ALIGN=CENTER>
							<TR VALIGN=TOP bgcolor=#cdffd5>
								<TH WIDTH=10%>
									<P></P>
								</TH>
								<TH WIDTH=13%>
									<P></P>
								</TH>
								<TH WIDTH=13%>
									<P></P>
								</TH>
								<TH WIDTH=12%>
									<P></P>
								</TH>
								<TH WIDTH=12%>
									<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B>TOTAL</B></FONT></P>
								</TH>
								<TH WIDTH=20% ALIGN=RIGHT>
									<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B><?echo "$ ".number_format($tot,2)?></B></FONT></P>
								</TH>
								<TH WIDTH=20%>
									<P></P>
								</TH>
							</TR>
						</TABLE>
						<?
					}else{
						impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
					}
				}else{
					$query = "SELECT * FROM pvmv0001 WHERE f4 > '$fh1' AND f4 < '$fh2' ORDER BY f3";
					$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
					$rows = pg_num_rows($result);
					if($rows!=0)
					{
						$tit="TOTAL CAJAS - ".$mes[$d4-1]." DE ".$d5."  ALMACEN ".$alm;
						impdat($tit,5,1);
						?>
						<TABLE WIDTH=40% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
							<TR VALIGN=TOP bgcolor=#91cfff>
								<TH WIDTH=20%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CAJA No.</B></FONT></P>
								</TH>
								<TH WIDTH=50%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VENTA MES</B></FONT></P>
								</TH>
								<TH WIDTH=30%>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>% CAJA</B></FONT></P>
								</TH>
							</TR>
						<?
						$vtot=0;
						for($i=1;$i<=$d7;$i++)
						{
							$tot[$i]=0;
						}
						for($j=0;$j<$rows;$j++)
						{
							$row = pg_fetch_array($result, $j, PGSQL_ASSOC);
							$vtot+=$row['f10'];
							$caj=$row['f3'];
							$tot[$caj]+=$row['f10'];
						}
						$g=1;
						$camb=1;
						for($i=1;$i<=$d7;$i++)
						{
							cambcol();
							?>
								<TD ALIGN=CENTER>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $i?></FONT></P>
								</TD>
								<TD ALIGN=RIGHT>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($tot[$i],2)?></FONT></P>
								</TD>
								<TD ALIGN=CENTER>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo number_format(($tot[$i]*100)/$vtot,2)?></FONT></P>
								</TD>
							</TR>
							<?
						}
						?>
						</TABLE>
						<TABLE WIDTH=40% BORDER=0 CELLSPACING=0 ALIGN=CENTER>
							<TR VALIGN=TOP bgcolor=#cdffd5>
								<TH WIDTH=20%>
									<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B>TOTAL</B></FONT></P>
								</TH>
								<TH WIDTH=50% ALIGN=RIGHT>
									<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B><?echo "$ ".number_format($vtot,2)?></B></FONT></P>
								</TH>
								<TH WIDTH=30%>
									<P></P>
								</TH>
							</TR>
						</TABLE>
						<?
					}else{
						impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
					}
				}
				break;
			case 2:// ----------------  SECCIONES --------------------------
				$dato="____".$fven;
				$query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$dato' ORDER BY f6";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$nsec = $row['f6'];
						$vsec[$nsec]+=$row['f8'];
						$vtot += $row['f8'];
					}
					$tit="VENTAS POR SECCION - ALMACEN ".$alm;
					impdat($tit,5,1);
					impdat($tit2,5,1);
					?>
					<TABLE WIDTH=60% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#91cfff>
							<TH WIDTH=15%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>SECC. No.</B></FONT></P>
							</TH>
							<TH WIDTH=45%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>DESCRIPCION</B></FONT></P>
							</TH>
							<TH WIDTH=25%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VALOR VENTA</B></FONT></P>
							</TH>
							<TH WIDTH=15%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>% PART.</B></FONT></P>
							</TH>
						</TR>
					<?
					$query = "SELECT * FROM pvsc0001 ORDER BY f1";
					$result = pg_query($connection, $query) or die("Error in query: $query." .pg_last_error($connection));
					$rows = pg_num_rows($result);
					$camb=1;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						cambcol();
						?>
						<TD ALIGN=CENTER>
							<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f1']?></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
							<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f2']?></FONT></P>
						</TD>
						<TD ALIGN=RIGHT>
							<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($vsec[$row['f1']],2)?></FONT></P>
						</TD>
						<TD ALIGN=RIGHT>
							<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format(($vsec[$row['f1']]*100)/$vtot,2)?></FONT></P>
						</TD>
					</TR>
					<?
					}
					?></TABLE>
					<TABLE WIDTH=60% BORDER=0 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#cdffd5>
							<TH WIDTH=15%>
								<P></P>
							</TH>
							<TH WIDTH=45% ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B>TOTAL</B></FONT></P>
							</TH>
							<TH WIDTH=25% ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B><?echo "$ ".number_format($vtot,2)?></B></FONT></P>
							</TH>
							<TH WIDTH=15%>
								<P></P>
							</TH>
						</TR>
					</TABLE>
					<?
						$tm1="<A HREF=\"posxvnr2.php?sid=".$sid."&d1=1&d2=".$d2."&d3=".$d3."&d4=".$d4."&d5=".$d5."\" TARGET=\"principal\">";
					?>
					<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/printer3.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
					<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Imprimir Consulta</FONT></A>
					</P>
					<?
				}else{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}
				break;
			case 3:// ----------------  EMPLEADOS --------------------------
				$dato="____".$fven;
				$query = "SELECT pvmv0002.f4 AS f1, pvmv0002.f8 AS f2, pvpr0001.f2 AS f3, pvpr0001.f3 AS f4 FROM pvmv0002,pvpr0001 WHERE pvmv0002.f1 LIKE '$dato' AND pvmv0002.f4=pvpr0001.f1 ORDER BY pvmv0002.f4";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$tit="VENTAS POR EMPLEADOS - ALMACEN ".$alm;
					impdat($tit,5,1);
					impdat($tit2,5,1);
					?>
					<TABLE WIDTH=70% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#91cfff>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CODIGO</B></FONT></P>
							</TH>
							<TH WIDTH=50%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>NOMBRE</B></FONT></P>
							</TH>
							<TH WIDTH=25%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VALOR VENTA</B></FONT></P>
							</TH>
							<TH WIDTH=15%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>% PART.</B></FONT></P>
							</TH>
						</TR>
					<?
					$vtot = 0;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$vtot += $row['f2'];
					}
					$row = pg_fetch_array($result, 0, PGSQL_ASSOC);
					$cod=$row['f1'];
					$nombres=rtrim($row['f3']." ".$row['f4']);
					$vemp[$cod]= 0;
					$camb=1;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						if($cod==$row['f1'])
						{
							$vemp[$cod]+=$row['f2'];
						}else{
							cambcol();
							?>
								<TD ALIGN=CENTER>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $cod?></FONT></P>
								</TD>
								<TD ALIGN=LEFT>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $nombres?></FONT></P>
								</TD>
								<TD ALIGN=RIGHT>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($vemp[$cod],2)?></FONT></P>
								</TD>
								<TD ALIGN=RIGHT>
									<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format(($vemp[$cod]*100)/$vtot,2)?></FONT></P>
								</TD>
							</TR>
							<?
							$cod=$row['f1'];
							$nombres=rtrim($row['f3']." ".$row['f4']);
							$vemp[$cod]=$row['f2'];
						}
					}
					cambcol();
						?>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $cod?></FONT></P>
							</TD>
							<TD ALIGN=LEFT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $nombres?></FONT></P>
							</TD>
							<TD ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($vemp[$cod],2)?></FONT></P>
							</TD>
							<TD ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format(($vemp[$cod]*100)/$vtot,2)?></FONT></P>
							</TD>
						</TR>
					</TABLE>
					<TABLE WIDTH=70% BORDER=0 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#cdffd5>
							<TH WIDTH=15%>
								<P></P>
							</TH>
							<TH WIDTH=45% ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B>TOTAL</B></FONT></P>
							</TH>
							<TH WIDTH=25% ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B><?echo "$ ".number_format($vtot,2)?></B></FONT></P>
							</TH>
							<TH WIDTH=15%>
								<P></P>
							</TH>
						</TR>
					</TABLE>
					<?
						$tm1="<A HREF=\"posxvnr2.php?sid=".$sid."&d1=2&d2=".$d2."&d3=".$d3."&d4=".$d4."&d5=".$d5."\" TARGET=\"principal\">";
					?>
					<P ALIGN=CENTER><?print $tm1;?><IMG SRC="imagenes/printer3.png" NAME="Imagen2" ALIGN=BOTTOM WIDTH=48 HEIGHT=48 BORDER=0><BR>
					<?print $tm1;?><FONT SIZE=3 FACE="LucidabRIGHT, serif" COLOR="GREY">Imprimir Consulta</FONT></A>
					</P>
					<?
				}else{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}
				break;
			case 4:// ----------------  DETALLADA - DIARIAS --------------------------
				$cj=cadena($d6,2);
				$me=cadena($d4,2);
				$di=cadena($d3,2);
				$dato="__".$cj.$me.$di.substr($d5,2,2);
				$query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$dato' ORDER BY f2";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					$tit="VENTAS DETALLADAS - ALM. ".$alm." CAJA No. ".$d6;
					impdat($tit,5,1);
					impdat($tit2,5,1);
					?>
					<TABLE WIDTH=70% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#91cfff>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>No.TRANS.</B></FONT></P>
							</TH>
							<TH WIDTH=20%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>HORA</B></FONT></P>
							</TH>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VEND.</B></FONT></P>
							</TH>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>SECC.</B></FONT></P>
							</TH>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CAJERA</B></FONT></P>
							</TH>
							<TH WIDTH=20%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VALOR</B></FONT></P>
							</TH>
							<TH WIDTH=20%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>EFECTIVO</B></FONT></P>
							</TH>
						</TR>
					<?
					$vtot = 0;
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$vtot += $row['f8'];
						$camb=1;
						if($row['f11']==0)
						{
							$camb=0;
						}
						if($row['f9']==1)
						{
							echo "<TR VALIGN=TOP BGCOLOR=#FFDDDD>";
							$g=1;
						}else{
							cambcol();
						}
						?>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f2']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f3']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f4']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f6']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row['f5']?></FONT></P>
							</TD>
							<TD ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($row['f8'],2)?></FONT></P>
							</TD>
							<TD ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($row['f11'],2)?></FONT></P>
							</TD>
						</TR>
						<?
					}
					?>
					</TABLE>
					<TABLE WIDTH=70% BORDER=0 CELLSPACING=0 ALIGN=CENTER>
						<TR VALIGN=TOP bgcolor=#cdffd5>
							<TH WIDTH=10%>
								<P></P>
							</TH>
							<TH WIDTH=20%>
								<P></P>
							</TH>
							<TH WIDTH=15%>
								<P></P>
							</TH>
							<TH WIDTH=15%>
								<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B>TOTAL</B></FONT></P>
							</TH>
							<TH WIDTH=20% ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Arial, serif" SIZE=5><B><?echo "$ ".number_format($vtot,2)?></B></FONT></P>
							</TH>
							<TH WIDTH=20% ALIGN=RIGHT>
								<P></P>
							</TH>
						</TR>
					</TABLE>
					<?
				}else{
					impdat("NO HAY RESULTADOS EN SU CONSULTA",5,1);
				}
				break;
		}
	}else{
		impdat("NO ES UNA FECHA VALIDA",5,1);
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
	global $g,$camb;
	if($g==1)
	{
		echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
		if($camb==1)
		{
			$g=0;
		}
	}else{
		echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
		if($camb==1)
		{
			$g=1;
		}
	}
}
?>
