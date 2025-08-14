$(document).ready(function(){
	wow = new WOW();
	wow.init();
	
	if($(window).width() > 700){
		// Init Skrollr
		var s = skrollr.init();
	}
	
	
	var menu = document.getElementById("menu");
	var hamburger1 = document.getElementById("hamburger1");
	var hamburger2 = document.getElementById("hamburger2");
	var hamburger3 = document.getElementById("hamburger3");
	var hamburger4 = document.getElementById("hamburger4");
	var closethemenu = document.getElementById("close-menu");
	var menuOpen;
  
	function openMenu(){
		menu.style.right="0px";
		menuOpen = true;
	}
  
	function closeMenu(){
		menu.style.right="-350px";
		menuOpen = false;
	}
  
	function toggleMenu(){
		if (menuOpen) {
		closeMenu();
		} else {
		openMenu();
		}
	}
  
	hamburger1.addEventListener("click", function () {toggleMenu();} , false);
	hamburger2.addEventListener("click", function () {toggleMenu();} , false);
	hamburger3.addEventListener("click", function () {toggleMenu();} , false);
	hamburger4.addEventListener("click", function () {toggleMenu();} , false);
	closethemenu.addEventListener("click", function () {toggleMenu();} , false);
	});