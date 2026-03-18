<?
    if($op==1)
        {
		echo "<div id=contenido1 style='padding-top:0.5vw;'>";
			
            $tmp1="<form name=forma action=\"../pos/posx0137.php?$vag&dx=$dx&op=$op"."\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center>";
                    echo "<caption align=top size=3><b>$tit1</b></caption>";
                    
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>ALMACEN: </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<select name=d1>";
                                echo "<option value=0 selected>TODOS LOS ALMACENES";
                                for($ii=2;$ii<=13;$ii++)
                                    {
                                    $des="ONLY ".$ii;
                                    $tm="";
                                    if(($d1==0 and $ii==$nalm) or ($d1>0 and $d1==$ii)){$tm=" selected";}
                                    echo "<option value=".$ii.$tm.">".$des;
                                    }
                                echo "</select>";
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>DESDE (FECHA): </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=date name=d5 size=10 maxlength=0 value='$d5' title='Fecha donde inicia la busqueda. Opcional' autocomplete=off placeholder='Opcional'>";
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b># IDENTIFICACION: </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) type=text name=d2 size=10 maxlength=15 value='$d2' title='Numero de Identificacion del Cliente' autocomplete=off placeholder='Opcional'>";
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b># CAJA: </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) type=text name=d3 size=10 maxlength=2 value='$d3' title='Numero de Caja a consultar.' autocomplete=off placeholder='Opcional'>";
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b># TIQUETE: </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) type=text name=d4 size=10 maxlength=12 value='$d4' title='Numero de Tiquete POS a consultar.' autocomplete=off placeholder='Opcional'>";
                        echo "</td>";
                    echo "</tr>";
                    
                echo "</table>";
                echo "</br>";
                
                echo "<table width=80% border=0 align=center>";
                    echo "<tr>";
                        echo "<td width=100% align=center>";
                            echo "<input type=submit name=bot class=boton1 value=ACEPTAR> ";
                            echo "<input type=submit name=bot class=boton1 value=SALIR> ";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
            ?><script type="text/javascript">document.forma.d1.focus();</script><?
        echo "</div>";
        }

    if($op==2)
        {
        $q1="";$q2="";$q3="";$q4="";$q5="";
        
        if($d1>0){$q1=" and f16=$d1 ";}
        if($d2>0){$q2=" and f3='$d2' ";}
        if($d3>0){$q3=" and f17='$d3' ";}
        if($d4>0){$q4=" and f18='$d4' ";}
        if(strlen($d5)>0){$q5=" and f20>='$d5' ";}
        
        $enc[1]=array("ALM","CAJ","FACTURA","VALOR","RET","FECHA","CIO","IDENTIFICACION","NOMBRE","CORREO","FACTURA-E","OPCION");
        $tam[1]=array("3%","3%","5%","6%","3%","6","3%","8%","25","25%",'7%',"5%");
        $loc[1]=array("center","center","center","right","center","center","center","center","left","left","center","center");
        $itm[1]=12;
            
        // encabezado
		echo "<div id=contenido1 style='height:10%; font-size:1vw; padding-top:0.5vw; background-image:none; border:none;'>";
            echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                echo "<caption align=top style='font-size:1.2vw;'><b>$tit1</b></caption>";
                
                echo "<tr>";
                    echo "<td align=center><font color=$co4a face=Helvetica size=2><b><i>Si en la columna (FACTURA-E = 0) no se ha elaborado la Factura Electronica</i></b></font></td>";
                echo "</tr>";
                
            echo "</table>";
        echo "</div>";
        
        // contenido
		echo "<div id=contenido1 style='width:100%; height:80%; font-size:1vw; background-image:none; border:1px;'>";
        
            $que = "select * from $ar2 where f1>0 $q1 $q2 $q3 $q4 $q5 order by f1 desc";
            $res = pg_query($connection0, $que);
            $rows= @pg_num_rows($res);
            if($rows>0)
                {
                $tdb=0;$tcr=0;
                echo "<div class=fixed-table-container style='height:90%; font-size:1vw;'>";
                    echo "<div class=header-background></div>";
                    echo "<div class=fixed-table-container-inner>";
                    echo "<table width=100% cellspacing=0 style='font-size:0.7vw;'>";
                        echo "<thead>";
                            echo "<tr>";
                                for($i=0;$i<$itm[1];$i++)
                                    {
                                    $st=$enc[1][$i];
                                    echo "<th>";
                                        echo "<div class=th-inner style='font-size:0.7vw;'>";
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
                            $reg= $row['f1'];
                            $tpi= $row['f2'];
                            $ide= $row['f3'];
                            $raz= trim($row['f5']);
                            $prn= trim($row['f6']);
                            $sgn= trim($row['f7']);
                            $pra= trim($row['f8']);
                            $sga= trim($row['f9']);
                            $ema= $row['f15'];
                            $alm= $row['f16'];
                            $caj= $row['f17'];
                            $fac= $row['f18'];
                            $ret= $row['f19'];
                            $fgr= $row['f20'];
                            $fce= $row['f24'];
                            $est= $row['f25'];
                            $cio= $row['f26'];
                            $vlr= $row['f27'];
                            
                            $nomc="";$fce1=$fce;
                            if($tpi<>31){$nomc=trim($prn." ".$sgn." ".$pra." ".$sga);}
                            if($tpi==31){$nomc=$raz;}
                            if($cio==0){$cio="";}
                            if($ret==1){$ret="SI";}else{$ret="";}
                            
                            $cufe="";
                            if($fce>0)
                                {
                                $que1 = "select * from $ar3 where f2=3 and f4=$fce";
                                $res1 = pg_query($connection0, $que1);
                                $rows1= @pg_num_rows($res1);
                                if($rows1>0)
                                    {
                                    $row1= pg_fetch_array($res1, 0, PGSQL_ASSOC);
                                    $cufe= $row1['f7'];
                                    }
                                
                                if(strlen($cufe)>0)
                                    {
                                    $fce="<a href=https://catalogo-vpfe.dian.gov.co/Document/ShowDocumentToPublic/$cufe target=_blank>".$fce."</a>";
                                    }
                                }
                            
                            $tm0="";
                            $ari= "repfac/BONO".$fce1.".pdf";
                             
                            if(file_exists($ari))
                                {
                                $tm0="<a href=".$ari." target=_blank title='PDF Representacion grafica de la Factura'><img src=\"..//imagenes/pdf.png\" alt=\"PDF_Factura\" width=20></a>";
                                }
                             
                            $grb[1]=array($alm,$caj,$fac,number_format($vlr,2),$ret,$fgr,$cio,$ide,$nomc,$ema,$fce,$tm0);
                            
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
                    echo "</table>";
                    echo "</div>";
                echo "</div>";
            echo "</div>";
                
            echo "<div id=contenido1 style='height:8%; overflow:auto; font-size:1vw; background-image:none; border:none;'>";
                echo "<table width=100% border=0 cellspacing=0>";
                    $tmp1="<form name=forma action=\"../pos/posx0137.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
                    print $tmp1;
                            echo "<tr>";
                                echo "<td align=right>";
                                    echo "<input type=submit name=bot class=boton1 value=REGRESAR> ";
                                    echo "<input type=submit name=bot class=boton1 value=SALIR> ";
                                    echo "<input type=button value=IMPPAG class=boton1 onclick=window.print()> ";
                                echo "</td>";
                            echo "</tr>";
                    echo "</form>";
                echo "</table>";
            echo "</div>";
            }
        else
            {
            $tit=" NO SE ENCONTRO INFORMACION SEGUN PARAMETROS SOLICITADOS ";
            impdat1($tit1,$tit);
            
            echo "<br>";
            echo "<table width=100% border=0 cellspacing=0>";
                $tmp1="<form name=forma action=\"../pos/posx0137.php?$vag&op=1".$vag1."\" method=\"POST\">\n";
                print $tmp1;
                        echo "<tr>";
                            echo "<td align=center>";
                                echo "<input type=submit name=bot class=boton1 value=REGRESAR> ";
                                echo "<input type=submit name=bot class=boton1 value=SALIR> ";
                            echo "</td>";
                        echo "</tr>";
                echo "</form>";
            echo "</table>";
            }
        }
        
	// mensajes
	if($op==99){impdat1($tit1,$tit);}
?>
