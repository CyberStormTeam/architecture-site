<?php
function pt($q,$dy=0){return round($q[0],1).','.round($q[1]-$dy,1);}
function win($x,$y,$w,$h,$dir){$s='';$a=.87;
 for($f=0;$f<floor(($h-6)/16);$f++)for($k=0;$k<floor(($w-6)/14);$k++){
  $t=6+$k*14;$dy=8+$f*16;$u=$t+7;
  $P=[$x+$dir*$t*$a,$y-$t*.5-$dy];$Q=[$x+$dir*$u*$a,$y-$u*.5-$dy];
  $s.="<polygon points='".pt($P).' '.pt($Q).' '.pt($Q,-8).' '.pt($P,-8)."' fill='#f6e7b4' opacity='".($dir>0?.9:.7)."'/>";}
 return $s;}
function box($x,$y,$w,$d,$h,$c){
 $a=.87;$P=[$x,$y];$R=[$x+$w*$a,$y-$w*.5];$L=[$x-$d*$a,$y-$d*.5];$B=[$x+($w-$d)*$a,$y-($w+$d)*.5];
 $s="<polygon points='".pt($P).' '.pt($L).' '.pt($L,$h).' '.pt($P,$h)."' fill='$c[1]'/>";
 $s.="<polygon points='".pt($P).' '.pt($R).' '.pt($R,$h).' '.pt($P,$h)."' fill='$c[2]'/>";
 $s.="<polygon points='".pt($P,$h).' '.pt($R,$h).' '.pt($B,$h).' '.pt($L,$h)."' fill='$c[0]' stroke='#fff3' stroke-width='.6'/>";
 return $s.win($x,$y,$w,$h,1).win($x,$y,$d,$h,-1);}
function tree($x,$y){return "<rect x='".($x-1.5)."' y='".($y-10)."' width='3' height='10' fill='#6b5a3e'/><circle cx='$x' cy='".($y-17)."' r='9' fill='#5f8a5a'/>";}
function pal($i){$p=[['#f4efe4','#cfc7b6','#a9a08c'],['#8fb3a6','#5b8678','#2f4a43'],['#ecc983','#c9a052','#94722f'],['#9aa4aa','#68727a','#434c52']];return $p[$i%4];}
function art($i){$c=pal($i);$g="<polygon points='110,168 205,120 110,72 15,120' fill='#d9d3c5'/>";
 switch($i%6){
 case 0:$b=box(110,140,40,40,92,$c);break;
 case 1:$b=box(80,140,64,40,30,$c).box(88.7,110,40,28,30,pal($i+1));break;
 case 2:$b=box(70,142,34,34,64,$c).box(130,150,36,36,100,pal($i+2));break;
 case 3:$b=box(110,150,70,60,22,$c).box(110,128,50,44,22,pal($i+1)).box(110,106,30,28,22,pal($i+2));break;
 case 4:$b=box(60,134,100,36,26,$c).box(110,100,26,20,22,pal($i+3));break;
 default:$b=box(70,138,60,34,44,$c).box(120,148,34,60,30,pal($i+1));}
 return "<svg viewBox='0 0 220 170' role='img' aria-label='رندر ایزومتریک ساختمان'>$g$b".tree(34,126).tree(188,128)."</svg>";}
function scene(){$g="<polygon points='210,290 410,190 210,90 10,190' fill='#d9d3c5'/><polygon points='210,290 410,190 410,198 210,298 10,198 10,190' fill='#b9b29f'/>";
 $b=box(120,210,50,50,110,pal(0)).box(190,240,60,44,60,pal(1)).box(260,214,44,44,150,pal(2)).box(250,262,70,30,26,pal(3)).box(150,172,80,24,18,pal(1));
 return "<svg class='scene' viewBox='0 0 420 300' role='img' aria-label='ماکت ایزومتریک مجتمع'>$g$b".tree(60,196).tree(350,200).tree(320,262)."</svg>";}
function avatar($i){$c=['#2f4a43','#b8863b','#68727a','#8f6e2c'][$i%4];return "<svg viewBox='0 0 120 120' role='img' aria-label='تصویر عضو تیم'><rect width='120' height='120' fill='#e6e1d5'/><circle cx='60' cy='46' r='20' fill='$c'/><path d='M20 120c0-26 18-40 40-40s40 14 40 40z' fill='$c'/></svg>";}
