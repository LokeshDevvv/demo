<!DOCTYPE html>
<html lang=en>
<?php include "header.php"?>
<link rel="stylesheet" type="text/css" href="engine1/style.css" />
<script type="text/javascript" src="engine1/jquery.js"></script>
	  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
			
            $("#myModal").modal('show');
        });
    </script>
	<style>
		#myModal
		{
			padding-right: 3px;
			display: block;
			padding-left: 0px;
			top: 100px;
		}
		.form-group
		{
			margin-bottom: 0.5rem;
		}
		.modal-header
		{
			padding: 0.5rem 1rem;
		}
		</style>
<body>
	<div id="myModal" class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Fill Up The Form For Contact Us</h5>
                    
                </div>
                <div class="modal-body">
                 
                    <form method="POST" action="mail_too.php" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Enter Your Name <span>*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="Name" required>
                        </div>
						  <div class="form-group">
                            <label>Enter Mobile Number <span>*</span></label>

                            <input type="text" class="form-control" name="number" placeholder="Enter Number" required>
                        </div>
                        <div class="form-group">
                            <label>Enter Your E-Mail ID <span>(Optional)</span></label>

                            <input type="email" class="form-control" name="email" placeholder="Email Address">
                        </div>
                        <div class="form-group">
                            <label>Select Category <span>*</span></label>

                            <select class="form-control" aria-label="Default select example" id="category" onchange="cate1()" name="category">
                          <option selected>Select</option>
                          <option value="Residential">Residential</option>
                          <option value="Commercial">Commercial</option>
                        
                        </select>
                        </div>
                        <div class="form-group">
                            <label>Select Service <span>*</span></label>

                            <select class="form-control" id="sub_category" name="sub_category">
                          <option value="">Select</option>
                        </select>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
						<a href="home.php" class="btn btn-info" role="button">Close</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
	<?php $page='index'; include "nav.php"?>
	  <main>
    <div id="wowslider-container1" style="position: relative;
    margin-top: 60px;">
<div class="ws_images"><ul>
		<li><img src="data1/images/construction2.jpg" alt="construction-2" title="construction-2" id="wows1_0"/></li>
		<li><img src="data1/images/750px.png" alt="750px" title="750px" id="wows1_1"/></li>
		<li><a href=""><img src="data1/images/hvac.jpg" alt="responsive slider" title="HVAC" id="wows1_2"/></a></li>
		<li><img src="data1/images/websitemepbanner.png" alt="website-mep-banner" title="website-mep-banner" id="wows1_3"/></li>
	</ul></div>
<div class="ws_shadow"></div>
</div>	
<script type="text/javascript" src="engine1/wowslider.js"></script>
<script type="text/javascript" src="engine1/script.js"></script> 
        <section class="hero section">
            <div class="container d-flex flex-wrap flex-xl-nowrap align-items-xl-center justify-content-between">
                <div class="hero_header section_header col-xl-auto">
                    <span class=subtitle data-aos=fade-down>INTRODUCTION</span>
                    <h2 class=title data-aos=fade-right>FUTURE MAX <span class=highlight>ENGINEERING CO</span>
                </h2>
                    <p  style="text-align:justify;" class=text data-aos=fade-up data-aos-delay=20>FUTURE MAX ENGINEERS is a major player in Electro-mechanical fields has a good
