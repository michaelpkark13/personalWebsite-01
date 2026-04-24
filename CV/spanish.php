<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="es">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Michael Parkinson - C.V. & Portafolio</title>
<link href="CV.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css/website.css" type="text/css" media="screen"/>
<link rel="stylesheet" href="colorbox.css" type="text/css" media="screen" />
<link rel="stylesheet" href="carousel/agile_carousel.css"/>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
<script src="carousel/agile_carousel.alpha.js"></script>

<script>
$(function() {
 
    // grab the initial top offset of the navigation
    var sticky_navigation_offset_top = $('#sticky_navigation').offset().top;
     
    // our function that decides weather the navigation bar should have "fixed" css position or not.
    var sticky_navigation = function(){
        var scroll_top = $(window).scrollTop(); // our current vertical position from the top
         
        // if we've scrolled more than the navigation, change its position to fixed to stick to top,
        // otherwise change it back to relative
        if (scroll_top > sticky_navigation_offset_top) {
            $('#sticky_navigation').css({ 'position': 'fixed', 'top':0, 'left':0 });
        } else {
            $('#sticky_navigation').css({ 'position': 'relative' });
        }  
    };
     
    // run our function on load
    sticky_navigation();
     
    // and run it again every time you scroll
    $(window).scroll(function() {
         sticky_navigation();
    });
 
});
</script>
<script type="text/javascript" src="js/jquery.tinycarousel2.js"></script>
	<script type="text/javascript">
		$(document).ready(function(){
			$('#slider2').tinycarousel({ display: 1 });	
			$('#slider3').tinycarousel({ display: 1 });
			$('#slider4').tinycarousel({ pager: true, start: 1, interval:true  });	
		});
	     
    </script>
    
		<script src="js/jquery.colorbox.js"></script>
		<script>
			$(document).ready(function(){
				//Examples of how to assign the Colorbox event to elements
				$(".group1").colorbox({rel:'group1'});
				$(".group2").colorbox({rel:'group2', transition:"fade"});
				$(".group2").colorbox({maxWidth:'95%', maxHeight:'95%'});
				$(".group3").colorbox({rel:'group3', transition:"fade"});
				$(".group3").colorbox({maxWidth:'95%', maxHeight:'95%'});
				$(".group4").colorbox({rel:'group4', transition:"fade"});
				$(".group4").colorbox({maxWidth:'95%', maxHeight:'95%'});
				$(".group5").colorbox({rel:'group5', transition:"fade"});
				$(".group5").colorbox({maxWidth:'95%', maxHeight:'95%'});
				
				$(".inline").colorbox({inline:true, width:"50%"});
				$(".callbacks").colorbox({
					onOpen:function(){ alert('onOpen: colorbox is about to open'); },
					onLoad:function(){ alert('onLoad: colorbox has started to load the targeted content'); },
					onComplete:function(){ alert('onComplete: colorbox has displayed the loaded content'); },
					onCleanup:function(){ alert('onCleanup: colorbox has begun the close process'); },
					onClosed:function(){ alert('onClosed: colorbox has completely closed'); }
				});

				$('.non-retina').colorbox({rel:'group5', transition:'none'})
				$('.retina').colorbox({rel:'group2', transition:'none', retinaImage:true, retinaUrl:true});
				
				//Example of preserving a JavaScript event for inline calls.
				$("#click").click(function(){ 
					$('#click').css({"background-color":"#f00", "color":"#fff", "cursor":"inherit"}).text("Open this window again and this message will still be here.");
					return false;
				});
			});
		</script>
        
<script src='js/jquery.colorbox.js'></script>
<script>
window.addEventListener("orientationchange", function() {
    if($('#cboxOverlay').is(':visible')){
        $.colorbox.load(true);
    }
}, false);
</script>
<script>
var resizeTimer;
$(window).resize(function(){
    if (resizeTimer) clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        if ($('#cboxOverlay').is(':visible')) {
            $.colorbox.load(true);
        }
    }, 300)
});
</script>

<script>
// Prevent variables from being global      
(function () {

      /*
          1. Inject CSS which makes iframe invisible
      */
    
    var div = document.createElement('div'),
        ref = document.getElementsByTagName('base')[0] || 
              document.getElementsByTagName('script')[0];

    div.innerHTML = '&shy;<style> iframe { visibility: hidden; } </style>';

    ref.parentNode.insertBefore(div, ref);

        
    /*
        2. When window loads, remove that CSS, 
           making iframe visible again
    */
    
    window.onload = function() {
        div.parentNode.removeChild(div);
    }
    
})();
</script>


