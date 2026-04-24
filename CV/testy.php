<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Michael Parkinson - C.V. & Portfolio</title>
<link href="CV.css" rel="stylesheet" type="text/css" />
 <script src="js/slidebox.min.js"></script>
    <script>
        slidebox({
            container : ".carousel-cont",
            leftTrigger : ".carousel-left",
            rightTrigger : ".carousel-right",
            speed : "fast",
            length : "250"
        });
    </script>



</head>

<body>


  <div style="float:left;">
  		<div class="displayframe">
           <div class="slideshow" id="flavor_1">
			<script>
    $.getJSON("carousel/agile_carousel_data.php", function(data) {
        $(document).ready(function(){
            $("#flavor_1").agile_carousel({
                carousel_data: data,
                carousel_outer_height: 293,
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
  
 

</body>
</html>