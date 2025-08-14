<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml">
<head> 
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	
	<title>PRENSA UNSL</title>

	<link rel="stylesheet" href="<?= $assets?>css/general.css" type="text/css" media="screen" />
	<link rel="stylesheet" href="<?= $assets?>css/menu.css" type="text/css" media="screen" />	
	<link rel="stylesheet" href="<?= $assets?>css/prensa/form.css" type="text/css" media="screen" /> 
	<link rel="stylesheet" href="<?= $assets?>css/humanity/jquery-ui-1.8.13.custom.css" type="text/css" media="screen" />
	
	<script type="text/javascript" src="<?= $assets?>js/jquery.min.js"></script>
	<script type="text/javascript" src="<?= $assets?>js/prensa/jquery-ui-1.8.13.custom.min.js"></script>
	<script type="text/javascript" src="<?= $assets?>js/fecha.js" ></script>
	<script type="text/javascript" src="<?= $assets?>js/prensa/jquery.ui.datepicker-es.js"></script>	
	<script type="text/javascript" src="<?= $assets?>js/prensa/tiny_mce/tiny_mce.js"></script>	
    <script type="text/javascript"> 
	$(function() {
	  if ($.browser.msie && $.browser.version.substr(0,1)<7)
	  {
		$('li').has('ul').mouseover(function(){
			$(this).children('ul').show();
			}).mouseout(function(){
			$(this).children('ul').hide();
			})
	  }
	});        
	</script>
	<script type="text/javascript">
		tinyMCE.init({
			theme : "advanced",
			mode : "specific_textareas",
        plugins : "autolink,lists,spellchecker,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template",

        // Theme options
        theme_advanced_buttons1 : "bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,|,styleselect,formatselect,fontsizeselect",
        theme_advanced_buttons2 : "cut,copy,paste,pastetext,pasteword,|,bullist,numlist,|,outdent,indent,blockquote,|,link,unlink,anchor,image,cleanup,help,code,|,forecolor,backcolor",
        theme_advanced_buttons3 : "",
        theme_advanced_toolbar_location : "top",
        theme_advanced_toolbar_align : "left",

        // Skin options
        skin : "o2k7",
        skin_variant : "silver",		
			editor_selector : "tinymce",
			width: "500px",
			height: "400px"
		});
	</script>	
	<script type="text/javascript">
		$(function() {
			$("#fecha").datepicker();
		});
	</script>
</head>
<body onload="actualizaReloj()"> 
<div id="wrapper">
	<div id="header">
		<!--[if !IE]> --> 
		<object type="application/x-shockwave-flash" data="<?php echo base_url(); ?>application/assets/img/logo.swf" width="960" height="174"> 
		<!-- <![endif]--> 
		<!--[if IE]>
		<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" width="960" height="174"
		codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=9.0.47.0">
		<param name="movie" value="<?php echo base_url(); ?>application/assets/img/logo.swf" />
		<!--><!--dgx--> 
		<param name="loop" value="true" /> 
		<param name="name" value="true" /> 
		<param name="wmode" value="window" /> 
		<param name="quality" value="high" /> 
		<p>Su navegador no soporta flash.</p> 
		</object> 
		<!-- <![endif]-->
	</div>
	<div id="nav">
		<ul id="menu">
			<li><img src="<?php echo base_url(); ?>application/assets/img/menu/mw_menu_cap_l.png" /></li>
			<li><a href="#">Noticias</a>
				<ul>
					<li><?php echo anchor('prensa/noticias/nueva_noticia', 'Nueva Noticia');?></li>
					<li><?php echo anchor('prensa/noticias/lista_noticias/0', 'Lista Noticias');?></li>
				</ul>
			</li>
			<li><a href="#">Administracion</a>
				<ul>
					<li><?php echo anchor('prensa/prensa_main/logout', 'Salir');?></li>
				</ul>
			</li>
			<li><img src="<?php echo base_url(); ?>application/assets/img/menu/mw_menu_cap_r.png" /></li>
		</ul>
	</div>
	<div id="bar">
		<div id="date"></div>
	</div>