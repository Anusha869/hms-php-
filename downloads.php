<?php
include 'includes/header.php';

// Handle file upload
if ($_POST['upload'] ?? false) {
    $fileName = uploadFile($_FILES['file']);
    if ($fileName) {
        $message = "File uploaded successfully!";
    } else {
        $error = "File upload failed!";
    }
}

// Handle bulk download
if ($_POST['download_selected'] ?? false) {
    $selectedFiles = $_POST['files'] ?? [];
    if (!empty($selectedFiles)) {
        $zipName = 'medical_files_' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = createZip($selectedFiles, $zipName);
        
        if ($zipPath) {
            downloadFile($zipPath, $zipName);
            // Clean up zip file after download
            unlink($zipPath);
        }
    } else {
        $error = "Please select files to download.";
    }
}

// Get list of uploaded files
$files = [];
if (is_dir(UPLOAD_PATH)) {
    $fileList = scandir(UPLOAD_PATH);
    foreach ($fileList as $file) {
        if ($file !== '.' && $file !== '..') {
            $files[] = $file;
        }
    }
}
?>

<div class="container py-5">
    <h1 class="text-center mb-5">Medical Documents & Downloads</h1>

    <!-- Upload Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h4>Upload Medical Documents</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="upload" value="1" class="btn btn-primary w-100">
                            <i class="fas fa-upload me-2"></i>Upload File
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Files List -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Available Files</h4>
            <button type="button" class="btn btn-success" id="bulkDownloadBtn" disabled>
                <i class="fas fa-download me-2"></i>Download Selected
            </button>
        </div>
        <div class="card-body">
            <?php if (isset($message)): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" id="downloadForm">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>File Name</th>
                                <th>Size</th>
                                <th>Upload Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($files)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No files uploaded yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($files as $file): ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="files[]" value="<?php echo $file; ?>" class="file-checkbox">
                                        </td>
                                        <td><?php echo $file; ?></td>
                                        <td><?php echo formatSize(filesize(UPLOAD_PATH . $file)); ?></td>
                                        <td><?php echo date('Y-m-d H:i:s', filemtime(UPLOAD_PATH . $file)); ?></td>
                                        <td>
                                            <a href="downloads.php?download=<?php echo $file; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download me-1"></i>Download
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" name="download_selected" value="1" class="btn btn-success">
                        <i class="fas fa-file-archive me-2"></i>Download Selected as ZIP
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.file-checkbox');
    const bulkDownloadBtn = document.getElementById('bulkDownloadBtn');
    const downloadForm = document.getElementById('downloadForm');

    // Select all functionality
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateBulkDownloadButton();
    });

    // Individual checkbox functionality
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkDownloadButton);
    });

    function updateBulkDownloadButton() {
        const checkedCount = document.querySelectorAll('.file-checkbox:checked').length;
        bulkDownloadBtn.disabled = checkedCount === 0;
        
        if (checkedCount > 0) {
            bulkDownloadBtn.textContent = `Download Selected (${checkedCount})`;
        } else {
            bulkDownloadBtn.textContent = 'Download Selected';
        }
    }

    // Handle individual file download
    if (window.location.search.includes('download=')) {
        const fileName = new URLSearchParams(window.location.search).get('download');
        const fileUrl = 'uploads/' + fileName;
        
        // Create temporary link for download
        const link = document.createElement('a');
        link.href = fileUrl;
        link.download = fileName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
</script>

<?php include 'includes/footer.php'; ?>