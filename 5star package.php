
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Feedback Form</title>
	<link rel="stylesheet" type="text/css" href="feedback.css">
</head>
<body>
	<div class="main">
	    <ul>
	      <ul class="list">
	        <li class="logo"><a href="index.html"><img src="earth-globe.png" alt="Logo" style="width:36px;height:36px"></a></li>
	        <div class="search">
                <form method="POST" action="info.php">
                  <input type="text" name="search_p" placeholder="Search.." size="50">
                  <input type="image" name="submit_p" src="search_icon.png" alt="Search image" style="width:22;height:22; margin-left: 35px;">
                </form>
            </div>
	      </ul>
	      <ul class="list2">
			<li><a href="index.html">Home</a></li>
			<li><a href="signup.html">Sign Up</a></li>
            <li><a id="long" href="destination.html">Book</a></li>
            <li><a href="gallery.html"></a></li>
			<li><a href="history.html"></a></li>
            <li class="active-menu"><a href="feedback.html">About Us</a></li>
	      </ul>
	    </ul>
	</div>



<div style="background-color:rgb(198, 186, 206); width:100%; height: 100%;">
<div class="container">
			<div class="content-section">
				<div class="title">
					<h1>5-STAR PACKAGE</h1>
				</div>
				<div class="content">
					<h3>Experience unparalleled luxury with our exclusive 5-star package,offring word-class accommdations, gourmet dining, seamless transportation,and more.</h3>
						
						
					<p>"Experience unparalleled luxury and sophistication at our 5-star hotel, where every detail is designed to exceed your expectations. From lavish rooms and suites to world-class amenities and exceptional service, every moment is a celebration of indulgence. Unwind in our rooftop pool, rejuvenate at our spa, or savor global cuisine at our fine dining restaurants. Whether business or leisure, our hotel is the perfect haven for discerning travelers. Book your stay today!"
</p>




</div>
				

				</div>
				<div class="image-section">
					<img src="images/destination/hotel room1.jpg">
                     <div class="box"><img src="images/destination/bathroom2.jpg." width= "20px" height="20px"></div>
                    <div class="box"><img src="images/destination/lunch1.jpg"></div>
                    <div class="box"><img src="images/destination/pool1.jpg"></div>
                    <div class="box"><img src="images/destination/bed1.avif"></div> 

				</div>
			</div>
</div>
		
<div class="row">
<div style="background-color:rgb(192, 225, 218); width:100%; height: 80%;">
    <div class="row">
        <div class="column">
        <img src="images/gallery/food6.jpg" width="50%">
    </div>

        <div class="column">
        <img src="images/gallery/food2.jpg" width="50%">
        </div>

        <div class="column">
        <img src="images/gallery/food3.jpg" width="50%">
        </div>

         <div class="column">
        <img src="images/gallery/food4.jpg" width="50%">
        </div>
        <div class=point>
        <p>
             
 Our tourism package includes a variety of delicious meals to enhance your travel experience.
Guests can enjoy local and international cuisines with breakfast, lunch, and dinner options.
Special dietary needs are catered to with care and attention by our professional chefs.
Every meal is served in a hygienic environment to ensure both taste and safety.
</P>


</div>

</div> 
</div>


<div class="row">
<div style="background-color:rgb(201, 222, 213); width:100%; height: 80%;">
    <div class="row">
        <div class="column">
        <img src="images/gallery/car1.jpg" width="50%">
    </div>

        <div class="column">
        <img src="images/gallery/car2.jpg" width="50%">
        </div>

        <div class="column">
        <img src="images/gallery/car3.avif" width="50%">
        </div>

         <div class="column">
        <img src="images/gallery/car4.jpg" width="50%">
        </div>
        <div class=point>
        <p>
             
        
We provide top-class transportation with luxury cars like  Audi, and Mercedes-Benz.Enjoy seamless airport pickups, sightseeing transfers, and city rides in ultimate comfort.
Our experienced chauffeurs ensure a smooth, stylish, and safe travel experience throughout your tour
</P>

<h1>5-Star package worth:-1,00,000</h1>
</div>

</div> 
</div>





</body>
</html>



<style>
   
   
    *{
        box-sizing: border-box;
    }

    .column{
        float: left;
        width: 24.24%;
        padding: 5px;
        padding-left:30px;
        padding-right: 20px;
        padding-bottom: 20px;
        padding-top: 20px;
        overflow: hidden;
    }
    .row::after{
        content:"";
        display: table;
        clear: both;
    }
    .point p{
        font-size: 28px;
        padding-left:20px;
        padding-right: 20px;
        padding-bottom: 20px;
        padding-top: 20px;
        

    }

 


  
    /* t first */ 
*{
  margin:0px;
	padding:0px;
  box-sizing: border-box;
}

.section{
  width: 100%;
  min-height: 100vh;
}
.container{
  width: 80%;
  display: block;
  margin:auto;
  padding-top: 100px;
  
}
.content-section{
  float: left;
  width: 55%;

}
.image-section{
  float: right;
  width: 30%;
}
.image-section img{
	width: 100%;
	height: auto;
    padding-left:10px;
}
.content-section .title{
	text-transform: uppercase;
	font-size: 28px;
     padding-left: 5%;
}
.content-section .content h3{
	margin-top: 20px;
	color: #5d5d5d;
	font-size: 21px;
     padding-left: 5%;
}
.content-section .content p{
	margin-top: 10px;
	font-family: sans-serif;
	font-size: 17px;
	line-height: 1.5;
	color: #ddd;
    padding-left: 5%;
}
/* end first */

/* images section */
 main{
    margin-left: 100%;
} 
 .box{
    display: block; 
    float: left;
    width: 50%;
    padding: 5px;
    padding-left: 12ps;
    overflow: hidden;
 }
 img{
    width: 100%;
    border-radius: 5px;
 }
 img:hover{
    transform: scale(2,2);
    transition: .3s transform;
 }
/* end images section */

/* start box1 */


    </style>



