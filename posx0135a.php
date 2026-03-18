<?
    if($op==1)
        {
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			
			$tmp1="<form name=forma action=\"../pos/posx0135.php?$vag&op=$op&dx=$dx\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ESTADO </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<select name=d1 style='font-size:0.75vw;' onchange=submit()>";
								for($i=1;$i<=2;$i++)
									{
									if($i==1){$des="PARA DESPACHAR EN EL PROXIMO CONSECUTIVO";}
									if($i==2){$des="GUARDADA EN BODEGA";}
									$tm="";
									if(($d1==0 and $i==1) or ($d1>0 and $d1==$i)){$tm=" selected";}
									echo "<option value=".$i.$tm.">".$des;
									}
							echo "</select>";
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ALMACEN </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            echo "<select name=d2 style='font-size:0.8vw;'>";
                                echo "<option value=0>Todos";
                                for($i=2;$i<=13;$i++)
                                    {
                                    $des="Only ".$i;
                                    $tm="";
                                    if(($d2==0 and $i==$nalm) or ($d2>0 and $d2==$i)){$tm=" selected";}
                                    echo "<option value=".$i.$tm.">".$des;
                                    }
                            echo "</font></select>";
						echo "</td>";
					echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>SECCION </font></td>";
                        echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            $que ="select * from seccion order by f1";
                            $res = pg_query($connection4, $que);
                            $rows= pg_num_rows($res);
                            if($rows>0)
                                {
                                echo "<select name=d3 style='font-size:0.8vw;'>";
                                    echo "<option value=0>Todas";
                                    for($i=0;$i<$rows;$i++)
                                        {
                                        $row = pg_fetch_array($res, $i, PGSQL_ASSOC);
                                        $tm ="";
                                        $rg =$row['f1'];
                                        $des=$row['f2'];
                                        $rg=ceros($rg,2);
                                        if($d3>0 and $d3==$rg){$tm=" selected";}
                                        echo "<option value=".$rg.$tm.">".$rg." - ".$des;
                                        }
                                echo "</select>";
                                }
                        echo "</td>";
                    echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>REFERENCIA </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) name=d4 style='text-align:left; font-size:0.85vw;' size=10 maxlength=6 placeholder='Opcional' value='$d4' title='Referencia especifica a buscar' autocomplete=off >";
                    echo "</tr>";
