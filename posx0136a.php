<?
if($op==1 or $op==8)
    {
    echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
        echo "<font color=black face=Helvetica style='font-size:1vw;'><center><b>".$tit1."</b></center></font>";
		echo "<br>";
    
        $tmp1="<form name=forma action=\"../pos/posx0136.php?$vag&op=$op&d20=$d20&dx=$dx\" method=\"POST\">\n";
        print $tmp1;
		echo "<table width=95% border=0 align=center>";
		
            echo "<tr>";
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>TIPO_ID </b></font></td>";
                echo "<td width=35% align=left><font color=$co4a face=Helvetica size=2>";
                    $que = "select * from prv00011 order by f2";
                    $res = pg_query($connection0, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        echo "<select name=d1 onchange=submit()>";
                            for($i=0;$i<$rows;$i++)
                                {
                                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                                $rg = $row['f2'];
                                $des= substr($row['f3'],0,50);
                                $tm="";
                                if(($d1==0 and $rg==13) or ($d1>0 and $d1==$rg)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$rg." - ".$des;
                                }
                        echo "</select>";
                        }
                echo "</td>";
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                echo "<td width=20% align=left><font color=$co4a face=Helvetica size=2><b>VENTA EN ALMACEN </b></font></td>";
                echo "<td width=25% align=left><font color=$co4a face=Helvetica size=2><b>ONLY ".$d14."</b></font></td>";
            echo "</tr>";
			echo "<tr>";
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b># IDENTIFICACION </b></font></td>";
                echo "<td width=35% align=left>";
                    echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) onKeyDown=A(event,this.form.d3) type=text name=d2 size=10 maxlength=15 value='$d2' title='Numero de Identificacion del Cliente' autocomplete=off onchange=submit()>".$error_d2;
                    if($d1==31)
                        {
                        echo "<font color=$co4a face=Helvetica size=2><b>- DV </b></font>";
                            echo "<select name=d2a>";
                            for($r=0;$r<10;$r++)
                                {
                                if(strlen($d2a)>0 and $r==$d2a){$tm=" selected";}else{$tm="";}
                                echo "<option value=$r".$tm.">".$r;
                                }
                        echo "</selected></font>";
                        }
                echo "</td>";
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                echo "<td width=20% align=left><font color=$co4a face=Helvetica size=2><b>NUMERO DE CAJA </b></font></td>";
                echo "<td width=25% align=left>";
                    if($igr<>$nitf){echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) onKeyDown=A(event,this.form.d16) type=text name=d15 size=10 maxlength=2 min=1 max=20 value='$d15'>".$error_d15;}
                    if($igr==$nitf)
                        {
                        echo "<font color=$co4a face=Helvetica size=2><b>".$d15."</b></font>";
                        echo "<input type=hidden name=d15 value='$d15'>";
                        }
                echo "</td>";
            echo "</tr>";
				
			echo "<tr>";
                if($d1==31)
                    {
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>RAZON SOCIAL </b></font></td>";
                    echo "<td width=35% align=left>";
                        echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d4) type=text name=d3 size=40 maxlength=60 value='$d3' title='Razon Social del Cliente'>".$error_d3;
                    echo "</td>";
                    }
                else
                    {
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=35% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    }
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                echo "<td width=20% align=left><font color=$co4a face=Helvetica size=2><b>NUMERO FACTURA (SIN PREFIJO) </b></font></td>";
                echo "<td width=25% align=left>";
                    if($igr<>$nitf){echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) onKeyDown=A(event,this.form.d17) type=text name=d16 size=10 maxlength=12 value='$d16'>".$error_d16;}
                    if($igr==$nitf)
                        {
                        echo "<font color=$co4a face=Helvetica size=2><b>".$d16."</b></font>";
                        echo "<input type=hidden name=d16 value='$d16'>";
                        }
                echo "</td>";
			echo "</tr>";
        echo "</table>";
        
		echo "<table width=95% border=0 align=center>";
			echo "<tr>";
                if($d1<>31)
                    {
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>PRIMER NOMBRE </b></font></td>";
                    echo "<td width=10% align=left>";
                        echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d5) name=d4 size=10 maxlength=20 value='$d4' title='Primer nombre del Cliente'>".$error_d4;
                    echo "</td>";
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>SEGUNDO NOMBRE </b></font></td>";
                    echo "<td width=15% align=left>";
                        echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d6) name=d5 size=10 maxlength=20 value='$d5' title='Segundo nombre del Cliente'>".$error_d5;
                    echo "</td>";
                    }
                else
                    {
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=15% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    }
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                echo "<td width=20% align=left><font color=$co4a face=Helvetica size=2><b>CALCULA RETENCION </b></font></td>";
                echo "<td width=25% align=left>";
                    echo "<font color=$co4a face=Helvetica size=2><b>";
                    for($r=1;$r<3;$r++)
                        {
                        if($r==1){$des="SI";}
                        if($r==2){$des="NO";}
                        $tm="";
                        if($r==2){$tm=" checked";}
                        echo "<input type=radio onKeyDown=A(event,this.form.d19) name=d17 value=".$r.$tm.">".$des;
                        }
                    echo "</b></font>";
                echo "</td>";
			echo "</tr>";
			echo "<tr>";
                if($d1<>31)
                    {
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>PRIMER APELLIDO </b></font></td>";
                    echo "<td width=10% align=left>";
                        echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d7) name=d6 size=10 maxlength=20 value='$d6' title='Primer apellido del Cliente' autocomplete=off>".$error_d6;
                    echo "</td>";
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>SEGUNDO APELLIDO </b></font></td>";
                    echo "<td width=15% align=left>";
                        echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d11) name=d7 size=10 maxlength=20 value='$d7' title='Segundo apellido del cliente' autocomplete=off>".$error_d7;
                    echo "</td>";
                    }
                else
                    {
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    echo "<td width=15% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                    }
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
                echo "<td width=35% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
			echo "</tr>";
        echo "</table>";
			
		echo "<table width=95% border=0 align=center>";
			echo "<tr>";
				echo "<td width=5% align=left><font color=$co4a face=Helvetica size=2><b>PAIS </b></font></td>";
				echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2>";
                    $que = "select * from pgr00000 order by f2";
                    $res = pg_query($connection2, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        echo "<select name=d8 onfocus=cambiarColor(this) onBlur=defectoColor1(this) onKeyDown=A(event,this.form.d9) onchange=submit()>";
                            for($i=0;$i<$rows;$i++)
                                {
                                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                                $rg = $row['f1'];
                                $des= $row['f2'];
                                $tm="";
                                if(($d8==0 and $rg==169) or ($d8>0 and $rg==$d8)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$des;
                                }
                        echo "</select>";
                        }
                    echo "</font>";
				echo "</td>";
				echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2><b>DEPARTAMENTO </b></font></td>";
				echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2>";
                    echo "<select name=d9 onfocus=cambiarColor(this) onBlur=defectoColor1(this) onKeyDown=A(event,this.form.d10) onchange=submit()>";
                        if($d8>0)
                            {
                            $que = "select * from pgr00001 where f2=$d8 order by f4";
                            $res = pg_query($connection2, $que);
                            $rows= @pg_num_rows($res);
                            for($i=0;$i<$rows;$i++)
                                {
                                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                                $rg = $row['f1'];
                                $des= $row['f4'];
                                $tm="";
                                if(($d9==0 and $rg==23) or ($d9>0 and $rg==$d9)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$des."</option>";
                                }
                            }
                        echo "</select>";
                    echo "</font>";
				echo "</td>";
				echo "<td width=5% align=left><font color=$co4a face=Helvetica size=2><b>CIUDAD </b></font></td>";
				echo "<td width=10% align=left><font color=$co4a face=Helvetica size=2>";
                    echo "<select name=d10 onfocus=cambiarColor(this) onBlur=defectoColor1(this) onKeyDown=A(event,this.form.d11)>";
                        if($d8>0 and $d9>0)
                            {
                            $que = "select * from pgr00002 where f2=$d9 order by f4";
                            $res = pg_query($connection2, $que);
                            $rows= @pg_num_rows($res);
                            for($i=0;$i<$rows;$i++)
                                {
                                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                                $rg = $row['f1'];
                                $des= $row['f4'];
                                $tm="";
                                if(($d10==0 and $rg==256) or ($d10>0 and $rg==$d10)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$des."</option>";
                                }
                            }
                        echo "</select>";
                    echo "</font>";
				echo "</td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b></b></font></td>";
			echo "</tr>";
        echo "</table>";

		echo "<table width=95% border=0 align=center>";
			echo "<tr>";
				echo "<td width=5% align=left><font color=$co4a face=Helvetica size=2><b>DIRECCION </b></font></td>";
				echo "<td width=20% align=left>";
                    echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d12) name=d11 size=30 maxlength=50 value='$d11' title='Direccion del Cliente' autocomplete=off>".$error_d11;
				echo "</td>";
				echo "<td width=5% align=left><font color=$co4a face=Helvetica size=2><b>TELEFONO </b></font></td>";
				echo "<td width=15% align=left>";
                    echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) onKeyDown=A(event,this.form.d13) name=d12 size=10 maxlength=20 value='$d12' title='Telefono del Cliente' autocomplete=off>".$error_d12;
				echo "</td>";
				echo "<td width=5% align=left><font color=$co4a face=Helvetica size=2><b>CORREO </b></font></td>";
				echo "<td width=25% align=left>";
                    echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) onKeyDown=A(event,this.form.d14) name=d13 size=40 maxlength=50 value='$d13' title='Correo electronico del cliente'>".$error_d13;
				echo "</td>";
			echo "</tr>";
			
        echo "</table>";
        echo "<br>";

        echo "<table width=90% border=0 align=center>";
            echo "<tr>";
                echo "<td width=50% align=center>";
                    echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR> ";
                    if($op==2 or $op==8){echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";}
                    echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
                echo "</td>";
            echo "</tr>";
        echo "</table>";
        ?><script type="text/javascript">document.forma.d1.focus();</script><?
    echo "</div>";
    }

if($op==2)
    {
    echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
        echo "<font color=black face=Helvetica style='font-size:1vw;'><center><b>".$tit1."</b></center></font>";
		echo "<br>";
    
        $tmp1="<form name=forma action=../pos/posx0136.php?$vag&op=$op".$vag1."&d21=$ttf method=POST>";
        print $tmp1;
        
		echo "<table width=95% border=0 align=center style='font-size:0.8vw;'>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2>CLIENTE </font></td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=3><b>".$d2."</b></font></td>";
            echo "</tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2>VENTA EN ALMACEN </font></td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$alm."</b></font></td>";
            echo "</tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2>FACTURA DE VENTA # </font></td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$fac."</b></font></td>";
            echo "</tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2>TOTAL FACTURA </font></td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=3><b>".number_format($ttf,2)."</b></font></td>";
            echo "</tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2>CALCULA RETENCION </font></td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=2><b>".$mrt."</b></font></td>";
            echo "</tr>";
        echo "</table>";
        echo "<br>";
    
        echo "<table width=95% border=0 align=center>";
            echo "<tr>";
                echo "<td width=50% align=center>";
                    echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";
                    if($ttf>0){echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=CONFIRMAR> ";}
                    echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
                echo "</td>";
            echo "</tr>";
        echo "</table>";
        ?><script type="text/javascript">document.forma.d5.focus();</script><?
    echo "</div>";
    }
			
if($op==1 or $op==2)
    {
    // contenido factura actual
    echo "<div id=contenido1 style='height:24%'>";
        $enc[1]=array("PREFIJO","FACTURA","DESCRIPCION","CANTIDAD","VALOR","TOTAL","OPC");
        $tam[1]=array("5%","10%","50%","10%","10%","10%","5%");
        $loc[1]=array("center","center","left","right","right","right","center");
        $itm[1]=7;
        
        echo "<div class=fixed-table-container style='height:90%;'>";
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
                $que = "select * from $ar2a order by f1";
                $res = @pg_query($connection, $que);
                $rows= @pg_num_rows($res);
                if($rows>0)
                    {
                    for ($i=0; $i<$rows; $i++)
                        {
                        $row = pg_fetch_array($res, $i, PGSQL_ASSOC);
                        $reg=$row['f1'];
                        $can=$row['f2'];
                        $des=$row['f3'];
                        $vlr=$row['f4'];
                        $pre=$row['f5'];
                        $fct=$row['f6'];
                       
                        if($fct==0){$fct="";}
                        $tm0="";
                        $grb[1]=array($pre,$fct,$des,$can,number_format($vlr,2),number_format($can*$vlr,2),$tm0);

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
    
    // facturas pendientes de conversion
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
                $que = "select * from $ar2 where f16=$nalm and f22 is null order by f1 desc";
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
                        $est= $row['f25'];
                        $cio= $row['f26'];
                        $vlr= $row['f27'];
                        
                        $nomc="";
                        if($tpi<>31){$nomc=trim($prn." ".$sgn." ".$pra." ".$sga);}
                        if($tpi==31){$nomc=$raz;}
                        if($cio==0){$cio="";}
                        
                        if($ret==1){$ret="SI";}else{$ret="";}
                        $tmx="";$tm0="";$tm1="";$tm2="";
                        
                        //$tm0="<a href=cntr0242.php?$vag&op=3&d1=$nalm&dx=$reg title='Borrar esta solicitud de la lista.'><img src=..//imagenes/editdelete.png WIDTH=20 HEIGHT=20 BORDER=0></a>";
                        //if($est==0){$tm1="<a href=cntr0242.php?$vag&op=5&dx=$reg".$vag1."><img src=..//imagenes/borraite.png width=16 height=16 border=0 title='Pasa de estado Pendiente a Aprobado'></a>";}
                        //if($est==1){$tm1="<a href=cntr0242.php?$vag&op=6&dx=$reg".$vag1."><img src=..//imagenes/confirma.png width=16 height=16 border=0 title='Pasa de estado Aprobado a Pendiente'></a>";}
                        if(($raz=="" and $prn=="" and $pra=="") or $ema==""){$tmx="<img src=..//imagenes/cuidado.png width=20 height=20 border=0>";}
                        $tm2="<a href=posx0136.php?$vag&op=7&dx=$reg title='Editar esta solicitud.'><img src=..//imagenes/edit.png width=20 height=20 border=0></a>";
                        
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
    
if($op==98 or $op==99)
	{
    echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
        echo "<font color=black face=Helvetica style='font-size:1vw;'><center><b>".$tit1."</b></center></font>";
		echo "<br>";
		
		echo "<table width=90% border=0 align=center style='font-size:0.8vw;'>";
			echo "<tr>";
				echo "<td align=center><font color=$co4a face=Helvetica size=2><b>".$tit."</b></font></td>";
			echo "</tr>";
		echo "</table>";
		
        if($op==98)
            {
            $tmp1="<form name=forma action=\"../pos/posx0136.php?$vag&op=1\" method=\"POST\">\n";
            print $tmp1;
            echo "<table width=60% border=0 align=center>";
                echo "<tr>";
                    echo "<td align=center>";
                        echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR> ";
                    echo "</td>";
                echo "</tr>";
            echo "</table>";
            echo "</form>";
            }
	echo "</div>";
	}
?>