C.V for Supplies and Turnkey Projects and well-known customers in the UAE Oman, KSA, Qatar & indian market.</p>

                    <ul class=hero_header-list>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=30><i class="icon-arrow_right icon"></i>&nbsp; Residential & Housing</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=30><i class="icon-arrow_right icon"></i>&nbsp; Commercial & Businesses</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=40><i class="icon-arrow_right icon"></i>&nbsp; Administrative & Organizations</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=40><i class="icon-arrow_right icon"></i>&nbsp; Governmental & Public</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=30><i class="icon-arrow_right icon"></i>&nbsp; Touristic & Hotels, Resorts</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=30><i class="icon-arrow_right icon"></i>&nbsp; Educational & Cultural</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=40><i class="icon-arrow_right icon"></i>&nbsp; Trade Centers & Malls, Hyper</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=40><i class="icon-arrow_right icon"></i>&nbsp; Sport & Clubs</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=40><i class="icon-arrow_right icon"></i>&nbsp; Industrial & Factorial</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=30><i class="icon-arrow_right icon"></i>&nbsp; Sites & Open Areas</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=30><i class="icon-arrow_right icon"></i>&nbsp; Pharma’s labs & hospitals labs</li>
                        <li class="hero_header-list_item d-flex align-items-center" data-aos=fade-up data-aos-delay=40><i class="icon-arrow_right icon"></i>&nbsp; Annual maintenance</li>
                
                    </ul>
                </div>
                <div class=hero_img data-aos=zoom-in data-aos-duration=700>
                    <picture>
                        <source data-srcset=img/content/about/about.jpg srcset=img/content/about/about.jpg type=image/webp>
                        <img class="hero_img-img lazy" data-src=img/content/about/about.jpg src=img/content/about/about.jpg alt=media>
                    </picture>
                </div>
            </div>
        </section>   
        <section class="projects primary-bg section">
            <div class=container>
                <div class="projects_header section_header">
                    <h2 class=title data-aos=fade-right data-aos-duration=500 style="color:#001f3f;">Our <span class=highlight> Projects</span></h2>
                </div>
                <ul class="projects_list row g-0">
                    <li class="projects_list-item col-12 col-md-4" data-order=1>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper data-aos=fade-right>
                                <picture>
                                    <source data-srcset=img/content/ind/el2.jpg srcset=img/content/ind/el2.jpg type=image/webp>
                                    <img class="projects_list-item_img lazy" data-src=img/content/index/projects/project01.jpg src=img/content/index/projects/project01.jpg alt="Jazzy Elite Construction Shopping Center">
                                </picture>
                            </div>
                            <div class=text-wrapper>
                                <h3 class=projects_list-item_title data-aos=fade-up style="color:#001f3f;">ELECTRICAL</h3>
                                <div class="projects_list-item_info d-flex flex-wrap align-items-center justify-content-between">
                                    <span class=separator data-aos=slide-right>
                                    </span> 
                                    <span class="location d-flex align-items-center" data-aos=fade-up>                                       
                                    </span>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="projects_list-item col-12 col-md-4" data-order=2>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper data-aos=fade-right>
                                <picture>
                                    <source data-srcset=img/content/ind/el3.jpg srcset=img/content/ind/el3.jpg type=image/webp>
                                    <img class="projects_list-item_img lazy" data-src=img/content/index/projects/project02.jpg src=img/content/index/projects/project02.jpg alt="Fresh Concept Construction Renovation">
                                </picture>
                            </div>
                            <div class=text-wrapper>
                                <h3 class=projects_list-item_title data-aos=fade-up style="color:#001f3f;">PLUMBING</h3>
                                <div class="projects_list-item_info d-flex flex-wrap align-items-center justify-content-between">
                                    <span class=separator data-aos=slide-right></span> <span class="location d-flex align-items-center" data-aos=fade-up>                                      
                                    </span>                                      
                                            </div>
                            </div>
                        </div>
                    </li>
                    <li class="projects_list-item col-12 col-md-4" data-order=3>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper data-aos=fade-right>
                                <picture>
                                    <source data-srcset=img/content/ind/el4.jpg srcset=img/content/ind/el4/jpg type=image/webp>
                                    <img class="projects_list-item_img lazy" data-src=img/content/index/projects/project03.jpg src=img/content/index/projects/project03.jpg alt="Installation a  Supply System">
                                </picture>
                            </div>
                            <div class=text-wrapper>
                                <h3 class=projects_list-item_title data-aos=fade-up style="color:#001f3f;">HVAC</h3>
                                <div class="projects_list-item_info d-flex flex-wrap align-items-center justify-content-between">
                                    <span class=separator data-aos=slide-right>
                                    </span> 
                                    <span class="location d-flex align-items-center" data-aos=fade-up>
                                    </span> 
                                    </div>
                            </div>
                        </div>
                    </li>
                    <li class="projects_list-item col-12 col-md-4" data-order=4>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper data-aos=fade-right>
                                <picture>
                                    <source data-srcset=img/content/ind/el6.jpg srcset=img/content/ind/el6.jpg type=image/webp>
                                    <img class="projects_list-item_img lazy" data-src=img/content/index/projects/project04.jpg src=img/content/index/projects/project04.jpg alt="Reconstruction of Old Factory Building">
                                </picture>
                            </div>
                            <div class=text-wrapper>
                                <h3 class=projects_list-item_title data-aos=fade-up style="color:#001f3f;">FIRE FIGHTING</h3>
                                <div class="projects_list-item_info d-flex flex-wrap align-items-center justify-content-between">
                                    <span class=separator data-aos=slide-right>
                                    </span>
                                     <span class="location d-flex align-items-center" data-aos=fade-up>                                       
                                    </span>
                                    </div>
                            </div>
                        </div>
                    </li>
                    <li class="projects_list-item col-12 col-md-4" data-order=4>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper data-aos=fade-right>
                                <picture>
                                    <source data-srcset=img/content/ind/el7.jpg srcset=img/content/ind/el7.jpg type=image/webp>
                                    <img class="projects_list-item_img lazy" data-src=img/content/index/projects/project04.jpg src=img/content/index/projects/project04.jpg alt="Reconstruction of Old Factory Building">
                                </picture>
                            </div>
                            <div class=text-wrapper>
                                <h3 class=projects_list-item_title data-aos=fade-up style="color:#001f3f;">FACILITY MANAGEMENT</h3>
                                <div class="projects_list-item_info d-flex flex-wrap align-items-center justify-content-between">
                                    <span class=separator data-aos=slide-right>
                                    </span>
                                     <span class="location d-flex align-items-center" data-aos=fade-up>                                                                           
                                    </span>                                      
                                        </div>
                            </div>
                        </div>
                    </li>
                    <li class="projects_list-item col-12 col-md-4" data-order=4>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper data-aos=fade-right>
                                <picture>
                                    <source data-srcset=img/content/ind/el8.jpg srcset=img/content/ind/el8.jpg type=image/webp><img class="projects_list-item_img lazy" data-src=img/content/index/projects/project04.jpg src=img/content/index/projects/project04.jpg alt="Reconstruction of Old Factory Building">
                                </picture>
                            </div>
                            <div class=text-wrapper>
                                <h3 class=projects_list-item_title data-aos=fade-up style="color:#001f3f;">BULIDING MAINTENANCE </h3>
                                <div class="projects_list-item_info d-flex flex-wrap align-items-center justify-content-between">
                                    <span class=separator data-aos=slide-right>
                                    </span> 
                                    <span class="location d-flex align-items-center" data-aos=fade-up>
                                    </span>       
                             </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
        <section class="spots section" >
            <div class="container d-flex flex-wrap flex-lg-nowrap"style=" background-color: white">
                <div class=wrapper>
                    <div class="spots_header section_header">
                        <h2 class=title><span class=highlight>FUTURE MAX</span> ENGINEERING CO</h2>
                    </div>
                    <div class=spots_map>
                        <picture>
                            <source data-srcset=img/content/ind/el11.jpg srcset=img/content/ind/el11.jpg type=image/webp data-role=deco>
                            <img class="spots_map-map lazy" data-src=img/content/ind/el11.jpg src=img/content/ind/el11.jpg  data-role=deco>
                        </picture>
                    </div>
                </div>
                <div class="spots_info col-lg-6 col-xl-auto">
                <p class=text data-aos=fade-up data-aos-delay=20></p>
                    <p  style="text-align:justify;">FUTUREMAX ENGINEERS has specialized Departments and each department is divided to cover the different types and styles of property, plants, buildings and construction.</p>
                    <div class="wrapper d-flex flex-column align-items-start justify-content-center justify-content-sm-start">
                        <div class=spots_info-number>
                            <h2 class="countNum number" data-suffix=+ data-value=200>0</h2>
                            <span class=label>Active Projects in Civil Engineering</span>
                        </div>
                        <div class=spots_info-number>
                            <h2 class="countNum number" data-suffix=% data-value=99>0</h2>
                            <span class=label>Building Control Approval Rate</span>
                        </div>
                    </div><a class="spots_info-btn btn" href=about1.php>About company</a>
                </div>
            </div>
        </section>      
        <section class="blog section">
            <div class=container>
                <div class="wrapper d-flex flex-wrap align-items-end justify-content-sm-between">
                    <div class="blog_header section_header">                       
                        <h2 class=title data-aos=fade-right data-aos-duration=500>Latest From the <span class=highlight>projects</span>
                    </h2>
                    </div>
                    <a class="btn blog_btn" href=projects.php>projects</a>
                </div>
                <ul class="blog_list row g-0">
                    <li class="blog_list-item col-12 col-md-6 col-lg-4" data-aos=fade-up data-order=1>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper>
                                <picture>
                                    <source data-srcset=img/content/ind/el09.jpg srcset=img/content/ind/el09.jpg type=image/webp>
                                    <img class=lazy data-src=img/content/blog/latest/latest01.jpg src=img/content/blog/latest/latest01.jpg alt="Impact of Technology on Construction Finance">
                                </picture>
                            </div>
                            <div class="text-wrapper d-flex flex-column justify-content-between">                              
                                <h4 class=title>High voltage</h4>
                                <p  style="text-align:justify;">Future max engineering Co, high voltage & low voltage systems that distributes power
