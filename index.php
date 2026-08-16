<?php

$studentName = "";
$yearLevel = "";
$term = "";
$average = null;
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Student information
    $studentName = $_POST["studentName"];
    $yearLevel = $_POST["yearLevel"];
    $term = $_POST["term"];

    // Grades
    $math = $_POST["math"];
    $english = $_POST["english"];
    $science = $_POST["science"];
    $programming = $_POST["programming"];

    // Calculate average
    $average = ($math + $english + $science + $programming) / 4;

    // Determine result
    if ($average >= 75) {
        $result = "PASSED";
    } else {
        $result = "FAILED";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Grade Calculator</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Student Grade Calculator</h1>

        <form method="POST" onsubmit="return validateForm()">

    <h2>Student Information</h2>

    <div class="form-row">
        <label>Student Name:</label>
        <input type="text" id="studentName" name="studentName">
    </div>

    <div class="form-row">
        <label>Year Level:</label>
        <select id="yearLevel" name="yearLevel">
            <option value="">Select Year</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
            <option value="5th Year">5th Year</option>
        </select>
    </div>

    <div class="form-row">
        <label>Term:</label>
        <select id="term" name="term">
            <option value="">Select Term</option>
            <option value="Midterm">Midterm</option>
            <option value="Finals">Finals</option>
        </select>
    </div>


    <h2>Grades</h2>

    <div class="form-row">
        <label>Mathematics:</label>
        <input type="number" id="math" name="math" min="0" max="100">
    </div>

    <div class="form-row">
        <label>English:</label>
        <input type="number" id="english" name="english" min="0" max="100">
    </div>

    <div class="form-row">
        <label>Science:</label>
        <input type="number" id="science" name="science" min="0" max="100">
    </div>

    <div class="form-row">
        <label>Programming:</label>
        <input type="number" id="programming" name="programming" min="0" max="100">
    </div>

    <button type="submit">Calculate Grade</button>

</form>


        <?php if ($average !== null): ?>

    <div class="result">

        <h2>Grade Result</h2>

        <p>
            Student Name:
            <strong><?php echo htmlspecialchars($studentName); ?></strong>
        </p>

        <p>
            Year Level:
            <strong><?php echo htmlspecialchars($yearLevel); ?></strong>
        </p>

        <p>
            Term:
            <strong><?php echo htmlspecialchars($term); ?></strong>
        </p>

        <hr>

        <p>
            Average:
            <strong><?php echo number_format($average, 2); ?></strong>
        </p>

        <p>
            Status:
            <strong><?php echo $result; ?></strong>
        </p>

    </div>

<?php endif; ?>

    <script src="script.js"></script>

</body>
</html>