</head>

<body>


 
<div id="holder">
    <div id="header">
    <a id="intro" name="intro"></a>
        	<div id="namebadge">michael parkinson</div>
            
      <div id="headertext">C.V. & Portafolio</div>
    </div>
        <div style="clear:both"></div>
         <!-- this will be our navigation menu -->
  <div id="sticky_navigation_wrapper">
        <div id="sticky_navigation">
            <div class="demo_container">
                <ul>
                    <li><a href="#intro">Intro</a></li>
                    <li><a href="#anim">Animación</a></li>
                    <li><a href="#web">Diseño Web</a></li>
                    <li><a href="#graphic">Diseño Gráfico</a></li>
                    <li><a href="#music">Música</a></li>
                    <li><a href="#art">Arte</a></li>
                  <li><a href="#work">Experiencia laboral</a></li>
                    <li><a href="#edu">Educación</a></li>
                    <li><a href="#personal">Personal </a></li>
                    <li><a href="#contact">Contacto</a></li>
                  <li><a id="englishbutton" class="greenbutton" href="index.php">english</a></li>
                    <li><a id="englishbutton" class="orangebutton" href="spanish.php" target="_self">español</a></li>
               </ul>
	      
           </div>
        
        </div>
        
  </div>
  
  <div style="float:left; width:360px;">
        <div id="downloadbox"><a id="intro" name="intro"></a>
          <a class="basiclink" href="CV-espanol-2014.doc"><img style="margin-left:34px; margin-top:7px; float:left;" src="images/wordlogo.png" width="46" height="44" alt="word icon" /></a>
        <div style="float:left; margin-left:24px; margin-top:24px; font-size:12px; line-height:12px;"><a class="basiclink" href="CV-espanol-2014.doc">Descargar CV en texto</a><br/>
        </div>
        
        </div>
        
    <div class="textholder1">
        <ul class="texty">
        <li>Un creativo multidisciplinario, con una amplia gama de habilidades que combinan la técnica con lo artístico.<br/>&nbsp; </li>
        <li>Un carácter afable y atento que se puede integrar fácilmente en cualquier equipo.<br/>&nbsp;</li>
        
        <li>Trabaja duro y aprende rápido,  Esta acostumbrado a trabajar bajo presión y capaz de mantener la calma, incluso cuando se trabaja durante toda la noche.<br/>&nbsp;</li>
        
        </ul>

        <br/>
        &nbsp;
        <br/>
&nbsp;
        </div>
    </div>   
        
        <div id="introslideshow">
        <iframe width="500" height="280" scrolling="no" frameborder="0" src="ANIM/CVPORTFOLIOSPANISH.html" ></iframe>
        </div>
        
        <br/>

    
    <div class="sectiontitle"><a id="anim" name="anim" class="navpos">&nbsp;</a>ANIMACIÓN</div><div class="divider"><p class="slideheader">Demo Reel</p></div>
  <div style="float:left; width:350px; clear:both;">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Animación de pictogramas dibujado a mano.<br/>&nbsp; </li>
        
        <li>3D Studio Max y Blender.<br/>&nbsp;</li>
        <li>After Effects.<br/>&nbsp;</li>
<li>TV Paint y Flash.<br/>&nbsp;</li>
<li>Edición de Video (Premiere, Final Cut Pro and Avid).<br/>&nbsp;</li>
<li>También con experiencia en la grabación y edición de video para documentales.</li>
        
        </ul>
          <p style="margin-left:48px"><strong><a style="text-decoration:none; color:#ff0707" href="https://www.youtube.com/channel/UCxx18SZNpCuVT56Li_4hU1g/videos" target="_blank">Vinculo a YouTube</a></strong></p>
        </div>
  </div> 
  <div style="float:left; margin-left:48px; margin-bottom:13px;">
      
      <iframe style="z-index:5;" allowFullScreen frameborder="0" height="320" mozallowfullscreen src="https://player.vimeo.com/video/235103577" webkitAllowFullScreen width="460"></iframe>
  
  </div>
    
    
  <div class="sectiontitle"><a id="web" name="web" class="navpos">&nbsp;</a>DISEÑO WEB</div><div class="divider">
          <p class="slideheader">Trabajos Anteriores de Diseño Web</p></div> 

  <div style="float:left; width:380px; clear:both;">
                
      <div class="textholder2">
        <ul class="texty">
        <li>Experiencia diseñando y programando sitios web a la medida en css y html/php a los estándares W3C.<br/>&nbsp; </li>
        <li>Creacion de páginas interactivas con animación, video y audio con html5 y JavaScript.<br/>&nbsp; </li>
        
        <li>Conocimiento avanzado de Wordpress y Joomla incluyendo la creación de plantillas personalizadas y una amplia gama de integración plug-in.<br/>&nbsp;</li>
