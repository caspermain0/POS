<?
include('func.php');
$mes = array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");
$sid=$_GET["sid"];
$g1=$_GET["g1"];
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION["alm"];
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
	$d1=$_POST["d1"];//TOTAL CAJAS - SECCIONES -  EMPLEADOS
	$d2=$_POST["d2"];//DIARIAS O MENSUALE
	$d3=$_POST["d3"];//DIA
	$d4=$_POST["d4"];//MES
	$d5=$_POST["d5"];//ANO
	$d6=$_POST["d6"];// CAJA PARA CONSULTA DETALLADA
	$d7=$_POST["d7"];// Numero de cajas
	if($d1=="")
	{
		$d1=$_SESSION["vncd1"];
		$d2=$_SESSION["vncd2"];
		$d3=$_SESSION["vncd3"];
		$d4=$_SESSION["vncd4"];
		$d5=$_SESSION["vncd5"];
		$d6=$_SESSION["vncd6"];
		$d7=$_SESSION["vncd7"];
	}else{
		$_SESSION["vncd1"]=$d1;
		$_SESSION["vncd2"]=$d2;
		$_SESSION["vncd3"]=$d3;
		$_SESSION["vncd4"]=$d4;
		$_SESSION["vncd5"]=$d5;
		$_SESSION["vncd6"]=$d6;
		$_SESSION["vncd7"]=$d7;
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
		$q = " AND t1.f3='$fh'";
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
		$q = " AND t1.f3 BETWEEN '$fh1' AND '$fh2' ";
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
					
					$query2 = "SELECT * FROM pvvn0001 WHERE f4 ='$fh' ORDER BY f3";
					$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
					$rows2 = pg_num_rows($result2);
					
					
					if(($rows>0)or($rows2>0))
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
						$k=0;
						$g=1;
						$tot=0;
						$camb=1;
						for($i=1;$i<=$d7;$i++)
						{
							cambcol($g);
							$g=(($g==1)and($camb==1))?0:$g;
							$g=(($g!=1)and($camb==1))?1:$g;
							?>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $i?></FONT></P>
									</TD>
							<?
							$row['f3']=0;
							$row = @pg_fetch_array($result, $j, PGSQL_ASSOC);
							$row2['f3']=0;
							$row2 = @pg_fetch_array($result2, $k, PGSQL_ASSOC);
							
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
							}elseif($row2['f3']==$i){
								$tot+=$row2['f15']-$row2['f18'];
								?>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row2['f6']?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row2['f7']?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row2['f8']?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=3><?echo $row2['f9']?></FONT></P>
									</TD>
									<TD ALIGN=RIGHT>
										<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo "$".number_format($row2['f15']-$row2['f18'],2)?></FONT></P>
									</TD>
									<TD ALIGN=CENTER>
									<?
									if($row2['f5']==1)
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
								$k++;							
							}else{
								$query3 = "SELECT * FROM estcaj WHERE f1 ='$i'";
								$result3 = pg_query($connection, $query3) or die("No tiene acceso a esta informacion");
								$row3 = @pg_fetch_array($result3, 0, PGSQL_ASSOC);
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
									$ftmp=str_replace("-","",$row3['f2']);
									if($f1>$ftmp)
									{
										if($row3['f3']==1)
										{
											$w=1;
										}
									}
									if($w==0)
									{
										?>NO TRABAJO<?
									}else{
										?>NO TOTALIZADA EN <BR><?
										echo $mes[substr($row3['f2'],5,2)-1]." ".substr($row3['f2'],8,2)." DE ".substr($row3['f2'],0,4);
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
					$query = "SELECT * FROM pvmv0001 WHERE f4 >= '$fh1' AND f4 <= '$fh2' ORDER BY f3";
					$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
					$rows = pg_num_rows($result);
					$query2 = "SELECT * FROM pvvn0001 WHERE f4 >= '$fh1' AND f4 <= '$fh2' ORDER BY f3";
					$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
					$rows2 = pg_num_rows($result2);
					
					if(($rows>0)or($rows2>0))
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
						for($j=0;$j<$rows2;$j++)
						{
							$row2 = pg_fetch_array($result2, $j, PGSQL_ASSOC);
							$vtot+=$row2['f15'];
							$caj=$row2['f3'];
							$tot[$caj]+=$row2['f15'];
						}
						
						$g=1;
						$camb=1;
						for($i=1;$i<=$d7;$i++)
						{
							cambcol($g);
							$g=(($g==1)and($camb==1))?0:$g;
							$g=(($g!=1)and($camb==1))?1:$g;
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
				$query = "SELECT f6,sum(f8) as val FROM pvmv0002 WHERE f1 LIKE '$dato' GROUP BY f6 ORDER BY f6";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				if($rows!=0)
				{
					for($i=0;$i<$rows;$i++)
					{
						$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
						$nsec = $row['f6'];
						$vsec[$nsec]+=$row['val'];
						$vtot += $row['val'];
					}
				}
				$query2 = "SELECT f4,sum(f8) as val FROM pvvn0003 WHERE f1 IN (SELECT f1 from pvvn0002 WHERE f2 LIKE '$dato')  GROUP BY f4 ORDER BY f4";
						$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
						$rows2 = pg_num_rows($result2);
						if($rows2!=0)
						{
							for($i=0;$i<$rows2;$i++)
							{
								$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
								$nsec = $row2['f4'];
								$vsec[$nsec]+=$row2['val'];
								$vtot += $row2['val'];
							}
				}
				$totrows = $rows + $rows2;
				//Cambios Mercancia
				$query2 = "SELECT t2.f4 as sec,sum(t2.f8) as val FROM pvvncm01 as t1, pvvncm02 as t2 WHERE t1.f1=t2.f1 $q GROUP BY t2.f4 ORDER BY t2.f4";
				$result2 = pg_query($connection, $query2) or die("ERROR $query2");
				$rows2 = pg_num_rows($result2);
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$nsec = $row2['sec'];
					$vsec[$nsec]-=$row2['val'];
					$vtot -= $row2['val'];
				}
				if($totrows>0)
				{				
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
						cambcol($g);
						$g=(($g==1)and($camb==1))?0:$g;
						$g=(($g!=1)and($camb==1))?1:$g;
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
				$query = "SELECT pvmv0002.f4 AS f1, sum(pvmv0002.f8) AS f2, pvpr0001.f2 AS f3, pvpr0001.f3 AS f4 FROM pvmv0002,pvpr0001 WHERE pvmv0002.f1 LIKE '$dato' AND pvmv0002.f4=pvpr0001.f1 GROUP BY pvmv0002.f4,pvpr0001.f2,pvpr0001.f3 ORDER BY pvmv0002.f4";				
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				for($i=0;$i<$rows;$i++)
				{
				    $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
				    $cod = $row['f1'];
				    $vemp[$cod]+=$row['f2'];
				    $nemp[$cod] = $row['f3'];
				    $aemp[$cod] = $row['f4'];
				    $vtot += $row['f2'];
				}
				$query2 = "SELECT pvvn0003.f3 AS f1, sum(pvvn0003.f8) AS f2, pvpr0001.f2 AS f3, pvpr0001.f3 AS f4 FROM pvvn0003,pvpr0001 WHERE pvvn0003.f1 IN (SELECT f1 from pvvn0002 WHERE f2 LIKE '$dato') AND pvvn0003.f3=pvpr0001.f1 AND pvvn0003.f4>0 GROUP BY pvvn0003.f3,pvpr0001.f2,pvpr0001.f3 ORDER BY pvvn0003.f3";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$cod = $row2['f1'];
					$vemp[$cod]+=$row2['f2'];
					$nemp[$cod] = $row2['f3'];
					$aemp[$cod] = $row2['f4'];
					$vtot += $row2['f2'];
				}
				$totrows = $rows + $rows2;
				//Cambios Mercancia
				$query2 = "SELECT t2.f3 as cod,sum(t2.f8) as val FROM pvvncm01 as t1, pvvncm02 as t2 WHERE t1.f1=t2.f1 $q GROUP BY t2.f3 ORDER BY t2.f3";
				$result2 = pg_query($connection, $query2) or die("ERROR $query2");
				$rows2 = pg_num_rows($result2);
				$vemp[0]=0;
				for($i=0;$i<$rows2;$i++)
				{
					$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
					$cod = $row2['cod'];
					if(array_key_exists($cod,$nemp))
					{
					  $vemp[$cod]-=$row2['val'];
					}else {
					  $vemp[0]-=$row2['val'];
					}
					$vtot -= $row2['val'];
				}
				if($vemp[0]<0)
				{
				  $nemp[0] = "EMPLEADOS VARIOS -";
				  $aemp[0] = "OTROS ALMACENES";
				}
				
				if($totrows>0)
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
					
					$emp = array_keys($vemp);
					foreach ($emp as $e)
					{
					    $nombres = $nemp[$e]." ".$aemp[$e];
					    $g=($g==0)?1:0;
					    cambcol($g);
					    ?>
						<TD ALIGN=CENTER>
						    <P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $e?></FONT></P>
						</TD>
						<TD ALIGN=LEFT>
						    <P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $nombres?></FONT></P>
						</TD>
						<TD ALIGN=RIGHT>
						    <P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($vemp[$e],2)?></FONT></P>
						</TD>
						<TD ALIGN=RIGHT>
						    <P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format(($vemp[$e]*100)/$vtot,2)?></FONT></P>
						</TD>
					    </TR>
					    <?
					}
					?>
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
				//Tablas Antiguas
				$query = "SELECT * FROM pvmv0002 WHERE f1 LIKE '$dato' ORDER BY f2";
				$result = pg_query($connection, $query) or die("No tiene acceso a esta informacion");
				$rows = pg_num_rows($result);
				//Tablas Nuevas
				$query2 = "SELECT * FROM pvvn0002 WHERE f2 LIKE '$dato' ORDER BY f3";
				$result2 = pg_query($connection, $query2) or die("No tiene acceso a esta informacion");
				$rows2 = pg_num_rows($result2);
				
				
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
							cambcol($g);
							$g=(($g==1)and($camb==1))?0:$g;
							$g=(($g!=1)and($camb==1))?1:$g;
		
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
				}elseif ($rows2>0) { // Tablas Nuevas				    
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
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>No.FAC</B></FONT></P>
							</TH>
							<TH WIDTH=20%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>HORA</B></FONT></P>
							</TH>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>CAJERA</B></FONT></P>
							</TH>
							<TH WIDTH=20%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>VALOR TOTAL</B></FONT></P>
							</TH>
							<TH WIDTH=10%>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><B>No REG.</B></FONT></P>
							</TH>
						</TR>
					<?
					$vtot = 0;
					for($i=0;$i<$rows2;$i++)
					{
						$row2 = pg_fetch_array($result2, $i, PGSQL_ASSOC);
						$vtot += $row2['f8'];
						
						$g=($g==0)?1:0;
                    	cambcol($g);
                        
						?>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row2['f3']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row2['f1']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row2['f4']?></FONT></P>
							</TD>
							<TD ALIGN=CENTER>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row2['f5']?></FONT></P>
							</TD>
							<TD ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo number_format($row2['f8'],2)?></FONT></P>
							</TD>
							<TD ALIGN=RIGHT>
								<P><FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4><?echo $row2['f17']?></FONT></P>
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
function cambcol($g)
{
	if($g==1)
	{
		echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
	}else{
		echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
	}
}
?>
