<?php
include 'header.php';
include 'functions.php';

$msg = "";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = formatName($_POST['name']);
        $email = $_POST['email'];
        $skillsString = $_POST['skills'];

        if (empty($name) || empty($email) || empty($skillsString)) {
            throw new Exception("All fields are required");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format");
        }

        $skillsArray = cleanSkills($skillsString);
        saveStudent($name, $email, $skillsArray);

        $msg = "Student saved successfully ✅";
    }
} catch (Exception $e) {
    $msg = "Error: " . $e->getMessage();
}
?>

<h3>Add Student</h3>
<p><?= $msg ?></p>

<form method="post">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="text" name="email"><br><br>
    Skills (comma separated): <input type="text" name="skills"><br><br>
    <button type="submit">Save Student</button>
</form>

<?php include 'footer.php'; ?>
