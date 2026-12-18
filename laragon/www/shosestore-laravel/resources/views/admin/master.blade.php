<!DOCTYPE html>
<html>
<head>
    <title>@yield('page-title') - CMS Panel</title>
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta content="" name="description" />
    <meta content="" name="author" />

    <!-- CSS STYLES -->
    <link href="{{ asset('assets/plugins/pace/pace-theme-flash.css') }}" rel="stylesheet" type="text/css" media="screen"/>
    <link href="{{ asset('assets/plugins/jquery-slider/css/jquery.sidr.light.css') }}" rel="stylesheet" type="text/css" media="screen"/>
    <link href="{{ asset('assets/plugins/boostrapv3/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/plugins/boostrapv3/css/bootstrap-theme.min.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/plugins/font-awesome/css/font-awesome.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/animate.min.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/css/custom-icon-set.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('assets/plugins/bootstrap-tag/bootstrap-tagsinput.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/css/datepicker.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dropzone.css') }}" rel="stylesheet">

    <!-- CORE JS FRAMEWORK--> 
    <script src="{{ asset('assets/plugins/jquery-1.8.3.min.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/plugins/jquery-ui/jquery-ui-1.10.1.custom.min.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/plugins/boostrapv3/js/bootstrap.min.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/plugins/breakpoints.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/plugins/jquery-unveil/jquery.unveil.min.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/plugins/jquery-block-ui/jqueryblockui.js') }}" type="text/javascript"></script> 
    
    <!-- PAGE LEVEL JS -->    
    <script src="{{ asset('assets/plugins/jquery-slider/jquery.sidr.min.js') }}" type="text/javascript"></script>    
    <script src="{{ asset('assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/plugins/pace/pace.min.js') }}" type="text/javascript"></script>  
    <script src="{{ asset('assets/plugins/jquery-numberAnimate/jquery.animateNumbers.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/bootstrap-tag/bootstrap-tagsinput.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/jquery.stringToSlug.min.js') }}" type="text/javascript"></script>

    <!-- CORE TEMPLATE JS --> 
    <script src="{{ asset('assets/js/core.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/js/chat.js') }}" type="text/javascript"></script> 
    <script src="{{ asset('assets/js/demo.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/my_script.js') }}"></script>
</head>

<body class="">

<!-- BEGIN HEADER -->
<div class="header navbar navbar-inverse"> 
    <div class="navbar-inner">
        <div class="header-seperation"> 
            <ul class="nav pull-left notifcation-center" id="main-menu-toggle-wrapper" style="display:none">    
                <li class="dropdown">
                    <a id="main-menu-toggle" href="#main-menu" class="">
                        <div class="iconset top-menu-toggle-white"></div>
                    </a>
                </li>        
            </ul>
            <h4><strong style="color:white">AFA SMS<br>CMS Panel</strong></h4>
        </div>
        
        <div class="header-quick-nav"> 
            <div class="pull-right"> 
                <div class="chat-toggler">  
                    <a href="#">
                        <div class="user-details"> 
                            <div class="username">
                                <span class="bold">{{Auth::user()->name}}</span>
                            </div>                      
                        </div> 
                        &nbsp; &nbsp; &nbsp; &nbsp; 
                    </a>    
                </div>
                
                <ul class="nav quick-section">
                    <li class="quicklinks"> 
                        <a data-toggle="dropdown" class="dropdown-toggle pull-right" href="#" id="user-options">
                            <div class="iconset top-settings-dark"></div>   
                        </a>
                        <ul class="dropdown-menu pull-right" role="menu" aria-labelledby="user-options">
                            <li><a href="#" target="_blank">Preview</a></li>
                            <li><a href="#">Change Password</a></li>
                            <li class="divider"></li>                 
                            <li><a href="#"><i class="fa fa-power-off"></i>&nbsp;&nbsp;Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div> 
    </div>
</div>
<!-- END HEADER -->

