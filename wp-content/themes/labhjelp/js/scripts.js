jQuery(document).ready(function($) {
	
	$("#menubtn").click(function (e) {
			e.preventDefault();
			$("#header .head_right").slideToggle(400);
			$(this).toggleClass('open')
	});
	
	$("#menubtn_2").click(function (e) {
			e.preventDefault();
			//$("#mega_menu").slideDown(400);
			//$("#mega_menu").show();
			$("body").addClass('mega_menu_open')
	});
	
	$("#mega_menu #mega_menu_close").click(function (e) {
			e.preventDefault();
			//$("#mega_menu").slideUp(400);
			//$("#mega_menu").hide();
			$("body").removeClass('mega_menu_open')
	});
	
	
	//$("#mega_menu_nav > ul > li.menu-item-has-children > a").append("<span class='mob_arr'></span>");
	$("#mega_menu_nav > ul > li.menu-item-has-children > a").click(function (e) {
		e.preventDefault();
		if ($(this).hasClass('submenuopen') ) {
				$(this).parent().find('.sub-menu').slideUp(400);
				$(this).removeClass("submenuopen");
				$(this).parent().find('.sub-menu .sub-menu').hide();
			} else { 
				$(this).parent().find('.sub-menu').slideDown(400);
				$(this).addClass("submenuopen");
				$(this).parent().find('.sub-menu .sub-menu').hide();
			}
	});
		
	$(window).bind("load", function() {
		$(".matchHeight").matchHeight();
	});
	
	$(".sertab ul li a").click(function(e) {
		e.preventDefault();
		$('.ser_tab_content').hide();
		$('.ser_tab_content').removeClass('tab_content_active');
		var href = $(this).attr("href");
		//alert(href);
		$(href).show();
		$(href).addClass('tab_content_active');
		$('.sertab ul li a').removeClass('active');
		$(this).addClass('active');
	});

	
	var mega_menu_slider = new Swiper('.mega_menu_slider .swiper-container', {
		autoplay: {
    		delay: 8000,
			disableOnInteraction: false,
  		},		
		pagination: {
        	el: '.mega_menu_slider .swiper-pagination',
        	clickable: true,
      	},
		centeredSlides: true,
		allowTouchMove: true,
		loop: true
    });
	
		
	var slider = new Swiper('#slider .swiper-container', {
		autoplay: {
    		delay: 12000,
			disableOnInteraction: false,
  		},		
		pagination: {
        	el: '#slider .swiper-pagination',
        	clickable: true,
      	},
		centeredSlides: true,
		allowTouchMove: true,
		
    });	
	
	var carousel = new Swiper('.customer_slider .swiper-container', {
		slidesPerView: 3,
		spaceBetween: 30,
		allowTouchMove: true,
		// init: false,
		autoplay: {
    		delay: 5000,
			disableOnInteraction: false,
  		},
		pagination: {
			el: '.customer_slider .swiper-pagination',
			clickable: true,
		},
		navigation: {
        	nextEl: '.customer_slider .swiper-button-next',
        	prevEl: '.customer_slider .swiper-button-prev',
			clickable: true,
      	},
      	breakpoints: {
			1024: {
				slidesPerView: 3,
				spaceBetween: 20,
			},
			768: {
				slidesPerView: 2,
				spaceBetween: 20,
			},
			640: {
				slidesPerView: 1,
				spaceBetween: 10,
			},
			320: {
				slidesPerView: 1,
				spaceBetween: 10,
			}
      	}
    });	
	
	var logo_images = new Swiper('#logo_images .swiper-container', {
		slidesPerView: 5,
		spaceBetween: 20,
		allowTouchMove: true, 
		loop:true,
		// init: false,
		autoplay: {
    		delay: 5000,
			disableOnInteraction: false,
  		},
		pagination: {
			el: '#logo_images .swiper-pagination',
			clickable: true,
		},
		navigation: {
        	nextEl: '#logo_images .swiper-button-next',
        	prevEl: '#logo_images .swiper-button-prev',
			clickable: true,
      	},
      	breakpoints: {
			1024: {
				slidesPerView: 4,
				spaceBetween: 20,
			},
			768: {
				slidesPerView: 3,
				spaceBetween: 20,
			},
			640: {
				slidesPerView: 2,
				spaceBetween: 10,
			},
			320: {
				slidesPerView: 1,
				spaceBetween: 10,
			}
      	}
    });	
	
	var customer_slider_2 = new Swiper('.customer_slider_2 .swiper-container', {
		slidesPerView: 2,
		spaceBetween: 30,
		allowTouchMove: true,
		// init: false,
		autoplay: {
    		delay: 5000,
			disableOnInteraction: false,
  		},
		pagination: {
			el: '.customer_slider_2 .swiper-pagination',
			clickable: true,
		},
		navigation: {
        	nextEl: '.customer_slider_2 .swiper-button-next',
        	prevEl: '.customer_slider_2 .swiper-button-prev',
			clickable: true,
      	},
      	breakpoints: {
			1024: {
				slidesPerView: 2,
				spaceBetween: 20,
			},
			768: {
				slidesPerView: 2,
				spaceBetween: 20,
			},
			640: {
				slidesPerView: 1,
				spaceBetween: 10,
			},
			320: {
				slidesPerView: 1,
				spaceBetween: 10,
			}
      	}
    });	
	
	$( ".accordion" ).accordion({
	   collapsible: true,	
      heightStyle: "content"
    });		
	
	$( ".accordion_2" ).accordion({
	    active: false,
	   collapsible: true,	
      heightStyle: "content"
    });		
	
});