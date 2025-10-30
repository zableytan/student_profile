<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile Submission</title>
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
        h2 {
            font-size: 1.5em;
            color: #34495e;
            margin-top: 25px;
            margin-bottom: 15px;
            border-bottom: 2px solid #eceff1;
            padding-bottom: 10px;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const citizenshipSelect = document.getElementById('citizenship');
            const otherCitizenshipGroup = document.getElementById('other_citizenship_group');
            const otherCitizenshipInput = document.getElementById('other_citizenship');

            const religionSelect = document.getElementById('religion');
            const otherReligionGroup = document.getElementById('other_religion_group');
            const otherReligionInput = document.getElementById('other_religion');

            function toggleOtherCitizenship() {
                if (citizenshipSelect.value === 'Others') {
                    otherCitizenshipGroup.classList.remove('hidden');
                    otherCitizenshipInput.setAttribute('required', 'required');
                } else {
                    otherCitizenshipGroup.classList.add('hidden');
                    otherCitizenshipInput.removeAttribute('required');
                    otherCitizenshipInput.value = '';
                }
            }

            function toggleOtherReligion() {
                if (religionSelect.value === 'Others') {
                    otherReligionGroup.classList.remove('hidden');
                    otherReligionInput.setAttribute('required', 'required');
                } else {
                    otherReligionGroup.classList.add('hidden');
                    otherReligionInput.removeAttribute('required');
                    otherReligionInput.value = '';
                }
            }

            citizenshipSelect.addEventListener('change', toggleOtherCitizenship);
            religionSelect.addEventListener('change', toggleOtherReligion);

            // Initial check on page load
            toggleOtherCitizenship();
            toggleOtherReligion();
        });
    </script>
</head>
<body>
    <div class="container">
        <img src="DMSF_Logo.png" alt="Company Logo" style="display: block; margin: 0 auto 20px auto; width: 100px;">
        <h1>Student Profile Submission</h1>
        <form action="submit.php" method="POST">
            <h2>I. Personal Information</h2>
            <div class="form-group">
                <label for="name">Name (Last, First, Middle):</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="student_id">Student ID Number:</label>
                <input type="text" id="student_id" name="student_id" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth (MM/DD/YYYY):</label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <div class="form-group">
                <label for="age">Age:</label>
                <input type="text" id="age" name="age" required>
            </div>

            <div class="form-group">
                <label>Sex:</label>
                <div class="radio-group">
                    <label><input type="radio" name="sex" value="Male" required> Male</label>
                    <label><input type="radio" name="sex" value="Female"> Female</label>
                    <label><input type="radio" name="sex" value="Prefer not to say"> Prefer not to say</label>
                </div>
            </div>

            <div class="form-group">
                <label for="citizenship">Citizenship:</label>
                <select id="citizenship" name="citizenship" required>
                    <option value="">Select Citizenship</option>
                    <option value="Filipino">Filipino</option>
                    <option value="American">American</option>
                    <option value="Indian">Indian</option>
                    <option value="Pakistani">Pakistani</option>
                    <option value="Nepali">Nepali</option>
                    <option value="Japanese">Japanese</option>
                    <option value="Singaporean">Singaporean</option>
                    <option value="Indonesian">Indonesian</option>
                    <option value="Korean">Korean</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="form-group hidden" id="other_citizenship_group">
                <label for="other_citizenship">Other Citizenship (if applicable):</label>
                <input type="text" id="other_citizenship" name="other_citizenship">
            </div>

            <div class="form-group">
                <label for="religion">Religion:</label>
                <select id="religion" name="religion" required>
                    <option value="">Select Religion</option>
                    <option value="Roman Catholic">Roman Catholic</option>
                    <option value="Christian">Christian</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="form-group hidden" id="other_religion_group">
                <label for="other_religion">Other Religion (if applicable):</label>
                <input type="text" id="other_religion" name="other_religion">
            </div>

            <div class="form-group">
                <label for="contact_number">Contact Number:</label>
                <input type="text" id="contact_number" name="contact_number" required>
            </div>

            <div class="form-group">
                <label for="school_email">School E-mail Address:</label>
                <input type="email" id="school_email" name="school_email" required>
            </div>

            <div class="form-group">
                <label for="city_address">Address in the City:</label>
                <textarea id="city_address" name="city_address" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label for="permanent_address">Permanent Address:</label>
                <textarea id="permanent_address" name="permanent_address" rows="3" required></textarea>
            </div>

            <button type="submit" class="submit-button">Submit Profile</button>
        </form>
    </div>
</body>
</html>