<!-- MAIN CONTAINER WRAPPER -->
<div class="page-container row-fluid">

    <!-- BEGIN SIDEBAR -->
    <div class="page-sidebar" id="main-menu"> 
        <div class="page-sidebar-wrapper" id="main-menu-wrapper">
            <!-- MINI-PROFILE -->
            <div class="user-info-wrapper"> 
                <div class="user-info">
                    <div class="greeting">Welcome</div>
                    <div class="username"><span class="semi-bold">{{ Auth::user()->name }}</span></div>
                </div>
            </div>
            <!-- END MINI-PROFILE -->
            
            <!-- SIDEBAR MENU --> 
            <p class="menu-title">Navigation</p>
            <ul>
                <!-- Dashboard Link -->
                <li class="{{ Route::is('dashboard*') || request()->is('dashboard') ? 'start active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fa fa-th-large"></i>
                        <span class="title">Dashboard</span>
                        @if(Route::is('dashboard*') || request()->is('dashboard'))<span class="selected"></span>@endif
                    </a>
                </li>

                <!-- FAQs Section -->
                <li class="{{ Route::is('faqcategories.*') ? 'start active' : '' }}">
                    <a href="{{ Route('faqcategories.all') }}">
                        <i class="fa fa-folder-o"></i>
                        <span class="title">FAQ Categories</span>
                        @if(Route::is('faqcategories.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('faq.*') ? 'start active' : '' }}">
                    <a href="{{ Route('faq.all') }}">
                        <i class="fa fa-question-circle"></i>
                        <span class="title">FAQs</span>
                        @if(Route::is('faq.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <!-- E-Commerce / Store Management -->
                <li class="{{ Route::is('category.*') ? 'start active' : '' }}">
                    <a href="{{ Route('category.all') }}">
                        <i class="fa fa-list-alt"></i>
                        <span class="title">Categories</span>
                        @if(Route::is('category.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('product.*') ? 'start active' : '' }}">
                    <a href="{{ Route('product.all') }}">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="title">Products</span>
                        @if(Route::is('product.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('brand.*') ? 'start active' : '' }}">
                    <a href="{{ Route('brand.all') }}">
                        <i class="fa fa-tags"></i>
                        <span class="title">Brands</span>
                        @if(Route::is('brand.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <!-- Media & Content -->
                <li class="{{ Route::is('slider.*') ? 'start active' : '' }}">
                    <a href="{{ Route('slider.all') }}">
                        <i class="fa fa-sliders"></i>
                        <span class="title">Sliders</span>
                        @if(Route::is('slider.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <li class="{{ Route::is('contact.*') ? 'start active' : '' }}">
                    <a href="{{ Route('contact.all') }}">
                        <i class="fa fa-phone"></i>
                        <span class="title">contacts</span>
                        @if(Route::is('contact.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <li class="{{ Route::is('info.*') ? 'start active' : '' }}">
                    <a href="{{ Route('info.all') }}">
                        <i class="fa fa-phone"></i>
                        <span class="title">customer question</span>
                        @if(Route::is('info.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <li class="{{ Route::is('admin.feature_banner.*') ? 'start active' : '' }}">
                    <a href="{{ Route('admin.feature_banner.all') }}">
                        <i class="fa fa-picture-o"></i>
                        <span class="title">Feature Banners</span>
                        @if(Route::is('admin.feature_banner.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('post.*') ? 'start active' : '' }}">
                    <a href="{{ Route('post.all') }}">
                        <i class="fa fa-pencil-square-o"></i>
                        <span class="title">Blog Posts</span>
                        @if(Route::is('post.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <!-- Pages & Info Management -->
                <li class="{{ Route::is('header.*') ? 'start active' : '' }}">
                    <a href="{{ Route('header.all') }}">
                        <i class="fa fa-header"></i>
                        <span class="title">Header Info</span>
                        @if(Route::is('header.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('aboutinfo.*') ? 'start active' : '' }}">
                    <a href="{{ Route('aboutinfo.all') }}">
                        <i class="fa fa-info-circle"></i>
                        <span class="title">About Info</span>
                        @if(Route::is('aboutinfo.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('team.*') ? 'start active' : '' }}">
                    <a href="{{ Route('team.all') }}">
                        <i class="fa fa-users"></i>
                        <span class="title">Team Members</span>
                        @if(Route::is('team.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('testimonials.*') ? 'start active' : '' }}">
                    <a href="{{ Route('testimonials.all') }}">
                        <i class="fa fa-quote-left"></i>
                        <span class="title">Testimonials</span>
                        @if(Route::is('testimonials.*'))<span class="selected"></span>@endif
                    </a>
                </li>

                <!-- Footer Settings -->
                <li class="{{ Route::is('footerlinks.*') ? 'start active' : '' }}">
                    <a href="{{ Route('footerlinks.all') }}">
                        <i class="fa fa-link"></i>
                        <span class="title">Footer Links</span>
                        @if(Route::is('footerlinks.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('footerinfo.*') ? 'start active' : '' }}">
                    <a href="{{ Route('footerinfo.all') }}">
                        <i class="fa fa-file-text-o"></i>
                        <span class="title">Footer Info</span>
                        @if(Route::is('footerinfo.*'))<span class="selected"></span>@endif
                    </a>
                </li>
                <li class="{{ Route::is('copyright.*') ? 'start active' : '' }}">
                    <a href="{{ Route('copyright.all') }}">
                        <i class="fa fa-copyright"></i>
                        <span class="title">Copyright Info</span>
                        @if(Route::is('copyright.*'))<span class="selected"></span>@endif
                    </a>
                </li>
            </ul>
            <!-- END SIDEBAR MENU -->
        </div>
        
        <div class="footer-widget">     
            <a href="http://www.alfateemacademy.com" target="_blank"> Al-Fateem Academy <small>&reg;</small> </a>
        </div>
    </div>
    <!-- END SIDEBAR --> 

    <!-- MAIN CONTENT INJECTED HERE -->
    @yield('main-content')
    
</div>
<!-- END MAIN CONTAINER WRAPPER -->

<script>
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            const titleValue = this.value;
            
            const slugValue = titleValue
                .toLowerCase()                   
                .trim()                          
                .replace(/[^\w\s-]/g, '')        
                .replace(/[\s_-]+/g, '-')        
                .replace(/^-+|-+$/g, '');        

            slugInput.value = slugValue;
        });
    }
</script>
</body>
</html>