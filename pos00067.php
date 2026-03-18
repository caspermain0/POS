<?
	include ('funcion.php');
	include ('funcion01.php');

	$sid=$HTTP_GET_VARS["sid"];
	session_id($sid);
	session_start();
	$c1=$HTTP_SESSION_VARS["c1"];
	$user=user($c1);
	$mn=0;$secm=0;$sopc=0;
	$meta="";$vac="";

	include ("genct000.php");
	
	date_default_timezone_set('America/Bogota');
	$mes=array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
	$dia=array(31,29,31,30,31,30,31,31,30,31,30,31);
    $an=date('Y');
	
	// colores en pantalla
	$co1="";$co1a="";$co2="";$co2a="";$co3="";$co3a="";$co4="#ffffff";$co4a="#000000";$co5="#69c1f8";$co5a="#000000";
/*	$que = "select * from control3 order by f1";
	$res = pg_query($connection11, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		for ($i=0; $i<$rows; $i++)
			{
			$row = pg_fetch_array($res, $i, PGSQL_ASSOC);
			$rg=$row['f1'];
			$v1=$row['f2'];
			$v2=$row['f3'];
			if($rg==1){$co1=$v1;$co1a=$v2;}
			if($rg==2){$co2=$v1;$co2a=$v2;}
			if($rg==3){$co3=$v1;$co3a=$v2;}
			if($rg==4){$co4=$v1;$co4a=$v2;}
			if($rg==5){$co5=$v1;$co5a=$v2;}
			}
		}
*/		
?>
<html>
	<head>
		<title>Punto de Venta</title>
		<link rel="stylesheet" href="../pos/estilo1.css" type="text/css" media="all">
		<link href="imagenes/favicon.ico" rel="shortcut icon" type="image/x-icon">
		<?echo $meta;?>
	</head>
	<body oncontextmenu="return false">
	<?

	$vag="sid=$sid&mn=$mn&secm=$secm&sopc=$sopc&prg=67";
	
    $d1 = recogeDato('d1');
    $d2 = recogeDato('d2');
    $d3 = recogeDato('d3');
    $d4 = recogeDato('d4');
    $d5 = recogeDato('d5');
    $d6 = recogeDato('d6');
    $d7 = strtoupper(recogeDato('d7'));
    $dx = recogeDato('dx');
	$op=recogeDato('op');
    $bot= recogeDato('bot');
    
    $algunerror = FALSE;
    $error_d5 = "";
    $error_d6 = "";
    $error_rq ="<span><font color=red size=2><b><i>*****</i></b></font></span>";
    
    $vag1="&d1=$d1&d2=$d2&d3=$d3&d4=$d4&d5=$d5&d6=$d6&d7=$d7&d8=$d8";
	if($op==0){$op=1;}
	
	$menu=717;