<li>Experiencia en la optimización de motores de búsqueda y publicidad en línea.<br/>&nbsp;</li>
<li>Gestión de servidores.<br/>&nbsp;</li>
        
        </ul>
  
  <!-- this will <p style="margin-left:33px;">Seguir <a class="basiclink" href="../webdesign.php" target="_blank" >esta vinculo </a>para ver mas detalles sobre las páginas.</p>  enu -->
  <br/>

        </div>
    </div> 
  <div style="float:left; margin-bottom:13px">
  		<div class="displayframe">
           <div class="slideshow" id="flavor_1">
			<script>
    $.getJSON("carousel/agile_carousel_data.php", function(data) {
        $(document).ready(function(){
            $("#flavor_1").agile_carousel({
                carousel_data: data,
                carousel_outer_height: 325,
                carousel_height: 293,
                slide_height: 293,
                carousel_outer_width: 457,
                slide_width: 457,
                transition_type: "fade",
                transition_time: 600,
				
                timer: 4000,
                continuous_scrolling: true,
                control_set_1: "numbered_buttons",
                no_control_set: "hover_previous_button,hover_next_button"
            });
        });
    });
</script>
            </div>

        </div>
  
  
  </div>
  
  <div class="sectiontitle"><a id="graphic" name="graphic" class="navpos">&nbsp;</a>DISEÑO GRÁFICO</div><div class="divider"><p class="slideheader">Ejemplos de Logotipos Diseñados</p></div>
  <div style="float:left; width:350px; clear:both;">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Diseño de logotipos.<br/>&nbsp; </li>
        
        <li>Materiales de Publicidad.<br/>&nbsp;</li>
        <li>El uso del plotter y aplicación de vinilos.<br/>&nbsp;</li>
