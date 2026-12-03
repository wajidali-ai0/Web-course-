<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student = htmlspecialchars(trim($_POST["student"] ?? ""));
    $course = htmlspecialchars($_POST["course"] ?? "");
    $level = htmlspecialchars($_POST["level"] ?? "");
    $notes = htmlspecialchars(trim($_POST["notes"] ?? ""));
    $interests = $_POST["like"] ?? [];

    $safeInterests = array_map(
        fn($item) => htmlspecialchars($item),
        $interests
    );

    $message = "Registration received.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration Form</title>
</head>
<body>
    <h1>Course Registration</h1>

    <form action="form.php" method="post">
        <label>
            Name:
            <input type="text" name="student" required>
        </label>
        <br><br>

        <label>
            Course:
            <select name="course">
                <option value="Web Development">Web Development</option>
                <option value="Databases">Databases</option>
            </select>
        </label>
        <br><br>

        Interests:
        <label><input type="checkbox" name="like[]" value="HTML"> HTML</label>
        <label><input type="checkbox" name="like[]" value="CSS"> CSS</label>
        <br><br>

        Level:
        <label><input type="radio" name="level" value="Beginner" required> Beginner</label>
        <label><input type="radio" name="level" value="Advanced"> Advanced</label>
        <br><br>

        <label>
            Comments:
            <textarea name="notes" rows="3"></textarea>
        </label>
        <br><br>

        <input type="hidden" name="form_id" value="REG-2026">
        <input type="submit" value="Register">
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <h2><?php echo $message; ?></h2>
        <p><strong>Name:</strong> <?php echo $student; ?></p>
        <p><strong>Course:</strong> <?php echo $course; ?></p>
        <p><strong>Interests:</strong>
            <?php echo implode(", ", $safeInterests); ?>
        </p>
        <p><strong>Level:</strong> <?php echo $level; ?></p>
        <p><strong>Comments:</strong> <?php echo $notes; ?></p>
    <?php endif; ?>
</body>
</html>
