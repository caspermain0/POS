<?
if($op==1)
	{
    echo "<div id=contenido1 style='width:49%; height:30%; overflow:auto; font-size:1vw; float:left; padding-top:0.5vw;'>";
        
        $tmp1="<form name=forma action=\"../pos/posx0138.php?$vag&op=$op&dx=$dx\" method=\"POST\">\n";
        print $tmp1;
            echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

                echo "<tr>";
                    echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>DOCUMENTO A UTILIZAR: </b></font></td>";
                    echo "<td width=50% align=left>";
                        if($d1==0)
                            {
                            echo "<select name=d1 onchange=submit()>";
                                echo "<option value=0 selected>Seleccione";
                                for($ii=1;$ii<=2;$ii++)
                                    {
                                    if($ii==1){$des="Tiquete POS";}
                                    if($ii==2){$des="Factura Electronica";}
                                    $tm="";
                                    if($d1>0 and $d1==$ii){$tm=" selected";}
                                    echo "<option value=".$ii.$tm.">".$des;
                                    }
                            echo "</select>";
                            }
                        else
                            {
                            $des="";
                            if($d1==1){$des="TIQUETE POS";}
                            if($d1==2){$des="FACTURA ELECTRONICA";}
                            echo "<font color=$co4a face=Helvetica size=2><b>".$des."</b></font>";
                            echo "<input type=hidden name=d1 value='$d1'>";
                            }
                    echo "</td>";
                echo "</tr>";

                
                
                
                
                if($d1==2)
                    {
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>PREFIJO: </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<select name=d2 onchange=submit()>";
                                $que = "select f2,f9 from $ar0 where f12='A' and f9!='' order by f9";
                                $res = pg_query($connection0, $que);
                                $rows= @pg_num_rows($res);
                                if($rows>0)
                                    {
                                    for($ii=0;$ii<$rows;$ii++)
                                        {
                                        $row= pg_fetch_array($res, $ii, PGSQL_ASSOC);
                                        $reg= $row['f2'];
                                        $des= $row['f9'];
                                        $tm="";
                                        if(($d1==0 and $reg==3) or ($d1>0 and $d1==$reg)){$tm=" selected";}
                                        echo "<option value=".$reg.$tm.">".$des."</option>";
                                        }
                                    }
                            echo "</select>";
                        echo "</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b># FACTURA: </b></font></td>";
                        echo "<td width=50% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d3 size=10 maxlength=6 value='$d3'>".$error_d3;
                        echo "</td>";
                    echo "</tr>";
                    }
            echo "</table>";
            echo "<br>";

            echo "<table width=95% border=0 align=center>";
                echo "<tr>";
                    echo "<tdalign=center>";
                        echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR>";
                        echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
                    echo "</td>";
                echo "</tr>";
            echo "</table>";
        echo "</form>";
        ?><script type="text/javascript">document.forma.d2.focus();</script><?
	echo "</div>";
	}