<li>Fotografía y la manipulación de imágenes.<br/>&nbsp;</li>
<li>Amplia experiencia con Adobe Photoshop e Illustrator.<br/>&nbsp;<br/>&nbsp;</li>
        
        </ul>
        </div>
    </div> 
    <div class="logoholder">
   		<div id="slider2">
		<a class="buttons prev" href="#">left</a>
		<div class="viewport">
			<ul class="overview">
				<li><a class="group2" href="logos/large/tecolote-logolarge.png" title=""><img src="logos/tecolote-logo.png"  /></a><a class="group2" href="logos/large/virrey-logolarge.png" title=""><img src="logos/virrey-logo.png"  /></a></li>
				
                <li><a class="group2" href="logos/large/foro-logolarge.png" title=""><img src="logos/foro-logo.png"  /></a><a class="group2" href="logos/large/agenda-logolarge.png" title=""><img src="logos/agenda-logo.png"  /></a></li>
				<li><a class="group2" href="logos/large/tabogakite-logolarge.png" title=""><img src="logos/tabogakite-logo.png"  /></a><a class="group2" href="logos/large/kahana-logolarge.png" title=""><img src="logos/kahana-logo.png"  /></a></li>
				<li><a class="group2" href="logos/large/tabogapad-logolarge.png" title=""><img src="logos/tabogapad-logo.png"  /></a><a class="group2" href="logos/large/models-logolarge.png" title=""><img src="logos/model-logo.png"  /></a></li>
                <li><a class="group2" href="logos/large/lavista-logolarge.png" title=""><img src="logos/vista-logo.png"  /></a><a class="group2" href="logos/large/proanimal-logolarge.png" title=""><img src="logos/proanimal-logo.png"  /></a></li>
            </ul>
		</div>
		<a class="buttons next" href="#">right</a>
	</div>
   
   
   
    </div>
  <div style="clear:both;">
  		<p class="slideheader2">Ejemplos de Materiales de Publicidad</p>
  		<div id="slider3">
		<a class="buttons prev" href="#">left</a>
		<div class="viewport">
			<ul class="overview">
				
				
                <li><a class="group3" href="design/large/unity-03.jpg" title=""><img src="design/designy_03.jpg"  /></a>&nbsp; <a class="group3" href="design/large/foro-03.jpg" title=""><img src="design/designy_04.jpg"  /></a> <a class="group3" href="design/large/relax-03.jpg" title=""><img src="design/designy_05.jpg"  /></a> <a class="group3" href="design/large/flower-03.jpg" title=""><img src="design/designy_07.jpg"  /></a> <a class="group3" href="design/large/speedating-03.jpg" title=""><img src="design/designy_09.jpg"  /></a></li>
				
              <li><a class="group3" href="design/large/agenda-welcome-03.jpg" title=""><img src="design/green-design_03.jpg"  /></a>&nbsp; <a class="group3" href="design/large/agenda-screensave-03.jpg" title=""><img src="design/green-design_05.jpg"  /></a>&nbsp;  <a class="group3" href="design/large/agenda-poster-03.jpg" title=""><img src="design/green-design_09.jpg"  /></a>&nbsp; <a class="group3" href="design/large/agenda-constancia-03.jpg" title=""><img src="design/green-design_07.jpg"  /></a>
              </li>
                
          </ul>
		</div>
		<a class="buttons next" href="#">right</a>
	</div>
  
  </div>
  
  <p class="slideheader2">Aplicación de Vinilos y Pintando Murales</p>
  <div class="vinylholder"><a class="group4" href="design/large/vinyl3.jpg" title=""><img src="design/Layer2.jpg" width="257" height="144" /></a>&nbsp; <a class="group4" href="design/large/vinyl1.jpg" title=""><img src="design/Layer3.jpg" width="257" height="144" /></a>&nbsp; <a class="group4" href="design/large/vinyl2.jpg" title=""><img src="design/Layer4.jpg" width="257" height="144" /></a></div>
  
  
  
  
  
  <div class="sectiontitle"><a id="music" name="music" class="navpos">&nbsp;</a>MÚSICA & AUDIO</div><div class="divider"></div>
  
  <div style="clear:both; float:left; width:340px;  ">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Experiencia como ingeniero de sonido para eventos en vivo y grabaciones en estudio.<br/>&nbsp; </li>
        
        <li>Buen Conocimiento de producción de audio y software de edición y grabación incluyendo: Ableton Live, Nuendo y una amplia gama de instrumentos/efectos VST y sintetizadores de software.<br />
          &nbsp;</li>
        <li>Multi-instrumentista y compositor - Bajo, Guitarra, Voz, Teclados / Sintetizadores, Batería y Percusión.<br/>&nbsp;</li>
<li>Flexible en varios generos:<br />
  Rock, Reggae, Electronica.
  <br/>
  &nbsp;<br/>
  &nbsp;<br/>&nbsp;</li>
        
        </ul>
        </div>
  </div> 
  <div style="float:left; margin-left:13px; margin-bottom:13px; width:510px;">
  <iframe width="496px" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/122918077&amp;color=ff6600&amp;auto_play=false&amp;show_artwork=false"></iframe>
  
  <iframe width="496px" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/122924346&amp;color=ff6600&amp;auto_play=false&amp;show_artwork=false"></iframe>
  
  <iframe width="496px" height="166" scrolling="no" frameborder="no" src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/122919301&amp;color=ff6600&amp;auto_play=false&amp;show_artwork=false"></iframe>
  
 
  
  </div>
  
  
  
  <div class="sectiontitle"><a id="art" name="art" class="navpos">&nbsp;</a>ARTE</div><div class="divider"></div>
  <div style="float:left; width:350px; clear:both;">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Pintura al óleo y acrílico<br/>&nbsp; </li>
        
        <li>Lápiz grabado<br/>&nbsp;</li>
        <li>Dibujo/Pintura de la vida o de la imaginación<br/>&nbsp;</li>
