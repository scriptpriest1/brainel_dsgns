<?php
include_once "header.php";
?>

<main class="main-root">
  <div id="dsn-scrollbar">
    <header>
      <div class="headefr-fexid" data-dsn-header="project">
        <div class="bg" id="dsn-hero-parallax-img" data-dsn-ajax="img">
          <div
            class="bg-image cover-bg"
            data-overlay="3"
            data-image-src="assets/img/project/project3/1.jpg"></div>
        </div>

        <div class="scroll" data-dsn-animate="ajax">
          <span class="background"></span>
          <span class="triangle"></span>
        </div>
        <div class="project-title" id="dsn-hero-parallax-title">
          <div class="title-text-header">
            <div class="cat">
              <span>Photography</span>
            </div>
            <span class="title-text-header-inner">
              <span data-dsn-animate="ajax">Re Styling</span>
            </span>
          </div>
          <div class="sub-text-header" data-dsn-animate="ajax">
            <h5>Seohee Lee</h5>
            <span>- September 26th 2017</span>
          </div>
        </div>

        <div class="project-page__inner">
          <div class="h-100">
            <div class="row justify-content-center align-items-end h-100">
              <div
                id="descover-holder"
                class="col-lg-12 project-meta__content">
                <div class="link">
                  <a
                    target="_blank"
                    href="https://www.behance.net/gallery/82911685/Re-Styling-for-Neorama?tracking_source=projectScroller">View Website</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="wrapper">
      <div class="root-project">
        <div class="container intro-project section-margin">
          <div class="intro-text">
            <div
              class="title-cover"
              data-dsn-grid="move-section"
              data-dsn-opacity="0.1"
              data-dsn-duration="170%"
              data-dsn-move="0%">
              Re Styling
            </div>
            <div class="inner">
              <h2 data-dsn-animate="text">A whole new brand</h2>
              <p data-dsn-animate="up">
                Once the brand strategy was sharp and real for everyone
                inside of the company, all the brand behavior started to
                roll out as stationary material, social media efforts,
                office ambiance, and internal communication, modernizing its
                interface with clients, prospects, suppliers and the
                creative industry in general.
              </p>
            </div>
          </div>
        </div>

        <div class="container-fluid section-margin">
          <div
            class="img-box-small dsn-parallax-full"
            data-dsn-grid="move-up">
            <img
              class="has-top-bottom"
              src="assets/img/project/project3/2.jpg"
              alt="" />
          </div>
        </div>

        <div class="container intro-project section-p section-margin">
          <div class="intro-text text-center">
            <div
              class="title-cover"
              data-dsn-grid="move-section"
              data-dsn-opacity="0.1"
              data-dsn-duration="170%"
              data-dsn-move="0%">
              Neorama
            </div>
            <div class="inner">
              <h2 data-dsn-animate="text">
                New projects, new people, greater goals. So they reached us
                to help them expand their ability to communicate with their
                stakeholders and to refresh their identity system.
              </h2>
            </div>
          </div>
        </div>

        <div class="container-fluid section-margin">
          <div
            class="img-box-small dsn-parallax-full"
            data-dsn-grid="move-up"
            data-dsn-triggerhook="0">
            <img
              src="assets/img/project/project3/3.jpg"
              alt=""
              data-dsn-y="30%"
              data-dsn-scale="1.08" />
          </div>
        </div>
      </div>

      <div class="next-project" data-dsn-footer="project">
        <div id="dsn-next-parallax-img" class="bg">
          <div
            class="bg-image cover-bg"
            data-overlay="6"
            data-image-src="assets/img/project/project4/1.jpg"></div>
        </div>

        <div id="dsn-next-parallax-title" class="project-title">
          <a
            href="project-4.php"
            class="effect-ajax"
            data-dsn-ajax="next-project">
            <div class="title-text-header">
              <div class="title-text-header-inner">
                <span>Under Armour</span>
              </div>
            </div>
            <div class="sub-text-header">
              <h5>Next Project</h5>
            </div>
          </a>
        </div>
      </div>

      <!-- FOOTER -->
      <?php
      include_once "footer.php";
      ?>