if($op==2 or $op==5)
	{
    echo "<div id=contenido1 style='width:49%; height:30%; overflow:auto; font-size:1vw; float:left; padding-top:0.5vw;'>";
    
        $tmp1="<form name=forma action=\"../pos/posx0138.php?$vag&op=$op&d1=$d1&d2=$d2&dx=$dx\" method=\"POST\">\n";
        print $tmp1;
            echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";
    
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
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>VALOR: </b></font></td>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>".number_format($vlr,2)."</b></font></td>";
                    echo "<td width=50% align=left colspan=2><font color=$co4a face=Helvetica size=2><b>IVA: ".number_format($ivaf,2)." - RETENCION: ".number_format($rtf,2)."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>CORREO ELECTRONICO: </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$co4a face=Helvetica size=2><b>".$em1."</b></font></td>";
                echo "</tr>";
                echo "<tr>";
                    echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>TIQUETE POS: </b></font></td>";
                    echo "<td width=75% align=left colspan=3><font color=$co4a face=Helvetica size=2><b>".$facv."</b></font></td>";
                echo "</tr>";
                if($op==5)
                    {
                    echo "<tr>";
                        echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>CANTIDAD: </b></font></td>";
                        echo "<td width=25% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d3 size=10 maxlength=8 value='$d3' autocomplete=off >".$error_d3;
                        echo "</td>";
                        echo "<td width=25% align=right><font color=$co4a face=Helvetica size=2><b>COSTO UNIDAD: </b></font></td>";
                        echo "<td width=25% align=left>";
                            echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d4 size=10 maxlength=8 value='$d4' autocomplete=off>".$error_d4;
                        echo "</td>";
                    echo "</tr>";
                    }
		echo "</table>";
		echo "<br>";
	
		echo "<table width=70% border=0 align=center>";
			echo "<tr>";
				echo "<td width=50% align=center>";
					if($op==5){echo "<input type=submit name=bot class=boton1 value=ACEPTAR> ";}
					if($op==5){echo "<input type=submit name=bot class=boton1 value=REGRESAR> ";}
					if($op<>5){echo "<input type=submit name=bot class=boton1 value=IMPRIMIR> ";}
					echo "<input type=submit name=bot class=boton1 value=SALIR>";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
		echo "</form>";
        ?><script type="text/javascript">document.forma.d3.focus();</script><?
	echo "</div>";
	}

if($op==1 or $op==2)
	{
	// contenido nota actual
	echo "<div id=contenido1 style='height:40%'>";
		$enc[1]=array("REG","FACTURA","ALM","TIQUETE_POS","DESCRIPCION","CANTIDAD","VLR_UNIDAD","SUBTOTAL","TOTAL","OPC");
		$tam[1]=array("5%","10%","5%","10%","25%","5%","10%","10%","10%","10%");
		$loc[1]=array("center","center","center","center","left","right","right","right","right","center");
		$itm[1]=10;
		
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
						
						$facp=$x4.ceros($x5,12);
						$tta=($x6*$x8);
						$ttf=round($tta*(1+($iva/100)),0);
						$ttn=$ttn+$ttf;
						
						$tm0="<a href=\"posx0138.php?$vag&op=4&d1=$d1&d2=$d2&dx=$x1\"><img src=..//imagenes/editdelete.png WIDTH=20 HEIGHT=20 BORDER=0></a>";
						$tm1="<a href=\"posx0138.php?$vag&op=5&d1=$d1&d2=$d2&dx=$x1\"><img src=..//imagenes/edit.png WIDTH=20 HEIGHT=20 BORDER=0></a>";
						$grb[1]=array($x1,$x3,$x9,$facp,$x7,$x6,number_format($x8,2),number_format($x6*$x8,2),number_format($ttf,2),$tm1.' '.$tm0);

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
    /// ultimas 10 notas contables impresas
    echo "<div id=contenido1 style='height:27%; overflow:hidden; font-size:1vw;'>";
    
        $que = "select * from $ar4 order by f1 desc limit 10";
        $res = pg_query($connection, $que);
        $rows= @pg_num_rows($res);
        if($rows>0)
            {
            $enc[1]=array("CONSECUTIVO","FECHA","CIO","NOMBRE","VALOR","TIPO","PAGADA","DOC_PAGO","ANULADA");
            $tam[1]=array("10%","8%","5%","30%","10%","8%","10%","10%","9%");
            $loc[1]=array("center","center","center","left","right","center","center","center","center");
            $itm[1]=9;
            
            echo "<div class=fixed-table-container style='height:80%; font-size:1vw;'>";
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
                        $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                        $reg= $row['f1'];
                        $cio= $row['f2'];
                        $idp= $row['f3'];
                        $fef= $row['f4'];
                        $vlr= $row['f5'];
                        $anu= $row['f6'];
                        $fep= $row['f7'];
                        $cmp= $row['f8'];
                        $tip= $row['f12'];
                        
                        $aa=substr($fef,0,4);$mm=substr($fef,5,2);$dd=substr($fef,8,2);
                        $fef=$aa."-".$mes[$mm-1]."-".$dd;
                        if($fep!=null)
                            {
                            $aa=substr($fep,0,4);$mm=substr($fep,5,2);$dd=substr($fep,8,2);
                            $fep=$aa."-".$mes[$mm-1]."-".$dd;
                            }
                        $nop="";
                        if($cmp==0){$cmp="";}
                        if($tip==1){$tip="SOBRANTE";}
                        if($tip==2){$tip="FALTANTE";}
                        if($tip==3){$tip="DEVOLUCION";}
                        if($tip==4){$tip="DCTO_COMERCIAL";}
                        if($tip==5){$tip="DCTO_SIMPLE";}
                        if($tip==6){$tip="REINTEGRO_TELAS";}
                        if($tip==7){$tip="GASTOS_VARIOS";}
                        if($tip==8){$tip="CUENTA_CONTABLE";}
                        if($tip==9){$tip="DIF_EN PRECIOS";}
                        if($tip==10){$tip="DIF_EN PRECIOS";}
                        if($tip==11){$tip="ANULA_FACTURA";}
                        if($tip==12){$tip="ANULA_NC_ELEC";}
                        
                        list($x1,$nop,$x3,$x4,$x5)=cionit($idp);
    
                        $grb[1]=array($reg,$fef,$cio,$nop,number_format($vlr,2),$tip,$fep,$cmp,$anu);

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
            }
    echo "</div>";
	}
	