<li>Esculptura en madera y metal<br />
  <br/>&nbsp;<br/>&nbsp;</li>
        
        </ul>
        <p> &nbsp;&nbsp;&nbsp; &nbsp; &nbsp;Ver mas arte a <a class="basiclink" href="http://michaelparkinson.co.uk" target="_blank" >michaelparkinson.co.uk</a></p>
        </div>
  </div> 
  <div style="float:left; margin-left:48px; margin-bottom:13px;">
 <div id="slider4">
		<a class="buttons prev" href="#">left</a>
		<div class="viewport">
			<ul class="overview">
				
				
                <li><a class="group5" href="art/large/MParkinson_CompassionInTheFaceOfAdversity2009.jpg" title="Compassion in the Face of Adversity"><img src="art/painting1_03.png"  /></a>
              </li>
              
              <li><a class="group5" href="art/large/MParkinson2012-portrait-study.jpg" title="Portrait Study in Oils"><img src="art/painting3.png"  /></a>
              </li>
              <li><a class="group5" href="art/large/Michael-Parkinson-Jarocha-Dance.jpg" title="Jarocha Dance"><img src="art/painting2.png"  /></a>
              </li>
              <li><a class="group5" href="art/large/spanish-courtyard-m-parkinson.jpg" title="Spanish Courtyard"><img src="art/painting7.png"  /></a>
              </li>
              <li><a class="group5" href="art/large/MParkinson_FromTheHeart.jpg" title="From the Heart"><img src="art/painting4.png"  /></a>
              </li>
              <li><a class="group5" href="art/large/MParkinson2009_PlazaDeSantoDomingo_MexicoCity2.jpg" title="Plaza de Santo Domingo - Mexico City"><img src="art/painting5.png"  /></a>
              </li>
              <li><a class="group5" href="art/large/MParkinson_ReincarnationBetrayalAndANew Life.jpg" title="Reincarnation Betrayal and a New Life"><img src="art/painting6.png"  /></a>
              </li>
               <li><a class="group5" href="art/large/MParkinson_ReincarnationBetrayalAndANew Life.jpg" title="Reincarnation Betrayal and a New Life"><img src="art/painting6.png"  /></a>
              </li>
                
          </ul>
          </div>
          <a href="#" class="buttons next">right</a>
          <ul class="pager">
        <li><a rel="0" href="#" class="pagenum" >1</a></li>
        <li><a rel="1" href="#" class="pagenum" >2</a></li>
        <li><a rel="2" href="#" class="pagenum" >3</a></li>
        <li><a rel="3" href="#" class="pagenum" >4</a></li>
        <li><a rel="4" href="#" class="pagenum" >5</a></li>
        <li><a rel="5" href="#" class="pagenum" >6</a></li>
        <li><a rel="6" href="#" class="pagenum" >7</a></li>
    </ul>

		</div>
		
  </div>
  
  
  <div class="sectiontitle"><a id="work" name="work" class="navpos">&nbsp;</a>EXPERIENCIA LABORAL</div><div class="divider"></div>
  <div style="clear:both" align="center">
            <br/>
            <table id="worktable" border="1" cellspacing="0" cellpadding="3" width="800px">
              <tr id="worktabletop" >
                <td >Empleador</td>
                <td >Posición</td>
                <td  >Fechas</td>
                    </tr>
              <tr>
                <td><p>Centro Cultural<br /> Pedro Lopez Elias.
                  Tepoztlan, Morelos</p>
                  </td>
                <td><p>Tallerista.<br>
Pintura Mural y Música con Ingles</p></td>
                <td align="center"><p>Jun   2014<br />
                  a<br />
                Jul    2018</p></td>
              </tr>
                    
                    
                    <tr>
                <td><p>Yellow Films<br />
                  El Incidente - Pelicula</p>
                  <p>Director - Isaac Ezban </p></td>
                <td><p>Departamento de Arte.<br>