//	if(acceso($menu,$c1))
//		{
		if($op>=1 and $op<6)
			{
			echo "<div id=global>";
			
				if($bot=="SALIR")
					{
					header('Location: ../pos/con00000.php?'.$vag);
					exit;
					}
	
				if($bot=="IMPRIMIR_PDF")
					{
					$vag=$vag."&op=1".$vag1;
					header('Location: ../pos/pdf00067.php?'.$vag);
					exit;
					}
					
				if($bot=="REGRESAR")
					{
					$bot="";
					$vag=$vag."&op=2".$vag1;
					}
					
				if($bot=="ACEPTAR")
					{
					$ind=0;
					if ($_SERVER['REQUEST_METHOD'] == 'POST') 
						{
						if($op==1)
							{
							if($d5==0)
								{
								$algunerror = TRUE;$error_d5 = $error_rq;$ind=1;
								$tie="EL NUMERO DE PAQUETE DE INICIO NO ES VALIDO, POR FAVOR REVISAR!";
								}
							if($d6==0 and $ind==0)
								{
								$algunerror = TRUE;$error_d6 = $error_rq;$ind=1;
								$tie="EL NUMERO DE PAQUETE FINAL NO ES VALIDO, POR FAVOR REVISAR!";
								}
							if($d6>0 and $ind==0)
								{
								$que = "select * from pvmg0001 where f1=$d6";
								$res = pg_query($connection, $que);
								$rows =pg_num_rows($res);
								if($rows==0)
									{
									$algunerror = TRUE;$error_d6 = $error_rq;$ind=1;
									$tie="EL NUMERO DE PAQUETE FINAL NO ESTA DENTRO DEL RANGO PERMITIDO, POR FAVOR REVISAR!";
									}
								}
							if($ind==0){$op=2;}
							}
						if($ind==1){?><script type="text/javascript">alert('<?=$tie?>');</script><?}
						}
					}
		
				// inicio
				if($op==1)
					{
					if($d5==0){$d5=1;}
					if($d6==0)
						{
						$que = "select * from pvmg0001 order by f1 desc limit 1";
						$res = @pg_query($connection, $que);
						$rows = pg_num_rows($res);
						if($rows>0)
							{
							$row = pg_fetch_array($res, 0, PGSQL_ASSOC);
							$d6  = $row['f1'];
							}
						}
					
					echo "<div id=contenido1>";
						echo "<table width=50% border=0 bordercolor=black align=center>";
							echo "<tr>";
								echo "<td align=center>";
									echo "<font color=black face=Helvetica size=3><b>CONSULTA DETALLADA DE CAJAS DE MERCANCIA GUARDADA</b></font>";
									//echo "<img src=../sisglemur/imagenes/Socios.gif alt=SociosN width=30%>";
								echo "</td>";
							echo "</tr>";
						echo "</table>";
						echo "<br><br>";
					
						$tmp1="<form name=forma action=\"../pos/pos00067.php?$vag&op=1"."\" method=\"POST\">\n";
						print $tmp1;
							echo "<table width=60% align=center class=tabla1>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>TIPO DE CONSULTA</font>";
									echo "</th>";
									echo "<td width=70% align=left>";
										echo "<select name=d1>";
											echo "<font color=$co4a face=Helvetica size=2>";
											echo "<option value=1>TODOS";
											echo "<option value=2 selected>SOLO ENVIADOS";
											echo "</font>";
										echo "</select>";
									echo "</td>";
								echo "</tr>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>SECCION</font>";
									echo "</th>";
									echo "<td width=70% align=left colspan=2>";
										$que = "select * from pvsc0001 where f2!='' order by f1";
										$res = @pg_query($connection, $que);
										$rows = pg_num_rows($res);
										if($rows>0)
											{
											echo "<select name=d2>";
												if($d2==0){echo "<option value=0 selected>COMPLETO...";}
												for($ii=0;$ii<$rows;$ii++)
													{
													$row = pg_fetch_array($res, $ii, PGSQL_ASSOC);
													$tm="";
													$rg=$row['f1'];
													$des=strtoupper($row['f2']);
													//if($rg==1 and $d4==0){$tm=" selected";}
													if($d2>0 and $d2==$rg){$tm=" selected";}
													echo "<option value=".$rg.$tm.">".$rg." - ".$des."</option>";
													}
											echo "</select>";
											}
									echo "</td>";
								echo "</tr>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>A&Ntilde;O</font>";
									echo "</th>";
									echo "<td width=70% align=left>";
										echo "<select name=d3 onchange=submit()>";
											echo "<option value=0 selected>COMPLETO...";
											for($i=$an;$i>$an-6;$i--)
												{
												$tm="";
												if($d3>0){if($d3==$i){$tm=" selected";}}
												echo "<option value=".$i.$tm.">".$i;
												}
										echo "</select>";
									echo "</td>";
								echo "</tr>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>MES</font>";
									echo "</th>";
									echo "<td width=70% align=left>";
										echo "<select name=d4>";
											if($d3==0){$des="------";}else{$des="TODOS...";}
											echo "<option value=0>".$des;
											if($d3>0)
												{
												if($d3==$an){$mef=date('m');$mef=$mef+0;}else{$mef=12;}
												//$mef=12;
												for($i=1;$i<=$mef;$i++)
													{
													$des=$mes[$i-1];
													$tm="";
													if($d4>0){if($d4==$i){$tm=" selected";}}
													echo "<option value=".$i.$tm.">".$des."</option>";
													}
												}
										echo "</select>";
									echo "</td>";
								echo "</tr>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>DESDE EL PAQUETE</font>";
									echo "</th>";
									echo "<td width=70% align=left>";
										echo "<input type=text name=d5 size=20 maxlength=5 value='$d5' onkeyup='return ValNumero(this);'>$error_d5";
									echo "</td>";
								echo "</tr>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>HASTA EL PAQUETE</font>";
									echo "</th>";
									echo "<td width=70% align=left>";
										echo "<input type=text name=d6 size=20 maxlength=5 value='$d6' onkeyup='return ValNumero(this);'>$error_d6";
									echo "</td>";
								echo "</tr>";
								echo "<tr>";
									echo "<th width=30% align=left>";
										echo "<font color=$co4a face=Helvetica size=2>REFERENCIA</font>";
									echo "</th>";
									echo "<td width=70% align=left>";
										echo "<input type=text name=d7 size=20 maxlength=6 value='$d7'>";
									echo "</td>";
								echo "</tr>";
							echo "</table>";
							
							echo "<table width=60% border=0 align=center>";
								echo "<tr>";
									echo "<td width=100% align=center>";
										echo "<input type=submit name=bot class=boton value=ACEPTAR></center>";
										//echo "<input type=submit name=bot class=boton value=SALIR></center>";
									echo "</td>";
								echo "</tr>";
							echo "</table>";
						echo "</form>";
						?>
						<script type="text/javascript"><!--
						document.forma.d1.focus();
						//--></script>
						<?
					echo "</div>";
					}

				if($op==2)
					{
					$q1="";$q2="";$q3="";$q7="";
					$anx=$d3;$mex=$d4;
					if($d1==2){$q1=" and f9=0 ";}
					if($d2>0){$q2=" and f3=$d2 ";}
					if($d3>0){$d3=$anx."-01-01";$d3a=$anx."-12-31";$q3=" and f5>='$d3' and f5<='$d3a'";}
					if($d4>0)
						{
						$udm=getUltimoDiaMes($anx,$mex);
						$d4 =$anx."-".$mex."-01";
						$d4a=$anx."-".$mex."-".$udm;
						$q3 =" and f5>='$d4' and f5<='$d4a'";
						}
					if($d7!=""){$q7=" and f3='$d7' ";}
					
					$enc[1]=array("CAJA","SEC","CDRESP","FECHA","GRABO","CDPRV","PROVEEDOR","REFERCIA","DESCRIPCION","TALLA","PRECIO","CANTIDAD");
					$tam[1]=array("5%","5%","5%","5%","5%","5%","15%","5%","30%","5%","10%","5%");
					$loc[1]=array("center","center","center","center","center","center","left","center","left","center","right","right");
					$itm[1]=12;$cols=9;
						
					$que = "select * from pvmg0001 where f1>=$d5 and f1<=$d6 $q1 $q2 $q3 order by f1";
					$res = @pg_query($connection, $que);
					$rows= @pg_num_rows($res);
					if($rows>0)
						{
						echo "<table width=100% border=0 bordercolor=black align=center>";
							echo "<tr>";
								echo "<td align=center>";
									echo "<font color=black face=Helvetica size=3><b>CONSULTA DETALLADA DE CAJAS DE MERCANCIA GUARDADA</b></font>";
								echo "</td>";
							echo "</tr>";
						echo "</table>";
						echo "<br>";
						
						$tdb=0;$tcr=0;
						
						echo "<div id=global2>";
							echo "<div class=fixed-table-container>";
							  echo "<div class=header-background></div>";
							  echo "<div class=fixed-table-container-inner>";
								echo "<table width=100% cellspacing=0>";
									echo "<thead>";
										echo "<tr>";
											echo "<th class=first>";
											  echo "<div class=th-inner>";
											    $st=$enc[1][0];
											    echo "<span>".$st."</span>";
											  echo "</div>";
											echo "</th>";
											for($i=1;$i<$itm[1];$i++)
												{
												$st=$enc[1][$i];
												echo "<th>";
												  echo "<div class=th-inner>";
												    echo "<span>".$st."</span>";
												  echo "</div>";
												echo "</th>";
												}

										echo "</tr>";
									echo "</thead>";

									$iii=1;
									for ($i=0; $i<$rows; $i++)
										{
										$row = pg_fetch_array($res, $i, PGSQL_ASSOC);
										$caj=$row['f1'];
										$sec=$row['f3'];
										$cdr=$row['f4'];
										$feg=$row['f5'];
										$cdg=$row['f6'];
										$feg=$mes[substr($feg,5,2)-1]."/".substr($feg,8,2)."/".substr($feg,0,4);
										
										$que1 = "select * from pvmg0002 where f8=$caj $q7";
										$res1 = @pg_query($connection, $que1);
										$rows1= pg_num_rows($res1);
										if($rows1>0)
											{
											for($x=0;$x<$rows1;$x++)
												{
												$row1= pg_fetch_array($res1, $x, PGSQL_ASSOC);
												$cdp = $row1['f2'];
												$ref = $row1['f3'];
												$des = $row1['f4'];
												$can = $row1['f5'];
												$prc = $row1['f6'];
												$tal = $row1['f7'];
												
												$nop="";
												if($cdp>0)
													{
													$que2 = "select * from pvprov01 where f1=$cdp";
													$res2 = @pg_query($connection, $que2);
													$row2= pg_fetch_array($res2, 0, PGSQL_ASSOC);
													$nop = substr($row2['f2'],0,20);
													}
												
												$grb[1]=array($caj,$sec,$cdr,$feg,$cdg,$cdp,$nop,$ref,$des,$tal,number_format($prc,2),number_format($can,0));

												if($iii==1)
													{$c=$co4;$cc=$co4a;$iii=2;}
												else
													{$c=$co5;$cc=$co5a;$iii=1;}
														
												echo "<tbody>";
													echo "<tr>";
														for($ii=0;$ii<$itm[1];$ii++)
															{
															$cx=$c;
															if($ii==10 or $ii==11)
																{
																if($prc<1000){$cx=" red";}
																if($can>150){$cx=" red";}
																}
															echo "<td width=".$tam[1][$ii]." align=".$loc[1][$ii]." bgcolor=".$cx.">";
																$m1=$grb[1][$ii];
																echo "<font color=".$cc." size=2>".$m1."</font>";
															echo "</td>";
															}
													echo "</tr>";
												echo "</tbody>";
												}
											}
										}
								echo "</table>";
							  echo "</div>";
							echo "</div>";
							
							$lo=100;
							echo "<table width=100% border=0 cellspacing=0>";
								$tmp1="<form name=forma action=\"../pos/pos00067.php?$vag&op=3".$vag1."\" method=\"POST\">\n";
								print $tmp1;
									  echo "<tr>";
										  echo "<td width=".$lo."% align=right>";
											  //echo "<input type=submit name=bot class=boton value=SALIR>";
											  echo "<input type=submit name=bot class=boton value=IMPRIMIR_PDF>";
										  echo "</td>";
									  echo "</tr>";
								echo "</form>";
							echo "</table>";
						echo "</div>";
						}
					else
						{
						impdat("NO HAY INFORMACION SEGUN SOLICITUD",2,1);
						}
					}
					
				if($op==5)
					{
					echo "<div class=header-background2>";
						echo "<br><br>";
						echo "<table width=65% align=center class=tabla1>";
							echo "<tr>";
								echo "<th align=center>";
									echo "<font size=3><i><center>EL REPORTE HA SIDO ENVIADO A LA IMPRESORA</center></i></font>";
								echo "</th>";
							echo "</tr>";
							echo "<tr>";
								echo "<td align=center>";
									echo " reportes/cajamcia.pdf ";
								echo "</td>";
							echo "</tr>";
						echo "</table>";
					echo "</div>";
					echo "<br>";
					
					$lo=100/2;
					$tmp1="<form action=\"../pos/pos00067.php?$vag&op=2".$vag1."\" method=\"POST\">\n";
					print $tmp1;
						echo "<table width=40% border=0 align=center class=tabla1>";
							echo "<tr>";
								//echo "<td width=".$lo."% align=center>";
								//	echo "<input type=submit class=boton name=bot value=SALIR>";
								//echo "</td>";
								echo "<td width=".$lo."% align=center>";
									echo "<input type=submit class=boton name=bot value=REGRESAR>";
								echo "</td>";
							echo "</tr>";
						echo "</table>";
					echo "</form>";
					}
				}
		echo "</div>";
//		}
//	else
//		{
//		echo "<div id=contenido>";
//			impdat("NO TIENE ACCESO A ESTA OPCION",2,1);
//			sinacceso("con00000.php?$vag");
//		echo "</div>";
//		}
		
	pg_close($connection);
	?>
	</body>
</html>
