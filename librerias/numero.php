<?php
$numero=$_REQUEST["_numero_img"];
if(is_numeric($numero) && $numero > 0){
	include "libgraf/jpgraph.php";
	include "libgraf/jpgraph_canvas.php";
	$g = new CanvasGraph(50,50,'auto');
	$g->SetMargin(1,2,1,2);
	$g->SetMarginColor("black");
	$g->InitFrame();
	$t = new Text($numero,24,25);
	$t->SetFont(FF_ARIAL,FS_BOLD,17);
	$t->Align('center','center');
	$t->ParagraphAlign('center');
	$t->Stroke($g->img);
	$g->Stroke();
}	
?>