<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Catch the data using $_POST
    $name = $_POST['citizen_name'];
    $complaint = $_POST['complaint_details'];

    // 2. Create Associative Array with current date/time
    $dataArray = [
        "name" => $name,
        "complaint" => $complaint,
        "timestamp" => date("Y-m-d H:i:s")
    ];

    // 3. Convert Array into a JSON string
    // PHP_EOL adds a newline so each complaint is on its own line
    $jsonString = json_encode($dataArray) . PHP_EOL;

    // 4. PHP File Handling
    // 'a' mode opens the file for writing only and places the pointer at the end (Append)
    $file = fopen("complaints.txt", "a");

    if ($file) {
        fwrite($file, $jsonString);
        fclose($file);
        
        echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
        echo "<h1>✅ Complaint Received</h1>";
        echo "<p>Thank you, $name. Your issue has been recorded permanently.</p>";
        echo "<a href='index.php' style='color: blue;'>Go Back</a>";
        echo "</div>";
    } else {
        echo "Error: Could not open file for writing.";
    }
} else {
    // Redirect back if page is accessed directly
    header("Location: index.php");
    exit();
}
?>