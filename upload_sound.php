<?php
// ─────────────────────────────────────────────────────────
//  Background Music Upload Manager
//  Upload, replace, or delete the background audio file.
// ─────────────────────────────────────────────────────────

$uploadDir   = __DIR__ . '/uploads/';
$configFile  = __DIR__ . '/uploads/sound_config.json';
$allowedTypes = ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg', 'audio/x-wav', 'audio/mp4', 'audio/m4a', 'audio/aac'];
$allowedExts  = ['mp3', 'wav', 'ogg', 'm4a', 'aac'];

$message = '';
$msgType = '';

// Load current config
$config = file_exists($configFile) ? json_decode(file_get_contents($configFile), true) : [];

// ── Handle DELETE ──
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!empty($config['filename'])) {
        $filePath = $uploadDir . $config['filename'];
        if (file_exists($filePath)) unlink($filePath);
    }
    file_put_contents($configFile, json_encode([]));
    $config  = [];
    $message = 'Music removed successfully.';
    $msgType = 'success';
}

// ── Handle UPLOAD ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['audio'])) {
    $file = $_FILES['audio'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Upload error. Please try again.';
        $msgType = 'error';
    } else {
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime    = mime_content_type($file['tmp_name']);
        $sizeMB  = $file['size'] / 1024 / 1024;

        if (!in_array($ext, $allowedExts)) {
            $message = "Invalid file type. Allowed: " . implode(', ', $allowedExts);
            $msgType = 'error';
        } elseif ($sizeMB > 20) {
            $message = "File too large. Max size: 20MB";
            $msgType = 'error';
        } else {
            // Remove old file
            if (!empty($config['filename'])) {
                $old = $uploadDir . $config['filename'];
                if (file_exists($old)) unlink($old);
            }

            // Save new file
            $newFilename = 'background_music.' . $ext;
            $dest = $uploadDir . $newFilename;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $config = [
                    'filename'     => $newFilename,
                    'original'     => htmlspecialchars($file['name']),
                    'size'         => round($sizeMB, 2) . ' MB',
                    'uploaded_at'  => date('F j, Y \a\t g:i A'),
                    'ext'          => $ext
                ];
                file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT));
                $message = 'Music uploaded successfully!';
                $msgType = 'success';
            } else {
                $message = 'Failed to save file. Check folder permissions.';
                $msgType = 'error';
            }
        }
    }
}

