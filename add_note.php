<?php include 'db.php'; ?>
<?php
// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $module_id = $_POST['module_id'];
    $topic_title = $_POST['topic_title'];
    $content = $_POST['content'];

    // Save to Database
    $stmt = $conn->prepare("INSERT INTO topics (module_id, topic_title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $module_id, $topic_title, $content);

    if ($stmt->execute()) {
        echo "<script>alert('Note saved successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Note</title>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 8px; }
        label { font-weight: bold; display: block; margin-top: 15px; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #28a745; color: white; padding: 15px; border: none; width: 100%; margin-top: 20px; font-size: 16px; cursor: pointer; border-radius: 4px; }
        button:hover { background: #218838; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; }
        
        /* Fix editor height */
        .ck-editor__editable_inline { min-height: 300px; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-link">← Back to Dashboard</a>
    <h2>Add New Lecture Note</h2>
    
    <form method="POST">
        <label>Select Module:</label>
        <select name="module_id" required>
            <option value="">-- Choose Module --</option>
            <?php
            // Display modules nicely
            $sql = "SELECT m.module_id, m.module_title, c.course_name, s.sem_name, cl.class_name 
                    FROM modules m 
                    JOIN courses c ON m.course_id = c.course_id 
                    JOIN semesters s ON c.sem_id = s.sem_id
                    JOIN classes cl ON s.class_id = cl.class_id
                    ORDER BY cl.class_id, s.sem_id, c.course_name";
            
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['module_id'] . "'>";
                    echo $row['class_name'] . " (" . $row['sem_name'] . ") : " . $row['course_name'] . " -> " . $row['module_title'];
                    echo "</option>";
                }
            } else {
                echo "<option disabled>No modules found. Please go to 'Manage Structure' first.</option>";
            }
            ?>
        </select>
        
        <label>Topic Title:</label>
        <input type="text" name="topic_title" placeholder="e.g. Definition of State" required>

        <label>Note Content:</label>
        <textarea id="editor" name="content"></textarea>

        <button type="submit">Save Note</button>
    </form>
</div>

<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>

</body>
</html>