Diseño Gráfico y Muralista del set</p></td>
                <td align="center"><p>Aug    2013<br />
                  a<br />
                Oct    2013</p></td>
              </tr>
              <tr>
                <td><p>Navec Films<br />
                  Fausto – Pelicula<br />
                  Director – Julian Vazquez</p></td>
                <td><p>Departamento de Arte<br />
                Diseño Gráfico y Pintor y dibujante para la película.</p></td>
                <td><p align="center">Marzo 2013<br />
                  a<br />
                Junio 2013</p></td>
              </tr>
              <tr>
                <td><p>Agenda Verde -<br />
            Tecnológico de 
                  Misantla</p></td>
                <td><p>Webmaster y Diseñador</p></td>
                <td><p align="center">Enero 2012<br />
                  a<br />
                Marzo 2013</p></td>
              </tr>
              <tr>
                <td><p>Tecolote    Creative</p></td>
                <td><p>Hosting y Diseño web</p></td>
                <td><p align="center">Jun 2011 <br />hasta<br />hoy en día.
                </p></td>
              </tr>
              <tr>
                <td><p>Universidad Popular Autonomo de    Veracruz</p></td>
                <td><p>Profesor de Inglés</p></td>
                <td><p align="center">Enero 2011<br />
                  a<br />
                Sept 2012</p></td>
              </tr>
              <tr>
                <td><p>Osfera    Diseño</p></td>
                <td><p>Diseñador Web y Trabajo con Vinilos</p></td>
                <td><p align="center">Julio 2010<br />
                  a<br />
                Enero 2011</p></td>
              </tr>
              <tr>
                <td><p>Casa de la Cultura<br />
                  Misantla</p></td>
                <td><p>Maestro de Inglés </p></td>
                <td><p align="center">Enero 2010<br />
                  a<br />
                Julio 2010</p></td>
              </tr>
              <tr>
                <td><p>Fundacion    Yepez Tortugas (voluntario)</p></td>
                <td><p>Página web, edición de video, cuidando tortugas</p></td>
                <td><p align="center">Aug 2009<br />
                  a<br />
                  Nov 2009</p></td>
              </tr>
              <tr>
                <td><p>Hotel    Taboga<br />
                  Veracruz</p></td>
                <td><p>Diseño de Publicidad, y promociones, 
</p></td>
                <td><p align="center">Marzo 2009<br />
                  a<br />
                Sept 2009</p></td>
              </tr>
              <tr>
                <td><p>Direct    Yachts</p></td>
                <td><p>Entrega trasatlántica de un yate de 44 pies de Francia a Islas Vírgenes Británicas como tripulación.</p></td>
                <td><p align="center">Aug 2008<br />
                  a<br />
                Oct 2008</p></td>
              </tr>
              <tr>
                <td><p>Acrobat    Audio,  Brighton</p></td>
                <td><p>Ingeniero de sonido para eventos en vivo.

</p></td>
                <td><p align="center">Enero 2007 <br />
                a<br />
                Mayo 2009</p></td>
              </tr>
              <tr>
                <td><p>Portslade Community College</p></td>
                <td><p>Establecer un estudio de grabación para el Departamento de Música y dar lecciones de su uso y también el uso de Cubase. </p></td>
                <td><p align="center">Dic 2007</p></td>
              </tr>
              <tr>
                <td><p>Portsmouth 
                  City    Council<br />
                  Youth    Service</p></td>
                <td><p>Ejecución de un proyecto musical para adolescentes y diseñando folletos, carteles y materiales para el ayuntamiento. El establecimiento del sitio web de "Youth Affairs" y la creación de contenido.</p></td>
                <td><p align="center">Oct 2005<br />
                  a<br />
                Abril 2007</p></td>
              </tr>
              <tr>
                <td><p>Childrens    University<br />
                  Portsmouth</p></td>
                <td><p>
                Co-Ejecución de talleres de música para los niños.<br />
