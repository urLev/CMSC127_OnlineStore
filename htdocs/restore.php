<?php
require_once __DIR__ . "/../config.php";

$message = "";
if (isset($_POST['submit'])) {
    if ($_FILES['sql_file']['error'] !== UPLOAD_ERR_OK) {
        $message = "Upload error code: " . $_FILES['sql_file']['error'];
    } else {
        $sql = file_get_contents($_FILES['sql_file']['tmp_name']);
        if (mysqli_multi_query($connection, $sql)) {
            do {
                if ($result = mysqli_store_result($connection)) {
                    mysqli_free_result($result);
                }
            } while (mysqli_next_result($connection));
            $message = "Database restored successfully!";
        } else {
            $message = "Error: " . mysqli_error($connection);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Restore Database</title></head>
<body>
    <h2>Restore Database</h2>
    <p><?= htmlspecialchars($message) ?></p>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="sql_file" accept=".sql" required>
        <button type="submit" name="submit">Upload & Restore</button>
    </form>
</body>
</html>