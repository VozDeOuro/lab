<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    error_log("Unauthorized upload attempt from IP: " . $_SERVER['REMOTE_ADDR']);
    header("Location: login.php");
    exit();
}

// Log access to upload page
error_log("Upload page accessed by user: " . $_SESSION['username'] . " from IP: " . $_SERVER['REMOTE_ADDR']);

$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["file"]["name"]);
    $uploadOk = 1;
    
    // Log the upload attempt with detailed information
    $file_extension = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
    error_log("UPLOAD ATTEMPT: User=" . $_SESSION['username'] . " IP=" . $_SERVER['REMOTE_ADDR'] . " File=" . $_FILES["file"]["name"] . " Size=" . $_FILES["file"]["size"] . " Type=" . $_FILES["file"]["type"] . " Extension=" . $file_extension);
    
    // Special alert for PHP files (this is the security concern!)
    if (strtolower($file_extension) === 'php') {
        error_log("SECURITY ALERT: PHP file upload detected! User=" . $_SESSION['username'] . " IP=" . $_SERVER['REMOTE_ADDR'] . " Filename=" . $_FILES["file"]["name"]);
    }
    
    // Check if file already exists
    if (file_exists($target_file)) {
        $message = "Sorry, file already exists.";
        $message_type = "error";
        $uploadOk = 0;
    }
    
    // Check file size (limit to 5MB for this demo)
    if ($_FILES["file"]["size"] > 5000000) {
        $message = "Sorry, your file is too large (max 5MB).";
        $message_type = "error";
        $uploadOk = 0;
    }
    
    // VULNERABILITY: No file type validation!
    // This allows uploading of PHP files which can be executed as web shells
    
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        $message .= " Your file was not uploaded.";
        $message_type = "error";
    // If everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            $message = "The file " . htmlspecialchars(basename($_FILES["file"]["name"])) . " has been uploaded successfully.";
            $message_type = "success";
            
            // Log successful upload
            error_log("File upload successful: " . $target_file . " by user: " . $_SESSION['username'] . " from IP: " . $_SERVER['REMOTE_ADDR']);
        } else {
            $message = "Sorry, there was an error uploading your file.";
            $message_type = "error";
            
            // Log failed upload
            error_log("File upload failed: " . $target_file . " by user: " . $_SESSION['username'] . " from IP: " . $_SERVER['REMOTE_ADDR']);
        }
    }
}

// Get list of uploaded files
$uploaded_files = array();
if (is_dir("uploads/")) {
    $uploaded_files = array_diff(scandir("uploads/"), array('.', '..'));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp File Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        
        .header {
            background-color: #007bff;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            margin: 0;
        }
        
        .main-content {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .upload-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .file-input {
            padding: 0.5rem;
            border: 2px dashed #ddd;
            border-radius: 4px;
            text-align: center;
        }
        
        input[type="file"] {
            width: 100%;
            padding: 0.5rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .btn-secondary {
            background-color: #6c757d;
        }
        
        .message {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .file-list {
            list-style: none;
            padding: 0;
        }
        
        .file-list li {
            padding: 0.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .file-list li:last-child {
            border-bottom: none;
        }
        
        .file-link {
            color: #007bff;
            text-decoration: none;
        }
        
        .file-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>File Manager</h1>
        <div>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
    
    <div class="main-content">
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Upload File</h2>
            <p>Upload your work files here. Supported formats: All file types accepted.</p>
            
            <form class="upload-form" method="POST" enctype="multipart/form-data">
                <div class="file-input">
                    <input type="file" name="file" required>
                </div>
                <button type="submit" class="btn">Upload File</button>
            </form>
        </div>
        
        <div class="card">
            <h2>Uploaded Files</h2>
            <?php if (empty($uploaded_files)): ?>
                <p>No files uploaded yet.</p>
            <?php else: ?>
                <ul class="file-list">
                    <?php foreach ($uploaded_files as $file): ?>
                        <li>
                            <a href="uploads/<?php echo htmlspecialchars($file); ?>" class="file-link" target="_blank">
                                <?php echo htmlspecialchars($file); ?>
                            </a>
                            <small><?php echo date('Y-m-d H:i:s', filemtime("uploads/" . $file)); ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>