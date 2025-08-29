<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

// Возможные имена полей
$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

// Извлечение значений
$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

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
            <a href="index.php#pricing" class="btn hero-cta">अपनी परियोजना शुरू करें</a>
        </div>
        <div class="scroll-cue">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <div style="padding-top: 6rem; padding-bottom: 6rem;">
        <div id="thankyouContainer " class="text-center">

            <p class="introText">धन्यवाद, आपने {{service-name-policy}} में अपनी रुचि दिखाई।</p>
            <p class="confirmText">आपका फॉर्म सफलतापूर्वक प्राप्त हो चुका है।</p>
            <p class="contactInfo">हमारा अनुभवी विशेषज्ञ शीघ्र ही आपसे संपर्क करेगा।</p>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-cta-bar">
            <div class="container footer-cta-content">
                <p>आज ही अपनी मैच3 गेम परियोजना शुरू करें!</p>
                <a href="index.php#pricing" class="btn footer-cta-btn">एक उद्धरण प्राप्त करें</a>
            </div>
        </div>
        <div class="container footer-main">
            <div class="footer-upper-row">
                <div class="footer-nav">
                    <h4>नेविगेशन</h4>
                    <ul>
                        <li><a href="index.php#hero">होम</a></li>
                        <li><a href="index.php#services">सेवाएं</a></li>
                        <li><a href="index.php#portfolio">पोर्टफोलियो</a></li>
                        <li><a href="index.php#team">टीम</a></li>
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
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>