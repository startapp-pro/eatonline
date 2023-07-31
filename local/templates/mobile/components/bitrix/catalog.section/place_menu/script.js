$(document).ready(function() {

	/*function expandSubtypes(type) {
		$("#place_menu .dishtype.active .subtypes_list").height(0);
		$("#place_menu .dishtype.active .subtypes_list .dishsubtype.active dishes_list").height(0);
		$("#place_menu .dishtype.active .subtypes_list .dishsubtype.active").removeClass("active");
		$("#place_menu .dishtype .dishes_list.active").height(0);
		$("#place_menu .dishtype.active").removeClass("active");
		$("#place_menu .dishtype .dishes_list.active").removeClass("active");
		subtypesCount = type.children(".subtypes_list").children(".dishsubtype").length;
		type.children(".subtypes_list").height(subtypesCount * 38);
		type.addClass("active");
	}
	
	function expandDishes(section, subtype) {
		if (!subtype) {
			$("#place_menu .dishtype.active .subtypes_list").height(0);
			$("#place_menu .dishtype.active").removeClass("active");
		}
		$("#place_menu .dishes_list.active").height(0);
		$("#place_menu .dishes_list.active").removeClass("active");
		$("#place_menu .dishsubtype.active").removeClass("active");
		var sectionHeight = 0;		
		section.children(".dishes_list").children(".dish").each(function() {
			sectionHeight += $(this).height()+1;
			if (!$(this).hasClass("imageLoaded")) {
				var dishImage = $(this).children(".dish-back").children(".dish-image");
				dishImage.css("background-image", "url(" + dishImage.data("src") + ")");
				$(this).addClass("imageLoaded");
			}
		});
		if (subtype) {
			subtypesCount = section.parent().children(".dishsubtype").length;
			section.parent().height(subtypesCount * 38 + sectionHeight);	
		}
		section.children(".dishes_list").height(sectionHeight);
		section.addClass("active");
		section.children(".dishes_list").addClass("active");
	}
	
	function scrollAtTop(element) {
		setTimeout( function() { 
			var destination = element.offset().top;
			$('body,html').animate({scrollTop:destination - 40}, 300);
		} , 400);
	}
	
	$("#place_menu .dishtype .dclick").click(function(){
		var dishtype = $(this).parent();
		if (dishtype.hasClass("parent")) {
			if (!dishtype.hasClass("active")) {
				expandSubtypes(dishtype);
				scrollAtTop($(this));
			} else {
				dishtype.children(".subtypes_list").height(0);
				dishtype.children(".subtypes_list.active").removeClass("active");
				dishtype.children().children(".dishsubtype.active").children(".dishes_list.active").height(0);
				dishtype.children().children(".dishsubtype.active").children(".dishes_list.active").removeClass("active");
				dishtype.children().children(".dishsubtype.active").removeClass("active");
				dishtype.children(".dishes_list.active").removeClass("active");
				dishtype.removeClass("active");
			}
		} else {
			if (!dishtype.hasClass("active")) {
				expandDishes(dishtype, false);
				scrollAtTop($(this));
			} else {
				dishtype.children(".dishes_list").height(0);
				dishtype.removeClass("active");	
			}
		}
	});
	
	$("#place_menu .dishsubtype .sclick").click(function(){
		var dishSubtype = $(this).parent();
		if (!dishSubtype.hasClass("active")) {
			expandDishes(dishSubtype, true);
			scrollAtTop($(this));
		} else {
			dishSubtype.children(".dishes_list").height(0);
			subtypesCount = dishSubtype.parent().children(".dishsubtype").length;
			dishSubtype.parent().height(subtypesCount * 38);
			dishSubtype.removeClass("active");	
		}
	});
	
	
	if ($("#place_menu .dishtype.active").length) {
		var typeSection = $("#place_menu .dishtype.active");
		if (typeSection.hasClass("parent")) {

			if ($(".dishsubtype.active").length) {
				
				expandDishes($(".dishsubtype.active"), true);
				
				if ($(".dish.pulsing").length) 
					scrollAtTop($(".dish.pulsing"));
				else 
					scrollAtTop($(".dishsubtype.active"));
				
			} else {
				expandSubtypes(typeSection);
				scrollAtTop(typeSection);
			}

			//scrollAtTop($(this));
			
		} else { // если нет подтипов
			expandDishes(typeSection, false);
			if ($(".dish.pulsing").length) 
				scrollAtTop($(".dish.pulsing"));
			else 
				scrollAtTop(typeSection.children(".row"));
		}
		
	}*/
	
	
	
});