$hasMusic = !empty($config['filename']) && file_exists($uploadDir . $config['filename']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Background Music</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #ede0d4, #f0e8e0, #e8ddd6);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: #fdf8f2;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(80,50,40,0.14), 0 4px 20px rgba(100,60,40,0.06);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #c4657a, #9b3d52);
            padding: 32px 36px;
            color: white;
        }

        .card-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 300;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 0.75rem;
            opacity: 0.8;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .card-body { padding: 36px; }

        /* ── Alert ── */
        .alert {
            border-radius: 8px;
            padding: 14px 18px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert.success { background: #f0faf4; color: #276749; border: 1px solid #a8dfbc; }
        .alert.error   { background: #fff5f5; color: #c53030; border: 1px solid #fc8181; }

        /* ── Current track ── */
        .current-track {
            background: rgba(196,101,122,0.06);
            border: 1.5px solid rgba(196,101,122,0.2);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 28px;
        }

        .track-label {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #9b3d52;
            margin-bottom: 10px;
        }

        .track-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            color: #4a3a48;
            margin-bottom: 6px;
        }

        .track-meta {
            font-size: 0.72rem;
            color: #a08080;
            line-height: 1.8;
        }

        .track-actions { display: flex; gap: 10px; margin-top: 14px; }

        .btn-sm {
            padding: 7px 16px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
        }

        .btn-danger { background: #fef2f2; color: #c53030; border: 1px solid #fc8181; }
        .btn-danger:hover { background: #fee2e2; }

        /* ── Drop zone ── */
        .drop-zone {
            border: 2px dashed rgba(196,101,122,0.35);
            border-radius: 12px;
            padding: 48px 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            background: rgba(196,101,122,0.03);
        }

        .drop-zone:hover, .drop-zone.dragover {
            border-color: #c4657a;
            background: rgba(196,101,122,0.07);
        }

        .drop-icon { font-size: 3rem; margin-bottom: 12px; }

        .drop-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 400;
            color: #4a3a48;
            margin-bottom: 6px;
        }

        .drop-sub {
            font-size: 0.78rem;
            color: #a08080;
            line-height: 1.7;
        }

        .drop-sub strong { color: #9b3d52; }

        #audioInput { display: none; }

        /* Selected file preview */
        .file-preview {
            display: none;
            align-items: center;
            gap: 14px;
            background: rgba(201,169,110,0.1);
            border: 1px solid rgba(201,169,110,0.3);
            border-radius: 8px;
            padding: 14px 18px;
            margin-top: 16px;
        }

        .file-preview.show { display: flex; }
        .file-preview-icon { font-size: 1.5rem; }
        .file-preview-info { flex: 1; min-width: 0; }
        .file-preview-name { font-size: 0.85rem; font-weight: 500; color: #4a3a48; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .file-preview-size { font-size: 0.72rem; color: #a08080; margin-top: 2px; }

        /* ── Submit ── */
        .btn-upload {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            background: linear-gradient(135deg, #c4657a, #9b3d52);
            color: white;
            box-shadow: 0 4px 20px rgba(155,61,82,0.3);
            transition: all 0.3s ease;
        }

        .btn-upload:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(155,61,82,0.4); }
        .btn-upload:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        /* ── Back link ── */
        .back-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            font-size: 0.78rem;
            color: #a08080;
            text-decoration: none;
            letter-spacing: 0.06em;
            transition: color 0.2s;
        }

        .back-link:hover { color: #9b3d52; }

        .no-music {
            text-align: center;
            padding: 10px 0;
            font-size: 0.85rem;
            color: #c9a96e;
            font-style: italic;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <h1>🎵 Background Music</h1>
        <p>Upload Manager — Confession Letter</p>
    </div>
    <div class="card-body">

        <?php if ($message): ?>
        <div class="alert <?= $msgType ?>">
            <span><?= $msgType === 'success' ? '✅' : '❌' ?></span>
            <?= $message ?>
        </div>
        <?php endif; ?>

        <?php if ($hasMusic): ?>
        <div class="current-track">
            <div class="track-label">🎵 Now Playing on Letter Page</div>
            <div class="track-name"><?= htmlspecialchars($config['original'] ?? $config['filename']) ?></div>
            <div class="track-meta">
                Size: <?= $config['size'] ?? '—' ?> &nbsp;·&nbsp;
                Uploaded: <?= $config['uploaded_at'] ?? '—' ?>
            </div>
            <div class="track-actions">
                <form method="post">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="btn-sm btn-danger" onclick="return confirm('Remove this music?')">🗑 Remove</button>
                </form>
            </div>
        </div>
        <?php else: ?>
        <div class="no-music">No background music uploaded yet — using ambient sound.</div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" id="uploadForm">
            <div class="drop-zone" id="dropZone" onclick="document.getElementById('audioInput').click()">
                <div class="drop-icon">🎼</div>
                <div class="drop-title"><?= $hasMusic ? 'Replace Music' : 'Drop your audio here' ?></div>
                <div class="drop-sub">
                    Click to browse or drag & drop<br>
                    <strong>MP3, WAV, OGG, M4A, AAC</strong> &nbsp;·&nbsp; Max 20MB
                </div>
                <input type="file" name="audio" id="audioInput" accept="audio/*" required>
            </div>
            <div class="file-preview" id="filePreview">
                <div class="file-preview-icon">🎵</div>
                <div class="file-preview-info">
                    <div class="file-preview-name" id="previewName">—</div>
                    <div class="file-preview-size" id="previewSize">—</div>
                </div>
            </div>
            <button type="submit" class="btn-upload" id="uploadBtn" disabled>Upload Music</button>
        </form>

        <a href="index.php" class="back-link">← Back to Letter Page</a>
    </div>
</div>

<script>
    const input   = document.getElementById('audioInput');
    const zone    = document.getElementById('dropZone');
    const preview = document.getElementById('filePreview');
    const nameEl  = document.getElementById('previewName');
    const sizeEl  = document.getElementById('previewSize');
    const btn     = document.getElementById('uploadBtn');

    function showPreview(file) {
        nameEl.textContent = file.name;
        sizeEl.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        preview.classList.add('show');
        btn.disabled = false;
    }

    input.addEventListener('change', () => {
        if (input.files[0]) showPreview(input.files[0]);
    });

    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('audio/')) {
            // Inject into file input
            const dt = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            showPreview(file);
        }
    });
</script>
</body>
</html>
