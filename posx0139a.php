<?
echo "<div id=contenido1 style='overflow:auto; font-size:1vw; padding-top:0.5vw; height: 20%;'>";
			
$tmp1="<form name=forma action=\"posx0139.php?$vag&op=1$vag1\" method=\"POST\">\n";
print $tmp1;
echo "<table width=95% border=0 align=center style='font-size:1vw; border-spacing:1px;'>";
    echo "<caption align=top style='font-size:1.2vw; height:2vw;'><b>$tit1</b></caption>";

    echo "<tr>";
    echo "<td width=50% align=right><font color=black face=Helvetica size=2># DOCUMENTO REGISTRADO:</font></td>";
    echo "<td width=50% align=left>";
        echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d1 size=20 maxlength=15 style='text-align:left' title='Numero de Identificacion (Cedula o Nit) sin digito de verificacion.' autocomplete=off value='$d1'>";
    echo "</td>";
    echo "</tr>";
echo "</table>";

echo "<table width=95% border=0 align=center class=tabla1>";
    echo "<tr>";
        echo "<td align=center>";
            echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=BUSCAR> ";
        echo "</td>";
    echo "</tr>";
echo "</table>";
echo "</form>";
?><script type="text/javascript">document.forma.d1.focus();</script><?
echo "</div>";

