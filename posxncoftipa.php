<?
    if ($op==1 and $ird=='')
        {
        echo "<div id=header>";
        echo "<div  style='width:25%;float:left;text-align:center;padding-top:10px;'>";
            echo "<STRONG>FECHA L&Iacute;MITE PARA ENV&Iacute;O PEDIDO ES:<br> $fecha_limite</strong>";
        echo "</div>";
        echo "<div style='width:75%;float:left;'>";
            echo "<table align=center style='width:80%;font-size:14px;'>";
            echo "<tr>";
            echo "<td align=center 33%>";
			echo "<a align=center title='VER/FINALIZAR PEDIDO ACTUAL' href=posxncoftip.php?$vag&op=1&ird=1&alm=$alm><img src=..//imagenes/carrito.png  width=30 height=30 border=0><br>VER/FINALIZAR EL PEDIDO QUE ESTOY REALIZANDO</a>";
			echo "</td>";
			echo "<td align=center 33%>";
			echo "<a align=center title='VER MANUAL DEL USUARIO' href=manual_ped_tipo.pdf target='_blank'><img src=..//imagenes/pregunta.png  width=30 height=30 border=0><br>NECESITA AYUDA?</a>";
			echo "</td>";
			echo "<td align=center 34%>";
			echo "<a align=center title='VER PEDIDOS HECHOS ANTERIORMENTE' href=posxncoftip.php?$vag&op=3&alm=$alm&irdc=998><img src=..//imagenes/historial.png  width=30 height=30 border=0><br> VER HISTORIAL DE PEDIDOS REALIZADOS</a>";
			echo "</td>";
			echo "</table>";
            echo "</div>";
        echo "</div>";
		echo "<div id ='first'>";
            echo "<div id='above_first'>";
			$tmp1="<form name=form action=posxncoftip.php?$vag&op=$op&x=$x&d2=$d2&dx=$dx&d1=$d1&d3=$d3&d4=$d4&alm=$alm method=POST>";
			print $tmp1;
                echo "<br><br>";
				echo "<table width=70% border=1 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                         echo "<caption text-align=center style='font-size:1vw; height:2vw; padding:10px;'><b>$tit1</b></caption>";
					echo "<tr>";
						echo "<td width=50% align=center><font color=$co4a face=Helvetica>CATEGOR&Iacute;A ART&Iacute;CULO</font></td>";
						echo "<td width=50% align=center><font color=$co4a face=Helvetica>";
                                echo "<select name=d1 onchange=submit() autocomplete=on>";                                                           
                                    for($x=0;$x<=count($articulo);$x++)
                                        {
                                        if($d1==$x){$tm=" selected";}else{$tm="";}
                                        echo "<option value=".$x.$tm.">".$articulo[$x]."</option>";
                                        }
                                echo "</select>";
                        echo "</td>";
					echo "</tr>";
                    echo "<tr>";
                       if ($d1==1)
                            {
                            echo "<td width=50% align=center><font color=$co4a face=Helvetica># SECCI&Oacute;N</font></td>";
                            echo "<td width=50% align=center><font color=$co4a face=Helvetica>";
                                echo "<select name=d2 style='font-size:0.8vw;' onchange=submit() autocomplete=on>";
                                echo "<option value=''></option>";
                                if($rows>0)
                                    {
                                    
                                    for($y=0;$y<$rows;$y++)
                                        {
                                        $row= pg_fetch_array($res, $y, PGSQL_ASSOC);
                                        $d21=$row['f5'];
                                        if($d2==$d21){$tm=" selected";}else{$tm="";}
                                        echo "<option value=".$d21.$tm.">".$d21."</option>";
                                        }
                                    }
                            }
                        if ($d1==2)
                            {
                            echo "<td width=50% align=center><font color=$co4a face=Helvetica>TIPO TALLA</font></td>";
                            echo "<td width=50% align=center><font color=$co4a face=Helvetica>";
                                echo "<select name=d2 style='font-size:0.8vw;' onchange=submit() autocomplete=on>";
                                echo "<option value=''></option>";
                                if($rows>0)
                                    {
//                                     echo "<option value=".$d21.$tm.">".$d21."</option>";
                                    for($y=0;$y<$rows;$y++)
                                        {
                                        $row= pg_fetch_array($res, $y, PGSQL_ASSOC);
                                        $d21=$row['f3'];
                                        
                                        if($d2==$d21){$tm=" selected";}else{$tm="";}
                                        echo "<option value=".$d21.$tm.">".$d21."</option>";
                                        }
                                    }
                                echo "</select>";
                            }
                        if ($d1>=3 and $d1<=9)
                            {
                            echo "<td width=50% align=center><font color=$co4a face=Helvetica>CANTIDAD  (".$uni.")</font></td>";
                            echo "<td width=50% align=center><font color=$co4a face=Helvetica>";
                                echo "<input type=text name=d2 size=15 maxlength=10 value='$d2'></input>";
                            }
                            echo "</td>";
                    echo "</tr>";
                    
                    if ($z==1 or $z==2)
                        {
                            echo "<tr>";
                            if ($z==1)
                                {
                                    echo "<td width=50% align=center><font color=$co4a face=Helvetica>NOMBRE SECCI&Oacute;N</font></td>";
                                    echo "<td width=50% align=center><font color=$co4a face=Helvetica>$seccion</font></td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td width=50% align=center><font color=$co4a face=Helvetica>AVISO</font></td>";
                                    echo "<td width=50% align=center colspan=2 '><font color=$co4a face=Helvetica >";
                                        echo "<select name=d3 style='font-size:0.8vw;width:220px;' onchange=submit() autocomplete=on>";
                                        if($rows2>0)
                                            {                                                                                        
                                            
                                            echo "<option value=''></option>";

                                            for ($w=0;$w<$rows2;$w++)
                                                {
                                                $row2 = pg_fetch_array($res2, $w, PGSQL_ASSOC);
                                                $aviso=$row2['f4'];
                                                if($d3==$aviso){$tm=" selected";}else{$tm="";}
                                                echo "<option value='".$aviso."'$tm>".$aviso."</option>";
                                                }
                                            }
                                            echo "</select>";
                                        echo "</td>";
                                }
                            if ($z==2)
                                {
                                    echo "<td width=50% align=center><font color=$co4a face=Helvetica>N&Uacute;MERO TALLA</font></td>";
                                    echo "<td width=50% align=center><font color=$co4a face=Helvetica>";
                                        echo "<select name=d3 style='font-size:0.8vw;' onchange=submit() autocomplete=on>";                                                                                                      
                                            echo "<option value=''></option>";

                                            for ($w=0;$w<$rows3;$w++)
                                            {
                                            if($rows3>0)
                                                {
                                                $row3 = pg_fetch_array($res3, $w, PGSQL_ASSOC);
                                                $talla=$row3['f4'];
                                                   
                                                if($d3==$talla){$tm=" selected";}else{$tm="";}
                                                echo "<option value='".$talla."'$tm>".$talla."</option>";
                                                }
                                            }
                                        echo "</select>";
                                    echo "</td>";

                                }
                            echo "</tr>";                            
                        }
                echo "</table>";
            
            echo "<br>";
				echo "<table width=95% border=0 align=center>";
					echo "<tr>";
						echo "<td width=50% align=center>";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=INCLUIR> ";
							//echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
						echo "</td>";
					echo "</tr>";
				echo "</table>";
			echo "<br>";
			echo "<br>";
			echo "<br>";
        echo "</div>";
			
        echo "<div id='below_first'>";
            echo "<table border=1>";
                 echo "<caption text-align=center style='font-size:1vw; height:2vw; padding:10px;'><b>$tit6</b></caption>";
                  echo "<tr>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>CATEGOR&Iacute;A</font></th>";
                        echo "<th width=40% align=center><font color=$co4a face=Helvetica>ART&Iacute;CULO</font></th>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>CANTIDAD</font></th>";
                    echo "</tr>";
                    echo "<tr>";
                        if($rows5>0)
                        {
                        for($p=0;$p<$rows5;$p++)
                            {
                            $row5= pg_fetch_array($res5, $p, PGSQL_ASSOC);
                            $categoria=$row5['f2'];
                            if ($categoria==1){$cate='Aviso';}
                            if ($categoria==2){$cate='Talla';}
                            if ($categoria==3){$cate='Consumible Tipografia';}
                            $seccion2=$row5['f3'];
                            $articulo2=$row5['f4'];
                            $cantidad=$row5['f5'];
                            
                            if ($cate=='Aviso')
                            {
                            if ($seccion2/$seccion2==1)
                                {
                                $seccion2="Secci&oacute;n ".$seccion2."";
                                }
                            }
                            echo "<tr>";
                                echo "<td width=20% align=center><font color=$co4a face=Helvetica>$cate</font></td>";
                                echo "<td width=40% align=center><font color=$co4a face=Helvetica>".ucfirst(strtolower($articulo2))."</font></td>";
                                echo "<td width=20% align=center><font color=$co4a face=Helvetica>$cantidad</font></td>";
                            }
                        }
                    echo "</tr>";
			echo "</table>";
 		echo "</div>";
 		echo "</div>";
 		
        ?><script type="text/javascript">document.forma.d1.focus();</script><?
        echo "<div id='second'>";
        if ($d1==1)
            {
            echo "<table width=70%  align=center style='font-size:0.8vw;'>";
            echo "<tr>";
                if($rows1>0 and $rows2==0 and $rows4==0)
                    {
                    for ($k=0;$k<$rows1;$k++)
                        {
                        $row1= pg_fetch_array($res1, $k, PGSQL_ASSOC);
                        $sc=$row1['f1'];
                        $url_imagen.=".".$row1['f8'];//.. cuadno se corre en el servidor de la oficna||. en los alamcenes
                        $tit_aviso=$row1['f4'];
                        if (($k!=0) and ($k%3==0))
                            {
                            echo "</tr>"; 
                            echo "<tr>";
                            }
                        echo "<td>";
                        echo "<table width=33%  style='border-spacing:0px;'>";
                        echo "<tr>";
                        echo "<td colspan=2 style='text-align:center;'>";
                            echo "<font color=$co4a face=Helvetica >$tit_aviso</font>";
                        echo "</td>";
                        echo "</tr>";
                        echo "<tr>";
//                         echo "<td width=20% align=center><input type=hidden name=sc[] value='$sc[$k]'></input>";
                        echo "<td align=center><img src='$url_imagen' alt=Test width=250></td>";
                        echo "<td><input style='width:4em;height:2em;' type=number name=d4[$sc] min=0 max=999 value=0>";
                        echo "</td>";
                        echo "<tr>";
                        echo "</table>";
                        echo "<br><br>";
                        
                        $url_imagen='';  
                        }
                    
                    }
                if ($rows2>0 and $rows4==0)
                    {
                    for ($k=0;$k<$rows2;$k++)
                        {
                        $row2= pg_fetch_array($res2, $k, PGSQL_ASSOC);
                        $sc=$row2['f1'];
                        
                        $url_imagen.=".".$row2['f8'];//.. cuadno se corre en el servidor de la oficna||. en los alamcenes
                        $tit_aviso=$row2['f4'];
                        if (($k!=0) and ($k%3==0))
                            {
                            echo "</tr>"; 
                            echo "<tr>";
                            }
                        echo "<td>";
                        echo "<table width=33%  style='border-spacing:0px;'>";
                        echo "<tr>";
                        echo "<td colspan=2 style='text-align:center;'>";
                            echo "<font color=$co4a face=Helvetica >$tit_aviso</font>";
                        echo "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td align=center><img src='$url_imagen' alt=Test width=250></td>";
                        echo "<td><input style='width:4em;height:2em;' type=number name=d4[$sc] min=0 max=999 value=0>";
                        echo "</td>";
                        echo "<tr>";
                        echo "</table>";
                        echo "<br><br>";

                        $url_imagen='';  
                        }
                    }
                if ($rows4>0)
                    {
                    $url_imagen='';
                    
                        $row4= pg_fetch_array($res4, 0, PGSQL_ASSOC);
                        $sc=$row4['f1'];
                        
                        $url_imagen.=".".$row4['f8'];//.. cuadno se corre en el servidor de la oficna||. en los alamcenes
                        $tit_aviso=$row2['f4'];
                        echo "<td>";
                        echo "<table width=33%  style='border-spacing:0px;'>";
                        echo "<tr>";
                        echo "<td colspan=2 style='text-align:center;'>";
                            echo "<font color=$co4a face=Helvetica >$tit_aviso</font>";
                        echo "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td align=center><img src='$url_imagen' alt=Test width=250></td>";
                        echo "<td><input style='width:4em;height:2em;' type=number name=d4[$sc] min=0 max=999 value=0>";
                        echo "</td>";
                        echo "<tr>";
                        echo "</table>";
                        echo "<br><br>";

                        $url_imagen='';
                    $case=3;
                    }
            echo "</tr>";
            echo "</table>";
            }
        
        if ($d1==2)
            {
            echo "<table width=50% align=center style='font-size:0.8vw; border-spacing:10px;'>";
            echo "<tr>";
                if($rows1>0 and $rows3==0 and $rows4==0)
                    {
                    for ($k=0;$k<$rows1;$k++)
                        {
                        $row1= pg_fetch_array($res1, $k, PGSQL_ASSOC);
                        $stock=$row1['f6'];
                        if ($stock=='f'){}else{
                        $sc=$row1['f1'];
                        $url_imagen.=".".$row1['f5'];//.. cuadno se corre en el servidor de la oficna||. en los alamcenes
                        
                        if (($k!=0) and ($k%3==0))
                            {
                            echo "</tr>"; 
                            echo "<tr>";
                            }
                        
                        echo "<td>";
                        echo "<table width=33%  style='border-spacing:0px;'>";
                        echo "<tr>";
                       /* echo "<td colspan=2 style='text-align:center;'>";
                            echo "<font color=$co4a face=Helvetica >$tit_aviso</font>";
//                         echo "</td>";*/
                        echo "</tr>";
                        echo "<tr>";
//                         echo "<td width=20% align=center><input type=hidden name=sc[] value='$sc[$k]'></input>";
                        echo "<td align=center><img src='$url_imagen' alt=Test width=250></td>";
                        echo "<td><input style='width:4em;height:2em;' type=number name=d4[$sc] min=0 max=999 value=0>";
                        echo "</td>";
                        echo "<tr>";
                        echo "</table>";
                        echo "<br><br>";
                        
                        $url_imagen=''; 
                        
                        }
                        }
                    }
                if ($rows3>0 and $rows4==0)
                    {
                    for ($k=0;$k<$rows3;$k++)
                        {
                        $row3= pg_fetch_array($res3, $k, PGSQL_ASSOC);
                        $stock=$row1['f6'];
                        if ($stock=='f'){}else{
                        $sc=$row3['f1'];
                        $url_imagen.=".".$row3['f5'];//.. cuadno se corre en el servidor de la oficna||. en los alamcenes
                        
                        
                        if (($k!=0) and ($k%3==0))
                            {
                            echo "</tr>"; 
                            echo "<tr>";
                            }
                        echo "<td>";
                        echo "<table width=33%  style='border-spacing:0px;'>";
                        echo "<tr>";
                       /* echo "<td colspan=2 style='text-align:center;'>";
                            echo "<font color=$co4a face=Helvetica >$tit_aviso</font>";
//                         echo "</td>";*/
                        echo "</tr>";
                        echo "<tr>";
//                         echo "<td width=20% align=center><input type=hidden name=sc[] value='$sc[$k]'></input>";
                        echo "<td align=center><img src='$url_imagen' alt=Test width=250></td>";
                        echo "<td><input style='width:4em;height:2em;' type=number name=d4[$sc] min=0 max=999 value=0>";
                        echo "</td>";
                        echo "<tr>";
                        echo "</table>";
                        echo "<br><br>";
                        
                        $url_imagen=''; 
                        }
                        }
                    }
                if ($rows4>0)
                    {
                    $url_imagen='';
                    
                        $row4= pg_fetch_array($res4, 0, PGSQL_ASSOC);
                         $stock=$row1['f6'];
                        if ($stock=='f'){}else{
                        $sc=$row4['f1'];
                        $url_imagen.=".".$row4['f5'];//.. cuadno se corre en el servidor de la oficna||. en los alamcenes
                        
                        echo "<td>";
                        echo "<table width=33%  style='border-spacing:0px;'>";
                        echo "<tr>";
                       /* echo "<td colspan=2 style='text-align:center;'>";
                            echo "<font color=$co4a face=Helvetica >$tit_aviso</font>";
//                         echo "</td>";*/
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td align=center><img src='$url_imagen' alt=Test width=250></td>";
                        echo "<td><input style='width:4em;height:2em;' type=number name=d4[$sc] min=0 max=999 value=0>";
                        echo "</td>";
                        echo "<tr>";
                        echo "</table>";
                        echo "<br><br>";
                        $url_imagen=''; 
                        }
                        
                    }
            echo "</tr>";
            echo "</table>";
            }
        echo "</div>";
        echo "</form>";
//         echo "</form>";
//         echo "</div>";
        }