/*                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>NUMERO DE ENTRADA </font></td>";
                        echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d5 style='text-align:left; font-size:0.85vw;' size=10 maxlength=6 placeholder='Opcional' value='$d5' title='Numero de Entrada a Bodega (Secuencia)' autocomplete=off >".$error_d5;
                        echo "</td>";
                    echo "<tr>";
*/                    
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
	
    // consulta
    if($op==2)
        {
        $q1="";$q2="";$q3="";$q4="";$q5="";$tu=0;
        if($d1==1){$q1="where (f2=1 or f2=5 or f2=7)";}
        if($d1==2){$q1="where (f2=2 or f2=6 or f2=8)";}
        if($d2>0){$q2=" and f7=$d2 ";}
        if($d3>0){$q3=" and f13=$d3 ";}
        if(strlen($d4)>0){$q4=" and trim(f5)='$d4' ";}
        if($d5>0){$q5=" and f3=$d5 ";}
        
        $que = "select * from bodtem02 $q1 $q2 $q3 $q4 $q5 order by f1";
        $res = @pg_query($connection6, $que);
        $rows= @pg_num_rows($res);
		if($rows>0)
			{
			echo "<font color=black face=Helvetica style='font-size:1vw;'><center><b>".$tit1."</b></center></font>";
			echo "<br>";

            $enc[1]=array("ITEM","ESTADO","ALM","SEC","ENTRADA","PEDIDO","FC_DESP","REFERENCIA","DESCRIPCION","TALLA","COLOR","PRECIO","CANT","CDPRV","PROVEEDOR");
            $tam[1]=array("5%","5%","3%","3%","5%","5%","7%","7%","23%","5%","5%","5%","3%","5%","14%");
            $loc[1]=array("center","left","center","center","center","center","center","center","left","center","center","right","right","center","left");
            $itm[1]=15;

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
        
						$iii=1;$tu=0;$tv=0;$trg=$rows;
						
						for ($i=0; $i<$rows; $i++)
							{
							$row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                            $reg= $row['f1'];
                            $tip= $row['f2'];
                            $ent= $row['f3'];
                            $ped= $row['f4'];
                            $ref= $row['f5'];
                            $des= $row['f6'];
                            $alm= $row['f7'];
                            $tal= $row['f8'];
                            $prc= $row['f9'];
                            $can= $row['f10'];
                            $fep= $row['f11'];
                            $sec= $row['f13'];
                            $clr= $row['f16'];
                            
                            $nop="";$est="";
                            if($tip==1) {$est="DESPACHAR";}
                            if($tip==2) {$est="GUARDAR";}
                            if($tip==5) {$est="SOBRAN_DESP";}
                            if($tip==6) {$est="SOBRAN_GUAR";}
                            if($tip==7) {$est="IMPER_DESP";}
                            if($tip==8) {$est="IMPER_GUAR";}
                            $tu=$tu+$can;
                            
                            $que1 = "select * from ped00001 where f1=$ped";
                            $res1 = @pg_query($connection4, $que1);
                            $rows1= @pg_num_rows($res1);
                            if($rows1>0)
                                {
                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                $cio = $row1['f3'];
                                }
                            
                            $que1 = "select * from prv00001 where f1=$cio";
                            $res1 = @pg_query($connection0, $que1);
                            $rows1= @pg_num_rows($res1);
                            if($rows1>0)
                                {
                                $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                $nop = substr($row1['f2'],0,20);
                                }
                            
                            //if($ped>0){$ped="<a href=\"../ped/cntr0016.php?$vag&op=2".$vag1."&d99=".$ped."\" target=contenido >".$ped."</a>";}
                            //if($ent>0){$ent="<a href=\"../bod/cntr0018.php?$vag&op=1".$vag1."&d99=".$ent."\" target=contenido >".$ent."</a>";}
                            $grb[1]=array($reg,$est,$alm,$sec,$ent,$ped,$fep,$ref,$des,$tal,$clr,number_format($prc,2),number_format($can,0),$cio,$nop);
							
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
							
                        if($iii==1)
                            {$c=$co4;$cc=$co4a;$iii=2;}
                        else
                            {$c=$co5;$cc=$co5a;$iii=1;}
                            
                        echo "<tr>";
                            echo "<td align=right bgcolor=".$c." style='font-size:0.7vw;' colspan=2'>";
                                echo "<font color=".$cc." face=Helvetica><b>TOTAL REGISTROS </b></font>";
                            echo "</td>";
                            echo "<td align=right bgcolor=".$c." style='font-size:0.7vw;'>";
                                echo "<font color=".$cc." face=Helvetica><b>".number_format($trg,0)."</b></font>";
                            echo "</td>";
                            echo "<td align=right bgcolor=".$c." style='font-size:0.7vw;' colspan=9>";
                                echo "<font color=".$cc." face=Helvetica><b>TOTAL UNIDADES </b></font>";
                            echo "</td>";
                            echo "<td align=right bgcolor=".$c." style='font-size:0.7vw;'>";
                                echo "<font color=".$cc." face=Helvetica><b>".number_format($tu,0)."</b></font>";
                            echo "</td>";
                            echo "<td align=right bgcolor=".$c." style='font-size:0.7vw;' colspan=2>";
                                echo "<font color=".$cc." face=Helvetica></font>";
                            echo "</td>";
                        echo "</tr>";
					echo "</table>";
				  echo "</div>";
				echo "</div>";
				
				echo "<table width=100% border=0 cellspacing=0>";
					$tmp1="<form name=forma action=\"../pos/posx0135.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
					print $tmp1;
						  echo "<tr>";
							  echo "<td align=right>";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR> ";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";
								  echo "<input type=button value=IMPPAG class=boton1 style='font-size:0.7vw;' onclick=window.print()> ";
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
					$tmp1="<form name=forma action=\"../pos/posx0135.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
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
        
	// mensajes
	if($op==99){impdat1($tit1,$tit);}
        
?>
