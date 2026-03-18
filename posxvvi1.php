<?php
include('func.php');
include('genct001.php');
$sid=$_GET["sid"];
$t="IMPRIMIR VOLANTE DE VENTAS";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$alm=$_SESSION['alm'];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	impdat($t,5,0);
	$query = "SELECT * FROM pvct0002 WHERE NOT f7=1 ORDER BY f1";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	
	if($rows==0)
	{
		impdat("NO HAY NINGUN DIA PENDIENTE POR IMPRIMIR VOLANTE",5,1);
	}
	else
	{
	if (!$connection1)
       {
            $tmp1="<FORM ACTION=\"posxvvi2.php?sid=".$sid."\" method=\"POST\">";
            print $tmp1;
            ?>
            <FONT SIZE=3 FACE='LucidabRIGHT,serif' COLOR='GREY'><P ALIGN=CENTER>NO HAY CONEXI&Oacute;N CON LA OFICINA. NO OLVIDE ACTUALIZAR LA INFORMACI&Oacute;N DE LAS FACTURAS ANTES DE IMPRIMIR EL VOLANTE DE VENTAS.<BR></P></FONT>
            <TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
            <TR VALIGN=CENTER>
                <TD WIDTH=100% align=center>
                    <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
                    SELECCIONE EL DIA A IMPRIMIR :
                    </FONT>
                </TD>
            </TR>
            <TR VALIGN=CENTER>
                <TD WIDTH=100% align=center>
                    <SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
                    <?
            for ($i=0; $i<$rows; $i++)
            {
                $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
                $f2=$row['f1'];
                $tmp="<OPTION VALUE=".$f2." >".$f2;
                print $tmp;
            }
                ?>
                    </SELECT>
                </TD>
            </TR>
        </TABLE>
        <BR>
        <BR>
        <P ALIGN=CENTER>
        <INPUT TYPE="submit" value="ACEPTAR">
        </form>
        <BR>
        <BR>
        <BR>
        <BR>
        <BR>
        <BR>
        <?
        }
	else
        {
        $que="select * from cbcamfac where f16=$alm and f22 is null and f15=''";//EVALUA SI HAY FACTURAS PENDIENTES POR ACTUALZIACIÓN
        $res=@pg_query($connection1,$que);
        $rowscon=pg_num_rows($res);

        
        $que_dev="select * from cbdevfac where f16=$alm and f25=0 and f29 like 'ND%'";//EVALUA SI HAY FACTURAS PENDIENTES POR ACTUALZIACIÓN
        $res_dev=@pg_query($connection1,$que_dev);
        $rows_dev=pg_num_rows($res_dev);
        
    $rows_dev=0;
    
        $hora_cierre=date('H:m');

        if (($rowscon>0 or $rows_dev>0) and $hora_cierre>'18:30')//SI HAY FACTURAS-E PENDIENTES Y SE ACERCA LA HORA DE CIERRE 
            {
            echo "<FONT SIZE=3 FACE='LucidabRIGHT,serif' COLOR='GREY'><P ALIGN=CENTER>DEBE ACTUALIZAR LA INFORMACIÓN DE LAS FACTURAS ELECTRÓNICAS O NOTAS ELECTR&Oacute;NICAS QUE TIENE PENDIENTES PARA PODER IMPRIMIR EL VOLANTE DE VENTAS. <br>DIRIJASE A:<br> OfiOtros->Factura_Electronica->Solicitud (Si tiene facturas electrónicas pendientes) <br> OfiOtros->NOTA_ELECTRONICA->ACTUALIZACI&Oacute;N (Si tiene notas electrónicas pendientes)<br> PARA ACTUALIZAR LA INFORMACIÓN.</FONT></A></P>";
            //echo "<FONT SIZE=3 FACE='LucidabRIGHT,serif' COLOR='GREY'><P ALIGN=CENTER>DEBE ACTUALIZAR LA INFORMACIÓN DE LAS FACTURAS ELECTRÓNICAS QUE TIENE PENDIENTES PARA PODER IMPRIMIR EL VOLANTE DE VENTAS. <br>DIRIJASE A OfiOtros->Factura_Electronica->Solicitud O SIGA ESTE LINK <a href=posx0136.php?op=1&sid=$sid> ACTUALIZAR FACTURAS</a><br> PARA ACTUALIZAR LA INFORMACIÓN PENDIENTE.</FONT></A></P>";
            }
        else
            {
            $tmp1="<FORM ACTION=\"posxvvi2.php?sid=".$sid."\" method=\"POST\">";
                print $tmp1;
                ?>
                <TABLE WIDTH=40% BORDER=0 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
                <TR VALIGN=CENTER>
                    <TD WIDTH=100% align=center>
                        <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
                        SELECCIONE EL DIA A IMPRIMIR :
                        </FONT>
                    </TD>
                </TR>
                <TR VALIGN=CENTER>
                    <TD WIDTH=100% align=center>
                        <SELECT NAME="d1" STYLE="color: #000080; font-family: 'Bookman L (CE)', serif; font-size: 14pt">
                        <?
                for ($i=0; $i<$rows; $i++)
                {
                    $row = pg_fetch_array($result, $i, PGSQL_ASSOC);
                    $f2=$row['f1'];
                    $tmp="<OPTION VALUE=".$f2." >".$f2;
                    print $tmp;
                }
                    ?>
                        </SELECT>
                    </TD>
                </TR>
            </TABLE>
            <BR>
            <BR>
            <P ALIGN=CENTER>
            <INPUT TYPE="submit" value="ACEPTAR">
            </form>
            <BR>
            <BR>
            <BR>
            <BR>
            <BR>
            <BR>
            <?
            }
        }
	}
	pg_close($connection);
	pg_close($connection1);//conexión a DB con
}
include('footer.html');
function mes($t)
{
	$s=$t;
	if($t<10)
	{
		$s="0".$t;
	}
	return $s;
}
?>
