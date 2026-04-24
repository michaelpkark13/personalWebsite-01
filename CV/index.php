<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Michael Parkinson - C.V. & Portfolio</title>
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
            
      <div id="headertext">C.V. & Portfolio</div>
    </div>
        <div style="clear:both"></div>
         <!-- this will be our navigation menu -->
  <div id="sticky_navigation_wrapper">
        <div id="sticky_navigation">
            <div class="demo_container">
                <ul>
                    <li><a href="#intro">Intro</a></li>
                    <li><a href="#web">Web Design</a></li>
                    <li><a href="#graphic">Graphic Design</a></li>
                    <li><a href="#anim">Animation</a></li>
                    <li><a href="#music">Music</a></li>
                    <li><a href="#art">Art</a></li>
                  <li><a href="#work">Work Experience</a></li>
                    <li><a href="#edu">Education</a></li>
                    <li><a href="#personal">Personal </a></li>
                    <li><a href="#contact">Contact</a></li>
                  <li><a id="englishbutton" class="greenbutton" href="index.php">english</a></li>
                    <li><a id="englishbutton" class="orangebutton" href="spanish.php" target="_self">español</a></li>
               </ul>
	      
           </div>
        
        </div>
        
  </div>
  
  <div style="float:left; width:360px;">
        <div id="downloadbox"><a id="intro" name="intro"></a>
          <a href="CV-word-2014.doc"><img style="margin-left:34px; margin-top:7px; float:left;" src="images/wordlogo.png" width="46" height="44" alt="word icon" /></a>
        <div style="float:left; margin-left:24px; margin-top:24px; font-size:12px; line-height:12px;"><a class="basiclink" href="CV-word-2014.doc">Download text C.V.</a><br/>
        </div>
        
        </div>
        
    <div class="textholder1">
        <ul class="texty">
        <li>A multi-disciplinary creative with a wide range of skills 
    combining the technical with the artistic.<br/>&nbsp; </li>
        <li>A good natured and thoughtful character who can
    integrate easily into any team.<br/>&nbsp;</li>
        
        <li>Hard working and fast learning, good under pressure 
and able to maintain calm even when working long
into the night.<br/>&nbsp;</li>
        
        </ul>

        <br/>
        &nbsp;
        <br/>
&nbsp;
        </div>
    </div>   
        
        <div id="introslideshow">
        <iframe width="500" height="280" scrolling="no" frameborder="0" src="ANIM/CVPORTFOLIO.html" ></iframe>
        </div>
        
        <br/>

  <div class="sectiontitle"><a id="web" name="web" class="navpos">&nbsp;</a>WEB DESIGN</div><div class="divider">
          <p class="slideheader">Previous Web Design Work</p></div> 

  <div style="float:left; width:380px; clear:both;">
                
      <div class="textholder2">
        <ul class="texty">
        <li>Experience designing and programing custom made websites
 in css and html/php to W3C compliant standards.<br/>&nbsp; </li>
        
        <li>Content management system customizacion and personlizacion
for clients ie. wordpress.<br/>&nbsp;</li>
        <li>Advanced Joomla Knowledge including creation of custom 
templates and wide array of plug-in integration.<br/>&nbsp;</li>
<li>Experience in search engine optimisation and online publicity.<br/>&nbsp;</li>
<li>LAMP Server and  database management and maintenance.<br/>&nbsp;</li>
        
        </ul>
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
  
  <div class="sectiontitle"><a id="graphic" name="graphic" class="navpos">&nbsp;</a>GRAPHIC DESIGN</div><div class="divider"><p class="slideheader">Logo Design Examples</p></div>
  <div style="float:left; width:350px; clear:both;">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Logo Design.<br/>&nbsp; </li>
        
        <li>Publicity Materials.<br/>&nbsp;</li>
        <li>Use of plotter and application of vinyls.<br/>&nbsp;</li>
