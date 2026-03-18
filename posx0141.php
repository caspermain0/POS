<?
	include ('../pos/posx000a.php');

	$tit1=" DOCUMENTOS ";
	$vag="sid=$sid&mn=$mn&secm=$secm&sopc=$sopc&prg=141";

	include ('../pos/posx000b.php');
	
//	if(acceso($sopc,$c1))
//		{
		if($op>=1)
			{
			echo "<div id=contenido style='background-image: url(..//imagenes/fondo002.gif);'>";
				include('../pos/posx0141a.php');
			echo "</div>";
			}

//		}
//	else
//		{
//		echo "<div id=contenido>";
//			impdat("NO TIENE ACCESO A ESTA OPCION",2,1);
//		echo "</div>";
//		}
		
	include('../pos/posx0001.php');
?>