//         echo "</div>";
    if ($op==1 and $ird!=2 and $ird!='')//PEDIDO TEMPORAL REALIZADO POR EL ALMACÉN ANTES DE SER ENVIADO A TIPOGRAFÍA
        {
            echo "<div>";
            $tmp1="<form name=forma action=\"posxncoftip.php?$vag&op=$op&x=$x&d2=$d2&dx=$dx&sc=$sc&alm=$alm\" method=\"POST\">\n";
            
            print $tmp1;
            echo "<br>";
                echo "<table width=70% border=1 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit2</b></caption>";
                    echo "<tr>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>CATEGOR&Iacute;A</font></th>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>TIPO ART&Iacute;CULO</font></th>";
                        echo "<th width=40% align=center><font color=$co4a face=Helvetica>ART&Iacute;CULO</font></th>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>CANTIDAD</font></th>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>OPCIONES</font></th>";
                    echo "</tr>";
                    if($rows5>0)
                        {
                        for($p=0;$p<$rows5;$p++)
                            {
                            $row5= pg_fetch_array($res5, $p, PGSQL_ASSOC);
                            $sc=$row5['f1'];
                            $categoria=$row5['f2'];
                            if ($categoria==1){$cate='Aviso';}
                            if ($categoria==2){$cate='Talla';}
                            if ($categoria==3){$cate='Consumible Tipografia';}
                            $seccion2=$row5['f3'];
                            $articulo2=$row5['f4'];
                            $cantidad=$row5['f5'];
                            
                            if ($cate=='Aviso')
                            {
                            if ($seccion2/$seccion2==1)
                                {
                                $seccion2="Secci&oacute;n ".$seccion2."";
                                }
                            }
                            echo "<tr>";
                                echo "<td width=20% align=center><font color=$co4a face=Helvetica>$cate</font></td>";
                                echo "<td width=20% align=center><font color=$co4a face=Helvetica>$seccion2</font></td>";
                                echo "<td width=40% align=center><font color=$co4a face=Helvetica>".ucfirst(strtolower($articulo2))."</font></td>";
                                echo "<td width=20% align=center><font color=$co4a face=Helvetica>$cantidad</font></td>";
                                echo "<td align=center><a href=posxncoftip.php?$vag&op=$op&sc=$sc&ird=2 title='Permite editar la informaci&oacute;n de la solicitud'><img src=..//imagenes/edit.png WIDTH=16 HEIGHT=16 BORDER=0></a><a href=posxncoftip.php?$vag&sc=$sc&ird=3&op=$op&alm=$alm title='Permite eliminar la informaci&oacute;n de la solicitud'><img src=..//imagenes/borrar.png WIDTH=16 HEIGHT=16 BORDER=0></a></td>";
                            echo "</tr>";
                            }
                        }
                echo "</table>";
                echo "<br>";
                echo "<table width=30% border=0 align=center>";
                    echo "<tr>";
                        echo "<td width=50% align=center>";
                            echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=DESPACHAR>";
                        echo "</td>";
                            echo "<td width=50% align=center>";
                            echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SEGUIR_PIDIENDO>";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
            echo "<br>";
            echo "<br>";
            echo "<br>";
            echo "<br>";
            echo "<br>";
            echo "<br>";
            
            echo "<div  style='text-align:center;'>";
//                 echo "<a href=posxncoftip.php?$vag&op=3 title='Permite ver todos los pedidos realizados por el almacen'><img src=..//imagenes/historial.png  width=30 height=30 border=0><br>VER HISTORIAL PEDIDOS REALIZADOS</a>";
                echo "<br><br>";
                echo "<a align=center title='VER MANUAL DEL USUARIO' href=manual_ped_tipo.pdf target='_blank'><img src=..//imagenes/pregunta.png  width=30 height=30 border=0><br>NECESITA AYUDA?</a>";
        echo "</div>";
        echo "</div>";
        }
        
        
    if ($ird==2 and $op!=3)//ACTUALIZAR CANTIDADES DE UN ARTÍCULO DE UN PEDIDO EN ESPECÍFICO
        {
        echo "<div>";
            $tmp1="<form name=forma action=\"posxncoftip.php?$vag&op=$op&d10=$d10&bot=$bot&sc=$sc&uni=$unidad&ird=$ird&alm=$alm\" method=\"POST\">\n";
            print $tmp1;
                echo "<table width=70% border=1 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit2</b></caption>";
                    echo "<tr>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>CATEGOR&Iacute;A</font></th>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>SECCI&Oacute;N/OTROS</font></th>";
                        echo "<th width=40% align=center><font color=$co4a face=Helvetica>ART&Iacute;CULO</font></th>";
                        echo "<th width=20% align=center><font color=$co4a face=Helvetica>CANTIDAD</font></th>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td width=20% align=center><font color=$co4a face=Helvetica>$categoria</font></td>";
                        echo "<td width=20% align=center><font color=$co4a face=Helvetica>$seccion2</font></td>";
                        echo "<td width=40% align=center><font color=$co4a face=Helvetica>$articulo2</font></td>";
                        
                        echo "<td width=20% align=center><input type=text name=d10 size=15 maxlength=10 value='$d10'></input>
                        <input type=hidden name=sc value='$sc'></input>
                        <input type=hidden name=uni value='$unidad'></input></td>";
                    echo "</tr>";
                echo "</table>";
                echo "<br>";
                echo "<table width=95% border=0 align=center>";
                    echo "<tr>";
                        echo "<td width=50% align=center>";
                            echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACTUALIZAR>";
                            echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ATRAS> ";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</form>";
        echo "</div>";
        }

    
    if ($op==3)//VER LOS PEDIDOS REALIZADOS POR EL ALMACÉN
        {
        if (($ird!=1 and $ird!=2 and $ird!=3 and $ird!=4) or ($irdc==998 and $num_ped==''))
            {
            echo "<div>";
                $tmp1="<form name=forma action=posxncoftip.php?$vag&op=1&alm=$alm&irdc=$irdc method=POST>";
                print $tmp1;
                    echo "<table width=70% border=1 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                        echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit3</b></caption>";
                            echo "<tr>";
                                echo "<th width=20% align=center><font color=$co4a face=Helvetica>N&Uacute;MERO DEL PEDIDO</font></th>";
                                echo "<th width=20% align=center><font color=$co4a face=Helvetica>FECHA</font></th>";
                                echo "<th width=40% align=center><font color=$co4a face=Helvetica>ESTADO</font></th>";
                                echo "<th width=40% align=center><font color=$co4a face=Helvetica>ESTADO DEL PEDIDO EN ALMAC&Eacute;N</font></th>";
                            echo "</tr>";
                            if ($rows5>0)
                                {
                                for ($x=0;$x<$rows5;$x++)
                                    {
                                    $row5=pg_fetch_array($res5,$x,PGSQL_ASSOC);
                                    $num_ped=$row5['f1'];
                                    $fecha=$row5['f2'];
                                    $estado=$row5['f5'];
                                    switch ($estado)
                                        {
                                        case 0:
                                        $estado='Pendiente por despachar';
                                        $ind_e=0;
                                        break;
                                        
                                        case 1:
                                        $estado='Despachado por Tipograf&iacute;a';
                                        $ind_e=1;
                                        break;
                                        
                                        case 2:
                                        $estado='Recibido por el almac&eacute;n sin novedad';
                                        $ind_e=2;
                                        break;
                                        
                                        case 3:
                                        $estado='Recibido por el almac&eacute;n con novedades';
                                        $ind_e=3;
                                        break;
                                        }
                                    echo "<tr>";
                                        echo "<td width=20% align=center><font color=$co4a face=Helvetica><a href=posxncoftip.php?$vag&op=$op&ird=3&num_ped=$num_ped&alm=$alm&irdc=998 title='Ver pedido'>$num_ped</font></td>";
                                        echo "<td width=20% align=center><font color=$co4a face=Helvetica>$fecha</font></td>";
                                        echo "<td width=40% align=center><font color=$co4a face=Helvetica>$estado</font></td>";
                                        
                                    switch ($ind_e)
                                        {
                                        case 0:
                                        echo "<td align=center><a title='Pedido en revisi&oacute;n por tipograf&iacute;a'><img src=..//imagenes/reloj.png width=20 height=20 border=0></td>";
                                        break;
                                        
                                        case 1:
                                        echo "<td align=center><a href=posxncoftip.php?$vag&op=$op&ird=1&num_ped=$num_ped&alm=$alm&irdc=$irdc title='Enviado al almac&eacute;n y pendiente por ser recibido'><img src=..//imagenes/camion.png width=20 height=20 border=0></a></td>";
                                        break;
                                        
                                        case 2:
                                        echo "<td align=center><a title='Pedido recibido sin novedad'><img src=..//imagenes/confirma.png width=20 height=20 border=0></td>";
                                        break;
                                        
                                        case 3:
                                        echo "<td align=center><a href=posxncoftip.php?$vag&op=$op&ird=2&num_ped=$num_ped&alm=$alm title='Permite cambiar el estado a RECIBIDO SIN NOVEDAD'><img src=..//imagenes/novedad.png width=20 height=20 border=0></a></td>";
                                        break;
                                        }
                                    echo "</tr>";
                                    }
                                }
                    echo "</table>";
                    echo "<br>";
                        echo "<table width=95% border=0 align=center>";
                            echo "<tr>";
                                echo "<td width=50% align=center>";
                                    echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR> ";
                                echo "</td>";
                            echo "</tr>";
                        echo "</table>";
                echo "</form>";
            echo "</div>";
            }
        
        if (($ird==1 or $ird==2 or $ird==3 or $ird==4) and $num_ped>0)
            {
            echo "<div>";
                $tmp1="<form name=forma action=posxncoftip.php?$vag&op=$op&num_ped=$num_ped&csc=$csc&nov=$nov&ird=$ird&alm=$alm&irdc=$irdc method=POST>";
                print $tmp1;
                    echo "<table width=90% border=1 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                        if ($ird==3)
                            {
                            echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit4</b></caption>";
                            }
                        else
                            {
                            echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit5</b></caption>";
                            }
                        echo "<tr>";
                            echo "<th width=8% align=center><font color=$co4a face=Helvetica>CATEGOR&Iacute;A</font></th>";
                            echo "<th width=34% align=center><font color=$co4a face=Helvetica>DESCRIPCI&Oacute;N</font></th>";
                            echo "<th width=8% align=center><font color=$co4a face=Helvetica>CANTIDAD SOLICITADA</font></th>";
                            echo "<th width=15% align=center><font color=$co4a face=Helvetica>CANTIDAD ENVIADA POR TIPOGRAF&Iacute;A</font></th>";
                            echo "<th width=10% align=center><font color=$co4a face=Helvetica>NOVEDAD</font></th>";
                            echo "<th width=25% align=center><font color=$co4a face=Helvetica>NOTAS TIPOGRAFIA</font></th>";
                        echo "</tr>";
                        if ($rows6>0)
                            {
                            for($x=0;$x<$rows6;$x++)
                                {
                                $row6=pg_fetch_array($res6,$x,PGSQL_ASSOC);
                                $csc=$row6['f1'];
                                $categoria=$row6['f3'];
                                $n_art=$row6['f4'];
                                $cantidad=$row6['f5'];
                                $cantidad_desp=$row6['f6'];
                                $nov_ped=$row6['f7'];
                                $notas=$row6['f8'];
                                if ($nov_ped=='SN'){$nov_ped='Recibido en el almac&eacute;n sin novedad';}
                                if ($nov_ped=='Inc'){$nov_ped='Art&iacute;culo recibido en el almac&eacute;n incompleto';}
                                if ($nov_ped=='No'){$nov_ped='Art&iacute;culo no fue recibido en el almac&eacute;n';}
                                
                                switch($categoria)
                                    {
                                    case 1:
                                    $categoria='Aviso';
                                    $quep="select * from aviso_tipo where f1=$n_art";
                                    $resp=@pg_query($conectaped,$quep);
                                    $rowp=pg_fetch_array($resp,0,PGSQL_ASSOC);
                                    $des=$rowp['f4'];
                                    break;
                                    
                                    
                                    case 2:
                                    $categoria='Tallas';
                                    $quep="select * from talla_tipo where f1=$n_art";
                                    $resp=@pg_query($conectaped,$quep);
                                    $rowp=pg_fetch_array($resp,0,PGSQL_ASSOC);
                                    $des=$rowp['f3']." talla ".$rowp['f4'];
                                    break;
                                    
                                    
                                    case 3:
                                    $categoria='Consumible Tipografia';
                                    $quep="select * from otros_tipo where f1=$n_art";
                                    $resp=@pg_query($conectaped,$quep);
                                    $rowp=pg_fetch_array($resp,0,PGSQL_ASSOC);
                                    $des=$rowp['f5'];
                                    $unidad=$rowp['f6'];
                                    break;
                                    }
                                 
                                 echo "<tr>";
                                    echo "<td width=8% align=center><font color=$co4a face=Helvetica>                                                                
                                    <input type=hidden name=csc[$x] value='$csc'></input>
                                    $categoria</font></td>";
                                    echo "<td width=34% align=center><font color=$co4a face=Helvetica>$des</font></td>";
                                    echo "<td width=8% align=center><font color=$co4a face=Helvetica>$cantidad</font></td>";
                                    echo "<td width=15% align=center><font color=$co4a face=Helvetica>$cantidad_desp</font></td>";
                                    
                                    if ($ird==1 or $ird==2 or $ird==4)
                                        {
                                        echo "<td width=10% align=center><font color=$co4a face=Helvetica>";
                                        echo "<select name=nov[$x] autocomplete=on>";                                                           
                                            echo "<option value='SN'>Sin Novedad</option>";
                                            echo "<option value='No'>No lleg&oacute;</option>";
                                            echo "<option value='Inc'>Incompleto</option>";
                                        echo "</select>";
                                        } 
                                        else if ($ird==3)
                                        {
                                        echo "<td width=10% align=center><font color=$co4a face=Helvetica>$nov_ped</font>";
                                        }
                                    echo "</td>";
                                    echo "<td width=25% align=center><font color=$co4a face=Helvetica>$notas</font></td>";
                                    echo "</td>";
                                echo "</tr>";
                                }
                            }
                    echo "</table>";
                    echo "<br>";
                    echo "<table width=20% border=0 align=center>";
                        echo "<tr>";
                            echo "<td width=50% align=center>";
                            if ($ird!=3)
                                {
                                echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR>";
                                echo "</td>";
                                echo "<td width=50% align=center>";
                                }
                                echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=REGRESAR>";
                            echo "</td>";
                        echo "</tr>";
                    echo "</table>";
                echo "</form>";
            echo "</div>";
            }
        }
    

// include('footer.html');
        
?>
