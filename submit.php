<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h1>Student Profile Submission Details</h1>";
    echo "<p><strong>Name:</strong> " . htmlspecialchars($_POST['name']) . "</p>";
    echo "<p><strong>Student ID Number:</strong> " . htmlspecialchars($_POST['student_id']) . "</p>";
    echo "<p><strong>Date of Birth:</strong> " . htmlspecialchars($_POST['dob']) . "</p>";
    echo "<p><strong>Age:</strong> " . htmlspecialchars($_POST['age']) . "</p>
";
    echo "<p><strong>Sex:</strong> " . htmlspecialchars($_POST['sex']) . "</p>";
    echo "<p><strong>Citizenship:</strong> " . htmlspecialchars($_POST['citizenship']) . "</p>";
    if (!empty($_POST['other_citizenship'])) {
        echo "<p><strong>Other Citizenship:</strong> " . htmlspecialchars($_POST['other_citizenship']) . "</p>";
    }
    echo "<p><strong>Religion:</strong> " . htmlspecialchars($_POST['religion']) . "</p>";
    if (!empty($_POST['other_religion'])) {
        echo "<p><strong>Other Religion:</strong> " . htmlspecialchars($_POST['other_religion']) . "</p>";
    }
    echo "<p><strong>Contact Number:</strong> " . htmlspecialchars($_POST['contact_number']) . "</p>";
    echo "<p><strong>School E-mail Address:</strong> " . htmlspecialchars($_POST['school_email']) . "</p>";
    echo "<p><strong>Address in the City:</strong> " . htmlspecialchars($_POST['city_address']) . "</p>";
    echo "<p><strong>Permanent Address:</strong> " . htmlspecialchars($_POST['permanent_address']) . "</p>";
} else {
    echo "<p>No direct access to this page.</p>";
}

?>