//var svg = document.getElementsByClassName("choise_table");
//console.log(svg.length);


var cliked = null;
var svg = document.getElementsByClassName('choise_table');
for (var i=0; i<svg.length;i++)
{

svg[i].onclick = function(){
if (cliked!=null){
cliked.setAttribute("class", "choise_table");
}
this.setAttribute("class", "choise_table select");
document.location.href = 'http://'+location.hostname+'/'+this.id;
cliked = this;
}

}