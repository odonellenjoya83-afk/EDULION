<?php
session_start();

$pageTitleKey = 'diamond_about';
$pageTitle = "About";
$activePage = 'about';
$pageCss = "/Edulion/CssFiles/About.css";

require_once __DIR__ . "/OnAllPage.php";


ob_start();
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('hero_title'); ?> - EduLion</title>
</head>

<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="hero-circle hero-circle-1"></div>
            <div class="hero-circle hero-circle-2"></div>
        </div>
        
        <div class="hero-content">
            <div class="hero-logo">
                <img src="/Edulion/Pictures/EDULIONWhite.png" alt="EduLion Logo">
            </div>
            <h1 class="hero-title"><?php echo t('hero_title'); ?></h1>
            <p class="hero-subtitle"><?php echo t('hero_subtitle'); ?></p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="about-container">
        
        <!-- Mission Section -->
        <section class="about-section mission-section">
            <div class="section-grid">
                <div class="section-content">
                    <div class="section-header">
                        <div class="icon-box icon-pink">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </div>
                        <h2 class="section-title"><?php echo t('mission_title'); ?></h2>
                    </div>
                    <div class="section-text">
                        <p><?php echo t('mission_text_1'); ?></p>
                        <p><?php echo t('mission_text_2'); ?></p>
                    </div>
                </div>
                
                <div class="section-image">
                    <div class="image-wrapper pink-frame">
                        <img src="/Edulion/Pictures/EDULIONWhite.png" alt="<?php echo t('mission_alt'); ?>">
                    </div>
                </div>
            </div>
        </section>

        <!-- Vision Section -->
        <section class="about-section vision-section">
            <div class="section-grid section-grid-reverse">
                <div class="section-image">
                    <div class="image-wrapper blue-frame">
                        <img src="/Edulion/Pictures/OurVision.jpeg" alt="<?php echo t('vision_alt'); ?>">
                    </div>
                </div>
                
                <div class="section-content">
                    <div class="section-header">
                        <div class="icon-box icon-blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </div>
                        <h2 class="section-title"><?php echo t('vision_title'); ?></h2>
                    </div>
                    <div class="section-text">
                        <p><?php echo t('vision_text_1'); ?></p>
                        <p><?php echo t('vision_text_2'); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="values-section">
            <h2 class="values-title"><?php echo t('values_title'); ?></h2>
            
            <div class="values-grid">
                <!-- Value 1 -->
                <div class="value-card value-pink">
                    <div class="value-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                            <path d="M2 12h20"></path>
                        </svg>
                    </div>
                    <h3 class="value-title"><?php echo t('value_1_title'); ?></h3>
                    <p class="value-text"><?php echo t('value_1_text'); ?></p>
                </div>

                <!-- Value 2 -->
                <div class="value-card value-blue">
                    <div class="value-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="8" r="7"></circle>
                            <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                        </svg>
                    </div>
                    <h3 class="value-title"><?php echo t('value_2_title'); ?></h3>
                    <p class="value-text"><?php echo t('value_2_text'); ?></p>
                </div>

                <!-- Value 3 -->
                <div class="value-card value-yellow">
                    <div class="value-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                    </div>
                    <h3 class="value-title"><?php echo t('value_3_title'); ?></h3>
                    <p class="value-text"><?php echo t('value_3_text'); ?></p>
                </div>

                <!-- Value 4 -->
                <div class="value-card value-purple">
                    <div class="value-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3 class="value-title"><?php echo t('value_4_title'); ?></h3>
                    <p class="value-text"><?php echo t('value_4_text'); ?></p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <h2 class="cta-title"><?php echo t('cta_title'); ?></h2>
            <p class="cta-subtitle"><?php echo t('cta_subtitle'); ?></p>
            <button class="cta-button"><?php echo t('cta_button'); ?></button>
        </section>

    </div>

    <script>
        // Add smooth scroll animation on load
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('.about-section, .values-section, .cta-section');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1
            });

            sections.forEach(section => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(section);
            });
        });
    </script>
</body>
</html>

<?php
$pageContent = ob_get_clean();
include __DIR__ . "/PageSetUp.php";
?>
