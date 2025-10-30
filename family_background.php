<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Educational Background</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef1f5;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 650px;
            box-sizing: border-box;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 2em;
            font-weight: 600;
        }
        h2 {
            font-size: 1.5em;
            color: #34495e;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 2px solid #eceff1;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #34495e;
            font-weight: 500;
            font-size: 0.95em;
        }
        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="email"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        .form-group input[type="text"]:focus,
        .form-group input[type="date"]:focus,
        .form-group input[type="email"]:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            outline: none;
        }
        .form-group input[type="radio"] {
            margin-right: 8px;
        }
        .form-group .radio-group label {
            display: inline-flex;
            align-items: center;
            margin-right: 25px;
            font-weight: normal;
            cursor: pointer;
        }
        .form-group .radio-group input[type="radio"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid #007bff;
            border-radius: 50%;
            margin-right: 8px;
            position: relative;
            top: 1px;
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .form-group .radio-group input[type="radio"]:checked {
            background-color: #007bff;
            border-color: #007bff;
        }
        .form-group .radio-group input[type="radio"]:checked::before {
            content: '';
            display: block;
            width: 8px;
            height: 8px;
            background-color: #fff;
            border-radius: 50%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        .submit-button {
            background-color: #28a745;
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .submit-button:hover {
            background-color: #218838;
        }
        .form-group.hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="DMSF_Logo.png" alt="Company Logo" style="display: block; margin: 0 auto 20px auto; width: 100px;">
        <h1>Student Educational Background</h1>
        <form action="submit_educational.php" method="POST">
            <h2>II. EDUCATIONAL BACKGROUND</h2>

            <div class="form-group">
                <label for="program_enrolled">Program Enrolled:</label>
                <input type="text" id="program_enrolled" name="program_enrolled" required>
            </div>

            <div class="form-group">
                <label for="year_level">Year Level:</label>
                <select id="year_level" name="year_level" required>
                    <option value="">Select Year Level</option>
                    <option value="1st">1st</option>
                    <option value="2nd">2nd</option>
                    <option value="3rd">3rd</option>
                    <option value="4th">4th</option>
                    <option value="5th">5th</option>
                    <option value="6th">6th</option>
                </select>
            </div>

            <div class="form-group">
                <label>Type of Student:</label>
                <div class="radio-group">
                    <label><input type="radio" name="student_type" value="Regular" required> Regular</label>
                    <label><input type="radio" name="student_type" value="Irregular"> Irregular</label>
                    <label><input type="radio" name="student_type" value="Transferee"> Transferee</label>
                    <label><input type="radio" name="student_type" value="Foreign Student"> Foreign Student</label>
                </div>
            </div>

            <div class="form-group">
                <label for="scholarship">Scholarship / Grant (if any):</label>
                <input type="text" id="scholarship" name="scholarship">
            </div>

            <div class="form-group">
                <label for="junior_high_from">Junior Highschool From:</label>
                <input type="text" id="junior_high_from" name="junior_high_from">
            </div>

            <div class="form-group">
                <label for="junior_high_graduated">Year Graduated (Junior Highschool):</label>
                <input type="text" id="junior_high_graduated" name="junior_high_graduated">
            </div>

            <div class="form-group">
                <label for="senior_high_from">Senior Highschool From:</label>
                <input type="text" id="senior_high_from" name="senior_high_from">
            </div>

            <div class="form-group">
                <label for="senior_high_graduated">Year Graduated (Senior Highschool):</label>
                <input type="text" id="senior_high_graduated" name="senior_high_graduated">
            </div>

            <div class="form-group">
                <label for="college_from">College School From:</label>
                <input type="text" id="college_from" name="college_from">
            </div>

            <div class="form-group">
                <label for="college_graduated">Year Graduated (College):</label>
                <input type="text" id="college_graduated" name="college_graduated">
            </div>

            <div class="form-group">
                <label for="degree_course">Degree / Course:</label>
                <input type="text" id="degree_course" name="degree_course">
            </div>

            <div class="form-group">
                <label for="academic_honors">Academic Honors or Awards Received:</label>
                <textarea id="academic_honors" name="academic_honors" rows="3"></textarea>
            </div>

            <button type="submit" class="submit-button">Submit Educational Background</button>
        </form>
    </div>
</body>
</html>