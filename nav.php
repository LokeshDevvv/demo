<style>
	.header_navbar-nav_list li#responsive a {
    display: inline-block;
    color: #c3001b;
    font-family: "Hind", sans-serif;
    font-weight: 600;
    font-size: 14px;
		
}
	@media screen and (max-width: 400px) {
  .logo {
    
    width: 300px;
  }
}
	</style>
<header class="header primary-bg" data-page=home2>
        <div class=header_navbar>
            <div class="container d-flex flex-wrap flex-lg-nowrap align-items-center justify-content-between">
                <a class="brand d-inline-flex align-items-center justify-content-center" href=index.php>
                <img data-src=img/content/ind/lolo1.png src=img/content/ind/lolo1.png class=logo>
                       
                    </a>
                <nav class=header_navbar-nav>
                    <ul class=header_navbar-nav_list>
                    <li class=list-item id="<?php if($page=='index'){echo 'responsive';}?>">
                        <a class="link link--single" id="link" href=index.php data-page=home>HOME</a>
                </li>
                        <li class=list-item id="<?php if($page=='about'){echo 'responsive';}?>">
							<a class="link link--single"  href=about1.php data-page=about>About</a>
                    </li>
                    <li class=list-item id="<?php if($page=='services'){echo 'responsive';}?>">
                        <a class="link link--single" href=services.php data-page=services>SERVICES</a>
                </li>

                        <li class=list-item id="<?php if($page=='gallery'){echo 'responsive';}?>">
                            <a class="link link--single" href=gallery.php data-page=projects>GALLERY</a>
                    </li>
                         <li class=list-item id="<?php if($page=='projects'){echo 'responsive';}?>">
                        <a class="link link--single" href=projects.php data-page=services>PROJECTS</a>
                </li>
                        <li class=list-item id="<?php if($page=='contact'){echo 'responsive';}?>">
                        <a class="link link--single" href=contacts.php data-page=contact>CONTACT</a>
                </li>
                       
                      <li class=list-item id="<?php if($page=='contact'){echo 'responsive';}?>">
                      <a href="index.php" class="btn btn-info" role="button" style="border-radius: 30%;padding: 8px;font-size: 12px;">Enquiry Now</a>
                         </li>
                       
                    </ul>
                </nav>
				<button class=hamburger><span class="line line--short"></span>
                 <span class=line>
                    
                 </span>
                 <span class="line line--short"></span> <span class=line></span></button>
            </div>
        </div>
    </header>