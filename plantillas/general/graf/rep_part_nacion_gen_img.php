<?php
require ("../../../librerias/expira.onpe");
include ("../../../librerias/libgraf/jpgraph.php");
include ("../../../librerias/libgraf/jpgraph_pie.php");
include ("../../../librerias/libgraf/jpgraph_pie3d.php");

if($_REQUEST["_tot_participacion"]==0 && $_REQUEST["_tot_ausentismo"]==0){
	exit;	
}
$data = array($_REQUEST["_tot_participacion"],$_REQUEST["_tot_ausentismo"]);
$graph = new PieGraph(700,340,"auto");
$graph->SetShadow();
$p1 = new PiePlot3D($data);
$p1->SetCenter(0.37);
$p1->SetSize(0.35);
$p1->SetShadow();
$p1->SetLegends(array('PARTICIPACION','AUSENTISMO'));
$p1->value->SetFont(FF_ARIAL,FS_BOLD,16);
$p1->value->SetFormat('%01.3f%%');
$p1->SetHeight(20); 
$p1->ExplodeAll(); 
$p1->SetShadow(); 
$p1->SetSliceColors(array('#007FFF','goldenrod2','#80FFFF','chartreuse1')); 
$graph->legend->SetFont(FF_ARIAL,FS_BOLD,11); 
$graph->Add($p1);
$graph->Stroke();
?>


