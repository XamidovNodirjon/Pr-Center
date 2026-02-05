<?php
// Output current configuration
$pms = ini_get('post_max_size');
$umf = ini_get('upload_max_filesize');
$met = ini_get('max_execution_time');
$mit = ini_get('max_input_time');

echo "<h3>Server Configuration</h3>";
echo "Post Max Size: $pms<br>";
echo "Upload Max Filesize: $umf<br>";
echo "Max Execution Time: $met<br>";
echo "Max Input Time: $mit<br>";
echo "<hr>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>Upload Result</h3>";
    if (empty($_FILES['test_file'])) {
        echo "No file sent. (Possible post_max_size limit hit if you selected a file)<br>";
    } else {
        $file = $_FILES['test_file'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            echo "SUCCESS! File uploaded correctly.<br>";
            echo "Name: " . htmlspecialchars($file['name']) . "<br>";
            echo "Size: " . number_format($file['size'] / 1024 / 1024, 2) . " MB<br>";
        } else {
            echo "FAILURE. Error Code: " . $file['error'] . "<br>";
            // Decode error
            switch ($file['error']) {
                case UPLOAD_ERR_INI_SIZE:
                    echo "The uploaded file exceeds the upload_max_filesize directive in php.ini";
                    break;
                case UPLOAD_ERR_FORM_SIZE:
                    echo "The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form";
                    break;
                case UPLOAD_ERR_PARTIAL:
                    echo "The uploaded file was only partially uploaded";
                    break;
                case UPLOAD_ERR_NO_FILE:
                    echo "No file was uploaded";
                    break;
                case UPLOAD_ERR_NO_TMP_DIR:
                    echo "Missing a temporary folder";
                    break;
                case UPLOAD_ERR_CANT_WRITE:
                    echo "Failed to write file to disk";
                    break;
                case UPLOAD_ERR_EXTENSION:
                    echo "File upload stopped by extension";
                    break;
                default:
                    echo "Unknown error";
                    break;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<body>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="test_file">
        <button type="submit">Test Upload</button>
    </form>
</body>

</html>