jQuery(function($) {
	"use strict";
	setTimeout(function(){
		$(".progress-bar").each(function(){
			$(this).waypoint(function() {
				$(this).progressbar();
				$(this).addClass('value-show');
			},{
				offset: '95%',
				triggerOnce: true
			});
		});
	}, 300);
});