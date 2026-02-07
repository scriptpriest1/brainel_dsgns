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
            data-image-src="assets/img/project/project2/1.jpg"></div>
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
              <span data-dsn-animate="ajax">Bastian Bux</span>
            </span>
          </div>

          <div class="sub-text-header" data-dsn-animate="ajax">
            <h5>Published</h5>
            <span>- July 15th 2019</span>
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
              Bastian Bux
            </div>
            <div class="inner">
              <h2 data-dsn-animate="text">Who is Bux?</h2>
              <p data-dsn-animate="up">
                Bastian bux is the consequence of reducing everything
                surrounding a dj and producer to its essential element: the
                music. that is the intention of bux: be stripped of all
                artifice and be judged by his work. Pieces full of deep
                textures, powerful harmonies, heavy beats and fat basslines;
                where everything is assembled with soul and sensibility.
              </p>
            </div>
          </div>
          <a
            class="bottom-link"
            data-dsn-animate="up"
            href="https://www.behance.net/gallery/37100597/Bastian-Bux?tracking_source=search"
            target="_blank">
            <span></span>
            <span></span>
            <div class="content">
              <div class="inner">
                <p>VISIT SITE</p>
              </div>
            </div>
          </a>
        </div>

        <div class="container section-margin">
          <div
            class="img-box-small dsn-parallax-full"
            data-dsn-grid="move-up">
            <img
              class="has-top-bottom"
              src="assets/img/project/project2/2.jpg"
              alt="" />
          </div>
        </div>

        <div class="box-seat box-seat-full section-margin">
          <div class="container-fluid">
            <div class="inner-img" data-dsn-grid="move-up">
              <img
                src="assets/img/project/project2/3.jpg"
                alt=""
                style="transform: scale(1.3)"
                data-dsn-scale="1"
                data-dsn-y="30%" />
            </div>
            <div class="pro-text" data-dsn-animate="up">
              <h3>
                How is your<br />
                visual identity?
              </h3>
              <p>
                A system that young people around the world with a club
                culture and techno enthusiasts feel identified. We generated
                a simple logo that is the basis for generating a geometric
                and liquid system.
              </p>
            </div>
          </div>
        </div>

        <section class="client-see section-margin" data-dsn-animate="up">
          <div class="container">
            <div class="inner">
              <div class="left">
                <h2
                  class="title"
                  data-dsn-grid="move-section"
                  data-dsn-move="-60"
                  data-dsn-duration="100%"
                  data-dsn-opacity="1">
                  <span class="text">What they said about us</span>
                </h2>
              </div>

              <div class="items">
                <div class="bg"></div>
                <div class="item">
                  <div class="quote">
                    <p>
                      "The Brief team has been sincerely committed to
                      designing great communication around our projects. Our
                      customers love their creative work - and so do we!"
                    </p>
                  </div>
                  <div class="bottom">
                    <div class="avatar">
                      <img src="assets/img/avatar/1.jpg" alt="" />
                    </div>
                    <div class="label">
                      <div class="cell">
                        - Helen Ginsberg, CEO of Treasure Island
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <div class="container-fluid section-margin">
          <div
            class="img-box-small dsn-parallax-full"
            data-dsn-grid="move-up"
            data-dsn-triggerhook="0">
            <img
              class="has-top-bottom"
              src="assets/img/project/project2/4.gif"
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
            data-overlay="0"
            data-image-src="assets/img/project/project3/1.jpg"></div>
        </div>

        <div id="dsn-next-parallax-title" class="project-title">
          <a
            href="project-3.php"
            class="effect-ajax"
            data-dsn-ajax="next-project">
            <div class="title-text-header">
              <div class="title-text-header-inner">
                <span>Re Styling</span>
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