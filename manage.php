<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Structure Manager</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f9f9f9; }
        .box { background: white; padding: 20px; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 5px; }
        h2 { margin-top: 0; color: #333; }
        select, input[type="text"] { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #45a049; }
        a { text-decoration: none; color: #007BFF; }
    </style>
</head>
<body>

<a href="index.php">← Back to Dashboard</a>
<h1>Manage Your Curriculum</h1>

<div class="box">
    <h2>1. Add a New Course</h2>
    <form method="POST">
        <label>Select Class & Semester:</label>
        <select name="sem_id" required>
            <option value="">-- Select --</option>
            <?php
            // Load Semesters from DB
            $sql = "SELECT s.sem_id, s.sem_name, c.class_name FROM semesters s JOIN classes c ON s.class_id = c.class_id";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc()){
                echo "<option value='".$row['sem_id']."'>".$row['class_name']." - ".$row['sem_name']."</option>";
            }
            ?>
        </select>
        
        <label>Course Name:</label>
        <input type="text" name="course_name" placeholder="e.g. Politics of Modern Maharashtra" required>
        
        <button type="submit" name="add_course">Save Course</button>
    </form>
    
    <?php
    if(isset($_POST['add_course'])) {
        $stmt = $conn->prepare("INSERT INTO courses (sem_id, course_name) VALUES (?, ?)");
        $stmt->bind_param("is", $_POST['sem_id'], $_POST['course_name']);
        $stmt->execute();
        echo "<p style='color:green'>Course Saved!</p><meta http-equiv='refresh' content='0'>";
    }
    ?>
</div>

<div class="box">
    <h2>2. Add a Module to a Course</h2>
    <form method="POST">
        <label>Select Course:</label>
        <select name="course_id" required>
            <option value="">-- Select --</option>
            <?php
            // Load Courses from DB
            $sql2 = "SELECT c.course_id, c.course_name, s.sem_name, cl.class_name 
                     FROM courses c 
                     JOIN semesters s ON c.sem_id = s.sem_id 
                     JOIN classes cl ON s.class_id = cl.class_id
                     ORDER BY cl.class_id, s.sem_id";
            $res2 = $conn->query($sql2);
            while($row = $res2->fetch_assoc()){
                echo "<option value='".$row['course_id']."'>".$row['class_name']." (".$row['sem_name'].") -> ".$row['course_name']."</option>";
            }
            ?>
        </select>

        <label>Module Title:</label>
        <input type="text" name="module_title" placeholder="e.g. Module I: The Executive" required>
        
        <button type="submit" name="add_module">Save Module</button>
    </form>

    <?php
    if(isset($_POST['add_module'])) {
        $stmt = $conn->prepare("INSERT INTO modules (course_id, module_title) VALUES (?, ?)");
        $stmt->bind_param("is", $_POST['course_id'], $_POST['module_title']);
        $stmt->execute();
        echo "<p style='color:green'>Module Saved!</p>";
    }
    ?>
</div>

</body>
</html>