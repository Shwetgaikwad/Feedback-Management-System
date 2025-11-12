<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
<style>
.footer {
  background: linear-gradient(to right, #75141b, #c51c3d,#6b1218);
  color: #fff;		
  padding: 30px 0;
  transition: 0.2s;
}

.footer-heading-span{
  color: aqua;
  margin-left: 30%;
  font-size: 30px;
}

.container {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
}

.column {
  width: 23%;
  padding: 0 15px;
  box-sizing: border-box;
}

.column p {
  font-size: 18px;
}

.column h3 {
  color: #fff;
  font-size: 20px;
  margin-bottom: 20px;
}

.column ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.column ul li {
  margin-bottom: 10px;
  font-size: 17px;
}

.column img {
  height: 100px;
  width: 100px;
  border-radius: 10%;
}
.column p{
	margin-left:10px;
}
.social-icons {
  margin-top: 20px;
}

.social-icons a {
  color: #fff;
  margin-right: 10px;
  font-size: 30px;
  transition: transform 0.2s, color 0.2s; /* Added color transition */
}

.social-icons a:hover {
  transform: translateX(-5px);
  color: #0033ff; /* Light blue color on hover */
}

a {
  text-decoration: none;
  color: #fff;
  transition: color 0.2s; /* Added color transition */
}

a:hover {
  color: gold; /* Change font color to gold on hover */
  font-weight: 600;
}

/* Additional style for copyright section */
hr {
  border-top: 1px solid white;
  width: 50%;
  margin-top: 70px;
}

.copyright {
  text-align: center;
}

/* Heartbeat animation for copyright span */
.copyright span {
  color: red; /* Change heart color to red */
  animation: pulse 3s linear infinite;
}

@keyframes pulse {
  0% {
    transform: rotate(-45deg) scale(1);
    opacity: 0;
  }
  50% {
    transform: rotate(-45deg) scale(1.3);
    opacity: 1;
  }
  100% {
    transform: rotate(-45deg) scale(1);
    opacity: 1;
  }
}

@media only screen and (max-width: 990px) {
  .container {
    flex-wrap: wrap;
  }

  .column {
    width: 45%;
    margin-bottom: 20px;
  }

  .footer-heading-span {
    margin-left: 0;
    text-align: center;
    font-size: 24px; /* Adjusted font size for better visibility */
  }

  hr {
    width: 80%;
  }
}

@media only screen and (max-width: 480px) {
  .column {
    width: 100%;
    text-align: center;
  }

  .column img {
    margin: 0 auto;
  }

  .footer-heading-span {
    font-size: 24px;
  }

  hr {
    width: 80%;
  }
}
</style>
    <title>Footer Design</title>
</head>
<body>

<footer class="footer">
    <div class="container">
        <div class="column">
            <a href="#"><img src="images/1.png" alt="Company Logo" width="150"> </a>
        </div>
        <div class="column">
            <h3>Useful Link</h3>
            <ul>
                <li><a href="home.php">HOME</a></li>
                <li><a href="about.php">ABOUT US</a></li>
				 <li><a href="contact.php">CONTACT US</a></li>
            </ul>
        </div>
        <div class="column">
            <h3>Social Media</h3>
            <div class="social-icons">
                <a href="https://www.facebook.com/yss.satra"><i class="fab fa-facebook-square"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="#"><i class="fab fa-whatsapp-square"></i></a><br>
				 <h6>www.yes.edu.in</h6>
            </div>
        </div>
        <div class="column">
            <h3>Contact Us</h3>
            <p><i class="fas fa-map-marker-alt"></i>&nbsp;&nbsp;Satara Wadhe, NH-4, Satara, Maharashtra - 415011</p>
            <p><i class="fas fa-phone-alt"></i>&nbsp;&nbsp;+91 9172220775</p>
            <p><i class="fas fa-envelope"></i>&nbsp;&nbsp;yspmadmin@yes.edu.in</p>
            
        </div>
    </div>

    <hr>

    <div class="copyright">
        <p>&copy; 2024 YSPM. All rights reserved || Developed by NIKITA GAIKWAD & PRADNYA MORE</p>
    </div>
</footer>

</body>
</html>
