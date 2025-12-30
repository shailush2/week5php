<?php
include 'header.php';
include 'functions.php';

$msg = "";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!isset($_FILES['portfolio']) || $_FILES['portfolio']['error'] !== 0) {
            throw new Exception("Please select a valid file");
        }

        uploadPortfolioFile($_FILES['portfolio']);
        $msg = "File uploaded successfully ✅";
    }
} catch (Exception $e) {
    $msg = "Error: " . $e->getMessage();
}
?>

<h3>Upload Portfolio</h3>
<p><?= $msg ?></p>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload</button>
</form>

<?php include 'footer.php'; ?>
