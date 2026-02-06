<?php
session_start();

/* Page-specific setup (diamond + css) */
$pageTitleKey = 'diamond_privacy';   // your diamond key (if your system uses it)
$pageTitle    = "Privacy Policy";    // fallback if your template uses $pageTitle
$activePage   = 'privacy';
$pageCss      = "CssFiles/Privacy.css";

require_once __DIR__ . "/OnAllPage.php";

ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Privacy Policy</title>
</head>

<body>

  <!-- Your page header (this is NOT the nav bar language switch) -->
  <header>
    <div class="header-content">
      <div class="logo">
        <div class="logo-icon">P</div>
        <h1>PolicyHub</h1>
      </div>

      <!-- PAGE language button -->
      <button id="langToggle" class="lang-toggle" type="button">FR</button>
    </div>
  </header>

  <div class="container">
    <main>

      <h1 class="page-title" data-translate="pageTitle">Privacy Policy</h1>
      
      <div class="policy-section">
        <h2>
          <span class="section-number">1</span>
          <span data-translate="section1Title">Information We Collect</span>
        </h2>

        <p data-translate="section1Intro">
          We are committed to protecting your privacy and ensuring transparency in how we handle your personal information.
          The data we collect helps us provide you with better services and a personalized experience.
        </p>

        <ul>
          <li data-translate="section1Item1"><strong>Personal Information:</strong> Name, email address, phone number, and billing information</li>
          <li data-translate="section1Item2"><strong>Usage Data:</strong> Browser type, IP address, pages visited, and time spent on our platform</li>
          <li data-translate="section1Item3"><strong>Cookies:</strong> We use cookies to enhance your browsing experience and analyze website traffic</li>
          <li data-translate="section1Item4"><strong>Communication Data:</strong> Records of your interactions with our customer support team</li>
        </ul>
      </div>

      <div class="policy-section">
        <h2>
          <span class="section-number">2</span>
          <span data-translate="section2Title">How We Use Your Information</span>
        </h2>

        <p data-translate="section2Intro">
          Your information is used solely to improve our services and provide you with the best possible experience.
          We never sell your personal data to third parties.
        </p>

        <ul>
          <li data-translate="section2Item1">To process transactions and deliver products or services you've requested</li>
          <li data-translate="section2Item2">To send important updates, newsletters, and promotional materials (with your consent)</li>
          <li data-translate="section2Item3">To improve our website functionality and user experience through analytics</li>
          <li data-translate="section2Item4">To comply with legal obligations and protect against fraudulent activity</li>
          <li data-translate="section2Item5">To personalize content and recommendations based on your preferences</li>
        </ul>
      </div>

      <div class="highlight-box">
        <h3 data-translate="highlightTitle">🔒 Your Data is Protected</h3>
        <p data-translate="highlightText">
          We implement industry-standard security measures including encryption, secure servers, and regular security audits
          to protect your personal information from unauthorized access, disclosure, or destruction.
        </p>
      </div>

      <div class="policy-section">
        <h2>
          <span class="section-number">3</span>
          <span data-translate="section3Title">Data Sharing and Disclosure</span>
        </h2>

        <p data-translate="section3Intro">
          We respect your privacy and limit data sharing to essential partners only. Your information is never sold for marketing purposes.
        </p>

        <ul>
          <li data-translate="section3Item1"><strong>Service Providers:</strong> We share data with trusted partners who help us operate our business (e.g., payment processors, hosting providers)</li>
          <li data-translate="section3Item2"><strong>Legal Requirements:</strong> We may disclose information when required by law or to protect our rights</li>
          <li data-translate="section3Item3"><strong>Business Transfers:</strong> In the event of a merger or acquisition, your data may be transferred to the new entity</li>
          <li data-translate="section3Item4"><strong>With Your Consent:</strong> We may share information with third parties when you explicitly give us permission</li>
        </ul>
      </div>

      <div class="policy-section">
        <h2>
          <span class="section-number">4</span>
          <span data-translate="section4Title">Your Rights and Choices</span>
        </h2>

        <p data-translate="section4Intro">
          You have full control over your personal information. We provide you with tools to manage your data and privacy preferences.
        </p>

        <ul>
          <li data-translate="section4Item1"><strong>Access:</strong> Request a copy of the personal data we hold about you</li>
          <li data-translate="section4Item2"><strong>Correction:</strong> Update or correct any inaccurate information in your account</li>
          <li data-translate="section4Item3"><strong>Deletion:</strong> Request deletion of your personal data (subject to legal requirements)</li>
          <li data-translate="section4Item4"><strong>Opt-Out:</strong> Unsubscribe from marketing communications at any time</li>
          <li data-translate="section4Item5"><strong>Data Portability:</strong> Receive your data in a structured, commonly used format</li>
        </ul>
      </div>

      <div class="policy-section">
        <h2>
          <span class="section-number">5</span>
          <span data-translate="section5Title">Cookie Policy</span>
        </h2>

        <p data-translate="section5Intro">
          We use cookies and similar tracking technologies to enhance your browsing experience and gather insights about how our website is used.
        </p>

        <ul>
          <li data-translate="section5Item1"><strong>Essential Cookies:</strong> Required for the website to function properly</li>
          <li data-translate="section5Item2"><strong>Analytics Cookies:</strong> Help us understand how visitors interact with our website</li>
          <li data-translate="section5Item3"><strong>Marketing Cookies:</strong> Used to deliver relevant advertisements based on your interests</li>
          <li data-translate="section5Item4">You can manage your cookie preferences through your browser settings</li>
        </ul>
      </div>

      <div class="contact-section">
        <h2 data-translate="contactTitle">Questions About Our Policy?</h2>
        <p data-translate="contactText">
          If you have any questions, concerns, or requests regarding this privacy policy or how we handle your data,
          please don't hesitate to reach out to us.
        </p>

        <div class="contact-info">
          <div class="contact-item"><span>📧</span> <span>privacy@policyhub.com</span></div>
          <div class="contact-item"><span>📞</span> <span>1-800-POLICY-1</span></div>
          <div class="contact-item"><span>📍</span> <span>123 Privacy Lane, Suite 100</span></div>
        </div>
      </div>

    </main>
  </div>

  <script>
    // English is default
    let currentLang = 'en';

    // In-page translations (NO fetch, NO extra file)
    const translations = {
      en: {
        pageTitle: 'Privacy Policy',
        section1Title: 'Information We Collect',
        section1Intro: 'We are committed to protecting your privacy and ensuring transparency in how we handle your personal information. The data we collect helps us provide you with better services and a personalized experience.',
        section1Item1: '<strong>Personal Information:</strong> Name, email address, phone number, and billing information',
        section1Item2: '<strong>Usage Data:</strong> Browser type, IP address, pages visited, and time spent on our platform',
        section1Item3: '<strong>Cookies:</strong> We use cookies to enhance your browsing experience and analyze website traffic',
        section1Item4: '<strong>Communication Data:</strong> Records of your interactions with our customer support team',
        section2Title: 'How We Use Your Information',
        section2Intro: 'Your information is used solely to improve our services and provide you with the best possible experience. We never sell your personal data to third parties.',
        section2Item1: 'To process transactions and deliver products or services you\'ve requested',
        section2Item2: 'To send important updates, newsletters, and promotional materials (with your consent)',
        section2Item3: 'To improve our website functionality and user experience through analytics',
        section2Item4: 'To comply with legal obligations and protect against fraudulent activity',
        section2Item5: 'To personalize content and recommendations based on your preferences',
        highlightTitle: '🔒 Your Data is Protected',
        highlightText: 'We implement industry-standard security measures including encryption, secure servers, and regular security audits to protect your personal information from unauthorized access, disclosure, or destruction.',
        section3Title: 'Data Sharing and Disclosure',
        section3Intro: 'We respect your privacy and limit data sharing to essential partners only. Your information is never sold for marketing purposes.',
        section3Item1: '<strong>Service Providers:</strong> We share data with trusted partners who help us operate our business (e.g., payment processors, hosting providers)',
        section3Item2: '<strong>Legal Requirements:</strong> We may disclose information when required by law or to protect our rights',
        section3Item3: '<strong>Business Transfers:</strong> In the event of a merger or acquisition, your data may be transferred to the new entity',
        section3Item4: '<strong>With Your Consent:</strong> We may share information with third parties when you explicitly give us permission',
        section4Title: 'Your Rights and Choices',
        section4Intro: 'You have full control over your personal information. We provide you with tools to manage your data and privacy preferences.',
        section4Item1: '<strong>Access:</strong> Request a copy of the personal data we hold about you',
        section4Item2: '<strong>Correction:</strong> Update or correct any inaccurate information in your account',
        section4Item3: '<strong>Deletion:</strong> Request deletion of your personal data (subject to legal requirements)',
        section4Item4: '<strong>Opt-Out:</strong> Unsubscribe from marketing communications at any time',
        section4Item5: '<strong>Data Portability:</strong> Receive your data in a structured, commonly used format',
        section5Title: 'Cookie Policy',
        section5Intro: 'We use cookies and similar tracking technologies to enhance your browsing experience and gather insights about how our website is used.',
        section5Item1: '<strong>Essential Cookies:</strong> Required for the website to function properly',
        section5Item2: '<strong>Analytics Cookies:</strong> Help us understand how visitors interact with our website',
        section5Item3: '<strong>Marketing Cookies:</strong> Used to deliver relevant advertisements based on your interests',
        section5Item4: 'You can manage your cookie preferences through your browser settings',
        contactTitle: 'Questions About Our Policy?',
        contactText: 'If you have any questions, concerns, or requests regarding this privacy policy or how we handle your data, please don\'t hesitate to reach out to us.'
      },

      fr: {
        pageTitle: 'Politique de confidentialité',
        section1Title: 'Informations que nous collectons',
        section1Intro: 'Nous nous engageons à protéger votre vie privée et à garantir la transparence dans la gestion de vos informations personnelles. Les données que nous collectons nous aident à vous fournir de meilleurs services et une expérience personnalisée.',
        section1Item1: '<strong>Informations personnelles :</strong> Nom, adresse e-mail, numéro de téléphone et informations de facturation',
        section1Item2: '<strong>Données d\'utilisation :</strong> Type de navigateur, adresse IP, pages visitées et temps passé sur notre plateforme',
        section1Item3: '<strong>Cookies :</strong> Nous utilisons des cookies pour améliorer votre expérience de navigation et analyser le trafic du site web',
        section1Item4: '<strong>Données de communication :</strong> Enregistrements de vos interactions avec notre équipe de support client',
        section2Title: 'Comment nous utilisons vos informations',
        section2Intro: 'Vos informations sont utilisées uniquement pour améliorer nos services et vous offrir la meilleure expérience possible. Nous ne vendons jamais vos données personnelles à des tiers.',
        section2Item1: 'Pour traiter les transactions et livrer les produits ou services que vous avez demandés',
        section2Item2: 'Pour envoyer des mises à jour importantes, des newsletters et du contenu promotionnel (avec votre consentement)',
        section2Item3: 'Pour améliorer la fonctionnalité de notre site web et l\'expérience utilisateur grâce aux analyses',
        section2Item4: 'Pour respecter les obligations légales et se protéger contre les activités frauduleuses',
        section2Item5: 'Pour personnaliser le contenu et les recommandations en fonction de vos préférences',
        highlightTitle: '🔒 Vos données sont protégées',
        highlightText: 'Nous mettons en œuvre des mesures de sécurité conformes aux normes du secteur, notamment le chiffrement, des serveurs sécurisés et des audits réguliers, afin de protéger vos informations contre tout accès, divulgation ou destruction non autorisés.',
        section3Title: 'Partage et divulgation des données',
        section3Intro: 'Nous respectons votre vie privée et limitons le partage des données aux partenaires essentiels uniquement. Vos informations ne sont jamais vendues à des fins de marketing.',
        section3Item1: '<strong>Fournisseurs de services :</strong> Nous partageons des données avec des partenaires de confiance qui nous aident à gérer notre activité (ex. processeurs de paiement, hébergeurs)',
        section3Item2: '<strong>Exigences légales :</strong> Nous pouvons divulguer des informations lorsque la loi l\'exige ou pour protéger nos droits',
        section3Item3: '<strong>Transferts commerciaux :</strong> En cas de fusion ou d\'acquisition, vos données peuvent être transférées à la nouvelle entité',
        section3Item4: '<strong>Avec votre consentement :</strong> Nous pouvons partager des informations avec des tiers lorsque vous nous en donnez explicitement l\'autorisation',
        section4Title: 'Vos droits et vos choix',
        section4Intro: 'Vous avez un contrôle total sur vos informations personnelles. Nous vous fournissons des outils pour gérer vos données et préférences de confidentialité.',
        section4Item1: '<strong>Accès :</strong> Demander une copie des données personnelles que nous détenons à votre sujet',
        section4Item2: '<strong>Correction :</strong> Mettre à jour ou corriger toute information inexacte dans votre compte',
        section4Item3: '<strong>Suppression :</strong> Demander la suppression de vos données personnelles (sous réserve des exigences légales)',
        section4Item4: '<strong>Désinscription :</strong> Se désabonner des communications marketing à tout moment',
        section4Item5: '<strong>Portabilité des données :</strong> Recevoir vos données dans un format structuré et couramment utilisé',
        section5Title: 'Politique des cookies',
        section5Intro: 'Nous utilisons des cookies et des technologies similaires pour améliorer votre expérience de navigation et obtenir des informations sur l\'utilisation de notre site.',
        section5Item1: '<strong>Cookies essentiels :</strong> Nécessaires au bon fonctionnement du site web',
        section5Item2: '<strong>Cookies analytiques :</strong> Nous aident à comprendre comment les visiteurs interagissent avec notre site web',
        section5Item3: '<strong>Cookies marketing :</strong> Utilisés pour afficher des publicités pertinentes en fonction de vos intérêts',
        section5Item4: 'Vous pouvez gérer vos préférences en matière de cookies via les paramètres de votre navigateur',
        contactTitle: 'Des questions sur notre politique ?',
        contactText: 'Si vous avez des questions, des préoccupations ou des demandes concernant cette politique de confidentialité ou la manière dont nous traitons vos données, n\'hésitez pas à nous contacter.'
      }
    };

    function translatePage(lang) {
      document.querySelectorAll('[data-translate]').forEach(el => {
        const key = el.getAttribute('data-translate');
        if (translations[lang] && translations[lang][key]) {
          el.innerHTML = translations[lang][key]; // keeps <strong> tags
        }
      });

      // Optional: also update document title
      document.title = (lang === 'fr') ? 'Politique de confidentialité' : 'Privacy Policy';

      // Optional: try to update the diamond text if your template renders one
      // These selectors are safe (if they don’t exist, nothing happens).
      const diamond =
        document.querySelector('[data-diamond-title]') ||
        document.querySelector('.arrow-diamond') ||
        document.querySelector('.page-diamond') ||
        document.querySelector('.diamond-title');

      if (diamond) {
        const txt = (lang === 'fr') ? 'Politique de confidentialité' : 'Privacy Policy';
        if (diamond.hasAttribute && diamond.hasAttribute('data-diamond-title')) {
          diamond.textContent = txt;
        } else {
          // If diamond is a container, try to update its text child
          const maybeText = diamond.querySelector('span') || diamond;
          maybeText.textContent = txt;
        }
      }

      document.documentElement.lang = lang;
    }

    function toggleLanguage() {
      currentLang = (currentLang === 'en') ? 'fr' : 'en';
      translatePage(currentLang);

      const btn = document.getElementById('langToggle');
      btn.textContent = (currentLang === 'en') ? 'FR' : 'EN';
    }

    document.addEventListener('DOMContentLoaded', () => {
      document.getElementById('langToggle')?.addEventListener('click', toggleLanguage);
      translatePage('en'); // ensure English on load
    });
  </script>

</body>
</html>

<?php
$pageContent = ob_get_clean();
include __DIR__ . "/PageSetUp.php";
?>