<li>Photography and image manipulation.<br/>&nbsp;</li>
<li>Considerable experience with Adobe Photoshop and Illustrator.<br/>&nbsp;<br/>&nbsp;</li>
        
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
  		<p class="slideheader2">Publicity Material Examples</p>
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
  
  <p class="slideheader2">Vinyl Application and Mural Painting</p>
  <div class="vinylholder"><a class="group4" href="design/large/vinyl3.jpg" title=""><img src="design/Layer2.jpg" width="257" height="144" /></a>&nbsp; <a class="group4" href="design/large/vinyl1.jpg" title=""><img src="design/Layer3.jpg" width="257" height="144" /></a>&nbsp; <a class="group4" href="design/large/vinyl2.jpg" title=""><img src="design/Layer4.jpg" width="257" height="144" /></a></div>
  
  <div class="sectiontitle"><a id="anim" name="anim" class="navpos">&nbsp;</a>ANIMATION</div><div class="divider"><p class="slideheader">Demo Reel</p></div>
  <div style="float:left; width:350px; clear:both;">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Traditional frame-by-frame hand drawn/painted.<br/>&nbsp; </li>
        
        <li>3D Studio Max.<br/>&nbsp;</li>
        <li>After Effects.<br/>&nbsp;</li>
<li>Flash.<br/>&nbsp;</li>
<li>Video Editing (Premiere, Final Cut Pro and Avid).<br/>&nbsp;</li>
<li>Also experienced in recording and editing live action 
  for documentary films.<br/>
  &nbsp;<br/>&nbsp;</li>
        
        </ul>
        </div>
  </div> 
  <div style="float:left; margin-left:48px; margin-bottom:13px;">
  <iframe style="z-index:5;" width="420" height="315" src="//www.youtube.com/embed/NOp4H7PbHgE?
wmode=transparent" frameborder="0" allowfullscreen></iframe>
  </div>
  
  
  
  <div class="sectiontitle"><a id="music" name="music" class="navpos">&nbsp;</a>MUSIC & AUDIO</div><div class="divider"></div>
  
  <div style="clear:both; float:left; width:340px;  ">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Experience as Sound Engineer for live events and 
          studio based recording.<br/>&nbsp; </li>
        
        <li>Advanced knowledge of audio production, <br />
          recording and editing software including: Ableton Live, Nuendo, Wavelab and a vast array of 
          VST instruments/effects and soft synths.<br />
          &nbsp;</li>
        <li>Multi-instrumentalist and composer. <br />
          Bass, Guitar, Keyboards/Synths, Drums and Percussion.<br/>&nbsp;</li>
<li>Flexible in multiple genres:<br />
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
  
  
  
  <div class="sectiontitle"><a id="art" name="art" class="navpos">&nbsp;</a>Art</div><div class="divider"></div>
  <div style="float:left; width:350px; clear:both;">
                
      <div class="textholder1">
        <ul class="texty">
        <li>Oil and Acrylic Painting<br/>&nbsp; </li>
        
        <li>Pencil Sketching<br/>&nbsp;</li>
        <li>Drawing/Painting from life or imagination<br/>&nbsp;</li>
