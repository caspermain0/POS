<?
	include('func.php');
	$sid=$_GET["sid"];
	session_id($sid);
	session_start();
	$c1=$_SESSION["c1"];
	$c2=$_SESSION["c2"];
	$user=user($c1);

	$tit=" ".$c2.", usted esta trabajando en el m&oacute;dulo de Oficina Otros, por favor selecione una opci&oacute;n ";

?>
<html>
	<head>
		<title>SISTEMA ONLY</title>
	</head>
	<body>
		<br><br>
		<TABLE WIDTH=60% BORDER=0 BORDERCOLOR=white CELLPADDING=2 CELLSPACING=0 ALIGN=CENTER>
			<TR>
				<TD align=CENTER>
				<?
				echo "<marquee style='border:BLACK 1px SOLID' scrollamount=3><b>$tit</b></marquee>";
				?>
				</TD>
			</TR>
		</TABLE>
	</body>
</html>
