<?php 
include 'db.php'; 

// Get ID from URL
if (!isset($_GET['id'])) { die("No note ID specified."); }
$topic_id = $_GET['id'];

// Fetch the note and its full hierarchy
$sql = "SELECT t.*, m.module_title, c.course_name, s.sem_name, cl.class_name 
        FROM topics t
        JOIN modules m ON t.module_id = m.module_id
        JOIN courses c ON m.course_id = c.course_id
        JOIN semesters s ON c.sem_id = s.sem_id
        JOIN classes cl ON s.class_id = cl.class_id
        WHERE t.topic_id = " . $topic_id;

$result = $conn->query($sql);
$note = $result->fetch_assoc();

if (!$note) { die("Note not found."); }
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $note['topic_title']; ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <style>
        body { font-family: 'Times New Roman', serif; margin: 40px; background: #555; }
        .paper { 
            max-width: 800px; 
            margin: auto; 
            background: white; 
            padding: 50px; 
            min-height: 900px; 
            box-shadow: 0 0 15px rgba(0,0,0,0.5); 
        }
        .meta-info { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; color: #555; }
        .meta-info h4 { margin: 5px 0; }
        .content { line-height: 1.6; font-size: 18px; }
        
        .actions { text-align: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 5px; border: none; cursor: pointer; display: inline-block; font-family: sans-serif; }
        .btn-back { background: #ddd; color: black; }
        .btn-pdf { background: #ff4d4d; color: white; }
        .btn-edit { background: #28a745; color: white; } /* Green Edit Button */
    </style>
</head>
<body>

<div class="actions">
    <a href="index.php" class="btn btn-back">← Dashboard</a>
    <a href="edit_note.php?id=<?php echo $topic_id; ?>" class="btn btn-edit">✎ Edit Note</a>
    <button onclick="downloadPDF()" class="btn btn-pdf">Download PDF</button>
</div>

<div class="paper" id="note-to-print">
    <div class="meta-info">
        <h1 style="margin-bottom:5px;"><?php echo $note['topic_title']; ?></h1>
        <h4><?php echo $note['class_name'] . " - " . $note['sem_name']; ?></h4>
        <h4>Subject: <?php echo $note['course_name']; ?></h4>
        <h4>Module: <?php echo $note['module_title']; ?></h4>
        <small>Last Updated: <?php echo date("d M Y H:i", strtotime($note['updated_at'] ?? $note['created_at'])); ?></small>
    </div>

    <div class="content">
        <?php echo $note['content']; ?>
    </div>
</div>

<script>
function downloadPDF() {
    var element = document.getElementById('note-to-print');
    var opt = {
      margin:       0.5,
      filename:     '<?php echo $note['topic_title']; ?>.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2 },
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
</script>

</body>
</html>