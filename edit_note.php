<?php 
include 'db.php'; 

// 1. Get the Note ID
if (!isset($_GET['id'])) { die("No ID provided"); }
$id = $_GET['id'];

// 2. Handle the Save (Update) Action
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $module_id = $_POST['module_id'];
    $topic_title = $_POST['topic_title'];
    $content = $_POST['content'];

    // Update Query
    $stmt = $conn->prepare("UPDATE topics SET module_id=?, topic_title=?, content=?, updated_at=NOW() WHERE topic_id=?");
    $stmt->bind_param("issi", $module_id, $topic_title, $content, $id);

    if ($stmt->execute()) {
        // Redirect back to view page
        header("Location: view_note.php?id=" . $id);
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// 3. Fetch Existing Data to Show in Form
$sql = "SELECT * FROM topics WHERE topic_id = " . $id;
$result = $conn->query($sql);
$note = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Note</title>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f4f4f4; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 8px; }
        label { font-weight: bold; display: block; margin-top: 15px; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #007BFF; color: white; padding: 15px; border: none; width: 100%; margin-top: 20px; font-size: 16px; cursor: pointer; border-radius: 4px; }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; }
        .ck-editor__editable_inline { min-height: 300px; }
    </style>
</head>
<body>

<div class="container">
    <a href="view_note.php?id=<?php echo $id; ?>" class="back-link">← Cancel & Back to View</a>
    <h2>Edit Note</h2>
    
    <form method="POST">
        <label>Select Module:</label>
        <select name="module_id" required>
            <?php
            // List all modules, and select the current one automatically
            $sql = "SELECT m.module_id, m.module_title, c.course_name, s.sem_name, cl.class_name 
                    FROM modules m 
                    JOIN courses c ON m.course_id = c.course_id 
                    JOIN semesters s ON c.sem_id = s.sem_id
                    JOIN classes cl ON s.class_id = cl.class_id
                    ORDER BY cl.class_id, s.sem_id, c.course_name";
            
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc()) {
                // If this module matches the note's current module, add 'selected'
                $selected = ($row['module_id'] == $note['module_id']) ? "selected" : "";
                echo "<option value='" . $row['module_id'] . "' $selected>";
                echo $row['class_name'] . " (" . $row['sem_name'] . ") : " . $row['course_name'] . " -> " . $row['module_title'];
                echo "</option>";
            }
            ?>
        </select>
        
        <label>Topic Title:</label>
        <input type="text" name="topic_title" value="<?php echo htmlspecialchars($note['topic_title']); ?>" required>

        <label>Note Content:</label>
        <textarea id="editor" name="content"><?php echo htmlspecialchars($note['content']); ?></textarea>

        <button type="submit">Update Note</button>
    </form>
</div>

<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => { console.error(error); });
</script>

</body>
</html>