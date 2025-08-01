<?php
// generate_admit_card.php

require('database.php'); // आपके डेटाबेस कनेक्शन फ़ाइल का नाम यहाँ डालें

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. फ़ॉर्म से डेटा प्राप्त करें और सुरक्षित करें
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $father_name = $conn->real_escape_string($_POST['father_name']);
    $roll_number = $conn->real_escape_string($_POST['roll_number']);
    $course_name = $conn->real_escape_string($_POST['course_name']);
    $batch_session = $conn->real_escape_string($_POST['batch_session']);
    $exam_name = $conn->real_escape_string($_POST['exam_name']);
    $exam_date = $conn->real_escape_string($_POST['exam_date']);
    $exam_time = $conn->real_escape_string($_POST['exam_time']);
    $reporting_time = $conn->real_escape_string($_POST['reporting_time']);
    $exam_venue = $conn->real_escape_string($_POST['exam_venue']);
    $instructions = $conn->real_escape_string($_POST['instructions']); // निर्देशों को नई लाइनों के साथ प्राप्त करें

    $photo_path = 'images/placeholder_photo.png'; // डिफ़ॉल्ट फोटो अगर कोई अपलोड नहीं की गई

    // 2. फोटो अपलोड संभालें
    if (isset($_FILES['student_photo']) && $_FILES['student_photo']['error'] == 0) {
        $target_dir = "uploads/photos/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES['student_photo']['name'], PATHINFO_EXTENSION));
        $unique_photo_name = $roll_number . '_' . uniqid() . '.' . $imageFileType; // रोल नंबर के साथ यूनिक नाम
        $target_file = $target_dir . $unique_photo_name;

        $check = getimagesize($_FILES["student_photo"]["tmp_name"]);
        if ($check !== false) {
            if ($_FILES["student_photo"]["size"] > 5000000) { // 5MB limit
                die("माफ़ करना, आपकी फ़ाइल बहुत बड़ी है।");
            }
            if (!in_array($imageFileType, ["jpg", "png", "jpeg", "gif"])) {
                die("माफ़ करना, केवल JPG, JPEG, PNG और GIF फ़ाइलें ही स्वीकार्य हैं।");
            }
            if (move_uploaded_file($_FILES["student_photo"]["tmp_name"], $target_file)) {
                $photo_path = $target_file; // सक्सेसफुल अपलोड पर पाथ अपडेट करें
            } else {
                die("माफ़ करना, आपकी फ़ाइल अपलोड करने में त्रुटि हुई।");
            }
        } else {
            die("फ़ाइल एक इमेज नहीं है।");
        }
    }

    // 3. डेटाबेस में डेटा सेव करें (वैकल्पिक, लेकिन अनुशंसित)
    // इस चरण को शामिल करना अच्छा है ताकि आप बाद में एडमिट कार्ड रिकॉर्ड को ट्रैक कर सकें
    $sql = "INSERT INTO admit_cards (student_name, father_name, roll_number, course_name, batch_session, exam_name, exam_date, exam_time, reporting_time, exam_venue, instructions, photo_path)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssss", 
        $student_name, $father_name, $roll_number, $course_name, $batch_session, 
        $exam_name, $exam_date, $exam_time, $reporting_time, $exam_venue, $instructions, $photo_path
    );

    if ($stmt->execute()) {
        // डेटा सफलतापूर्वक सेव हो गया
    } else {
        die("डेटा सेव करने में त्रुटि: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();

    // 4. admit_card_display.html टेम्पलेट को लोड और पॉप्युलेट करें
    // आप यहाँ अपने संस्थान का वास्तविक लोगो पाथ और निदेशक का नाम डालें
    $institute_logo_path = 'images/institute_logo.png'; // आपके लोगो का पाथ
    $institute_name = 'आपका कंप्यूटर संस्थान का नाम';
    $institute_address = 'आपका संस्थान का पूरा पता, शहर, राज्य - पिन कोड';
    $institute_website = 'www.yourinstitutewebsite.com';
    $institute_email = 'info@yourinstitute.com';
    $director_name = 'निदेशक का नाम';

    // HTML टेम्पलेट फ़ाइल को पढ़ें
    $admit_card_html = file_get_contents('admit_card_display.html');

    // प्लेसहोल्डर्स को वास्तविक डेटा से बदलें
    $admit_card_html = str_replace('[छात्र का नाम]', htmlspecialchars($student_name), $admit_card_html);
    $admit_card_html = str_replace('[पिता का नाम]', htmlspecialchars($father_name), $admit_card_html);
    $admit_card_html = str_replace('[रोल नंबर]', htmlspecialchars($roll_number), $admit_card_html);
    $admit_card_html = str_replace('[कोर्स का नाम]', htmlspecialchars($course_name), $admit_card_html);
    $admit_card_html = str_replace('[बैच / सत्र]', htmlspecialchars($batch_session), $admit_card_html);
    $admit_card_html = str_replace('[परीक्षा का नाम]', htmlspecialchars($exam_name), $admit_card_html);
    $admit_card_html = str_replace('[परीक्षा की तिथि]', htmlspecialchars(date('d-M-Y', strtotime($exam_date))), $admit_card_html);
    $admit_card_html = str_replace('[परीक्षा का समय]', htmlspecialchars(date('h:i A', strtotime($exam_time))), $admit_card_html);
    $admit_card_html = str_replace('[रिपोर्टिंग समय]', htmlspecialchars(date('h:i A', strtotime($reporting_time))), $admit_card_html);
    $admit_card_html = str_replace('[परीक्षा केंद्र का पूरा पता]', htmlspecialchars($exam_venue), $admit_card_html);
    
    // निर्देशों को लिस्ट आइटम में बदलें
    $instructions_array = explode("\n", $instructions);
    $instruction_list_html = '';
    foreach ($instructions_array as $instruction) {
        $trimmed_instruction = trim($instruction);
        if (!empty($trimmed_instruction)) {
            $instruction_list_html .= '<li><span class="instruction-point">' . htmlspecialchars($trimmed_instruction) . '</span></li>';
        }
    }
    $admit_card_html = str_replace('<li><span class="instruction-point">[निर्देश 1]</span></li>
                    <li><span class="instruction-point">[निर्देश 2]</span></li>
                    <li><span class="instruction-point">[निर्देश 3]</span></li>', $instruction_list_html, $admit_card_html);


    // संस्थान और निदेशक की जानकारी
    $admit_card_html = str_replace('src="images/institute_logo.png"', 'src="' . htmlspecialchars($institute_logo_path) . '"', $admit_card_html);
    $admit_card_html = str_replace('[आपका कंप्यूटर संस्थान का नाम]', htmlspecialchars($institute_name), $admit_card_html);
    $admit_card_html = str_replace('[आपका संस्थान का पूरा पता], [शहर], [राज्य] - [पिन कोड]', htmlspecialchars($institute_address), $admit_card_html);
    $admit_card_html = str_replace('www.yourinstitutewebsite.com', htmlspecialchars($institute_website), $admit_card_html);
    $admit_card_html = str_replace('info@yourinstitute.com', htmlspecialchars($institute_email), $admit_card_html);
    $admit_card_html = str_replace('[निदेशक का नाम]', htmlspecialchars($director_name), $admit_card_html);
    
    // छात्र फोटो पाथ
    $admit_card_html = str_replace('src="uploads/photos/[छात्र की फोटो फ़ाइल का नाम]"', 'src="' . htmlspecialchars($photo_path) . '"', $admit_card_html);


    // 5. पॉप्युलेटेड HTML को ब्राउज़र पर भेजें
    echo $admit_card_html;

    // JavaScript के माध्यम से तुरंत प्रिंट डायलॉग खोलने के लिए
    echo '<script>window.onload = function() { window.print(); };</script>';


} else {
    echo "एडमिट कार्ड जेनरेट करने के लिए फ़ॉर्म सबमिट करें।";
}
?>