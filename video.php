<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<title>michael parkinson  -  Sketches</title>

<link href="styles.css" rel="stylesheet" type="text/css" />
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>

<!-- Start VisualLightBox.com HEAD section -->
		<script type="text/javascript">var LightBoxOpt={enableSlideshow:false}

function MM_CheckFlashVersion(reqVerStr,msg){
  with(navigator){
    var isIE  = (appVersion.indexOf("MSIE") != -1 && userAgent.indexOf("Opera") == -1);
    var isWin = (appVersion.toLowerCase().indexOf("win") != -1);
    if (!isIE || !isWin){  
      var flashVer = -1;
      if (plugins && plugins.length > 0){
        var desc = plugins["Shockwave Flash"] ? plugins["Shockwave Flash"].description : "";
        desc = plugins["Shockwave Flash 2.0"] ? plugins["Shockwave Flash 2.0"].description : desc;
        if (desc == "") flashVer = -1;
        else{
          var descArr = desc.split(" ");
          var tempArrMajor = descArr[2].split(".");
          var verMajor = tempArrMajor[0];
          var tempArrMinor = (descArr[3] != "") ? descArr[3].split("r") : descArr[4].split("r");
          var verMinor = (tempArrMinor[1] > 0) ? tempArrMinor[1] : 0;
          flashVer =  parseFloat(verMajor + "." + verMinor);
        }
      }
      // WebTV has Flash Player 4 or lower -- too low for video
      else if (userAgent.toLowerCase().indexOf("webtv") != -1) flashVer = 4.0;

      var verArr = reqVerStr.split(",");
      var reqVer = parseFloat(verArr[0] + "." + verArr[2]);
  
      if (flashVer < reqVer){
        if (confirm(msg))
          window.location = "http://www.adobe.com/shockwave/download/download.cgi?P1_Prod_Version=ShockwaveFlash";
      }
    }
  } 
}
</script>
		<link rel="stylesheet" href="engine/css/lightbox.css" type="text/css" media="screen" />
		<script src="engine/js/prototype.js" type="text/javascript"></script>
		<script src="engine/js/scriptaculous.js?load=effects,builder" type="text/javascript"></script>
		<script src="engine/js/lightbox.js" type="text/javascript"></script>

		
		<!-- End VisualLightBox.com HEAD section -->


</head>

<body>
<div align="center">
	<div id="main" align="left">
	  
		  <!--////////////////////////headerbox///////////////////////-->
		  		<div id="header" >
		   <?php include ('header.php'); ?>
		  	 	</div>
		   
		   <!--------------------endheader---------------------------->
		   <div id="contentholder">
			
			   <div id="controls">
				<?php include ('controls.php'); ?>
				</div>
		  
		  <div id="paintingholder" class="generaltext1">
					 <div class="influencestop">
          
           <p class="generaltext1"><span class="headingtext">Video..................................................................</span><br />
             
        </div>
         
         
         <div class="painting" >
         
      <iframe width="560" height="315" src="http://www.youtube.com/embed/2ByWJKw0QaU" frameborder="0" allowfullscreen></iframe>
            <br />
             <br />
    
      <iframe width="560" height="315" src="http://www.youtube.com/embed/MpYUr-dq7nw" frameborder="0" allowfullscreen></iframe>
      <br /><br />
        <iframe width="560" height="315" src="http://www.youtube.com/embed/7pY3mrnDBB8" frameborder="0" allowfullscreen></iframe>
      <br /><br />
      <iframe width="560" height="315" src="http://www.youtube.com/embed/8SOnsFoMkuc" frameborder="0" allowfullscreen></iframe>
      <br /><br />
      <iframe width="560" height="315" src="http://www.youtube.com/embed/fNKe8YoSbjM" frameborder="0" allowfullscreen></iframe>
       <br /><br />
      <iframe width="560" height="315" src="http://www.youtube.com/embed/sfBYoH_8r58" frameborder="0" allowfullscreen></iframe>
       
       
       	</div>
    
    
    
    
    
     </div> 
         <div class="clearitup">
         </div>
         <div id="bottomsection">
           		
            <div id="paintfootblock">
            </div>    
                           
                  
               
         		
         </div>
           
           
           
      </div>     
	</div>
</div>
</body>
</html>
