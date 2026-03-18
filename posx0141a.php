<?
    // titulo
    echo "<div id=contenido1 style='width:100%; height:9%; overflow:auto; font-size:1vw; float:left; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
        echo "<table width=95% border=0 align=center style='font-size:0.8vw; border-spacing:20px;'>";
            echo "<tr>";
                echo "<td align=center><font color=$co4a face=Helvetica><b>".$tit1."</b></font></td>";
            echo "</tr>";
        echo "</table>";
    echo "</div>";
        
    // contenido general
    echo "<div id=contenido1 style='width:100%; height:80%; overflow:auto; font-size:1vw; float:left; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
        
        // linea 1
        echo "<div id=contenido1 style='width:99.9%; height:20%; overflow:hidden; font-size:1vw; float:left; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
            echo "<div id=contenido1 style='width:25%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                $doc="<img src=..//imagenes/CamCio.png alt=CamCio width=98%>";
                echo "<a href=\"../pos/archivos/CamCio.pdf?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
            echo "<div id=contenido1 style='width:25%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                $doc="<img src=..//imagenes/RutOnly.png alt=CamCio width=98%>";
                echo "<a href=\"../pos/archivos/RutOnly.pdf?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
            echo "<div id=contenido1 style='width:25%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                $doc="<img src=..//imagenes/ResGraCo.png alt=CamCio width=98%>";
                echo "<a href=\"../pos/archivos/ResGraCo.pdf?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
            echo "<div id=contenido1 style='width:24%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                $doc="<img src=..//imagenes/FactElec.png alt=Habeas width=98%>";
                echo "<a href=\"../pos/archivos/FactElec.pdf?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
        echo "</div>";
        
        // linea 2
        echo "<div id=contenido1 style='width:99.9%; height:20%; overflow:hidden; font-size:1vw; float:left; border:none;'>";
            echo "<div id=contenido1 style='width:25%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                $doc="<img src=..//imagenes/ResTique.png alt=CamCio width=98%>";
                echo "<a href=\"../pos/archivos/ResTique.pdf?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
            echo "<div id=contenido1 style='width:25%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                $doc="<img src=..//imagenes/BolsasPl.png alt=Habeas width=98%>";
                echo "<a href=\"../pos/archivos/BolsasPl.pdf?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
            echo "<div id=contenido1 style='width:25%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
                //$doc="<img src=..//imagenes/FactElec.png alt=Habeas width=98%>";
                //echo "<a href=\"../pos/archivos/pdf00017.php?$vag&op=1\" target=_blank>$doc</a>";
            echo "</div>";
            echo "<div id=contenido1 style='width:24%; height:98%; overflow:auto; font-size:1vw; float:left; padding-top:0.3vw; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
            echo "</div>";
        echo "</div>";
        
        // linea 3
        echo "<div id=contenido1 style='width:99.9%; height:20%; overflow:hidden; font-size:1vw; float:left; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
        
        echo "</div>";
        
        // linea 4
        echo "<div id=contenido1 style='width:99.9%; height:20%; overflow:hidden; font-size:1vw; float:left; border:none; background-image: url(..//imagenes/fondo002.gif);'>";
        
        echo "</div>";
        
    echo "</div>";
    
    // botones
    echo "<div id=contenido1 style='overflow:hidden; font-size:1vw; float:center; width:99.9%; height:9%; background-image:none; border:none;''>";
        $tmp1="<form name=forma action=\"../pos/posx0000.php?$vag\" method=\"POST\">\n";
        print $tmp1;
            echo "<table width=100% align=center class=tabla1 style='font-size:1vw;'>";
                echo "<tr>";
                    echo "<td align=center style='font-size:0.8vw;'>";
                    echo "<font color=black face=Helvetica><b>";
                        echo "<input type=submit name=bot class=boton4 style='font-size: 0.8vw; height: 3vw; font-weight:bold;' value=SALIR> ";
                    echo "</b></font>";
                    echo "</td>";
                echo "</tr>";
            echo "</table>";
        echo "</form>";
    echo "</div>";
?>
