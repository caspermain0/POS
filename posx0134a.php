                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             <?
    if($op==1)
        {
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			
			$tmp1="<form name=forma action=\"../pos/posx0134.php?$vag&op=$op&dx=$dx\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica><b>ITEM A ACTUALIZAR </b></font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d1 style='text-align:right; font-size:0.85vw;' size=10 maxlength=6 value='$d1' title='Numero de Item a actualizar' autocomplete=off >".$error_d1;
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
	
    // actualizar informacion
    if($op==2)
        {
		echo "<div id=contenido1 style='height:80%; overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
    
            $tmp1="<form name=forma action=../pos/posx0134.php?$vag&op=$op&dx=$dx".$vag1." method=\"POST\">\n";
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
        
        // div inferior - pie de pantalla
        echo "<div id=contenido1 style='overflow:hidden; font-size:1vw; float:center; width:99.9%; height:9%; background-image:none; border:none;''>";
            echo "<table width=100% align=center class=tabla1 style='font-size:1vw;'>";
                echo "<tr>";
                    echo "<td align=center style='font-size:0.8vw;'>";
                    echo "<font color=black face=Helvetica><b>";
                        $tm0="";$tm1="";$tm3="";
                        $tm0="<a href=../pos/posx0134.php?$vag&op=8&dx=$d1".$vag1." title='Marcar como compra declinada o rechazada'><img src=imagenes/borrar.png WIDTH=36 HEIGHT=36 BORDER=0></a>";
                        $tm1="<a href=../pos/posx0134.php?$vag&op=9&dx=$d1".$vag1." title='Compra exitosa'><img src=imagenes/confirma.png WIDTH=36 HEIGHT=36 BORDER=0></a>";
                        $tm3="<a href=../pos/posx0134.php?$vag&op=10&dx=$d1".$vag1." title='Envia mensaje al correo para confirmacion de datos'><img src=imagenes/email1.gif width=36 height=36 border=0></a>";
                        echo $tm0." ".$tm1." ".$tm3;
                    echo "</b></font>";
                    echo "</td>";
                echo "</tr>";
            echo "</table>";
        echo "</div>";
        }
        
	// mensajes
	if($op==99){impdat1($tit1,$tit);}
        
?>
