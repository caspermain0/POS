<?
$sid=$_GET["sid"];
session_id($sid);
session_start();
$c1=$_SESSION["c1"]; // codigo empleado
$c2=$_SESSION["c2"]; // nombre empleado 

include ('../pos/funcion.php');
$op  =recogeDato('op');

$menu=array("CONSULTAS","ACTUALIZACION","POS","VENTAS_DISTANCIA","FACTURA_ELECTRONICA","NOTA_ELECTRONICA");
$i=0;
$j=0;
$tm1[$i][$j]="<a href=\"../pos/posx0141.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"http://ss01.almacenesonly.com/intranet/cntr0000.php\"TARGET=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"http://ss01.almacenesonly.com/intranet/cntr0004.php\"TARGET=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"http://ss01.almacenesonly.com/intranet/cntr0006.php\"TARGET=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"http://ss01.almacenesonly.com/intranet/cntr0008.php\"TARGET=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"../pos/posx0135.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"http://ss01.almacenesonly.com/intranet/cntr0040.php?op=0\"TARGET=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"http://ss01.almacenesonly.com/intranet/cntr0013.php?op=1&sid=".$sid."\"TARGET=\"central\">";$j++;
$tm2[$i]=array("DOCUMENTOS","Traslados","Cambios de Precios","Inv Detallados","Inv Consolidados","MERCANCIA_EN_BODEGA","Referencias","CLIENTES_CODIFICADOS");
$i++;
$j=0;
$tm1[$i][$j]="<a href=\"../pos/posx0139.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
//$tm1[$i][$j]="<a href=\"../pos/posx0139_ret.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm2[$i]=array("INFO_CLIENTES");
$i++;
$j=0;
$tm1[$i][$j]="<a href=\"../pos/posx0131.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"../pos/posx0132.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm2[$i]=array("CONS_RESOLUCIONES","ACT_RESOLUCIONES");
$i++;
$j=0;
$tm1[$i][$j]="<a href=\"../pos/posx0133.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"../pos/posx0134.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm2[$i]=array("SOLICITUDES","ACTUALIZA_SOLICITUD");

// FACTURA ELECTRONICA
$i++;
$j=0;
$tm1[$i][$j]="<a href=\"../pos/posx0137.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"../pos/posx0136.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm1[$i][$j]="<a href=\"../pos/posx0138.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
//$tm1[$i][$j]="<a href=\"../pos/posx0136_ret.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm2[$i]=array("CONSULTA","SOLICITUD","...");

// NOTA ELECTRONICA
$i++;
$j=0;
$tm1[$i][$j]="<a href=\"../pos/posx0140.php?op=1&sid=".$sid."\" target=\"central\">";$j++;
$tm2[$i]=array("ACTUALIZACION");
?>
<HTML>
	<HEAD>
	<TITLE>SISTEMA ONLY</TITLE>
</HEAD>
<BODY BGCOLOR="white" marginwidth="0" marginheight="0" topmargin="0" leftmargin="0">
<BR>
	<?
	for($i=0;$i<count($menu);$i++)
	{
	?>
	<TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=0 >
		<TR>
			<TH WIDTH=100% VALIGN=TOP BGCOLOR=#424672 >
				<P ALIGN=CENTER>
				<?echo "<a href=\"barltofi.php?sid=".$sid."&op=".$i."\">";?>
				<FONT FACE=Helvetica SIZE=2 COLOR=WHITE>
				<?print $menu[$i];?>
				</FONT></A></P>
			</TH>
		</TR>
		<?
		if($i==$op)
		{
			for($j=0;$j<count($tm1[$i]);$j++)
			{
			?>
			<TR>
				<TD VALIGN=TOP>
					<P ALIGN=LEFT>
					<?print $tm1[$i][$j]?>
					<FONT FACE=Helvetica SIZE=2 COLOR=BLACK>
					<?print $tm2[$i][$j]?>
					</a></FONT></P>
				</TD>
			</TR>
			<?
			}
		}
		?>	
	</TABLE>
	<BR>
	<?
	}
	?>
</BODY>
</HTML>
