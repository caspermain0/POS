                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             <?
    if($op==1)
        {
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			
			$tmp1="<form name=forma action=\"../pos/posx0133.php?$vag&op=$op&dx=$dx\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica><b>ALMACEN </b></font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            echo "<select name=d1 style='font-size:0.8vw;'>";
                                //echo "<option value=0>Todos los almacenes";
                                for($i=2;$i<=13;$i++)
                                    {
                                    $des="Only ".$i;
                                    $tm="";
                                    if($d1>0 and $d1==$i){$tm=" selected";}
                                    echo "<option value=".$i.$tm.">".$des;
                                    }
                            echo "</font></select>";
						echo "</td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica><b>ESTADO </b></font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            echo "<select name=d1a style='font-size:0.8vw;'>";
                                echo "<option value=0>Todas (excepto rechazadas)";
                                for($i=1;$i<=2;$i++)
                                    {
                                    $tm="";
                                    if($i==1){$des="Pendientes (Sin tocar)";$tm=" selected";}
                                    if($i==2){$des="En Proceso (impresas y asignadas)";}
                                    if($d1a>0 and $d1a==$i){$tm=" selected";}
                                    echo "<option value=".$i.$tm.">".$des;
                                    }
                            echo "</font></select>";
						echo "</td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica><b>DESDE EL ITEM </b></font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d2 style='text-align:right; font-size:0.85vw;' size=10 maxlength=6 placeholder='OPCIONAL' value='$d2' title='Numero de Entrada Inicio de busqueda' autocomplete=off >".$error_d2;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica><b>HASTA EL ITEM (".$ulr." Max) </b></font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d3 style='text-align:right; font-size:0.85vw;' size=10 maxlength=6 placeholder='OPCIONAL' value='$d3' title='Numero de Entrada Fin de busqueda. En este momento el ultimo registro para busqueda de informacion es el numero $ulr. El rango que aparece en pantalla le ofrece la consulta de los ultimos 200 items.' autocomplete=off >".$error_d3;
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
	
    // consulta
    if($op==2)
        {
        $q1="";$q1a="";$q2="";$q3="";
        if($d1>0) {$q1=" and f10=$d1 ";}
        if($d1a>0)
            {
            $q1a=0;
            if($d1a==1){$q1a=1;}
            if($d1a==2){$q1a=2;}
            $q1a=" and f12=$q1a ";
            }
        if($d2>0) {$q2=" and f1>=$d2 ";}
        if($d3>0) {$q3=" and f1<=$d3 ";}
        
        $que = "select * from $ar1 where (f12=1 or f12=2) $q1 $q2 $q3 $q1a order by f1";
        $res = @pg_query($connection6, $que);
        $rows= @pg_num_rows($res);
		if($rows>0)
			{
			echo "<font color=black face=Helvetica style='font-size:1vw;'><center><b>".$tit1."</b></center></font>";
			echo "<br>";

            $enc[1]=array("REG","ID","FECHA","HORA","NOMBRES","CORREO","CELULAR","DIRECCION","ALM","SOLICITUD","OPCION");
            $tam[1]=array("3%","3%","7%","5%","13%","10%","8%","10%","3%","29%","9%");
            $loc[1]=array("center","center","center","center","left","left","center","left","center","left","center");
            $itm[1]=11;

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
        
						$iii=1;$tu=0;$tv=0;$tte=0;
						
						for ($i=0; $i<$rows; $i++)
							{
							$row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                            $ite= $row['f1'];
                            $csc= $row['f2'];
                            $fes= $row['f3'];
                            $hor= $row['f4'];
                            $nom= strtoupper(trim($row['f5']));
                            $ema= trim($row['f6']);
                            $tel= trim($row['f7']);
                            $dir= trim($row['f8']);
                            $alm= $row['f9'];
                            $nal= $row['f10'];
                            $des= trim($row['f11']);
                            $mrc= $row['f12'];

                            $tu=$tu+1;
                            $tm0="";$tm1="";$tm2="";$tm3="";$tm4="";
                            if($mrc==2){$tm0="<a href=../pos/posx0133.php?$vag&op=8&dx=$ite".$vag1." title='Marcar como compra declinada o rechazada'><img src=imagenes/borrar.png WIDTH=16 HEIGHT=16 BORDER=0></a>";}
                            if($mrc==2){$tm1="<a href=../pos/posx0133.php?$vag&op=9&dx=$ite".$vag1." title='Compra exitosa'><img src=imagenes/confirma.png WIDTH=16 HEIGHT=16 BORDER=0></a>";}
                            if($mrc<=2){$tm2="<a href=../pos/posx0133.php?$vag&op=3&dx=$ite".$vag1." title='Actualiza la informacion del Cliente'><img src=imagenes/edit.png WIDTH=16 HEIGHT=16 BORDER=0></a>";}
                            if($mrc<=2){$tm3="<a href=../pos/posx0133.php?$vag&op=19&dx=$ite".$vag1." title='Imprime volante para procesar la venta'><img src=imagenes/printer.png width=20 height=20 border=0></a>";}
                            if($mrc==2){$tm3="<a href=../pos/posx0133.php?$vag&op=10&dx=$ite".$vag1." title='Envia mensaje al correo para confirmacion de datos'><img src=imagenes/email1.gif width=20 height=20 border=0></a>";}
                            
                            $grb[1]=array($ite,$csc,$fes,$hor,$nom,$ema,$tel,$dir,$nal,$des,$tm1.' '.$tm0.' '.$tm4.' '.$tm2." ".$tm3);
							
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
											echo "<font color=".$cc." face=Helvetica style='font-size:0.9vw;'>".$m1."</font>";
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
                            echo "<td colspan=10 align=center bgcolor=".$c." style='font-size:0.9vw;'>";
                                echo "<font color=".$cc." face=Helvetica style='font-size:0.9vw;'><b>TOTAL SOLICITUDES ".number_format($tu,0)."</b></font>";
                            echo "</td>";
                        echo "</tr>";
					echo "</table>";
				  echo "</div>";
				echo "</div>";
				
				echo "<table width=100% border=0 cellspacing=0>";
					$tmp1="<form name=forma action=\"../pos/posx0133.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
					print $tmp1;
						  echo "<tr>";
							  echo "<td align=right>";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR> ";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";
								  echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=IMPRIMIR> ";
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
					$tmp1="<form name=forma action=\"../pos/posx0133.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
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
        
    // corregir informacion
    if($op==4)
        {
		echo "<div id=contenido1 style='height:80%; overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
    
            $tmp1="<form name=forma action=../pos/posx0133.php?$vag&op=$op&dx=$dx".$vag1." method=\"POST\">\n";
            print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
                    
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>CONSECUTIVO (ID) </b></font></td>";
                        echo "<td width=50% align=left><font color=$co4a face=Helvetica><b>".$csc." - ".$fes." - ".$hor."</b></font></td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>NOMBRES </font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) name=d4 style='text-align:left; font-size:0.9vw;' size=40 maxlength=50 value='$d4' title='Nombre del cliente' autocomplete=off >".$error_d4;
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>CORREO ELECTRONICO </font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) name=d5 style='text-align:left; font-size:0.9vw;' size=40 maxlength=70 value='$d5' title='Correo electronico del cliente' autocomplete=off >".$error_d5;
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>CELULAR </font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d6 style='text-align:left; font-size:0.9vw;' size=20 maxlength=20 value='$d6' title='Numero de Celular del cliente' autocomplete=off >".$error_d6;
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>DIRECCION </font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) name=d7 style='text-align:left; font-size:0.9vw;' size=40 maxlength=70 value='$d7' title='Direccion del cliente' autocomplete=off >".$error_d7;
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>SOLICITUD </font></td>";
                        echo "<td width=50% align=left>";
                            echo "<textarea name=d8 rows=7 cols=80 onfocus=cambiarColor(this) onBlur=defectoColor(this) style='text-align:left; font-size:0.9vw;' title='Detalle de la Mercancia Solicitada'>$d8</textarea>";
                        echo "</td>";
                    echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ALMACEN </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            echo "<select name=d9 style='font-size:0.8vw;'>";
                                for($i=2;$i<=13;$i++)
                                    {
                                    $des="Only ".$i;
                                    $tm="";
                                    if(($d9==0 and $i==2) or ($d9>0 and $d9==$i)){$tm=" selected";}
                                    echo "<option value=".$i.$tm.">".$des;
                                    }
                            echo "</font></select>";
						echo "</td>";
					echo "</tr>";
					echo "<tr>";
                echo "</table>";
                
                echo "<br>";
				echo "<table width=95% border=0 align=center>";
					echo "<tr>";
						echo "<td width=50% align=center>";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR> ";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR> ";
						echo "</td>";
					echo "</tr>";
				echo "</table>";
            echo "</form>";
            ?><script type="text/javascript">document.forma.d4.focus();</script><?
        echo "</div>";
        }
        
    // impresion
    if($op==18)
        {
        echo "<div id=contenido1 style='overflow:auto; font-size:1vw; float:center; width:99.9%; height:60%; '>";
        
            echo "<br>";
            $tmp1="<form name=forma action=\"../pos/posx0133.php?$vag&op=$op".$vag1."\" method=\"POST\">\n";
            print $tmp1;
                echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=100% colspan=2 align=center><font color=$co4a face=Helvetica><b><i>GENERANDO REPORTE DE LA CONSULTA ANTERIOR</i></b></font></td>";
					echo "<tr>";
/*                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>IMPRESORA A UTILIZAR </font></td>";
                        echo "<td width=50% align=left>";
                            echo "<select name=d18>";
                                echo "<option value=0 selected>SELECCIONE...";
                                printer();
                                for ($i=0; $i<count($imp1); $i++)
                                    {
                                    $tm="";
                                    if(substr($imp2[$i],0,6)=="Deposi"){$tm=" selected";}
                                    if($c1==681 and trim($imp2[$i])=='Mario'){$tm=" selected";}
                                    if($c1==811 and trim($imp2[$i])=='Miguel'){$tm=" selected";}
                                    echo "<option value=".$imp1[$i].$tm.">".$imp2[$i];
                                    }
                            echo "</select>";
                        echo "</td>";
                    echo "</tr>";
*/                    
                echo "</table>";
                echo "<br>";

                echo "<table width=95% border=0 align=center>";
                    echo "<tr>";
                        echo "<td width=50% align=center>";
                            echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR> ";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
            ?><script type="text/javascript">document.forma.d18.focus();</script><?
        echo "</div>";
        
        // div inferior - pie de pantalla
        echo "<div id=contenido1 style='overflow:hidden; font-size:1vw; float:center; width:99.9%; height:9%; background-image:none; border:none;''>";
            $tmp1="<form name=forma action=\"../pos/posx0133.php?$vag&op=$op".$vag1."\" method=\"POST\">\n";
            print $tmp1;
                echo "<table width=100% align=center class=tabla1 style='font-size:1vw;'>";
                    echo "<tr>";
                        echo "<td align=center style='font-size:0.8vw;'>";
                        echo "<font color=black face=Helvetica><b>";
                            echo "<input type=submit name=bot class=boton4 style='font-size: 0.8vw; height: 3vw; font-weight:bold;' value=REGRESAR> ";
                        echo "</b></font>";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
        echo "</div>";
        }
        
	// mensajes
	if($op==99){impdat1($tit1,$tit);}
        
?>
