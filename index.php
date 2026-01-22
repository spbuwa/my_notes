<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>My Lecture Notes</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f4f4f4; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { margin: 0; color: #333; }
        
        /* Buttons */
        .btn { padding: 10px 15px; text-decoration: none; border-radius: 5px; color: white; font-size: 14px; margin-left: 10px; }
        .btn-add { background: #007BFF; } /* Blue */
        .btn-manage { background: #6c757d; } /* Grey */

        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007BFF; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Lecture Notes Dashboard</h1>
        <div>
            <a href="manage.php" class="btn btn-manage">⚙ Manage Courses</a>
            <a href="add_note.php" class="btn btn-add">+ Add New Note</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Class / Sem</th>
                <th style="width: 25%;">Course</th>
                <th style="width: 25%;">Module</th>
                <th style="width: 25%;">Topic Title</th>
                <th style="width: 10%;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Join all 5 tables to get the full classification for every note
            $sql = "SELECT t.topic_id, t.topic_title, m.module_title, c.course_name, s.sem_name, cl.class_name 
                    FROM topics t
                    JOIN modules m ON t.module_id = m.module_id
                    JOIN courses c ON m.course_id = c.course_id
                    JOIN semesters s ON c.sem_id = s.sem_id
                    JOIN classes cl ON s.class_id = cl.class_id
                    ORDER BY t.created_at DESC";
            
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td><b>" . $row['class_name'] . "</b><br><small>" . $row['sem_name'] . "</small></td>
                            <td>" . $row['course_name'] . "</td>
                            <td>" . $row['module_title'] . "</td>
                            <td>" . $row['topic_title'] . "</td>
                            <td><a href='view_note.php?id=" . $row['topic_id'] . "' style='color:#007BFF;'>View</a></td> 
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>No notes found yet. <br> 1. Go to <b>Manage Courses</b> to add your subjects. <br> 2. Click <b>Add New Note</b>.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>