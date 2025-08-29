<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : 'h7p5SkFGhMxFtBj7';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>
<!DOCTYPE html>
<html lang="hi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="PixelTaj Games - भारत में अग्रणी मोबाइल मैच3 गेम डेवलपमेंट स्टूडियो। कस्टम iOS और Android मैच3 गेम डिजाइन, विकास और परिनियोजन में विशेषज्ञता।">
    <meta name="keywords"
        content="PixelTaj Games, मोबाइल गेम डेवलपमेंट, मैच3 गेम, iOS गेम, Android गेम, गेम डिजाइन, गेम स्टूडियो, भारत, नोएडा, गेम डेवलपर">
    <title>PixelTaj Games - मैच3 गेम डेवलपमेंट स्टूडियो</title>


    <!-- Google Fonts: Orbitron for headings, Roboto for body -->
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Roboto:wght@300;400;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="resources/base.css">
    <link rel="icon" type="image/png" href="resources/static/favicon.png">
</head>

<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content">
            <h1 class="logo"><a href="./"><img src="resources/static/logo.png" alt="PixelTaj Games Logo"></a></h1>
            <p class="tagline">कल्पना से वास्तविकता तक: मैच3 गेमिंग में क्रांति लाना</p>
            <a href="#pricing" class="btn hero-cta">अपनी परियोजना शुरू करें</a>
        </div>
        <div class="scroll-cue">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <h2 class="section-title">हमारे पीछे के चेहरे</h2>
            <div class="team-members-grid">
                <div class="team-member-card">
                    <img src="resources/static/aryan-sharma.jpg" alt="आर्यन शर्मा" class="team-member-img">
                    <h3>आर्यन शर्मा</h3>
                    <p class="role">सह-संस्थापक और सीईओ</p>
                    <p class="quote">"हमारा जुनून मोबाइल गेमिंग के लिए अद्वितीय अनुभव बनाना है, जो हर खिलाड़ी के लिए
                        आनंद लाए।"</p>
                </div>
                <div class="team-member-card">
                    <img src="resources/static/priya-singh.jpg" alt="प्रिया सिंह" class="team-member-img">
                    <h3>प्रिया सिंह</h3>
                    <p class="role">मुख्य रचनात्मक अधिकारी</p>
                    <p class="quote">"हर मैच3 गेम में एक कहानी होती है, और हम उसे जीवंत करने के लिए यहाँ हैं।"</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">हमारी विशेषज्ञता</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fa-solid fa-gem service-icon"></i>
                    <h3>कस्टम मैच3 गेम डेवलपमेंट</h3>
                    <p>आपके ब्रांड और दर्शकों के लिए विशेष रूप से तैयार किए गए अनूठे मैच3 गेम बनाएं।</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-palette service-icon"></i>
                    <h3>गेम डिज़ाइन और कला</h3>
                    <p>आकर्षक दृश्य और सहज गेमप्ले के साथ अपने गेम को जीवंत करें।</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-mobile-screen-button service-icon"></i>
                    <h3>मल्टीप्लेटफ़ॉर्म परिनियोजन</h3>
                    <p>iOS और Android दोनों पर अपने गेम को सफलतापूर्वक लॉन्च करें, व्यापक दर्शकों तक पहुंचें।</p>
                </div>
                <div class="service-card">
                    <i class="fa-solid fa-headset service-icon"></i>
                    <h3>पोस्ट-लॉन्च समर्थन और अपडेट</h3>
                    <p>निरंतर प्रदर्शन और खिलाड़ी जुड़ाव के लिए व्यापक समर्थन और नियमित अपडेट।</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section with Form -->
    <section id="pricing" class="pricing-section">
        <div class="container">
            <h2 class="section-title">आपकी मैच3 गेम विकास योजना</h2>
            <div class="pricing-plans-container">
                <div class="pricing-card" data-service-name="बेसिक मैच3 पैकेज">
                    <h3>बेसिक मैच3 पैकेज</h3>
                    <span class="price">₹250 000</span>
                    <ul class="features-list">
                        <li><i class="fa-solid fa-check"></i> कस्टम गेमप्ले</li>
                        <li><i class="fa-solid fa-check"></i> 20 स्तर</li>
                        <li><i class="fa-solid fa-check"></i> बेसिक कला शैली</li>
                        <li><i class="fa-solid fa-check"></i> iOS परिनियोजन</li>
                    </ul>
                    <button type="button" class="btn select-plan-btn">इस योजना का चयन करें</button>
                </div>
                <div class="pricing-card featured" data-service-name="प्रीमियम मैच3 पैकेज">
                    <h3>प्रीमियम मैच3 पैकेज</h3>
                    <span class="price">₹500 000</span>
                    <ul class="features-list">
                        <li><i class="fa-solid fa-check"></i> उन्नत गेमप्ले</li>
                        <li><i class="fa-solid fa-check"></i> 50 स्तर</li>
                        <li><i class="fa-solid fa-check"></i> प्रीमियम कला शैली</li>
                        <li><i class="fa-solid fa-check"></i> iOS और Android परिनियोजन</li>
                        <li><i class="fa-solid fa-check"></i> 3 महीने का समर्थन</li>
                    </ul>
                    <button type="button" class="btn select-plan-btn">इस योजना का चयन करें</button>
                </div>
                <div class="pricing-card" data-service-name="एंटरप्राइज़ मैच3 समाधान">
                    <h3>एंटरप्राइज़ मैच3 समाधान</h3>
                    <span class="price">कस्टम उद्धरण</span>
                    <ul class="features-list">
                        <li><i class="fa-solid fa-check"></i> पूरी तरह से अनुकूलित गेमप्ले</li>
                        <li><i class="fa-solid fa-check"></i> असीमित स्तर</li>
                        <li><i class="fa-solid fa-check"></i> अद्वितीय कला</li>
                        <li><i class="fa-solid fa-check"></i> मल्टीप्लेटफ़ॉर्म</li>
                        <li><i class="fa-solid fa-check"></i> पूर्ण समर्थन और अपडेट</li>
                    </ul>
                    <button type="button" class="btn select-plan-btn">अनुकूलित उद्धरण प्राप्त करें</button>
                </div>
            </div>

            <div class="contact-form-container">
                <h3 class="form-title">अपनी परियोजना के बारे में हमें बताएं</h3>
                <form id="serviceForm" action="service-request-success.php" method="POST">
                    <input type="hidden" name="selected-service" id="selectedServiceInput" value="">
                    <div class="form-group">
                        <label for="name">आपका नाम:</label>
                        <input type="text" id="name" name="name" placeholder="उदाहरण: आर्यन शर्मा" required
                            aria-required="true">
                        <div class="error-message" id="name-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="email">आपका ईमेल:</label>
                        <input type="email" id="email" name="email" placeholder="उदाहरण: your.email@example.com"
                            required aria-required="true">
                        <div class="error-message" id="email-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="phone">आपका फ़ोन नंबर:</label>
                        <input type="tel" id="phone" name="phone" placeholder="उदाहरण: +91 9876543210"
                            pattern="^\+?[0-9]{10,15}$" required aria-required="true">
                        <div class="error-message" id="phone-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="project-details">परियोजना विवरण:</label>
                        <textarea id="project-details" name="project-details" rows="5"
                            placeholder="आप किस प्रकार का मैच3 गेम बनाना चाहते हैं? अपनी आवश्यकताओं का वर्णन करें।"
                            required aria-required="true"></textarea>
                        <div class="error-message" id="project-details-error"></div>
                    </div>
                    <button type="submit" class="btn submit-btn">अनुरोध भेजें</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="team-section">
        <div class="container">
            <h2 class="section-title">हमारी टीम से मिलें</h2>
            <div class="founders-focus">
                <div class="founder-card">
                    <img src="resources/static/aryan-sharma-founder.jpg" alt="आर्यन शर्मा" class="founder-img">
                    <h3>आर्यन शर्मा</h3>
                    <p class="role">सह-संस्थापक और सीईओ</p>
                    <p class="bio">आर्यन को गेम डेवलपमेंट में एक दशक से अधिक का अनुभव है। उनका दूरदर्शी नेतृत्व PixelTaj
                        Games को नई ऊंचाइयों पर ले जाता है।</p>
                </div>
                <div class="founder-card">
                    <img src="resources/static/priya-singh-founder.jpg" alt="प्रिया सिंह" class="founder-img">
                    <h3>प्रिया सिंह</h3>
                    <p class="role">मुख्य रचनात्मक अधिकारी</p>
                    <p class="bio">प्रिया एक पुरस्कार विजेता गेम डिजाइनर हैं, जो हर गेम में नवाचार और कलात्मकता लाती
                        हैं।</p>
                </div>
            </div>
            <div class="other-team-grid">
                <div class="team-member-small-card">
                    <img src="resources/static/rahul-verma.jpg" alt="राहुल वर्मा" class="team-small-img">
                    <h4>राहुल वर्मा</h4>
                    <p class="role">लीड डेवलपर</p>
                </div>
                <div class="team-member-small-card">
                    <img src="resources/static/neha-gupta.jpg" alt="नेहा गुप्ता" class="team-small-img">
                    <h4>नेहा गुप्ता</h4>
                    <p class="role">सीनियर आर्टिस्ट</p>
                </div>
                <div class="team-member-small-card">
                    <img src="resources/static/sanjay-kumar.jpg" alt="संजय कुमार" class="team-small-img">
                    <h4>संजय कुमार</h4>
                    <p class="role">QA इंजीनियर</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio-section">
        <div class="container">
            <h2 class="section-title">हमारे कुछ काम</h2>
            <div class="portfolio-grid">
                <div class="portfolio-card">
                    <img src="resources/static/content/gem-quest-saga.png" alt="जेम क्वेस्ट सागा" class="portfolio-img">
                    <h3>जेम क्वेस्ट सागा</h3>
                    <p class="project-role">पूर्ण विकास</p>
                    <div class="tech-stack-badges">
                        <span class="badge">Unity</span>
                        <span class="badge">C#</span>
                        <span class="badge">Firebase</span>
                    </div>
                </div>
                <div class="portfolio-card">
                    <img src="resources/static/content/candy-crush-adventure.png" alt="कैंडी क्रश एडवेंचर"
                        class="portfolio-img">
                    <h3>कैंडी क्रश एडवेंचर</h3>
                    <p class="project-role">कला और स्तर डिजाइन</p>
                    <div class="tech-stack-badges">
                        <span class="badge">Unity</span>
                        <span class="badge">Photoshop</span>
                    </div>
                </div>
                <div class="portfolio-card">
                    <img src="resources/static/content/fruit-mania-blitz.png" alt="फ्रूट मैनिया ब्लिट्ज"
                        class="portfolio-img">
                    <h3>फ्रूट मैनिया ब्लिट्ज</h3>
                    <p class="project-role">मल्टीप्लेटफ़ॉर्म परिनियोजन</p>
                    <div class="tech-stack-badges">
                        <span class="badge">Unity</span>
                        <span class="badge">iOS SDK</span>
                        <span class="badge">Android SDK</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="howitworks-section">
        <div class="container">
            <h2 class="section-title">हमारी विकास प्रक्रिया</h2>
            <div class="process-steps-container">
                <div class="process-step-card">
                    <span class="step-number">01</span>
                    <h3>योजना और अवधारणा</h3>
                    <p>आपके विचारों को समझें और एक विस्तृत गेम डिज़ाइन दस्तावेज़ तैयार करें।</p>
                </div>
                <div class="process-step-card">
                    <span class="step-number">02</span>
                    <h3>विकास और डिजाइन</h3>
                    <p>आकर्षक गेमप्ले, कला और ध्वनि के साथ आपके गेम को जीवंत करें।</p>
                </div>
                <div class="process-step-card">
                    <span class="step-number">03</span>
                    <h3>परीक्षण और परिनियोजन</h3>
                    <p>एक निर्बाध अनुभव सुनिश्चित करने के लिए कठोर परीक्षण और सफल लॉन्च।</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-cta-bar">
            <div class="container footer-cta-content">
                <p>आज ही अपनी मैच3 गेम परियोजना शुरू करें!</p>
                <a href="#pricing" class="btn footer-cta-btn">एक उद्धरण प्राप्त करें</a>
            </div>
        </div>
        <div class="container footer-main">
            <div class="footer-upper-row">
                <div class="footer-nav">
                    <h4>नेविगेशन</h4>
                    <ul>
                        <li><a href="#hero">होम</a></li>
                        <li><a href="#services">सेवाएं</a></li>
                        <li><a href="#portfolio">पोर्टफोलियो</a></li>
                        <li><a href="#team">टीम</a></li>
                    </ul>
                </div>
                <div class="footer-legal">
                    <h4>कानूनी</h4>
                    <ul>
                        <li><a href="privacy-info.php">गोपनीयता नीति</a></li>
                        <li><a href="terms-and-conditions.php">नियम और शर्तें</a></li>
                        <li><a href="terms-of-disclaimer.php">अस्वीकरण</a></li>
                        <li><a href="cookie-statement.php">कुकी नीति</a></li>
                    </ul>
                </div>
                <div class="footer-company-info">
                    <h4>संपर्क</h4>
                    <p>पिक्सेलताज गेम्स प्राइवेट लिमिटेड</p>
                    <p>कॉर्पोरेट पहचान संख्या (CIN): U72900DL2020PTC123456</p>
                    <p>पता: 91Springboard, 74 टेक्नोपार्क बिल्डिंग, सेक्टर 5, नोएडा, उत्तर प्रदेश 201301, भारत</p>
                    <p>फ़ोन: +91 120 411 1234</p>
                    <p>ईमेल: info@pixeltajgames.in</p>
                    <p>मोबाइल गेम विकास (iOS और Android)</p>
                </div>
            </div>
            <div class="footer-lower-row">
                <p class="copyright">© 2025 PixelTaj Games. सर्वाधिकार सुरक्षित।</p>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Banner -->
    <div id="cookie-banner" class="cookie-banner">
        <div class="cookie-banner-content">
            <p>हम आपकी ब्राउज़िंग अनुभव को बेहतर बनाने के लिए कुकीज़ का उपयोग करते हैं। हमारी <a
                    href="cookie-statement.php">कुकी नीति</a> पढ़ें।</p>
            <div class="cookie-buttons">
                <button id="accept-all-cookies" class="btn cookie-btn">सभी स्वीकार करें</button>
                <button id="customize-cookies" class="btn cookie-btn secondary">अनुकूलित करें</button>
            </div>
        </div>
    </div>

    <!-- Cookie Customization Modal -->
    <div id="cookie-modal" class="cookie-modal">
        <div class="cookie-modal-content">
            <h3>कुकी प्राथमिकताएं</h3>
            <p>आप अपनी कुकी सेटिंग्स को नियंत्रित कर सकते हैं।</p>
            <div class="cookie-category">
                <input type="checkbox" id="mandatory-cookies" checked disabled>
                <label for="mandatory-cookies">अनिवार्य कुकीज़ <small>(हमेशा सक्रिय)</small></label>
                <p class="category-desc">ये कुकीज़ वेबसाइट के उचित कामकाज के लिए आवश्यक हैं और इन्हें बंद नहीं किया जा
                    सकता है।</p>
            </div>
            <div class="cookie-category">
                <input type="checkbox" id="analytical-cookies">
                <label for="analytical-cookies">विश्लेषणात्मक कुकीज़</label>
                <p class="category-desc">ये कुकीज़ हमें यह समझने में मदद करती हैं कि आगंतुक वेबसाइट के साथ कैसे इंटरैक्ट
                    करते हैं, जिससे हम अपने प्रदर्शन में सुधार कर सकें।</p>
            </div>
            <div class="cookie-category">
                <input type="checkbox" id="marketing-cookies">
                <label for="marketing-cookies">विपणन कुकीज़</label>
                <p class="category-desc">ये कुकीज़ आपको आपकी रुचियों के अनुरूप प्रासंगिक विज्ञापन दिखाने के लिए उपयोग की
                    जाती हैं।</p>
            </div>
            <button id="save-cookie-preferences" class="btn">पसंद सहेजें</button>
        </div>
    </div>

    <!-- Custom JavaScript -->
    <script src="resources/site.js"></script>
</body>

</html>