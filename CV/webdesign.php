<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="es">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />

<title>Michael Parkinson - Diseño Web</title>
<link href="CV/CV.css" rel="stylesheet" type="text/css" />
<link href="webdesign.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="CV/css/website.css" type="text/css" media="screen"/>
<link rel="stylesheet" href="CV/colorbox.css" type="text/css" media="screen" />


<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>

    
		<script src="CV/js/jquery.colorbox.js"></script>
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
				$(".iframe").colorbox({rel:'iframe', transition:"fade"});
				$(".iframe").colorbox({iframe:true, width:"90%", height:"90%"});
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
        
<script src='CV/js/jquery.colorbox.js'></script>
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




</head>

<body>


 
<div id="holder">
    <div id="webheader">
    <a id="intro" name="intro"></a>
        	<div id="namebadge">michael parkinson</div>
            
      <div id="webheadertext">  Diseño Web</div>
    </div>
        <div style="clear:both"></div>
         
  
  <div class="introtext">Una  selección de paginas web producido para varios clientes últimamente.</div>
  
<a href="http://hotelsuitesvirreynal.com.mx" target="_blank"><img class="leftwebpagebox" src="CV/carousel/smaller/virrey.jpg" width="328" height="210" alt="Hotel Suites Virreynal" /></a>
<div class="textrightbox">
	<h1 class="clientbox">Cliente: Virreynal Hotel & Suites</h1>
    	
    <h3 class="blueheader">Propuesta de Diseño</h3>
    <p class="parra">Diseñar un nuevo logotipo e imagen corporativa, con un sitio web que se comunica la historia y el prestigio del hotel. Se requiere una serie de sesiones de fotos de hotel y alrededores.</p>
 <h3 class="blueheader">Tecnologías Utilizadas</h3>
 <ul>
 	<li> html/php con css codificado a mano para realizar un diseño único y original para este proyecto</li>
    <li> Formulario de reserva php integrada con sistema de correos</li>
    <li>Jquery mostrador de habitaciones</li>
    <li>Una galería extensiva con lightbox</li>
    
 </ul>
 
</div>


<div class="webdivider"></div>   
  
  
  
  
  <a  href="http://taboga.com.mx" target="_blank" ><img class="leftwebpagebox"  src="CV/carousel/smaller/taboga.jpg" width="328" height="210" alt="hotel taboga" /></a>
<div class="textrightbox">
	<h1 class="clientbox">Cliente: Taboga Eco Boutique Hotel</h1>
    	
    <h3 class="blueheader">Propuesta de Diseño</h3>
    <p class="parra">Un sitio multi idioma con un imagen limpia, fresca y curvilínea que atrae a parejas jóvenes y familias. Rico en contenido gráfico y fotográfico pero aun optimizada para la web.</p>
 <h3 class="blueheader">Tecnologías Utilizadas</h3>
 <ul>
 	<li>Joomla CMS con una plantilla original </li>
    <li> Mapa interactiva de Flash para información y imagenes de los habitaciones</li>
    <li>Formulario de reserva en línea que almacena los datos de los usuarios en una base de datos mysql y manda la información a los correos electrónicos del hotel y el usuario</li>
    <li>Integración de Google Analytics para registrar información detallada del uso web</li>
    
 </ul>
 
</div>


<div class="webdivider"></div> 

  
  
   <a  href="http://lastoriacatering.com.mx/" target="_blank" ><img class="leftwebpagebox"  src="CV/carousel/smaller/storia.jpg" width="328" height="210" alt="hotel taboga" /></a>
<div class="textrightbox">
	<h1 class="clientbox">Cliente: Eventos La Storia</h1>
    	
    <h3 class="blueheader">Propuesta de Diseño</h3>
    <p class="parra">Una pagina elegante que comunica un sentido de la costa, bodas, manteles blancas con flores y champán.</p>
 <h3 class="blueheader">Tecnologías Utilizadas</h3>
 <ul>
 	<li>html/php con css codificado a mano para realizar un diseño único y original para este proyecto</li>
    <li> Carousel de imágenes JQuery</li>
    <li>Galería sincronizada con una cuenta de flickr para sencillo actualización de imágenes</li>
    
    
 </ul>
 
</div>


<div class="webdivider"></div>  
  
   
  
   <a  href="http://greenagenda.org.mx/" target="_blank" ><img class="leftwebpagebox"  src="CV/carousel/smaller/agenda.jpg" width="328" height="210" alt="hotel taboga" /></a>
<div class="textrightbox">
	<h1 class="clientbox">Cliente: Agenda Verde</h1>
    	
    <h3 class="blueheader">Propuesta de Diseño</h3>
    <p class="parra">Tecnología con ecología - una página que cumplí los múltiple requisitos del proyecto y sus usuarios. Un centro de información que frecuentemente cambia, actualizado por los varios miembros del equipo. </p>
 <h3 class="blueheader">Tecnologías Utilizadas</h3>
 <ul>
 	<li>Joomla CMS con una plantilla creado específicamente para esta proyecto</li>
    <li> Formularios personalizados de registro para la página y eventos especiales - sección de administración conectado con el base de datos</li>
    <li>Directorio de instituciones con mapa interactiva</li>
    <li>Calendario de eventos</li>
    <li>Biblioteca en línea para usuarios registrados</li>
	 <li>Foro</li>
	 	<li>Gestor de archivos</li>
 </ul>
 
</div>


<div class="webdivider"></div>  

  
  
   <a  href="http://modelsstarproducciones.com/" target="_blank" ><img class="leftwebpagebox"  src="CV/carousel/smaller/model.jpg" width="328" height="210" alt="hotel taboga" /></a>
<div class="textrightbox">
	<h1 class="clientbox">Cliente: Models Star Producciones</h1>
    	
    <h3 class="blueheader">Propuesta de Diseño</h3>
    <p class="parra">Diseño de logotipo, imagen corporativo y pagina. Un diseño sencillo con fondo negro para enfocar atención en las modelos.</p>
 <h3 class="blueheader">Tecnologías Utilizadas</h3>
 <ul>
 	<li>Sitio Wordpress con plantilla personalizada </li>
    <li> Sistema de administración simplificado para que el cliente puede actualizar con facilidad</li>

 </ul>
 
</div>


<div class="webdivider"></div>  

  
  
   <a  href="http://tecolote.com.mx/laprovidencia/" target="_blank" ><img class="leftwebpagebox"  src="CV/carousel/smaller/provi.jpg" width="328" height="210" alt="hotel taboga" /></a>
<div class="textrightbox">
	<h1 class="clientbox">Cliente: Materiales La Providencia</h1>
    	
    <h3 class="blueheader">Propuesta de Diseño</h3>
    <p class="parra">Pagina para compañía de materiales de construcción y renta de maquineria, entonces un diseño practica y fuerte.</p>
 <h3 class="blueheader">Tecnologías Utilizadas</h3>
 <ul>
 	<li>html/php con css codificado a mano para realizar un diseño único y original para este proyecto.</li>
    <li> Banner de inicio Flash animado</li>
    <li>Registrar para ofertas desde la pagina</li>
    
    
 </ul>
 
</div>


 <div style="clear:both;"></div>  
  
   <div id="footer"> email: mike@michaelparkinson.co.uk</div>
   
  
</div>

</body>
</html>
