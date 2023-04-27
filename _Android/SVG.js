//=============================================================================
//
//            Скрипт, реализующий интерактивность SVG-схем
//
//=============================================================================

var cliked = null;


var svg = document.getElementsByClassName('choise_table');
for (var i=0; i<svg.length;i++)
{

svg[i].onclick = function(){
	if (cliked!=null){
		cliked.setAttribute("class", "choise_table");
	}
  this.setAttribute("class", "choise_table select");
  cliked = this;
  
  setTimeout('Android.OnClickSVG(cliked.id);', 10)
  
}

}