if($op==18)
	{
	$csc="";
	
	$que = "select * from $ar4 order by f1 desc limit 1";
	$res = pg_query($connection, $que);
	$rows= @pg_num_rows($res);
	if($rows>0)
		{
		$row= pg_fetch_array($res, 0, PGSQL_ASSOC);
		$csc= $row['f1'];
		}
		
	echo "<div id=contenido1>";
		echo "<br>";
		echo "<font color=black face=Helvetica>";
		echo "<h2><center>".$tit1."</center></h2>";
		echo "</font>";
		echo "<br><br>";
		
		$tmp1="<form action=\"posx0138.php?$vag&op=19&d1=$d1&d2=$d2"."\" method=\"POST\">";
		print $tmp1;
		echo "<table width=90% align=center class=tabla1>";
			echo "<tr>";
				echo "<td width=100% align=center colspan=2><font color=$co4a face=Helvetica size=2><b> ULTIMA NOTA CREDITO ELABORADA # ".$csc." </b></font></td>";
			echo "</tr>";
			echo "<tr>";
				echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>UBIQUE EL DOCUMENTO EN LA IMPRESORA </b></font></td>";
				echo "<td width=50% align=left>";
					echo "<select name=d18>";
						echo "<option value=0 selected>SELECCIONE...";
						printer();
						for ($i=0; $i<count($imp1); $i++)
							{
							$tm="";
							if($c1==681 and trim($imp2[$i])=='Mario'){$tm=" selected";}
							if($c1==811 and trim($imp2[$i])=='Miguel'){$tm=" selected";}
							if($c1==263 and trim($imp2[$i])=='Doris'){$tm=" selected";}
							echo "<option value=".$imp1[$i].$tm.">".$imp2[$i];
							}
					echo "</select>";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
		echo "<br><br>";

		echo "<table width=60% border=0 align=center>";
			echo "<tr>";
				echo "<td align=center>";
					echo "<input type=submit name=bot class=boton1 value=ACEPTAR> ";
					echo "<input type=submit name=bot class=boton1 value=REGRESAR> ";
					echo "<input type=submit name=bot class=boton1 value=SALIR> ";
				echo "</td>";
			echo "</tr>";
		echo "</table>";
		echo "</form>";
	echo "</div>";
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
			$tmp1="<form name=forma action=\"../pos/posx0138.php?$vag&op=1\" method=\"POST\">\n";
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
