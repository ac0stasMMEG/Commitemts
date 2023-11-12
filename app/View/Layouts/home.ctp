<!DOCTYPE html>
<html style="font-size: 16px;" lang="es">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta charset="utf-8">
		<meta name="keywords" content="​Portal Plan Igualdad">
		<meta name="description" content="">
		<title>Landing Page</title>
		<?php 

        echo $this->Html->meta('icon');
        echo $this->Html->meta(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no']);

        echo $this->Html->css('Estilo.css');
        echo $this->Html->css('Landingpage.css');

        echo $this->Html->script('jquery.js');
        echo $this->Html->script('menu.js');

        echo $this->fetch('meta');
        echo $this->fetch('css');
        echo $this->fetch('script');
		?>
		<link id="u-theme-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i|Open+Sans:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i">
		<link id="u-page-google-font" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato:100,100i,300,300i,400,400i,700,700i,900,900i">

		<meta name="theme-color" content="#478ac9">
		<meta property="og:title" content="Copia de Landingpage">
		<meta property="og:type" content="website">
		<meta data-intl-tel-input-cdn-path="intlTelInput/">
	</head>
  <body data-path-to-root="./" data-include-products="false" class="u-body u-xl-mode" data-lang="es"><header class="u-clearfix u-custom-color-4 u-header u-header" id="sec-7150"><nav class="u-menu u-menu-one-level u-offcanvas u-menu-1" data-responsive-from="SM">
        <div class="menu-collapse" style="font-size: 1rem; letter-spacing: 0px;">
          <a class="u-button-style u-custom-left-right-menu-spacing u-custom-padding-bottom u-custom-top-bottom-menu-spacing u-nav-link u-text-active-palette-1-base u-text-hover-palette-2-base" href="#" style="padding: 8px; font-size: calc(1em + 16px);">
            <svg class="u-svg-link" viewBox="0 0 24 24"><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#menu-hamburger"></use></svg>
            <svg class="u-svg-content" version="1.1" id="menu-hamburger" viewBox="0 0 16 16" x="0px" y="0px" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns="http://www.w3.org/2000/svg"><g><rect y="1" width="16" height="2"></rect><rect y="7" width="16" height="2"></rect><rect y="13" width="16" height="2"></rect>
</g></svg>
          </a>
        </div>
        <div class="u-custom-menu u-nav-container">
          <ul class="u-nav u-unstyled u-nav-1">
            <li class="u-nav-item"><a class="u-button-style u-nav-link u-text-active-palette-1-base u-text-hover-palette-2-base" href="dashboard" style="padding: 10px 20px;"><?php echo __('Dashboard'); ?></a>
            </li>
        </ul>
        </div>
        <div class="u-custom-menu u-nav-container-collapse">
          <div class="u-black u-container-style u-inner-container-layout u-opacity u-opacity-95 u-sidenav">
            <div class="u-inner-container-layout u-sidenav-overflow">
              <div class="u-menu-close"></div>
              <ul class="u-align-center u-nav u-popupmenu-items u-unstyled u-nav-2"><li class="u-nav-item"><a class="u-button-style u-nav-link" href="#">Ministerio</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link" href="#">Sistema</a>
</li><li class="u-nav-item"><a class="u-button-style u-nav-link" href="#">Informaciòn</a>
</li></ul>
            </div>
          </div>
          <div class="u-black u-menu-overlay u-opacity u-opacity-70"></div>
        </div>
      </nav><img class="u-image u-image-default u-preserve-proportions u-image-1" src="../img/logoministerio.png" alt="" data-image-width="127" data-image-height="117"><img class="u-image u-image-default u-image-2" src="../img/Recurso13.png" alt="" data-image-width="284" data-image-height="61"></header>
    <section class="u-clearfix u-container-align-center u-custom-color-5 u-hidden-sm u-section-1" id="carousel_b4a3">
      <div class="u-clearfix u-sheet u-sheet-1">
        <div class="data-layout-selected u-clearfix u-expanded-width u-gutter-0 u-layout-wrap u-layout-wrap-1">
          <div class="u-layout">
            <div class="u-layout-row">
              <div class="u-align-left u-container-align-center-sm u-container-align-center-xs u-container-style u-layout-cell u-left-cell u-size-42 u-layout-cell-1">
                <div class="u-container-layout u-container-layout-1">
                  <h1 class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-grey-90 u-text-1" data-animation-out="0">Sistema de Compromisos<br>
                  </h1>
                  <h3 class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-black u-text-2"> Instrumentos de gestión de los </h3>
                  <h4 class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-grey-90 u-text-3"> compromisos
ministeriales</h4>
                  <img class="u-image u-image-default u-image-1" src="../img/Boton.png" alt="" data-image-width="410" data-image-height="91">
                </div>
              </div>
              <div class="u-container-align-center-sm u-container-align-center-xs u-container-style u-image u-image-contain u-layout-cell u-right-cell u-shape-rectangle u-size-18 u-image-2" data-image-width="640" data-image-height="633">
                <div class="u-container-layout u-valign-top u-container-layout-2"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="u-align-center u-clearfix u-valign-middle-md u-section-2" id="sec-bc93">
      <div class="data-layout-selected u-clearfix u-custom-color-3 u-expanded-width u-gutter-0 u-layout-wrap u-layout-wrap-1">
        <div class="u-gutter-0 u-layout">
          <div class="u-layout-row">
            <div class="u-container-align-center-sm u-container-align-center-xs u-container-style u-layout-cell u-size-23 u-layout-cell-1">
              <div class="u-container-layout u-valign-middle-sm u-valign-middle-xs u-container-layout-1">
                <img class="custom-expanded u-align-center-xs u-image u-image-contain u-image-1" src="../img/Recurso1.png" data-image-width="640" data-image-height="633">
              </div>
            </div>
            <div class="u-container-style u-layout-cell u-size-37 u-layout-cell-2">
              <div class="u-container-layout u-container-layout-2">
                <h3 class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-1">Reseña del plan y cifras<br>
                </h3>
                <p class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-2"> Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="u-align-center u-clearfix u-grey-15 u-section-3" id="sec-4842">
      <div class="u-clearfix u-sheet u-sheet-1">
        <div class="u-expanded-width u-tab-links-align-left u-tabs u-tabs-1">
          <ul class="u-border-2 u-border-palette-1-base u-spacing-10 u-tab-list u-unstyled" role="tablist">
            <li class="u-tab-item u-tab-item-1" role="presentation">
              <a class="active u-active-custom-color-3 u-button-style u-grey-5 u-tab-link u-text-active-white u-text-black u-tab-link-1" id="tab-93fc" href="#link-tab-93fc" role="tab" aria-controls="link-tab-93fc" aria-selected="true">Info 1</a>
            </li>
            <li class="u-tab-item" role="presentation">
              <a class="u-active-custom-color-3 u-button-style u-grey-5 u-tab-link u-text-active-white u-text-black u-tab-link-2" id="link-tab-14b7" href="#tab-14b7" role="tab" aria-controls="tab-14b7" aria-selected="false">Info 2</a>
            </li>
            <li class="u-tab-item" role="presentation">
              <a class="u-active-custom-color-3 u-button-style u-grey-5 u-tab-link u-text-active-white u-text-black u-tab-link-3" id="link-tab-2917" href="#tab-2917" role="tab" aria-controls="tab-2917" aria-selected="false">Info 3</a>
            </li>
          </ul>
          <div class="u-tab-content">
            <div class="u-container-style u-grey-5 u-tab-active u-tab-pane u-tab-pane-1" id="link-tab-93fc" role="tabpanel" aria-labelledby="tab-93fc">
              <div class="u-container-layout u-container-layout-1"></div>
            </div>
            <div class="u-container-style u-grey-5 u-tab-pane u-tab-pane-2" id="tab-14b7" role="tabpanel" aria-labelledby="link-tab-14b7">
              <div class="u-container-layout u-valign-top u-container-layout-2">
                <p class="u-text u-text-default u-text-1">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.<br>
                  <br>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.&nbsp;Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. 
                </p>
              </div>
            </div>
            <div class="u-container-style u-grey-5 u-tab-pane u-tab-pane-3" id="tab-2917" role="tabpanel" aria-labelledby="link-tab-2917">
              <div class="u-container-layout u-container-layout-3">
                <h4 class="u-text u-text-default u-text-2">Texto de ejemplo</h4>
                <p class="u-text u-text-default u-text-3"> Lorem ipsum dolor sit amet</p>
              </div>
            </div>
          </div>
        </div>
        <img class="u-image u-image-contain u-image-default u-image-1" src="../img/Recurso32.png" alt="" data-image-width="586" data-image-height="787">
        <img class="u-image u-image-contain u-image-default u-preserve-proportions u-image-2" src="../img/Recurso15.png" alt="" data-image-width="236" data-image-height="63">
      </div>
    </section>
    <section class="u-clearfix u-custom-color-4 u-section-4" id="sec-489e">
      <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
        <div class="u-expanded-width u-list u-list-1">
          <div class="u-repeater u-repeater-1">
            <div class="u-align-center u-container-style u-list-item u-repeater-item">
              <div class="u-container-layout u-similar-container u-container-layout-1">
                <h1 class="u-text u-text-custom-color-5 u-text-default u-title u-text-1" data-animation-name="counter" data-animation-event="scroll" data-animation-duration="3000">72</h1>
                <p class="u-text u-text-2">Lorem ipsum dolor sit amet</p>
              </div>
            </div>
            <div class="u-align-center u-container-style u-list-item u-repeater-item">
              <div class="u-container-layout u-similar-container u-container-layout-2">
                <h1 class="u-text u-text-custom-color-5 u-text-default u-title u-text-3" data-animation-name="counter" data-animation-event="scroll" data-animation-duration="3000">100</h1>
                <p class="u-text u-text-default u-text-4">Lorem ipsum dolor sit amet</p>
              </div>
            </div>
            <div class="u-align-center u-container-style u-list-item u-repeater-item">
              <div class="u-container-layout u-similar-container u-container-layout-3">
                <h1 class="u-text u-text-custom-color-5 u-text-default u-title u-text-5" data-animation-name="counter" data-animation-event="scroll" data-animation-duration="3000">87</h1>
                <p class="u-text u-text-default u-text-6">Lorem ipsum dolor sit amet</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="u-clearfix u-grey-15 u-section-5" id="sec-71ce">
      <div class="u-clearfix u-sheet u-valign-middle-md u-valign-middle-sm u-valign-middle-xs u-sheet-1">
        <div class="data-layout-selected u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
          <div class="u-layout">
            <div class="u-layout-row">
              <div class="u-container-style u-layout-cell u-shape-rectangle u-size-60 u-layout-cell-1">
                <div class="u-container-layout u-valign-middle u-container-layout-1">
                  <h3 class="u-align-center-sm u-align-center-xs u-align-right-lg u-align-right-md u-align-right-xl u-text u-text-1">Información<br>
                  </h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="u-clearfix u-grey-15 u-section-6" id="sec-2939">
      <div class="u-clearfix u-sheet u-sheet-1">
        <div class="data-layout-selected u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
          <div class="u-gutter-0 u-layout">
            <div class="u-layout-row">
              <div class="u-container-style u-layout-cell u-size-60 u-layout-cell-1">
                <div class="u-container-layout u-container-layout-1">
                  <div class="u-accordion u-collapsed-by-default u-expanded-width u-faq u-spacing-10 u-accordion-1">
                    <div class="u-accordion-item">
                      <a class="u-accordion-link u-active-custom-color-5 u-button-style u-custom-color-3 u-hover-custom-color-2 u-accordion-link-1" id="link-accordion-f600" aria-controls="accordion-f600" aria-selected="false">
                        <span class="u-accordion-link-text">Pregunta 1</span><span class="u-accordion-link-icon u-icon u-text-white u-icon-1"><svg class="u-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 448 448" style=""><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#svg-3ae2"></use></svg><svg class="u-svg-content" viewBox="0 0 448 448" id="svg-3ae2" style=""><path d="m272 184c-4.417969 0-8-3.582031-8-8v-176h-80v176c0 4.417969-3.582031 8-8 8h-176v80h176c4.417969 0 8 3.582031 8 8v176h80v-176c0-4.417969 3.582031-8 8-8h176v-80zm0 0"></path></svg></span>
                      </a>
                      <div class="u-accordion-pane u-container-style u-white u-accordion-pane-1" id="accordion-f600" aria-labelledby="link-accordion-f600">
                        <div class="u-container-layout u-container-layout-2">
                          <div class="fr-view u-clearfix u-rich-text u-text">
                            <p>&nbsp;Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="u-accordion-item">
                      <a class="u-accordion-link u-active-custom-color-5 u-button-style u-custom-color-3 u-hover-custom-color-2 u-accordion-link-2" id="link-accordion-72f4" aria-controls="accordion-72f4" aria-selected="false">
                        <span class="u-accordion-link-text">Pregunta 2</span><span class="u-accordion-link-icon u-icon u-text-white u-icon-2"><svg class="u-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 448 448" style=""><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#svg-05a3"></use></svg><svg class="u-svg-content" viewBox="0 0 448 448" id="svg-05a3" style=""><path d="m272 184c-4.417969 0-8-3.582031-8-8v-176h-80v176c0 4.417969-3.582031 8-8 8h-176v80h176c4.417969 0 8 3.582031 8 8v176h80v-176c0-4.417969 3.582031-8 8-8h176v-80zm0 0"></path></svg></span>
                      </a>
                      <div class="u-accordion-pane u-container-style u-white u-accordion-pane-2" id="accordion-72f4" aria-labelledby="link-accordion-72f4">
                        <div class="u-container-layout u-container-layout-3">
                          <div class="fr-view u-clearfix u-rich-text u-text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="u-accordion-item">
                      <a class="u-accordion-link u-active-custom-color-5 u-button-style u-custom-color-3 u-hover-custom-color-2 u-accordion-link-3" id="link-accordion-854e" aria-controls="accordion-854e" aria-selected="false">
                        <span class="u-accordion-link-text">Pregunta 3</span><span class="u-accordion-link-icon u-icon u-text-white u-icon-3"><svg class="u-svg-link" preserveAspectRatio="xMidYMin slice" viewBox="0 0 448 448" style=""><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#svg-4a3a"></use></svg><svg class="u-svg-content" viewBox="0 0 448 448" id="svg-4a3a" style=""><path d="m272 184c-4.417969 0-8-3.582031-8-8v-176h-80v176c0 4.417969-3.582031 8-8 8h-176v80h176c4.417969 0 8 3.582031 8 8v176h80v-176c0-4.417969 3.582031-8 8-8h176v-80zm0 0"></path></svg></span>
                      </a>
                      <div class="u-accordion-pane u-container-style u-white u-accordion-pane-3" id="accordion-854e" aria-labelledby="link-accordion-854e">
                        <div class="u-container-layout u-container-layout-4">
                          <div class="fr-view u-clearfix u-rich-text u-text">
                            <p>&nbsp;Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur id suscipit ex. Suspendisse rhoncus laoreet purus quis elementum. Phasellus sed efficitur dolor, et ultricies sapien. Quisque fringilla sit amet dolor commodo efficitur. Aliquam et sem odio. In ullamcorper nisi nunc, et molestie ipsum iaculis sit amet.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="u-clearfix u-grey-15 u-section-7" id="sec-20b9">
      <div class="u-clearfix u-sheet u-valign-bottom-md u-valign-bottom-sm u-valign-middle-lg u-valign-middle-xl u-sheet-1">
        <div class="data-layout-selected u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
          <div class="u-gutter-0 u-layout">
            <div class="u-layout-row">
              <div class="u-container-style u-layout-cell u-size-60 u-layout-cell-1">
                <div class="u-container-layout u-valign-bottom-lg u-valign-bottom-xl u-container-layout-1">
                  <img class="u-align-right u-expanded-height u-image u-image-default u-image-1" src="../img/bRecurso.png" alt="" data-image-width="354" data-image-height="170">
                  <img class="custom-expanded u-align-right u-hidden-xs u-image u-image-default u-image-2" src="../img/Recurso16.png" alt="" data-image-width="190" data-image-height="169">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="u-clearfix u-custom-color-5 u-section-8" id="sec-439a">
      <div class="u-clearfix u-sheet u-valign-middle-lg u-valign-middle-xl u-sheet-1">
        <div class="data-layout-selected u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
          <div class="u-gutter-0 u-layout">
            <div class="u-layout-row">
              <div class="u-container-style u-layout-cell u-size-21 u-layout-cell-1">
                <div class="u-container-layout u-container-layout-1">
                  <img class="u-expanded-width-md u-expanded-width-sm u-expanded-width-xs u-image u-image-contain u-image-default u-preserve-proportions u-image-1" src="../img/Recurso21.png" alt="" data-image-width="720" data-image-height="572">
                </div>
              </div>
              <div class="u-container-style u-layout-cell u-size-39 u-layout-cell-2">
                <div class="u-container-layout u-container-layout-2">
                  <h3 class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-1">Más información<br>
                  </h3>
                  <p class="u-align-center-sm u-align-center-xs u-align-left-lg u-align-left-md u-align-left-xl u-text u-text-2"> Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut</p>
                  <a href="#" class="u-align-center-sm u-align-center-xs u-border-none u-btn u-button-style u-hover-palette-1-dark-1 u-palette-3-base u-btn-1">Botón</a>
                  <img class="u-hidden-sm u-hidden-xs u-image u-image-contain u-image-default u-preserve-proportions u-image-2" src="../img/Recurso20.png" alt="" data-image-width="228" data-image-height="56">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    
    
    <footer class="u-align-center u-clearfix u-custom-color-4 u-footer u-valign-bottom-lg u-valign-bottom-md u-valign-bottom-xl u-footer" id="sec-b252"><div class="custom-expanded data-layout-selected u-clearfix u-layout-wrap u-layout-wrap-1">
        <div class="u-layout">
          <div class="u-layout-row">
            <div class="u-container-style u-layout-cell u-size-20 u-layout-cell-1">
              <div class="u-container-layout u-valign-top-md u-valign-top-sm u-valign-top-xs u-container-layout-1">
                <img class="u-align-center-sm u-align-center-xs u-image u-image-default u-preserve-proportions u-image-1" src="../img/logoministerio.png" alt="" data-image-width="127" data-image-height="117" data-href="https://minmujeryeg.gob.cl/" data-target="_blank">
              </div>
            </div>
            <div class="u-container-style u-layout-cell u-size-20 u-layout-cell-2">
              <div class="u-container-layout u-valign-middle u-container-layout-2">
                <img class="custom-expanded u-image u-image-2" src="../img/Recurso1.png" data-image-width="640" data-image-height="633">
              </div>
            </div>
            <div class="u-align-right u-container-style u-layout-cell u-size-20 u-layout-cell-3">
              <div class="u-container-layout u-container-layout-3">
                <h3 class="u-align-center-sm u-align-center-xs u-align-right-lg u-align-right-md u-align-right-xl u-text u-text-default u-text-1">Redes Sociales</h3>
                <img class="u-image u-image-contain u-image-default u-preserve-proportions u-image-3" src="../img/Recurso7.png" alt="" data-image-width="35" data-image-height="35" data-href="http://www.facebook.com/MinMujeryEG" data-target="_blank">
                <img class="u-image u-image-contain u-image-default u-preserve-proportions u-image-4" src="../img/Recurso6.png" alt="" data-image-width="36" data-image-height="35" data-href="https://youtube.com/@MinMujeryEG" data-target="_blank">
                <img class="u-image u-image-contain u-image-default u-preserve-proportions u-image-5" src="../img/Recurso9.png" alt="" data-image-width="36" data-image-height="35" data-href="https://youtube.com/@MinMujeryEG" data-target="_blank">
                <img class="u-image u-image-contain u-image-default u-preserve-proportions u-image-6" src="../img/Recurso12.png" alt="" data-image-width="36" data-image-height="35" data-href="http://instagram.com/MinMujeryEG" data-target="_blank">
                <img class="u-image u-image-contain u-image-default u-preserve-proportions u-image-7" src="../img/Recurso81.png" alt="" data-image-width="35" data-image-height="35" data-href="http://www.twitter.com/MinMujeryEG" data-target="_blank">
              </div>
            </div>
          </div>
        </div>
      </div><img class="u-expanded-width u-flip-horizontal u-image u-image-default u-image-8" src="../img/Recurso31.png" alt="" data-image-width="1499" data-image-height="66"></footer>
    <section class="u-backlink u-clearfix u-grey-80">
     
    </section>
  
</body></html>