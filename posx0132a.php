<?
	if($op==1)
		{
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			
			$tmp1="<form name=forma action=\"../pos/posx0132.php?$vag&op=$op&dx=$dx\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ALMACEN </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>".$nalm."</font></td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>CAJA # </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d2 style='text-align:right; font-size:0.85vw;' size=10 maxlength=2 value='$d2' title='Numero de Caja para actualizar Resolucion' autocomplete=off >".$error_d2;
						echo "</td>";
					echo "<tr>";
                    echo "<tr>";
                        echo "<td width=50% align=right><font color=$co4a face=Helvetica>TIPO DE ACTUALIZACION </font></td>";
                        echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
                            echo "<select name=d10 style='font-size:0.8vw;' onchange=submit()>";
                                for($i=1;$i<=2;$i++)
                                    {
                                    if($i==1){$des="MODIFICA CONTENIDO RESOLUCION EXISTENTE";}
                                    if($i==2){$des="NUEVA RESOLUCION SOBRE ESTA CAJA";}
                                    $tm="";
                                    if(($d10==0 and $i==2) or ($d10>0 and $d10==$i)){$tm=" selected";}
                                    echo "<option value=".$i.$tm.">".$des;
                                    }
                            echo "</select>";
                        echo "</td>";
                    echo "<tr>";
					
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
			?><script type="text/javascript">document.forma.d2.focus();</script><?
		echo "</div>";
		}

	if($op==2)
		{
		echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
			
			$tmp1="<form name=forma action=\"../pos/posx0132.php?$vag&op=$op&d1=$d1&d2=$d2&d10=$d10&dx=$dx\" method=\"POST\">\n";
			print $tmp1;
				echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:1px;'>";
                    echo "<caption align=top style='font-size:1vw; height:2vw;'><b>$tit1</b></caption>";

					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ALMACEN </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica><b>".$d1."</b></font></td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>CAJA </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica><b>".$d2."</b></font></td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>TIPO DE ACTUALIZACION </font></td>";
                        if($d10==1){$des="MODIFICA CONTENIDO RESOLUCION EXISTENTE";}
                        if($d10==2){$des="NUEVA RESOLUCION SOBRE ESTA CAJA/ALMACEN";}
						echo "<td width=50% align=left><font color=$co4a face=Helvetica><b>".$des."</b></font></td>";
					echo "</tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>NUMERO DE FORMULARIO RESOLUCION </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d3 style='text-align:right; font-size:0.85vw;' size=20 maxlength=25 value='$d3' title='Numero del Formulario de la Resolucion Expedido por la DIAN' autocomplete=off >".$error_d3;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>FECHA RESOLUCION (AAAAmmDD)</font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) name=d4 size=10 maxlength=8 value='$d4' title='Fecha Formalizacion de la Resolucion expedida por la DIAN' autocomplete=off>".$error_d4;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>PREFIJO </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) name=d5 style='text-align:left; font-size:0.85vw;' size=10 maxlength=3 value='$d5' title='Prefijo utilizado para la facturacion (Letra - segun almacen + Numero de caja de dos digitos. Ejemplo Only 1 Caja 6 = A06' autocomplete=off >".$error_d5;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>DESDE EL NUMERO </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d6 style='text-align:right; font-size:0.85vw;' size=10 maxlength=8 value='$d6' title='Numero de Consecutivo Inicial para el Almacen y la Caja especificada' autocomplete=off >".$error_d6;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>HASTA EL NUMERO </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d7 style='text-align:right; font-size:0.85vw;' size=10 maxlength=8 value='$d7' title='Numero de Consecutivo Final para el Almacen y la Caja especificada' autocomplete=off >".$error_d7;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>VIGENCIA (MESES) </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingnum(this) name=d8 style='text-align:right; font-size:0.85vw;' size=10 maxlength=2 value='$d8' title='Numero de meses en que estara vigente la presente Resolucion' autocomplete=off >".$error_d8;
						echo "</td>";
					echo "<tr>";
					echo "<tr>";
						echo "<td width=50% align=right><font color=$co4a face=Helvetica>ESTABLECIMIENTO </font></td>";
						echo "<td width=50% align=left><font color=$co4a face=Helvetica>";
							echo "<input type=text onfocus=cambiarColor(this) onBlur=defectoColor(this) onKeypress=ingalf(this) name=d9 style='text-align:left; font-size:0.85vw;' size=30 maxlength=40 value='$d9' title='Establecimiento en donde actuara esta Resolucion' autocomplete=off >".$error_d9;
						echo "</td>";
					echo "<tr>";

				echo "<table width=95% border=0 align=center>";
					echo "<tr>";
						echo "<td width=50% align=center>";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACEPTAR> ";
							echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=SALIR>";
						echo "</td>";
					echo "</tr>";
				echo "</table>";
			echo "</form>";
			?><script type="text/javascript">document.forma.d3.focus();</script><?
		echo "</div>";
		}
		
	// mensajes
	if($op==99){impdat1($tit2,$tit);}
	?>
