<?php
include('func.php');
$sid=$_GET["sid"];
$t="PAGOS A PROVEEDORES PENDIENTES";
session_id($sid);
session_start();
$c3=$_SESSION["c3"];
$user=user($c3);
$connection = @pg_connect ("host=$hdb dbname=$dbn user=$user password=$pass");
vinculos($t);
?>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
<BR>
<?
if(!$connection)
{
	impdat("NO HAY CONEXION A LA BASE DE DATOS POR FAVOR SALGA Y VUELVA A INGRESAR",5,1);
}
else
{
	impdat($t,5,0);
	$tmes=date("m",time())-1;
	$tano=date("Y",time());
	if($tmes==0)
	{
		$tmes=12;
		$tano=$tano-1;
	}
	$fec=$tano."-".$tmes."-23";
	$query = "SELECT * FROM pvcv0002 WHERE NOT f6=0 AND f5>='$fec' ORDER BY f5";
	$result = pg_query($connection, $query) or die("No tiene acceso a borrar esta informacion");
	$rows = pg_num_rows($result);
	if($rows==0)
	{
		impdat("NO HAY NINGUN PAGO PENDIENTE",5,1);
	}
	else
	{
		$g=0;
		impdat("HAGA CLICK SOBRE EL VALE SI QUIERE CAMBIAR LA FECHA",4,1);
		?>
		<TABLE WIDTH=90% BORDER=1 BORDERCOLOR="#000000" CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR VALIGN=TOP bgcolor=#91cfff>
				<TH WIDTH=15% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					FECHA PAGO
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					No. VALE
					</FONT>
				</TH>
				<TH WIDTH=25% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					PROVEEDOR
					</FONT>
				</TH>
				<TH WIDTH=10% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					T. PAGO
					</FONT>
				</TH>
				<TH WIDTH=18% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					VALOR
					</FONT>
				</TH>
				<TH WIDTH=18% align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					SALDO PENDIENTE
					</FONT>
				</TH>
        <TH WIDTH=4% align=CENTER>
          <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
          
          </FONT>
        </TH>    
			</TR>
		<?
		$g=1;
		for ($i=0; $i<$rows; $i++)
		{
			$row = pg_fetch_array($result, $i, PGSQL_ASSOC);
			$tm1="<A HREF=\"posxprf1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"principal\">";
			cambcol($g);
			$g=($g==1)?0:1;
			?>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f5'];?>
          </A></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f2'];?>
					</A></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f3'];?>
					</A></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo $row['f7'];?>
					</A></FONT>
				</TD>
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?echo $tm1;
					echo "$ ".number_format($row['f4'],2);?>
					</A></FONT>
				</TD>
        <TD align=CENTER>
          <FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
          <?echo $tm1;
          echo "$ ".number_format($row['f6'],2);?>
          </A></FONT>
        </TD>    
				<TD align=CENTER>
					<FONT COLOR="#555555" FACE="Lucidabright, serif" SIZE=4>
					<?
          $tm1="<A HREF=\"posxpre1.php?sid=".$sid."&d1=".$row['f1']."\" TARGET=\"principal\">";
          echo $tm1;
					?><IMG SRC="imagenes/editdelete.png" NAME="Imagen4" ALIGN=BOTTOM WIDTH=16 HEIGHT=16 BORDER=0>
					</A></FONT>
				</TD>
            
          
			</TR>
			<?
		}?>
		</TABLE>
		<BR>
		<BR>
		<BR>
		<?
		$tmp1="<FORM ACTION=\"posxpri1.php?sid=".$sid."\" method=\"POST\">";
		print $tmp1;?>
		<P ALIGN=CENTER>
		<INPUT TYPE="submit" value="IMPRIMIR"></P>
		</form><?
	}
	pg_close($connection);
}
include('footer.html');
function cambcol($g)
{
	
	if($g==1)
	{
		echo "<TR VALIGN=TOP BGCOLOR=#FFFFFF>";
	}else{
		echo "<TR VALIGN=TOP BGCOLOR=#D4D4D4>";
	}
}
?>
