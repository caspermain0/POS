<?
	if($op==1)
		{
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			
			$tmp1="<form name=forma action=\"../pos/posx0131.php?$vag&op=$op&dx=$dx\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ALMACEN </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>".$nalm."</font></td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>TIPO DE CONSULTA </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<select name=d2 style='font-size:0.8vw;' onchange=submit()>";
								for($i=1;$i<=3;$i++)
									{
                                    if($i==1){$des="ACTIVAS";}
                                    if($i==2){$des="EXPIRADAS";}
                                    if($i==3){$des="TODAS";}
									$tm="";
									if(($d2==0 and $i==1) or ($d2>0 and $d2==$i)){$tm=" selected";}
									echo "<option value=".$i.$tm.">".$des;
									}
							echo "</select>";
						echo "</td>";
					echo "<tr>";
				echo "</table>";
				echo "<br>";

				echo "<table width=95% border=0 align=center>";
					echo "<tr>";
						echo "<td width=50% align=center>";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR> ";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
						echo "</td>";
					echo "</tr>";
				echo "</table>";
			echo "</form>";
			?><script type="text/javascript">document.forma.d1.focus();</script><?
		echo "</div>";
		}

	if($op==2)
		{
		$q1="";$q2="";
		if($d1>0){$q1="and f9=$d1";}
		if($d2==1){$q2="and f10='t'";}
		if($d2==2){$q2="and f10='f'";}
		
        $que = "select * from pvct0005 where f2>0 $q1 $q2 order by f9,f2";
        $res = @pg_query($connection, $que);
        $rows= @pg_num_rows($res);
		if($rows>0)
			{
			echo "<font color=black face=Helvetica style='font-size:1vw;'><center><b>".$tit1."</b></center></font>";
			echo "<br>";

            //$enc[1]=array("ALMACEN","DIRECCION","CAJA","RESOLUCION","FECHA_RES","PREF","CSC_INICIO","CSC_FINAL","FECHA_EXP","ULT-FACTURA");
            $enc[1]=array("ALMACEN","DIRECCION","CAJA","RESOLUCION","FECHA_RES","PREF","CSC_INICIO","CSC_FINAL","FECHA_EXP","ESTADO");
            $tam[1]=array("5%","15%","5%","10%","10%","10%","10%","10%","10%","10%","5%");
            $loc[1]=array("center","left","center","center","center","center","center","center","center","center","center");
            $itm[1]=10;
            
			echo "<div id=global2 style='font-size:1vw;'>";
				echo "<div class=fixed-table-container style='font-size:1vw;'>";
				  echo "<div class=header-background></div>";
				  echo "<div class=fixed-table-container-inner>";
					echo "<table width=100% cellspacing=0 style='font-size:0.8vw;'>";
						echo "<thead>";
							echo "<tr>";
								echo "<th class=first>";
								  echo "<div class=th-inner style='font-size:0.8vw;'>";
								    $st=$enc[1][0];
								    echo "<span>".$st."</span>";
								  echo "</div>";
								echo "</th>";
								for($i=1;$i<$itm[1];$i++)
									{
									$st=$enc[1][$i];
									echo "<th>";
									  echo "<div class=th-inner style='font-size:0.8vw;'>";
									    echo "<span>".$st."</span>";
									  echo "</div>";
									echo "</th>";
									}

							echo "</tr>";
						echo "</thead>";
        
						$iii=1;
						for ($i=0; $i<$rows; $i++)
							{
							$row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                            $rsl= $row['f1'];
                            $caj= $row['f2'];
                            $fer= $row['f3'];
                            $prf= $row['f4'];
                            $ini= $row['f5'];
                            $fin= $row['f6'];
                            $fee= $row['f7'];
                            $dir= $row['f8'];
                            $alm= $row['f9'];
                            $est= $row['f10'];

                            if(strlen($fer)>0)
                                {
                                $mm=substr($fer,5,2);$dd=substr($fer,8,2);$aa=substr($fer,0,4);
                                $fer=$mes[$mm-1]."-".$dd."-".$aa;
                                }
                            if(strlen($fee)>0)
                                {
                                $mm=substr($fee,5,2);$dd=substr($fee,8,2);$aa=substr($fee,0,4);
                                $fee=$mes[$mm-1]."-".$dd."-".$aa;
                                }
                            if($est=='t'){$est="ACT";}
                            if($est=='f'){$est="EXP";}
                            
                            $almx=ceros($alm,2);
                            $cajx=ceros($caj,2);
                            $indx=$almx.$cajx;
                            $csca="";
                            
/*                            $que1 = "select * from pvvn0002 where f1 like '$prf%' and f2 like '$indx%' order by f1 desc limit 1";
                            $res1 = @pg_query($connection, $que1);
                            $rows1= @pg_num_rows($res1);
                            if($rows1>0)
                                {
                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                $csca= $row1['f1'];
                                }
                                
                            $grb[1]=array($alm,$dir,$caj,$rsl,$fer,$prf,$ini,$fin,$fee,$csca);
*/                            $grb[1]=array($alm,$dir,$caj,$rsl,$fer,$prf,$ini,$fin,$fee,$est);
							
							if($iii==1)
								{$c=$co4;$cc=$co4a;$iii=2;}
							else
								{$c=$co5;$cc=$co5a;$iii=1;}
									
							echo "<tbody>";
								echo "<tr>";
									for($ii=0;$ii<$itm[1];$ii++)
										{
										echo "<td width=".$tam[1][$ii]." align=".$loc[1][$ii]." bgcolor=".$c." style='font-size:0.7vw;'>";
											$m1=$grb[1][$ii];
											echo "<font color=".$cc." face=Helvetica>".$m1."</font>";
										echo "</td>";
										}
								echo "</tr>";
							echo "</tbody>";
							}
					echo "</table>";
				  echo "</div>";
				echo "</div>";
				
				echo "<table width=100% border=0 cellspacing=0>";
					$tmp1="<form name=forma action=\"../pos/posx0131.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
					print $tmp1;
						  echo "<tr>";
							  echo "<td align=right>";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR> ";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";
								  //echo "<input type=button value=IMPPAG class=boton1 style='font-size:0.7vw;' onclick=window.print()> ";
							  echo "</td>";
						  echo "</tr>";
					echo "</form>";
				echo "</table>";
				
			echo "</div>";
			}
		else
			{
			$tit=" NO HAY INFORMACION DISPONIBLE CON LOS PARAMETROS SELECCIONADOS, POR FAVOR INTENTE UNA NUEVA CONSULTA";
			
            echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
                echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1.15vw; height:2vw;'><b>$tit1</b></caption>";
                    echo "<tr>";
                        echo "<th align=center>";
                            echo "<font color=$co4a face=Helvetica><i><center>".$tit."</center></i></font>";
                        echo "</th>";
                    echo "</tr>";
                echo "</table>";
			
				echo "<table width=90% border=0 align=center>";
					$tmp1="<form name=forma action=\"../pos/posx0131.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
					print $tmp1;
						  echo "<tr>";
							  echo "<td align=center>";
                                echo "<input type=submit class=boton1 style='font-size:0.7vw;' name=bot value=SALIR> ";
                                echo "<input type=submit class=boton1 style='font-size:0.7vw;' name=bot value=REGRESAR> ";
							  echo "</td>";
						  echo "</tr>";
					echo "</form>";
				echo "</table>";
			echo "</div>";
			}
		}
		
	if($op==5)
		{
		$ar ="conscomp.csv";
		$ar1="planos/".$ar;
		$tmp="<a href=$ar1 target=_blank><img src=../sisgen/imagenes/datos.gif alt=Exporta width=70 border=0></a>";
		$tit=" ARCHIVO EXPORTADO SATISFACTORIAMENTE, PULSE SOBRE EL ICONO PARA TRABAJAR CON EL ";
		
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
            echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
				echo "<tr>";
					echo "<th align=center>";
						echo "<font color=$co4a face=Helvetica><i><center>".$tit."</center></i></font>";
					echo "</th>";
				echo "</tr>";
				echo "<tr>";
					echo "<td align=center>";
						echo $tmp;
					echo "</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td align=center>";
						echo $ar;
					echo "</td>";
				echo "</tr>";
			echo "</table>";
            echo "<br>";
			
            $tmp1="<form action=\"../pos/posx0131.php?$vag&op=2".$vag1."\" method=\"POST\">\n";
            print $tmp1;
                echo "<table width=40% border=0 align=center class=tabla1>";
                    echo "<tr>";
                        echo "<td align=center>";
                            echo "<input type=submit class=boton1 style='font-size:0.7vw;' name=bot value=SALIR> ";
                            echo "<input type=submit class=boton1 style='font-size:0.7vw;' name=bot value=REGRESAR> ";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
		echo "</div>";
		}
		
	if($op==6)
		{
		$ar ="conscomp.pdf";
		$ar1="rep/".$ar;
		
		$tmp="<a href=$ar1 target=_blank><img src=../sisgen/imagenes/printer3.png alt=Imprime width=50 border=0></a>";
		$tit=" ARCHIVO GENERADO EN PDF SATISFACTORIAMENTE, PULSE SOBRE EL ICONO PARA TRABAJAR CON EL ";
		
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
            echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
				echo "<tr>";
					echo "<th align=center>";
						echo "<font color=$co4a face=Helvetica><i><center>".$tit."</center></i></font>";
					echo "</th>";
				echo "</tr>";
				echo "<tr>";
					echo "<td align=center>";
						echo $tmp;
					echo "</td>";
				echo "</tr>";
				echo "<tr>";
					echo "<td align=center>";
						echo $ar;
					echo "</td>";
				echo "</tr>";
			echo "</table>";
            echo "<br>";
			
            $tmp1="<form action=\"../pos/posx0131.php?$vag&op=2".$vag1."\" method=\"POST\">\n";
            print $tmp1;
                echo "<table width=40% border=0 align=center class=tabla1>";
                    echo "<tr>";
                        echo "<td align=center>";
                            echo "<input type=submit class=boton1 style='font-size:0.5vw;' name=bot value=SALIR> ";
                            echo "<input type=submit class=boton1 style='font-size:0.5vw;' name=bot value=REGRESAR> ";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
		echo "</div>";
		}
		
	// mensajes
	if($op==99){impdat1($tit2,$tit);}
	?>
