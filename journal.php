<?php
session_start();
include 'connection.php';

// ADD NEW ENTRY
if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    $sql = "INSERT INTO journal (title, content) VALUES ('$title', '$content')";
    mysqli_query($conn, $sql);
    
    $_SESSION['message'] = "Entry added successfully!";
    header("Location: journal.php");
    exit();
}

// DELETE ENTRY
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $sql = "DELETE FROM journal WHERE id = $id";
    mysqli_query($conn, $sql);
    
    $_SESSION['message'] = "Entry deleted!";
    header("Location: journal.php");
    exit();
}

// UPDATE ENTRY
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    $sql = "UPDATE journal SET title = '$title', content = '$content' WHERE id = $id";
    mysqli_query($conn, $sql);
    
    $_SESSION['message'] = "Entry updated successfully!";
    header("Location: journal.php");
    exit();
}

// GET ENTRY FOR EDITING
$edit_mode = false;
$edit_entry = null;

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    
    $sql = "SELECT * FROM journal WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $edit_entry = mysqli_fetch_assoc($result);
}

// GET ALL ENTRIES
$sql = "SELECT * FROM journal ORDER BY entry_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Journal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">
    
    <!-- Header -->
    <div class="header">
        <h1>📔 My Journal</h1>
        <p>Keep track of your thoughts and ideas</p>
    </div>

    <!-- Success Message -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <!-- Add/Edit Form -->
    <div class="card">
        <h3>
            <?php if ($edit_mode): ?>
                Edit Entry
            <?php else: ?>
                Add New Entry
            <?php endif; ?>
        </h3>
        
        <form method="POST">
            
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?php echo $edit_entry['id']; ?>">
            <?php endif; ?>

            <label class="form-label">Title:</label>
            <input type="text" name="title" class="form-control" 
                   placeholder="Enter title" 
                   value="<?php if ($edit_mode) echo $edit_entry['title']; ?>" 
                   required>

            <label class="form-label">Content:</label>
            <textarea name="content" class="form-control" rows="6" 
                      placeholder="Write your thoughts..." 
                      required><?php if ($edit_mode) echo $edit_entry['content']; ?></textarea>

            <div class="btn-group">
                <?php if ($edit_mode): ?>
                    <button type="submit" name="update" class="btn btn-success">Update Entry</button>
                    <a href="journal.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add" class="btn btn-primary">Save Entry</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Display Entries -->
    <div class="card">
        <h3>All Entries</h3>
        
        <?php
        if (mysqli_num_rows($result) > 0) {
            
            $entries = mysqli_fetch_all($result, MYSQLI_ASSOC);
            $total = count($entries);
            
            for ($i = 0; $i < $total; $i++) {
                $entry = $entries[$i];
        ?>
            
            <div class="entry-item">
                <div class="entry-title"><?php echo $entry['title']; ?></div>
                <div class="entry-date">
                    <?php echo date('F j, Y - g:i A', strtotime($entry['entry_date'])); ?>
                </div>
                <div class="entry-content">
                    <?php echo nl2br($entry['content']); ?>
                </div>
                
                <div class="btn-group">
                    <a href="journal.php?edit=<?php echo $entry['id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="journal.php?delete=<?php echo $entry['id']; ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Delete this entry?')">Delete</a>
                </div>
            </div>
            
        <?php
            }
            
        } else {
        ?>
            <div class="alert alert-info">
                No entries yet. Start writing your first entry!
            </div>
        <?php
        }
        ?>

    </div>

</div>

</body>
</html>

<?php
mysqli_close($conn);
?>