<?
if($op==1 or $op==2 or $op==3 or $op==5)
	{
    echo "<div id=contenido1 style='width:49%; height:30%; overflow:auto; font-size:1vw; float:left; padding-top:0.5vw;'>";
    
    $tmp1="<form name=forma action=\"../pos/posx0140.php?$vag&op=$op&d1=$d1&d2=$d2&dx=$dx\" method=\"POST\">\n";
    print $tmp1;
        echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
            echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
    
        if($op==2 or $op==3 or $op==5)
            {
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>FACTURA: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".$prf.$d2."</b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>FECHA: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".$ffa."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>CIO: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".$cdp."</b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>IDENTIFICACION: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".$ide."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>CLIENTE: </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$co4a face=Helvetica size=2><b>".$nop."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>VALOR TOTAL: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".number_format($vlr,2)."</b></font></td>";
                    echo "<td width=50% align=left colspan=2><font color=$co4a face=Helvetica size=2><b>IVA: ".number_format($ivaf,2)." - RETENCION: ".number_format($rtf,2)."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>CORREO ELECTRONICO: </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$co4a face=Helvetica size=2><b>".$em1."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>VALOR NOTA A GENERAR: </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$co4a face=Helvetica size=3><b>".number_format($vlrn,2)."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    if($ttf<>$vlrn){$color="red";}else{$color=$co4a;}
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>VALOR SELECCIONADO: </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$color face=Helvetica size=4><b>".number_format($ttf,2)."</b></font></td>";
                echo "</tr>";
		echo "</table>";
		echo "<br>";
        }
        
    if($op<>5)
        {
        echo "<table width=70% border=0 align=center>";
            echo "<tr>";
                echo "<td width=50% align=center>";
                    if($op==2){echo "<input type=submit name=bot class=boton1 value=REGRESAR> ";}
					if($ttf>0 and $op<>3 and $ttf==$vlrn){echo "<input type=submit name=bot class=boton1 value=CONFIRMAR> ";}
                    if($op==3){echo "<input type=submit name=bot class=boton1 value=GRABAR> ";}
                    echo "<input type=submit name=bot class=boton1 value=SALIR>";
                echo "</td>";
            echo "</tr>";
        echo "</table>";
        echo "</form>";
        }
        
	echo "</div>";
	}
	
if($op==5)
    {
    echo "<div id=contenido1 style='width:49%; height:30%; overflow:auto; font-size:1vw; float:right; padding-top:0.5vw;'>";
        $tmp1="<form name=forma1 action=\"../pos/posx0140.php?$vag&op=$op&d1=$d1&d2=$d2&dx=$dx\" method=\"POST\">\n";
        print $tmp1;
        
            echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                echo "<caption align=top style='font-size:1vw; height:2vw;'><b>ACTUALIZANDO ITEM</b></caption>";
    
                echo "<tr>";
                    echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>TIPO DE NOTA </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$co4a face=Helvetica size=2>";
                            echo "<select name=d5 onchange=submit()>";
                                for($i=2;$i<=3;$i++)
                                    {
                                    if($i==2){$des="DEVOLUCION DE ITEM - NO ACEPTACION PARCIAL DE LOS BIENES";}
                                    if($i==3){$des="AJUSTE DE PRECIO";}
                                    $tm="";
                                    if(($d5==0 and $ii==2) or ($d5>0 and $d5==$i)){$tm=" selected";}
                                    echo "<option value=".$i.$tm.">".$des;
                                    }
                            echo "</select>";
                        echo "</font>";
                    echo "</td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>ITEM: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".$dx."</b></font></td>";
                    echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>DESCRIPCION: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".$dea."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>CANTIDAD: </b></font></td>";
                    echo "<td width=25% align=left>";
                        echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d3 size=10 maxlength=8 value='$d3' autocomplete=off >".$error_d3;
                    echo "</td>";
                    echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>VALOR TOTAL: </b></font></td>";
                    echo "<td width=25% align=left>";
                        echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d4 size=10 maxlength=8 value='$d4' autocomplete=off>".$error_d4;
                    echo "</td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>OBSERVACIONES: </b></font></td>";
                    echo "<td width=75% align=left colspan=3>";
                        echo "<textarea onfocus=cambiarColor(this) onBlur=defectoColor(this) name=d6 rows=2 cols=90 value='$d6'>$d6</textarea>";
                    echo "</td>";
                echo "</tr>";
		echo "</table>";
		echo "<br>";
	
		echo "<table width=70% border=0 align=center>";
			echo "<tr>";
				echo "<td width=50% align=center>";
					if($op==5){echo "<input type=submit name=bot class=boton1 value=ACEPTAR> ";}
					if($op==2 or $op==5){echo "<input type=submit name=bot class=boton1 value=REGRESAR> ";}
					if($ttf>0 and $op<>3 and $ttf==$vlrn){echo "<input type=submit name=bot class=boton1 value=CONFIRMAR> ";}
					echo "<input type=submit name=bot class=boton1 value=SALIR>";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
		echo "</form>";
        ?><script type="text/javascript">document.forma1.d5.focus();</script><?
    
	echo "</div>";
    }

