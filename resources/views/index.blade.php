<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en" prefix="og: http://ogp.me/ns#">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Roboto+Slab:wght@300;400&display=swap">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" id="mw-template-design-vars-child" media="all">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/corp.css') }}?v=corp2" type="text/css">
</head>
<body class="Corp">
<div id="main-container" class="corp-main-container">

    {{-- ===== Masthead: logo (left) + social links & search (right) ===== --}}
    <header id="header-master-holder" class="corp-header">
        <div id="header-master" class="corp-header-inner">
            <div class="container">
                <div class="row align-items-center corp-header-row g-3">
                    <div class="col-6 col-md-auto corp-logo-col">
                        <a href="{{ site_url() }}" id="logo" class="corp-wordmark" style="font-family:'Roboto Slab',serif;font-weight:400;font-size:24px;color:#2974ab;text-decoration:none">Meridian<span style="color:#1f2a36;font-weight:700"> Partners</span></a>
                    </div>
                    <div class="col-6 col-md corp-header-tools">
                        <div id="main-menu" class="corp-header-tools-inner">
                            <module type="social_links" id="social-links-header"/>
                            <module type="search" template="autocomplete" id="header-search"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ===== Body: left sidebar navigation + main editable content ===== --}}
    <div id="content-holder" class="corp-content-holder">
        <div class="container">
            <div class="box-container corp-box-container">
                <div class="row corp-box-row">
                    <aside class="col-12 col-md-3 corp-sidebar">
                        <div class="corp-sidebar-inner">
                            <module type="menu" template="default" menu_name="sidebar_menu" id="sidebar_menu"/>
                        </div>
                    </aside>

                    <div class="col-12 col-md-9 corp-content-col">
                        <div class="edit corp-main-content main-content" field="content" rel="content">
                            <img src="{{ template_asset('img/home.png') }}" class="element img-fluid corp-hero-img" alt="">
                            <h2 class="text-center corp-main-title">About us</h2>
                            <hr class="corp-rule">
                            <p class="element">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                Maecenas dapibus, massa commodo rutrum cursus, eros felis semper nulla, non tristique dui urna eget est.
                                Nullam tempus feugiat lacinia. Fusce tincidunt diam a scelerisque ullamcorper. Integer sit amet urna quis
                                purus tincidunt consequat a nec magna.
                            </p>
                            <p class="element">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                Maecenas dapibus, massa commodo rutrum cursus, eros felis semper nulla, non tristique dui urna eget est.
                                Nullam tempus feugiat lacinia. Fusce tincidunt diam a scelerisque ullamcorper. Integer sit amet urna quis
                                purus tincidunt consequat a nec magna.
                            </p>
                            <p class="element">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                Maecenas dapibus, massa commodo rutrum cursus, eros felis semper nulla, non tristique dui urna eget est.
                                Nullam tempus feugiat lacinia. Fusce tincidunt diam a scelerisque ullamcorper. Integer sit amet urna quis
                                purus tincidunt consequat a nec magna.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Footer: editable copyright (shared) + powered-by ===== --}}
    <footer id="footer" class="corp-footer">
        <div class="container">
            <div class="row align-items-center corp-footer-row">
                <div class="col-12 col-md corp-copyright" id="copyright">
                    <div class="edit" field="footer-left" rel="global">
                        <p class="element">Copyright &copy; All rights reserved</p>
                    </div>
                </div>
                <div class="col-12 col-md-auto corp-powered" id="powered">
                    <a href="https://microweber.com" target="_blank" rel="noopener">Powered by Microweber</a>
                </div>
            </div>
        </div>
    </footer>

</div>
</body>
</html>
