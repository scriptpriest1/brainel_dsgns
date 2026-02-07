<?php
include_once "header.php";
?>

<main class="main-root">
  <div id="dsn-scrollbar">
    <header>
      <div class="container header-hero">
        <div class="row">
          <div class="col-lg-6">
            <div class="contenet-hero mb-0">
              <h5>Lat's Tock</h5>
              <h1>Contact</h1>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="wrapper">
      <div class="root-contact">
        <!-- MAP -->
        <!-- <div class="container-fluid d-flex justify-content-center align-items-center">
          <div style="width: 80%; border-radius: 15px; overflow: hidden;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31742.95278835018!2d6.903127299268132!3d6.012705514236439!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1043bd53c91b98b5%3A0x326cac44e3183674!2sNnewi%2C%20Anambra!5e0!3m2!1sen!2sng!4v1770456624646!5m2!1sen!2sng" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div> -->

        <div class="container section-margin">
          <div class="row">
            <div class="col-lg-6">
              <div class="box-info-contact">
                <h3>Starting a new project?</h3>
                <h5 class="mb-2">I'm excited!</h5>
                <p>
                  Reach out to me via my contacts below or send me a message using the form. I look forward to hearing from you and discussing how we can collaborate on your next project.
                </p>

                <ul>
                  <li>
                    <span>Phone</span>
                    <a href="tel:+2349026190455">+234 902 6190 455</a>
                  </li>
                  <li>
                    <span>Whatsapp</span>
                    <a href="https://wa.me/2349026190455?text=Hello,%20I%20have%20a%20project%20in%20mind.%20I%20would%20like%20you%20to...">+234 902 6190 455</a>

                  </li>
                  <li>
                    <span>Email</span>
                    <a href="mailto:brainel@gmail.com">brainel@gmail.com</a>
                  </li>
                  <li>
                    <span>Address</span>
                    <a href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31742.95278835018!2d6.903127299268132!3d6.012705514236439!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1043bd53c91b98b5%3A0x326cac44e3183674!2sNnewi%2C%20Anambra!5e0!3m2!1sen!2sng!4v1770456624646!5m2!1sen!2sng" target="_blank">Nnewi Anambra, Nigeria</a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="form-box">
                <h3>Send me a message</h3>
                <form
                  id="contact-form"
                  class="form"
                  method="post"
                  action="https://template.dsngrid.com/droow/light/contact.php"
                  data-toggle="validator">
                  <div class="messages"></div>
                  <div class="input__wrap controls">
                    <div class="form-group">
                      <div class="entry">
                        <label>What's your name?</label>
                        <input
                          id="form_name"
                          type="text"
                          name="name"
                          placeholder="Type your name"
                          required="required"
                          data-error="Name is required." />
                      </div>
                      <div class="help-block with-errors"></div>
                    </div>

                    <div class="form-group">
                      <div class="entry">
                        <label>What's your email address?</label>
                        <input
                          id="form_email"
                          type="email"
                          name="email"
                          placeholder="Type your Email Address"
                          required="required"
                          data-error="Valid email is required." />
                      </div>
                      <div class="help-block with-errors"></div>
                    </div>

                    <div class="form-group">
                      <div class="entry">
                        <label>What would you like me to do?</label>
                        <textarea
                          id="form_message"
                          class="form-control"
                          name="message"
                          placeholder="Tell me about your project or business idea."
                          required="required"
                          data-error="Please, leave us a message."></textarea>
                      </div>
                      <div class="help-block with-errors"></div>
                    </div>

                    <div class="image-zoom" data-dsn="parallax">
                      <button>Send Message</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>

      <section class="contact-up section-margin section-padding">
        <div class="container">
          <div class="c-wapp">
            <a href="work.php" class="effect-ajax">
              <span class="hiring"> portfolio </span>
              <span class="career"> See More Works </span>
            </a>
          </div>
        </div>
      </section>

      <!-- FOOTER -->
      <?php
      include_once "footer.php";
      ?>