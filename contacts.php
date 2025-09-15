<!DOCTYPE html>
<html lang=en>
<?php include "header.php"?>

<head>
	
	<link rel="stylesheet preload" as=style href=css/preload.min.css>
	<link rel="stylesheet preload" as=style href=css/icomoon.css>
	<link rel="stylesheet preload" as=style href=css/libs.min.css>
	<link rel=stylesheet href=css/contacts.min.css>
	<link rel=stylesheet href=css/floatbutton.min.css>
</head>

<body>
	<?php $page='contact'; include "nav.php"?>
	<header  class="wt-bnr-inr overlay-wraper bg-center" style="background-image:url(img/content/ind/888p.jpg);">
	
		<div class=header_extension>
			<div class=container>
				<div class=section_header>
					<h1 class=title>Contacts</h1>
					<ul class="breadcrumbs d-flex align-items-center">
						<li class=breadcrumbs_item>
							<a href=index.php>HOME</a>
					</li>
						<li class="breadcrumbs_item breadcrumbs_item--current">
							<span>Contacts</span>
						</li>
					</ul>
				</div>
			</div>
			<picture>
				<source data-srcset=img/plan--resize.png srcset=img/plan--resize.png type=image/png data-role=deco>
				<img class="lazy plan" data-src=img/plan--resize.png src=img/plan--resize.html alt=media data-role=deco>
			</picture>
		</div>
	</header>
	<main>
		<section class="info section-nopb">
			<div class=container>
				<div class="info_data row g-0">
					<div class="info_header section_header col-md-6 col-xxl-3" data-order=1>
						<span class=subtitle data-aos=fade-right>Contact us</span>
						<h2 class=title data-aos=fade-right data-aos-delay=30>
							<span class=highlight>Contacts</span> Information</h2>
					</div>
					<div class="info_data-card col-md-6 col-xxl-3" data-aos=fade-left data-order=1>
						<div class="wrapper d-flex flex-column justify-content-between"><i class="icon-location icon"></i>
							<h4 class=title>CHENNAI HEAD OFFICE:</h4>
							<span class=content>KAVERI COMPLEX, SHOP NO. Office no
402, NO.50 (96&104), 4TH FLOOR, 
KAVERI COMPLEX, NUNGAMBAKKAM H.RD., NUNGAMBAKKAM, 
CHENNAI, TAMILNADU -600034, INDIA</span>
							<h4 class=title>BRANCH OFFICE:</h4>
							<h6>DUBAI ADDRESS </h6>
							<span class=content style="text-transform: uppercase;
">105 alsahlil buldg,Al quasis industrial area - 2
Dubai - P.O. Box -81560</span>
							
							<h6>KSA ADDRESS</h6>
							<span class=content  style="text-transform: uppercase;">no:57 near hotel karboosh,Airport road ,jizan,
SAUDI ARABIA KSA</span>
						</div>
					</div>
				
					
					
					<div class="info_data-card col-md-6 col-xxl-3" data-aos=fade-left data-aos-delay=20 data-order=2>
						<div class="wrapper d-flex flex-column justify-content-between">
							<i class="icon-inbox icon">

						</i>  
					
						<div class="group d-flex flex-column">
							
						<h4 class=title>Email</h4>
							<a href=mailto:admin@futuremaxengg.com>admin@futuremaxengg.com</a>
                        <a href=mailto:project@futuremaxengg.com> project@futuremaxengg.com</a>
							 <a href=mailto:purchase@futuremaxengg.com>  purchase@futuremaxengg.com</a>
					</div>
							
							
						</div>
					</div>
				
					<div class="info_data-card col-md-6 col-xxl-3" data-aos=fade-left data-aos-delay=40 data-order=3>
						<div class="wrapper d-flex flex-column justify-content-between"><i class="icon-call icon"></i>
							<h4 class=title>Phone</h4><span class="content d-flex flex-column">
							<a href=tel:+919698448848 class=link>+919698448848</a>
                          <a href="tel:+91 9443949611" class=link>+91 9443949611</a>
						</span>
					</div>
					</div>
				</div>
				</div>
				</section>
        <section class="contact section">
            <div class="container d-flex flex-wrap justify-content-center justify-content-lg-between align-items-end">
                <div class="wrapper wrapper--form col-12 col-lg-12">
                    <div class="contact_header section_header"><span class=subtitle>Contact us</span>
                        <h2 class=title>Get <span class=highlight>In Touch</span></h2>
                        
                    </div>
                    <form method="POST" action="mail_to.php"  enctype="multipart/form-data">
						<input class="contact-form_field contact-form_field--half field required" name="name" id=feedbackName type=text placeholder="Full name"> 
						<input class="contact-form_field contact-form_field--half field required" data-type=tel type=text name="phone" id=feedbackTel placeholder=Phone>
						<input class="contact-form_field field required" data-type=email type=text name="email" id=feedbackEmail placeholder="Email Address"> 
						<textarea class="contact-form_field field required" data-type=message name="message" id=feedbackMessage placeholder=Message></textarea> 
						<input type=submit class="btn btn-info" name="submit" value="Send message">
					</form>


                </div>
                <div class="wrapper wrapper--bg col-12 col-lg-5">
                    
                   
                </div>
            </div>
        </section>
        <div class="contacts_map container-fluid p-0">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.579533860447!2d80.24076331240384!3d13.062414411265864!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a526668e85bc875%3A0xee1e69da697a3e2c!2sKAVERI%20COMPLEX%2C%20Nungambakkam%2C%20Chennai%2C%20Tamil%20Nadu%20600034!5e0!3m2!1sen!2sin!4v1658992043684!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				
				</div>
       
				
			</main>
	<?php include "footer.php"?>
	<button id=scrollToTop type=button>
		<i class="icon icon-arrow_right">

		</i>
	</button>
	<script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
	<script src=js/common.min.js></script>
	<script src=js/demo.js></script>
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-R034PQL5SH">
	</script>
	<script>
	window.dataLayer = window.dataLayer || [];
	function gtag() {dataLayer.push(arguments);}
	gtag('js', new Date());
	gtag('config', 'G-R034PQL5SH');
	</script>
</body>
</html>