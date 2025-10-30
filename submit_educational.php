<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<!DOCTYPE html>\n";
    echo "<html lang=\"en\">\n";
    echo "<head>\n";
    echo "    <meta charset=\"UTF-8\">\n";
    echo "    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n";
    echo "    <title>Educational Background Submission Details</title>\n";
    echo "    <style>\n";
    echo "        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eef1f5; margin: 0; padding: 20px; color: #333; }\n";
    echo "        .container { background-color: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); max-width: 800px; margin: 30px auto; }\n";
    echo "        h1 { color: #2c3e50; text-align: center; margin-bottom: 25px; font-size: 2.2em; }\n";
    echo "        p { font-size: 1.1em; line-height: 1.6; margin-bottom: 10px; }\n";
    echo "        strong { color: #34495e; }\n";
    echo "        .back-link { display: block; text-align: center; margin-top: 30px; font-size: 1.1em; }\n";
    echo "        .back-link a { color: #007bff; text-decoration: none; font-weight: 500; padding: 10px 15px; border: 1px solid #007bff; border-radius: 8px; transition: all 0.3s ease; }\n";
    echo "        .back-link a:hover { background-color: #007bff; color: #ffffff; }\n";
    echo "    </style>\n";
    echo "</head>\n";
    echo "<body>\n";
    echo "    <div class=\"container\">\n";
    echo "        <h1>Educational Background Submission Details</h1>\n";

    function displayField($label, $value) {
        if (!empty($value)) {
            echo "        <p><strong>" . htmlspecialchars($label) . ":</strong> " . htmlspecialchars($value) . "</p>\n";
        }
    }

    displayField("Program Enrolled", $_POST['program_enrolled'] ?? '');
    displayField("Year Level", $_POST['year_level'] ?? '');
    displayField("Type of Student", $_POST['student_type'] ?? '');
    displayField("Scholarship / Grant", $_POST['scholarship'] ?? '');
    displayField("Junior Highschool From", $_POST['junior_high_from'] ?? '');
    displayField("Year Graduated (Junior Highschool)", $_POST['junior_high_graduated'] ?? '');
    displayField("Senior Highschool From", $_POST['senior_high_from'] ?? '');
    displayField("Year Graduated (Senior Highschool)", $_POST['senior_high_graduated'] ?? '');
    displayField("College School From", $_POST['college_from'] ?? '');
    displayField("Year Graduated (College)", $_POST['college_graduated'] ?? '');
    displayField("Degree / Course", $_POST['degree_course'] ?? '');
    displayField("Academic Honors or Awards Received", $_POST['academic_honors'] ?? '');

    echo "        <div class=\"back-link\">\n";
    echo "            <a href=\"family_background.php\">Go Back to Form</a>\n";
    echo "        </div>\n";
    echo "    </div>\n";
    echo "</body>\n";
    echo "</html>\n";
} else {
    echo "<p>No data submitted.</p>\n";
}

?>