Enseñarlos a tocar como una banda y grabarlos con un estudio móvil.
 </p></td>
                <td><p align="center">Abril 2006<br />
                  a Junio 2008<br />
                (fin de semanas)</p></td>
              </tr>
            </table>
            </div>
            
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            
  <div class="sectiontitle"><a id="edu" name="edu" class="navpos">&nbsp;</a>EDUCACIÓN</div><div class="divider"></div>
            
  <div style="clear:both;" align="center" >
            <br/>
            
            <table id="edutable" border="1" cellspacing="0" cellpadding="3" width="800px">
              <tr id="edutabletop">
                <td ><p><strong>Escuela/Universidad</strong></p></td>
                <td><p><strong>Nivel</strong></p></td>
                <td><p><strong>Sujeto</strong></p></td>
                <td><p><strong>Fechas</strong></p></td>
                <td><p><strong> Grade</strong></p></td>
              </tr>
              <tr>
                <td><p>Universidad de Portsmouth</p></td>
                <td><p>BSc    Hons<br />
                  (with work placement year)</p></td>
                <td><p>Tecnología de Entretenimiento</p></td>
                <td><p>Sept    1999-Julio 2004</p></td>
                <td><p align="center"> Alta 2:1</p></td>
              </tr>
              <tr>
                <td><p>Portsmouth    School of Art, Design &amp; Media</p></td>
                <td><p>Foundation</p></td>
                <td><p>Arte y Diseño  (Especialidad en 3D)</p></td>
                <td><p>Sept    1998-Julio 1999 </p></td>
                <td><p align="center"> Pass</p></td>
              </tr>
              <tr>
                <td><p>Portsmouth    School of Art, Design &amp; Media</p></td>
                <td><p>BTEC    National Diploma </p></td>
                <td><p>Arte y Diseño General (Especialidad en Fotografía y Bellas Artes)</p></td>
                <td><p>Sept    1996-Julio 1998</p></td>
                <td><p align="center">Merit<br />
                </p></td>
              </tr>
              <tr>
                <td><p>Priory    Secondary School, Portsmouth</p></td>
                <td><p>GCSE</p></td>
                <td><p>Geografía</p></td>
                <td><p>Sept    1992-Julio 1996</p></td>
                <td><p align="center"> A*</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Arte</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Ciencia</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Ciencia Doble</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Math</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Technología</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">B</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Francés</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">B</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Literatura de Ingles</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">B</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Lenguaje de Ingles </p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">C</p></td>
              </tr>
            </table>
            <br/>
           <strong class="teyetal"> Otras Entrenamientos y Cursos</strong><br/>
    <div class="othertrainingdiv"> 
        <p>Taller de Elaboración de Proyectos Culturales para Conseguir Fondos - Tepoztlan - 2017</p>
                <p>Taller de Construcción Natural - San Marcos, Guatemala - 2012 - <a href="http://youtu.be/Eq07-bEdjvY" target="_blank">Video Link</a></p>
            <p>Curso de Vinilos - Xalapa - 2011</p>
            <p>Capacitación de Outlook y Red Dot para el Ayuntamiento de Portsmouth - 2007</p>
            <p>Curso intensivo particular del Diseño Web .html y css. – 2007</p><p>Curso de Primeros Auxilios – 2006</p>
      <p>RYA (Asociación Real de Yates) – Tripulación Competente - 2003</p>
      <p>Curso para Organizadoras del Eventos (Östersund, Suecia) – 2001</p>
      <p>Curso de 3D Studio Max - 1998</p>
    </div>
             
             
            </div>
            <p>&nbsp;</p>

 <div class="sectiontitle"><a id="personal" name="personal" class="navpos">&nbsp;</a>INTERESAS PERSONALES</div><div class="divider"></div>
  <div class="personalbox">
  <span class="boldorange">Arte:</span>  Pintura, dibujando, visitando galerias,<br /> mirando arte y illustraciones en tumblr.<br />
   <span class="boldorange"> Música:</span> Tocando guitara y cantando, conciertos, escuchando musica.<br />
   <span class="boldorange"> La Naturaleza:</span> Caminando y disfrutando lugares de gran belleza natural, sembrando
plantas y arboles, investigando técnicas como permacultura ecosistemas y
relaciones entre plantas.<br />
  <span class="boldorange">Meditación:</span> Estilo Kundalini y trabajando con energías.<br />
  <span class="boldorange">El Mar:</span> Navegación, natación y deportes acuáticas, o solo disfrutar<br /> estar en la playa. <br />
  <span class="boldorange">Fuente Abierta:</span> Linux, Blender, Krita, Creative Commons.<br />
  </div>
  
  
   <div class="sectiontitle"><a id="contact" name="contact" class="navpos">&nbsp;</a>CONTACTO</div><div class="divider"></div>
  <div class="contactbox">
    <p class="boldgrey">mike@michaelparkinson.co.uk</p>
    <p><span class="boldorange">Cel /</span><span class="df"> WhatsApp</span><span class="boldorange">:</span> 73 51 97 86 93</p>
    
    <p>&nbsp;</p>
  </div>
</div>

</body>
</html>