if ($op==1)
{
    echo "<div id=contenido2 style='overflow:auto; font-size:1vw; padding-top:0.5vw;'>";
    $tmp1="<form name=forma action=\"posx0139.php?$vag&op=1&vag1=$vag1\" method=\"POST\">\n";
    print $tmp1;
        echo "<table width=50% border=0 align=center>";
		    echo "<caption align=top style='font-size:1.2vw; height:2vw;'><b>$tit2</b></caption>";

            echo "<tr>";
            echo "<input type=hidden name=apuntador value=$apuntador>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>TIPO DOCUMENTO: </b></font></td>";
                echo "<td width=50% align=left><font color=$co4a face=Helvetica size=1>";
                    $que1 = "select * from prv00011 order by f2";
                    $res1 = pg_query($connection0, $que1);
                    $rows1= @pg_num_rows($res1);
                    if($rows1>0)
                        {
                        echo "<select name=d11>";
                          for($i=0;$i<$rows1;$i++)
                                {
                                $row1= pg_fetch_array($res1, $i, PGSQL_ASSOC);
                                $rg = $row1['f2'];
                                $des= substr($row1['f3'],0,50);
                                $tm="";
                                if(($d11==0 and $rg==13) or ($d11>0 and $d11==$rg)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$rg." - ".$des;
                                } 
                        echo "</select>";
                        }
                echo "</td>";
            echo "</tr>";
            echo "<tr><td><br></td></tr>";
            echo "<tr>";
            if ($op==1 and $ind==1){$d1='';}
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>N&Uacute;MERO DOCUMENTO: </b></font></td>";
                echo "<td width=50% ><input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d1 size=15 maxlength=20 style='text-align:left' title='Numero de Identificacion (Cedula o Nit) sin digito de verificacion.' autocomplete=off value='$d1'></td>";
            echo "</tr>";
            echo "<tr><td><br></td></tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>NOMBRE COMPLETO/RAZON SOCIAL: </b></font></td>";
                echo "<td width=50% align=left ><input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d3 size=50 maxlength=100 style='text-align:left' title='Nombre del cliente sin acentos, caracteres especiales y/o signos de puntuacion' autocomplete=off value='$d3'></td>";
            echo "</tr>";
            echo "<tr><td><br></td></tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>CORREO ELECTR&Oacute;NICO: </b></font></td>";
                echo "<td width=50% align=left ><input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d4 size=30 maxlength=50 style='text-align:left' title='Correo electronico sin espacios' autocomplete=off value='$d4'></td>";
            echo "</tr>";
            echo "<tr><td><br></td></tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>PA&Iacute;S: </b></font></td>";
                echo "<td width=50% align=left>";
                    
                    $que = "select * from pgr00000 order by f2";
                    $res = pg_query($connection2, $que);
                    $rows= @pg_num_rows($res);
                    if($rows>0)
                        {
                        echo "<select name=d5 onKeyDown=A(event,this.form.d6) onchange=submit()>";
                            for($i=0;$i<$rows;$i++)
                                {
                                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                                $rg = $row['f1'];
                                $des= $row['f2'];
                                $tm="";
                                if(($d5==0 and $rg==169) or ($d5>0 and $rg==$d5)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$des;
                                }
                        echo "</select>";
                        }
                    echo "</select>";
                echo "</td>";
            echo "</tr>";
        if ($d5==169)
            {
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>DEPARTAMENTO: </b></font></td>";
                echo "<td width=50% align=left>";
                    echo "<select name=d6 onKeyDown=A(event,this.form.d7) onchange=submit()>";
                    if($d5>0)
                            {
                            $que = "select * from pgr00001 where f2=$d5 order by f4";
                            $res = pg_query($connection2, $que);
                            $rows= @pg_num_rows($res);
                            for($i=0;$i<$rows;$i++)
                                {
                                $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                                $rg = $row['f1'];
                                $des= $row['f4'];
                                $tm="";
                                if(($d6==0 and $rg==23) or ($d6>0 and $rg==$d6)){$tm=" selected";}
                                echo "<option value=".$rg.$tm.">".$des."</option>";
                                }
                            }
                    echo "</select>";
                echo "</td>";
            echo "</tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>CIUDAD/MUNICIPIO: </b></font></td>";
                echo "<td width=50% align=left>";
                    echo "<select name=d7>";
                    if($d5>0 and $d6>0)
                        {
                        $que = "select * from pgr00002 where f2=$d6 order by f4";
                        $res = pg_query($connection2, $que);
                        $rows= @pg_num_rows($res);
                        for($i=0;$i<$rows;$i++)
                            {
                            $row= pg_fetch_array($res, $i, PGSQL_ASSOC);
                            $rg = $row['f1'];
                            $des= $row['f4'];
                            $tm="";
                            if(($d7==0 and $rg==256) or ($d7>0 and $rg==$d7)){$tm=" selected";}
                            echo "<option value=".$rg.$tm.">".$des."</option>";
                            }
                        }
                    echo "</select>";
                echo "</td>";
            echo "</tr>";
            }
            echo "<tr><td><br></td></tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>DIRECCI&Oacute;N: </b></font></td>";
                echo "<td width=50% align=left><input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d8 size=25 maxlength=50 style='text-align:left' title='Direccion del cliente sin caracteres especiales --Ej. CRA 13A 50 20--' autocomplete=off value='$d8'></td>";
            echo "</tr>";
            echo "<tr><td><br></td></tr>";
            echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>TEL&Eacute;FONO: </b></font></td>";
                echo "<td width=50% align=left ><input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=text name=d9 size=10 maxlength=15 style='text-align:left' title='Telefono sin caracteres especiales' autocomplete=off value='$d9'></td>";
            echo "</tr>";
            $que="select * from prv00012 where f3='$d1'";
            $res=pg_query($connection0,$que);
            $rows=pg_num_rows($res);
            if ($rows>0)
                {
                    $row=pg_fetch_array($res,0,PGSQL_ASSOC);
                    $retencion=$row['f16'];
                    if ($retencion=='t'){$tmr='checked';}
                    if ($retencion=='f'){$tmr0='checked';}
                }
           /* echo "<tr>";
                echo "<td width=50% align=right><font color=$co4a face=Helvetica size=2><b>CALCULA RETENCI&Oacute;N?: </b></font></td>";
                echo "<td width=50% align=left><input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=radio name=d10 size=25 style='text-align:left' autocomplete=off value=1 $tmr>Sí";
                echo "<input onfocus=cambiarColor(this) onBlur=defectoColor(this) type=radio name=d10 size=25 style='text-align:left' autocomplete=off value=0 $tmr0>No</td>";
            echo "</tr>";*/
        echo "</table>";
        echo "<br><br><br>";
        echo "<table width=95% border=0 align=center class=tabla1>";
            echo "<tr>";
                echo "<td align=center>";
                    echo "<input type=submit name=bot class=boton1 style='font-size:0.7vw;' value=ACTUALIZAR>";
                echo "</td>";
            echo "</tr>";
        echo "</table>";
    
    echo "</form>";
    echo "</div>";
}

?>