<li>Sculpture in wood and metal<br />
  <br/>&nbsp;<br/>&nbsp;</li>
        
        </ul>
        <p> &nbsp;&nbsp;&nbsp; &nbsp; &nbsp;See more art at <a class="basiclink" href="http://michaelparkinson.co.uk" target="_blank" >michaelparkinson.co.uk</a></p>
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
  
  
  <div class="sectiontitle"><a id="work" name="work" class="navpos">&nbsp;</a>WORK EXPERIENCE</div><div class="divider"></div>
  <div style="clear:both" align="center">
            <br/>
            <table id="worktable" border="1" cellspacing="0" cellpadding="3" width="800px">
              <tr id="worktabletop" >
                <td >Employer</td>
                <td >Duties</td>
                <td  >Dates</td>
              </tr>
              <tr>
                <td><p>Yellow Films<br />
                  El Incidente - Movie</p>
                  <p>Director - Isaac Ezban </p></td>
                <td><p>Art Department<br />
                Graphic design and on-set muralist</p></td>
                <td align="center"><p>Aug    2013<br />
                  To<br />
                Oct    2013</p></td>
              </tr>
              <tr>
                <td><p>Navec Films<br />
                  Fausto – Movie<br />
                  Director – Julian Vazquez</p></td>
                <td><p>Art Department<br />
                Graphic design and on-set artist creating sketches.</p></td>
                <td><p align="center">March 2013<br />
                  To<br />
                June 2013</p></td>
              </tr>
              <tr>
                <td><p>Agenda Verde -<br />
            Tecnológico de 
                  Misantla</p></td>
                <td><p>Webmaster    and Designer</p></td>
                <td><p align="center">Jan 2012<br />
                  To<br />
                March 2013</p></td>
              </tr>
              <tr>
                <td><p>Tecolote    Creative</p></td>
                <td><p>Creation    of a design and webhosting company, working with multiple clients</p></td>
                <td><p align="center">Jun 2011<br />
                Onwards</p></td>
              </tr>
              <tr>
                <td><p>Universidad Popular Autonomo de    Veracruz</p></td>
                <td><p>English Teacher</p></td>
                <td><p align="center">Jan 2011<br />
                  To<br />
                Sept 2012</p></td>
              </tr>
              <tr>
                <td><p>Osfera    Diseño</p></td>
                <td><p>Web Designer and Graphic Designer with vinyl cutting and application.</p></td>
                <td><p align="center">July 2010<br />
                  To<br />
                Jan 2011</p></td>
              </tr>
              <tr>
                <td><p>Casa de la Cultura<br />
                  Misantla</p></td>
                <td><p>English Teacher</p></td>
                <td><p align="center">Jan 2010<br />
                  To<br />
                July 2010</p></td>
              </tr>
              <tr>
                <td><p>Fundacion    Yepez Tortugas (voluntary)</p></td>
                <td><p>Caring    for turtle hatchlings, site maintenance, video editing</p></td>
                <td><p align="center">August 2009<br />
                  To<br />
                  Nov 2009</p></td>
              </tr>
              <tr>
                <td><p>Hotel    Taboga<br />
                  Veracruz</p></td>
                <td><p>Online    publicity, promotional design, guest liason, waiter, barman</p></td>
                <td><p align="center">March 2009<br />
                  To<br />
                September 2009</p></td>
              </tr>
              <tr>
                <td><p>Direct    Yachts</p></td>
                <td><p>Trans-Atlantic    delivery of a 44ft yacht from France to British Virgin Islands as crew.</p></td>
                <td><p align="center">August 2008<br />
                  To<br />
                October 2008</p></td>
              </tr>
              <tr>
                <td><p>Acrobat    Audio Brighton</p></td>
                <td><p>Sound    engineer.</p></td>
                <td><p align="center">January 2007 <br />
                May 2009</p></td>
              </tr>
              <tr>
                <td><p>Portslade Community College</p></td>
                <td><p>Set up a recording studio for the Music Department and    gave lessons on its use and also the use of Cubase music software. </p></td>
                <td><p align="center">December 2007</p></td>
              </tr>
              <tr>
                <td><p>Portsmouth 
                  City    Council<br />
                  Youth    Service</p></td>
                <td><p>Running    a music project for teenagers, designing flyers, posters and the annual    report, setting up and creating content for the Youth Affairs website.</p></td>
                <td><p align="center">October 2005<br />
                  To<br />
                April 2007</p></td>
              </tr>
              <tr>
                <td><p>Childrens    University<br />
                  Portsmouth</p></td>
                <td><p>Co-Running    music workshops for children.<br />
                Teaching    how to play as a band and recording them with a mobile digital studio set up. </p></td>
                <td><p align="center">April 2006<br />
                  To June 2008<br />
                (weekends)</p></td>
              </tr>
            </table>
            </div>
            
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            
  <div class="sectiontitle"><a id="edu" name="edu" class="navpos">&nbsp;</a>EDUCATION</div><div class="divider"></div>
            
  <div style="clear:both;" align="center" >
            <br/>
            
            <table id="edutable" border="1" cellspacing="0" cellpadding="3" width="800px">
              <tr id="edutabletop">
                <td ><p><strong>School/University</strong></p></td>
                <td><p><strong>Level</strong></p></td>
                <td><p><strong>Subject</strong></p></td>
                <td><p><strong>Dates    of study</strong></p></td>
                <td><p><strong> Grade</strong></p></td>
              </tr>
              <tr>
                <td><p>Portsmouth    University</p></td>
                <td><p>BSc    Hons<br />
                  (with work placement year)</p></td>
                <td><p>Entertainment    Technology</p></td>
                <td><p>Sept    1999-July 2004</p></td>
                <td><p align="center"> High 2:1</p></td>
              </tr>
              <tr>
                <td><p>Portsmouth    School of Art, Design &amp; Media</p></td>
                <td><p>Foundation</p></td>
                <td><p>Art    &amp; Design<br />
                  (3D Pathway)</p></td>
                <td><p>Sept    1998-July 1999 </p></td>
                <td><p align="center">Overall Pass</p></td>
              </tr>
              <tr>
                <td><p>Portsmouth    School of Art, Design &amp; Media</p></td>
                <td><p>BTEC    National Diploma </p></td>
                <td><p>General    Art &amp; Design<br />
                  (Photography &amp; Fine Art Pathway)</p></td>
                <td><p>Sept    1996-July 1998</p></td>
                <td><p align="center">Overall Merit<br />
                </p></td>
              </tr>
              <tr>
                <td><p>Priory    Secondary School, Portsmouth</p></td>
                <td><p>GCSE</p></td>
                <td><p>Geography</p></td>
                <td><p>Sept    1992-July 1996</p></td>
                <td><p align="center"> A*</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Art</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Science</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>(Double    Award)</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Maths</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">A</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>Technology</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">B</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>French</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">B</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>English    Lit'</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">B</p></td>
              </tr>
              <tr>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p>GCSE</p></td>
                <td><p>English    Lang'</p></td>
                <td><p align="center">&quot; &quot;</p></td>
                <td><p align="center">C</p></td>
              </tr>
            </table>
            <br/>
           <strong class="teyetal"> Other Training/Courses</strong><br/>
    <div class="othertrainingdiv"> Natural Building Workshop - 5 days - San Marcos, Guatemala - 2012 - <a href="http://youtu.be/Eq07-bEdjvY" target="_blank">Video Link</a><br />
            <p>Vinyl application course - Xalapa - 2011</p>
            <p>Outlook  and Red Dot CMS Training with Portsmouth Council - 2007</p>
            <p>2 days of professional one-on-one training in accessible web design using html and style sheets – 2007</p><p>First Aid Course – 2006</p>
      <p>Royal Yachting Association - Competent Crew Practical Sailing - 2003</p>
      <p>Event Organiser's Course (Östersund,  Sweden-through KontactNet) – 2001</p>
      <p>Evening course in 3D Studio Max - 1998</p>
    </div>
             
             
            </div>
            <p>&nbsp;</p>

 <div class="sectiontitle"><a id="personal" name="personal" class="navpos">&nbsp;</a>PERSONAL INTERESTS</div><div class="divider"></div>
  <div class="personalbox">
  <span class="boldorange">Art:</span>  Painting, drawing, visiting galleries, looking at artwork on tumblr.<br />
   <span class="boldorange"> Music:</span> Playing guitar and singing, watching gigs and concerts, listening to music.<br />
   <span class="boldorange"> Nature:</span> Walking and enjoying natural places of beauty, growing food,<br />
plants and trees, researching techniques like permaculture ecosystems and<br />
plant relationships.<br />
  <span class="boldorange">Meditation:</span> Kundalini style and general chi energy work.<br />
  <span class="boldorange">The Sea:</span> Sailing, swimming and marine sports, or just being at the beach. </div>
  
  
   <div class="sectiontitle"><a id="contact" name="contact" class="navpos">&nbsp;</a>CONTACT</div><div class="divider"></div>
  <div class="contactbox">
    <p class="boldgrey">mike@michaelparkinson.co.uk</p>
    <p><span class="boldorange">Celphone </span><span class="df">(Mexico DF)</span><span class="boldorange">:</span> 55 21 89 80 84</p>
    <p><span class="boldorange">House phone </span><span class="df">(Mexico DF)</span><span class="boldorange">:</span> 46 22 04 83</p>
    <p>&nbsp;</p>
  </div>
</div>

</body>
</html>
