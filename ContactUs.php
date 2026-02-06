<?php
$pageTitleKey = 'diamond_contact us';     // shown in arrow diamond
$activePage   = 'contact';
$pageCss      = 'CssFiles/ContactUs.css';
require_once 'OnAllPage.php';

/* Start page content */
ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact | EDULION</title>

  <!-- If you have a global css -->
  <!-- <link rel="stylesheet" href="CssFiles/global.css"> -->

  <link rel="stylesheet" href="CssFiles/ContactUs.css" />
</head>

<body>


  <main class="contact-page">

    <section class="contact-hero">
      <div class="contact-grid">
          <div class="hero-top">
        <h1 class="hero-title">
          Contact <span>Us</span>
        </h1>
        <p class="hero-subtitle">Contactez Nous</p>
      </div>
        <!-- LEFT: Contact info card + illustration -->
         
        <div class="left-col">
          <div class="contact-card">
            <div class="contact-row">
              <div class="icon-pill" aria-hidden="true">📍</div>
              <div class="contact-text">
                <div class="label">Address</div>
                <div class="value">123 Learning Lane, City, Country</div>
              </div>
            </div>

            <div class="contact-row">
              <div class="icon-pill" aria-hidden="true">📞</div>
              <div class="contact-text">
                <div class="label">Tel</div>
                <div class="value">+123 456 7890</div>
              </div>
            </div>

            <div class="contact-row">
              <div class="icon-pill" aria-hidden="true">📧</div>
              <div class="contact-text">
                <div class="label">Email</div>
                <div class="value">info@edulion.com</div>
              </div>
            </div>
          </div>


        <!-- RIGHT: Form -->
        <div class="right-col">
          <h2 class="form-title">Message Us</h2>

          <form class="contact-form" action="#" method="post">
            <div class="two-col">
              <div class="field">
                <label for="name">Name / Nom</label>
                <input id="name" name="name" type="text" placeholder="Your Name:" />
              </div>

              <div class="field">
                <label for="email">Contact</label>
                <input id="email" name="email" type="email" placeholder=" WhatsApp #num" />
              </div>
            </div>

            <div class="field">
              <label for="subject">Subject / sujet</label>
              <input id="subject" name="subject" type="text" placeholder="Subject:" />
            </div>

            <div class="field">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="6" placeholder="Your Message"></textarea>
            </div>

            <button class="btn-send" type="submit">Send Message</button>
          </form>
        </div>
      </div>

    </section>
  </main>

<?php
$pageContent = ob_get_clean();
include 'PageSetUp.php';