if($op==1 or $op==2 or $op==3 or $op==5)
	{
	// contenido nota actual
	echo "<div id=contenido1 style='height:40%'>";
		$enc[1]=array("REG","FACTURA","ALM","CAJA","SECCION","IVA","DESCRIPCION","CANTIDAD","VLR_UNIDAD","TOTAL","OPC");
		$tam[1]=array("5%","10%","5%","10%","5%","5%","25%","5%","10%","10%","10%");
		$loc[1]=array("center","center","center","center","center","center","left","right","right","right","center");
		$itm[1]=11;
		
		echo "<div class=fixed-table-container style='height:90%;'>";
		  echo "<div class=header-background></div>";
		  echo "<div class=fixed-table-container-inner>";
			echo "<table width=100% cellspacing=0>";
				echo "<thead>";
					echo "<tr>";
						for($i=0;$i<$itm[1];$i++)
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

				$iii=1;$ttn=0;
				$que = "select * from $ar2 order by f1";
				$res = pg_query($connection, $que);
				$rows= @pg_num_rows($res);
				if($rows>0)
					{
					for ($i=0; $i<$rows; $i++)
						{
						$row= pg_fetch_array($res, $i, PGSQL_ASSOC);
						$x1 = $row['f1'];
						$x2 = $row['f2'];
						$x3 = $row['f3'];
						$x4 = $row['f4'];
						$x5 = $row['f5'];
						$x6 = $row['f6'];
						$x7 = $row['f7'];
						$x8 = $row['f8'];
						$x9 = $row['f9'];
						$est= $row['f10'];
						$x14= $row['f14'];
						$x16= $row['f16'];
						
						$tta=($x6*$x8);
						if($est==1){$ttn=$ttn+$tta;}
						
						$tm0="";$tm1="";
						if($op<>5)
                            {
                            if($ttf==0 or $est==1 or ($ttf>0 and $ttf<$vlrn))
                                {
                                if($est==0){$tm0="<a href=posx0140.php?$vag&op=8&dx=$x1".$vag1."><img src=..//imagenes/confirma.png width=16 height=16 border=0 title='Aprobar Item'></a>";}
                                if($est==1){$tm0="<a href=posx0140.php?$vag&op=9&dx=$x1".$vag1."><img src=..//imagenes/borraite.png width=16 height=16 border=0 title='Desprobar Item'></a>";}
                                
                                $tm1="<a href=posx0140.php?$vag&op=5&dx=$x1".$vag1."><img src=..//imagenes/edit.png width=20 height=20 border=0 title='Actualiza informacion'></a>";
                                }
                            }
						$grb[1]=array($x1,$x3,$x9,$x4,$x14,$x16,$x7,$x6,number_format($x8,2),number_format($x6*$x8,2),$tm1.' '.$tm0);

						if($iii==1)
							{$c=$co4;$cc=$co4a;$iii=2;}
						else
							{$c=$co5;$cc=$co5a;$iii=1;}
								
						echo "<tbody>";
							echo "<tr>";
								for($ii=0;$ii<$itm[1];$ii++)
									{
									echo "<td width=".$tam[1][$ii]." align=".$loc[1][$ii]." bgcolor=".$c.">";
										$m1=$grb[1][$ii];
										echo "<font color=".$cc." size=2>".$m1."</font>";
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
                        echo "<td align=right colspan=8 bgcolor=".$c.">";
                            echo "<font color=".$cc." size=2><b>TOTAL DEVOLUCION <b></font>";
                        echo "</td>";
                        echo "<td align=right bgcolor=".$c.">";
                            echo "<font color=".$cc." size=2><b>".number_format($ttn,2)."<b></font>";
                        echo "</td>";
                    echo "</tr>";
						
					}
			echo "</table>";
		  echo "</div>";
		echo "</div>";
	echo "</div>";

	///
    // facturas pendientes de proceso (elaboracion de nota)
    if($op==1)
        {
        echo "<div id=contenido1 style='height:25%'>";
            $enc[1]=array("ALM","CAJ","FACTURA","VALOR","RET","FECHA","CIO","IDENTIFICACION","NOMBRE","CORREO","OPCION");
            $tam[1]=array("3%","3%","5%","7%","3%","7","3%","9%","28%","26%","5%");
            $loc[1]=array("center","center","center","right","center","center","center","center","left","left","center");
            $itm[1]=11;
        
            echo "<div class=fixed-table-container style='height:88%;'>";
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
                    //$que = "select * from $ar3 where f22 is null and (f29 like 'A%' or f29 like 'ND%') and (f15 is null or f24=0) and f16=$nalm order by f1";
                    $que = "select * from $ar3 where f22 is null and f16=$nalm and f20>='2023-08-01' and f25=0 order by f1";
                    $res = pg_query($connection0, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        for ($i=0; $i<$rows; $i++)
                            {
                            $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                            $reg= $row['f1'];
                            $tpi= $row['f2'];
                            $ide= $row['f3'];
                            $raz= trim($row['f5']);
                            $prn= trim($row['f6']);
                            $sgn= trim($row['f7']);
                            $pra= trim($row['f8']);
                            $sga= trim($row['f9']);
                            $ema= $row['f15'];
                            $caj= $row['f17'];
                            $fac= $row['f18'];
                            $ret= $row['f19'];
                            $fgr= $row['f20'];
                            $nfa= $row['f24'];
                            $est= $row['f25'];
                            $cio= $row['f26'];
                            $vlr= $row['f27'];
                            
                            $nomc="";
                            if($tpi<>31){$nomc=trim($prn." ".$sgn." ".$pra." ".$sga);}
                            if($tpi==31){$nomc=$raz;}
                            if($cio==0){$cio="";}
                            
                            if($ret==1){$ret="SI";}else{$ret="";}
                            $tmx="";$tm0="";$tm1="";$tm2="";
                            
                            if(($raz=="" and $prn=="" and $pra=="") or $ema==""){$tmx="<img src=..//imagenes/cuidado.png width=20 height=20 border=0>";}
                            $tm2="<a href=posx0140.php?$vag&op=2&d1=$reg&d2=$nfa title='Editar esta Nota.'><img src=..//imagenes/edit.png width=20 height=20 border=0></a>";
                            
                            $grb[1]=array($nalm,$caj,$fac,number_format($vlr,2),$ret,$fgr,$cio,$ide,$nomc,$ema,$tmx.$tm2);
                            
                            if($iii==1)
                                {$c=$co4;$cc=$co4a;$iii=2;}
                            else
                                {$c=$co5;$cc=$co5a;$iii=1;}
                                    
                            echo "<tbody>";
                                echo "<tr>";
                                    for($ii=0;$ii<$itm[1];$ii++)
                                        {
                                        echo "<td width=".$tam[1][$ii]." align=".$loc[1][$ii]." bgcolor=".$c.">";
                                            $m1=$grb[1][$ii];
                                            echo "<font color=".$cc." size=2>".$m1."</font>";
                                        echo "</td>";
                                        }
                                echo "</tr>";
                            echo "</tbody>";
                            }
                        }
                echo "</table>";
                echo "</div>";
            echo "</div>";
        echo "</div>";
        }
	}
	
if($op==98 or $op==99)
	{
	echo "<div id=contenido1>";
		echo "<br>";
		echo "<font color=black face=Helvetica>";
		echo "<h2><center>".$tit1."</center></h2>";
		echo "</font>";
		echo "<br><br>";
		
		echo "<table width=90% border=0 align=center>";
			echo "<tr>";
				echo "<td align=center><font color=$co4a face=Helvetica size=2><b>".$tit."</b></font></td>";
			echo "</tr>";
		echo "</table>";
		
		if($op==98)
			{
			$tmp1="<form name=forma action=\"../pos/posx0140.php?$vag&op=1\" method=\"POST\">\n";
			print $tmp1;
			echo "<table width=60% border=0 align=center>";
				echo "<tr>";
					echo "<td align=center>";
						echo "<input type=submit name=bot class=boton1 value=SALIR> ";
					echo "</td>";
				echo "</tr>";
			echo "</table>";
			echo "</form>";
			}
	echo "</div>";
	}
?>