where is needed, safely andreliably, while
providing optimal protection for personnel
and equipment.</p>
                                <div class=divider--link>
                                    <a class="link link-arrow" href=electrical.php>Read more<i class=icon-arrow_right></i>
                                </a>
                            </div>
                            </div>
                        </div>
                    </li>
                    <li class="blog_list-item col-12 col-md-6 col-lg-4" data-aos=fade-up data-aos-delay=50 data-order=2>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper>
                                <picture>
                                    <source data-srcset=img/content/ind/el07.jpg srcset=img/content/ind/el07.jpg type=image/webp>
                                    <img class=lazy data-src=img/content/ind/el07.jpg src=img/content/ind/el07.jpg alt="Composite Materials – Applications for the Future">
                                </picture>
                            </div>
                            <div class="text-wrapper d-flex flex-column justify-content-between">                              
                                <h4 class=title>Plumbing</h4>
                                <p  style="text-align:justify;">Works puts lots of
emphasis to ensure that every plumbing system installed isequipped Well sized and securely 
connected pipes, drainsfittings, values with valve assemblies and devices for theproper 
distribution of water.</p>
                                <div class=divider--link><a class="link link-arrow" href=plumbing.php>Read more <i class=icon-arrow_right>
                                </i>
                            </a>
                            </div>
                            </div>
                        </div>
                    </li>
                    <li class="blog_list-item col-12 col-md-6 col-lg-4" data-aos=fade-up data-aos-delay=100 data-order=3>
                        <div class="wrapper d-flex flex-column justify-content-between">
                            <div class=img-wrapper>
                                <picture>
                                    <source data-srcset=img/content/ind/hg.jpg srcset=img/content/ind/hg.jpg type=image/webp><img class=lazy data-src=img/content/blog/latest/latest03.jpg src=img/content/blog/latest/latest03.jpg alt="Possibly Perfect Way to Build Bridges">
                                </picture>
                            </div>
                            <div class="text-wrapper d-flex flex-column justify-content-between">
                                
                                <h4 class=title>MECHANICAL</h4>
                                <p  style="text-align:justify;">We install, maintain and repair climate-control systems in
homes, schools, hospital, factories, offices, laboratories
thermal comfort and maintaining good indoor air quality
areour main purpose.</p>
                                <div class=divider--link>
                                    <a class="link link-arrow" href=mechanical.php>Read more<i class=icon-arrow_right>
                                </i>
                            </a>
                            </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>      
    </main>
    <?php include "footer.php"?>
    <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src=js/common.min.js></script>
    <script src=js/index.min.js></script>
    <script src=js/demo.js></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-R034PQL5SH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
                  function gtag(){dataLayer.push(arguments);}
                  gtag('js', new Date());
                  gtag('config', 'G-R034PQL5SH');
    </script>
	<script>
    function cate1() {
        var cate1 = document.getElementById("category").value;
        if (cate1.length <= 0) {
            $("#sub_category").html("<option value=''>hg</option>");
        } else {
            $.ajax({
                url: 'functions.php',
                method: "POST",
                data: {
                    get_second_cate: cate1
                },
                success: function(data) {
                    $("#sub_category").html(data);
                }
            });
        }
    }
</script>
</body>
</html>