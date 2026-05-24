<?php
require_once __DIR__ . '/mailer_config.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ── Send email notification ──────────────────────────────────────
function sendResponseEmail(string $response): bool {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = MAIL_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_USERNAME;
        $mail->Password   = MAIL_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_PORT;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress(MAIL_TO);

        $time  = date('F j, Y \a\t g:i A');
        $ip    = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

        if ($response === 'accept') {
            $mail->Subject = '💌 She Said YES! — Confession Letter';
            $mail->isHTML(true);
            $mail->Body = '
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>
  body { margin:0; padding:0; background:#f7f0e6; font-family: Georgia, serif; }
  .wrap { max-width:560px; margin:40px auto; background:#fdf8f2; border-radius:12px; overflow:hidden; box-shadow:0 8px 40px rgba(100,50,40,0.15); }
  .header { background:linear-gradient(135deg,#c4657a,#9b3d52); padding:40px 32px; text-align:center; }
  .header h1 { color:#fff; font-size:2rem; margin:0 0 6px; font-weight:400; }
  .header p  { color:rgba(255,255,255,0.8); font-size:0.85rem; margin:0; letter-spacing:0.08em; text-transform:uppercase; }
  .body { padding:36px 40px; }
  .status-badge { display:inline-block; background:#faedf0; color:#9b3d52; border:1.5px solid #e8b4c0; border-radius:4px; padding:6px 18px; font-size:0.75rem; letter-spacing:0.12em; text-transform:uppercase; font-family: Arial, sans-serif; font-weight:600; margin-bottom:24px; }
  .big { font-size:3rem; text-align:center; margin:20px 0; }
  .message { font-size:1.15rem; line-height:1.9; color:#4a3a48; margin:0 0 20px; }
  .detail-box { background:#f7f0e6; border-left:3px solid #c9a96e; border-radius:0 6px 6px 0; padding:14px 20px; font-family:Arial,sans-serif; font-size:0.82rem; color:#7a6060; line-height:1.8; margin-top:24px; }
  .footer { background:#f7f0e6; padding:20px 40px; text-align:center; font-family:Arial,sans-serif; font-size:0.72rem; color:#a08080; letter-spacing:0.06em; }
</style></head>
<body>
<div class="wrap">
  <div class="header">
    <h1>She Said Yes! 🎉</h1>
    <p>Confession Letter Response</p>
  </div>
  <div class="body">
    <span class="status-badge">✅ Response: Accepted</span>
    <div class="big">🥰💌✨</div>
    <p class="message">Your special someone has <strong>accepted your letter!</strong><br><br>Your confession was wholeheartedly accepted. We hope this marks the beginning of a beautiful chapter for you both. 💕</p>
    <div class="detail-box">📅 &nbsp;<strong>Date &amp; Time:</strong> ' . $time . '<br>🌐 &nbsp;<strong>IP Address:</strong> ' . htmlspecialchars($ip) . '<br>💌 &nbsp;<strong>Response:</strong> ACCEPTED — Yes ❤️</div>
  </div>
  <div class="footer">Sent automatically from your Confession Letter page &nbsp;·&nbsp; longkinog@gmail.com</div>
</div>
</body></html>';
            $mail->AltBody = "She ACCEPTED your confession! 🎉\n\nDate/Time: $time\nIP: $ip\nResponse: ACCEPTED";
        } else {
            $mail->Subject = '💔 Not Yet — Confession Letter Response';
            $mail->isHTML(true);
            $mail->Body = '
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><style>
  body { margin:0; padding:0; background:#f0e8e0; font-family: Georgia, serif; }
  .wrap { max-width:560px; margin:40px auto; background:#fdf8f2; border-radius:12px; overflow:hidden; box-shadow:0 8px 40px rgba(100,50,40,0.15); }
  .header { background:linear-gradient(135deg,#8a7088,#4a3a48); padding:40px 32px; text-align:center; }
  .header h1 { color:#fff; font-size:2rem; margin:0 0 6px; font-weight:400; }
  .header p  { color:rgba(255,255,255,0.7); font-size:0.85rem; margin:0; letter-spacing:0.08em; text-transform:uppercase; }
  .body { padding:36px 40px; }
  .status-badge { display:inline-block; background:#f0edf7; color:#4a3a48; border:1.5px solid #c8b8d0; border-radius:4px; padding:6px 18px; font-size:0.75rem; letter-spacing:0.12em; text-transform:uppercase; font-family: Arial, sans-serif; font-weight:600; margin-bottom:24px; }
  .big { font-size:3rem; text-align:center; margin:20px 0; }
  .message { font-size:1.15rem; line-height:1.9; color:#4a3a48; margin:0 0 20px; }
  .detail-box { background:#f7f0e6; border-left:3px solid #c9a96e; border-radius:0 6px 6px 0; padding:14px 20px; font-family:Arial,sans-serif; font-size:0.82rem; color:#7a6060; line-height:1.8; margin-top:24px; }
  .footer { background:#f7f0e6; padding:20px 40px; text-align:center; font-family:Arial,sans-serif; font-size:0.72rem; color:#a08080; letter-spacing:0.06em; }
</style></head>
<body>
<div class="wrap">
  <div class="header">
    <h1>Not Yet... 💭</h1>
    <p>Confession Letter Response</p>
  </div>
  <div class="body">
    <span class="status-badge">⏳ Response: Not Yet</span>
    <div class="big">💭🌧️🕊️</div>
    <p class="message">The person who read your letter <strong>is not ready just yet.</strong><br><br>This is not the end. Sometimes, holding back is also a part of love. Rest for now, and let time work its magic. 🌿</p>
    <div class="detail-box">📅 &nbsp;<strong>Date &amp; Time:</strong> ' . $time . '<br>🌐 &nbsp;<strong>IP Address:</strong> ' . htmlspecialchars($ip) . '<br>💌 &nbsp;<strong>Response:</strong> NOT YET — No</div>
  </div>
  <div class="footer">Sent automatically from your Confession Letter page &nbsp;·&nbsp; longkinog@gmail.com</div>
</div>
</body></html>';
            $mail->AltBody = "She chose 'Not Yet' on your confession. 💭\n\nDate/Time: $time\nIP: $ip\nResponse: NOT YET";
        }

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('PHPMailer Error: ' . $mail->ErrorInfo);
        return false;
    }
}

// ── Handle AJAX Requests (Single Page App style) ─────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';
    
    if ($action === 'open_letter') {
        echo json_encode(['status' => 'success', 'stage' => 'letter']);
    } elseif ($action === 'reject_letter') {
        echo json_encode(['status' => 'success', 'stage' => 'prompt', 'message' => 'Okay... maybe next time. Thank you for your honesty.']);
    } elseif ($action === 'accept') {
        $emailSent = sendResponseEmail('accept');
        echo json_encode(['status' => 'success', 'stage' => 'result_accept', 'emailSent' => $emailSent]);
    } elseif ($action === 'reject') {
        $emailSent = sendResponseEmail('reject');
        echo json_encode(['status' => 'success', 'stage' => 'result_reject', 'emailSent' => $emailSent]);
    }
    exit;
}

// ── Music config ─────────────────────────────────────────────────
$soundConfig  = [];
$soundFileUrl = '';
$soundTitle   = 'TJ Monterde - Palagi';
$configPath   = __DIR__ . '/uploads/sound_config.json';
if (file_exists($configPath)) {
    $soundConfig = json_decode(file_get_contents($configPath), true) ?? [];
}
if (!empty($soundConfig['filename'])) {
    $full = __DIR__ . '/uploads/' . $soundConfig['filename'];
    if (file_exists($full)) {
        $soundFileUrl = 'uploads/' . $soundConfig['filename'];
        $soundTitle   = htmlspecialchars($soundConfig['original'] ?? $soundConfig['filename']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A Letter For You</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Inter:wght@300;400;500;600&family=Dancing+Script:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --ink: #1a1018; --ink-soft: #4a3a48; --ink-muted: #8a7088;
            --paper: #fdf8f2; --paper-warm: #f7f0e6; --paper-shadow: rgba(80, 50, 40, 0.12);
            --rose: #c4657a; --rose-deep: #9b3d52; --rose-light: #edb8c4; --rose-pale: #faedf0;
            --gold: #c9a96e; --gold-light: #e8d5a8;
            --bg-gradient: linear-gradient(145deg, #ede0d4 0%, #f0e8e0 40%, #e8ddd6 100%);
            --dark-bg-gradient: linear-gradient(145deg, #1a1210 0%, #16100f 40%, #120e0d 100%);
            --dark-paper: #211a18; --dark-paper-warm: #2a2018;
            --dark-ink: #f5ede8; --dark-ink-soft: #c8b8b0; --dark-ink-muted: #7a6a60;
        }

        body {
            min-height: 100vh; background: var(--bg-gradient); font-family: 'Inter', sans-serif;
            color: var(--ink); display: flex; flex-direction: column; align-items: center;
            justify-content: center; padding: 60px 20px 40px; transition: background 0.5s ease, color 0.5s ease;
            position: relative; overflow-x: hidden;
        }
        body.dark-mode { background: var(--dark-bg-gradient); color: var(--dark-ink); }
        body::before {
            content: ''; position: fixed; inset: 0;
            background-image: radial-gradient(circle at 20% 20%, rgba(196,101,122,0.07) 0%, transparent 50%),
                              radial-gradient(circle at 80% 80%, rgba(201,169,110,0.06) 0%, transparent 50%);
            pointer-events: none; z-index: 0;
        }

        /* Views management for SPA */
        .view-section { display: none; }
        .view-section.active { display: block; animation: fadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both; }

        .theme-toggle {
            position: fixed; top: 24px; right: 24px; z-index: 100; background: var(--paper);
            border: 1.5px solid var(--gold-light); border-radius: 40px; padding: 8px 18px;
            cursor: pointer; font-family: 'Inter', sans-serif; font-size: 0.75rem; font-weight: 500;
            letter-spacing: 0.08em; text-transform: uppercase; color: var(--ink-soft);
            display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; box-shadow: 0 2px 12px var(--paper-shadow);
        }
        body.dark-mode .theme-toggle { background: var(--dark-paper); border-color: #4a3a30; color: var(--dark-ink-soft); }
        .theme-toggle:hover { transform: translateY(-2px); box-shadow: 0 6px 20px var(--paper-shadow); }

        #heartLayer { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }

        .envelope-wrapper { position: relative; z-index: 2; width: 100%; max-width: 680px; animation: riseIn 0.8s cubic-bezier(0.22, 1, 0.36, 1) both; }
        @keyframes riseIn { from { opacity: 0; transform: translateY(40px) scale(0.97); } to { opacity: 1; transform: translateY(0) scale(1); } }
        
        .envelope-flap { position: relative; width: 100%; display: flex; flex-direction: column; align-items: center; margin-bottom: -1px; z-index: 3; }
        .flap-triangle {
            width: 0; height: 0; border-left: 340px solid transparent; border-right: 340px solid transparent;
            border-top: 120px solid var(--paper-warm); filter: drop-shadow(0 4px 8px rgba(100,60,40,0.08)); transition: border-top-color 0.5s;
        }
        body.dark-mode .flap-triangle { border-top-color: var(--dark-paper-warm); }
        .seal {
            position: absolute; top: 12px; left: 50%; transform: translateX(-50%); width: 56px; height: 56px;
            background: radial-gradient(circle at 40% 35%, #d4856a, var(--rose-deep)); border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 1.5rem; box-shadow: 0 0 0 3px rgba(255,255,255,0.25), 0 0 0 5px var(--rose), 0 8px 20px rgba(155,61,82,0.4);
            z-index: 10; cursor: default; animation: sealPulse 3s ease-in-out infinite; transition: transform 0.3s ease;
        }
        .seal:hover { transform: translateX(-50%) rotate(15deg) scale(1.1); }
        @keyframes sealPulse { 0%, 100% { box-shadow: 0 0 0 3px rgba(255,255,255,0.25), 0 0 0 5px var(--rose), 0 8px 20px rgba(155,61,82,0.4); } 50% { box-shadow: 0 0 0 3px rgba(255,255,255,0.25), 0 0 0 8px var(--rose-light), 0 12px 30px rgba(155,61,82,0.5); } }

        .letter-card {
            background: var(--paper); border-radius: 0 0 12px 12px;
            box-shadow: 0 20px 60px var(--paper-shadow), 0 4px 20px rgba(100,60,40,0.06), inset 0 1px 0 rgba(255,255,255,0.8);
            padding: 56px 52px 48px; position: relative; transition: background 0.5s ease, box-shadow 0.5s ease; border-top: 1px solid rgba(201,169,110,0.2);
        }
        body.dark-mode .letter-card { background: var(--dark-paper); box-shadow: 0 20px 60px rgba(0,0,0,0.6), 0 4px 20px rgba(0,0,0,0.3); border-top-color: rgba(201,169,110,0.1); }
        .letter-card::before { content: ''; position: absolute; inset: 0; border-radius: 0 0 12px 12px; background-image: repeating-linear-gradient(transparent, transparent 31px, rgba(180,150,130,0.07) 31px, rgba(180,150,130,0.07) 32px); pointer-events: none; }
        .letter-card::after { content: ''; position: absolute; top: 0; bottom: 0; left: 72px; width: 1px; background: rgba(196,101,122,0.12); pointer-events: none; }
        .postmark { position: absolute; top: 24px; right: 32px; font-family: 'Inter', sans-serif; font-size: 0.6rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--rose); opacity: 0.5; border: 1.5px solid var(--rose); padding: 4px 10px; border-radius: 3px; transform: rotate(8deg); pointer-events: none; }
        .letter-content { position: relative; z-index: 1; }

        .icon-area { text-align: center; margin-bottom: 24px; }
        .emoji-icon { font-size: 80px; display: inline-block; animation: float 4s ease-in-out infinite; filter: drop-shadow(0 12px 24px rgba(155,61,82,0.2)); transition: all 0.3s ease; cursor: default; }
        .emoji-icon.angry { animation: angryShake 0.5s cubic-bezier(0.34, 1.56, 0.64, 1); }
        @keyframes angryShake { 0%, 100% { transform: rotate(0deg); } 20% { transform: rotate(-10deg) scale(1.1); } 40% { transform: rotate(10deg) scale(1.1); } 60% { transform: rotate(-6deg); } 80% { transform: rotate(6deg); } }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-12px); } }

        .folder-msg { margin-top: 10px; font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-style: italic; color: var(--rose); min-height: 28px; transition: all 0.3s ease; }
        body.dark-mode .folder-msg { color: var(--rose-light); }
        .folder-msg.angry-msg { color: #c0392b; font-style: normal; font-weight: 600; animation: pulse 0.4s ease; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }

        .prompt-eyebrow { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.2em; text-transform: uppercase; color: var(--rose); margin-bottom: 12px; opacity: 0.8; }
        body.dark-mode .prompt-eyebrow { color: var(--rose-light); }
        .prompt-title { font-family: 'Cormorant Garamond', serif; font-size: 3rem; font-weight: 300; line-height: 1.1; margin-bottom: 6px; letter-spacing: -0.02em; }
        .prompt-title em { font-style: italic; color: var(--rose-deep); }
        body.dark-mode .prompt-title em { color: var(--rose-light); }
        .prompt-subtitle { font-size: 0.85rem; color: var(--ink-muted); font-weight: 300; line-height: 1.6; margin-top: 10px; }
        body.dark-mode .prompt-subtitle { color: var(--dark-ink-muted); }
        .prompt-header { text-align: center; margin-bottom: 36px; }

        .divider { display: flex; align-items: center; gap: 16px; margin: 28px 0; }
        .divider-line { flex: 1; height: 1px; background: linear-gradient(to right, transparent, var(--gold-light), transparent); }
        body.dark-mode .divider-line { background: linear-gradient(to right, transparent, rgba(201,169,110,0.3), transparent); }
        .divider-ornament { color: var(--gold); font-size: 1rem; opacity: 0.7; }

        .actions { display: flex; justify-content: center; gap: 16px; flex-wrap: wrap; margin-top: 32px; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

        .btn { padding: 14px 40px; border-radius: 4px; border: none; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; transition: all 0.3s ease; position: relative; overflow: hidden; }
        .btn-yes { background: linear-gradient(135deg, var(--rose) 0%, var(--rose-deep) 100%); color: white; box-shadow: 0 4px 20px rgba(155,61,82,0.35); }
        .btn-yes:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(155,61,82,0.45); }
        .btn-yes.grow { padding: 20px 60px; font-size: 0.95rem; box-shadow: 0 10px 40px rgba(155,61,82,0.5); }
        .btn-no { background: transparent; color: var(--ink-muted); border: 1.5px solid rgba(100,80,70,0.2); }
        body.dark-mode .btn-no { color: var(--dark-ink-muted); border-color: rgba(200,180,170,0.15); }
        .btn-no:hover { border-color: var(--rose-light); color: var(--rose); transform: translateY(-2px); }
        body.dark-mode .btn-no:hover { color: var(--rose-light); }

        .response-msg { text-align: center; font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-style: italic; color: var(--ink-soft); margin-top: 16px; padding: 16px; background: rgba(196,101,122,0.06); border-left: 3px solid var(--rose-light); border-radius: 0 4px 4px 0; animation: fadeUp 0.5s ease both; display:none; }
        body.dark-mode .response-msg { color: var(--dark-ink-soft); }

        .letter-date { font-size: 0.72rem; font-weight: 500; letter-spacing: 0.1em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 28px; }
        body.dark-mode .letter-date { color: var(--dark-ink-muted); }
        .letter-salutation { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 400; color: var(--ink-soft); margin-bottom: 24px; line-height: 1.3; }
        body.dark-mode .letter-salutation { color: var(--dark-ink-soft); }
        .letter-body p { font-family: 'Cormorant Garamond', serif; font-size: 1.18rem; font-weight: 300; line-height: 2; color: var(--ink-soft); margin-bottom: 18px; text-indent: 2.5em; }
        body.dark-mode .letter-body p { color: var(--dark-ink-soft); }
        .letter-body p:first-child { text-indent: 0; }
        .letter-body .highlight { font-style: italic; font-weight: 400; color: var(--rose-deep); font-size: 1.28rem; display: block; text-align: center; text-indent: 0; margin: 24px 0; padding: 20px 24px; background: var(--rose-pale); border-radius: 4px; border-left: 3px solid var(--rose); border-right: 3px solid var(--rose); }
        body.dark-mode .letter-body .highlight { background: rgba(196,101,122,0.08); color: var(--rose-light); }
        .letter-closing { margin-top: 36px; }
        .letter-closing p { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; font-weight: 300; color: var(--ink-soft); line-height: 1.8; }
        body.dark-mode .letter-closing p { color: var(--dark-ink-soft); }
        .letter-signature { font-family: 'Dancing Script', cursive; font-size: 2.2rem; font-weight: 600; color: var(--rose-deep); margin-top: 8px; display: block; }
        body.dark-mode .letter-signature { color: var(--rose-light); }
        .letter-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; margin-top: 40px; padding-top: 32px; border-top: 1px solid rgba(201,169,110,0.15); }
        .letter-question { width: 100%; text-align: center; font-family: 'Cormorant Garamond', serif; font-size: 1.25rem; font-style: italic; color: var(--ink-muted); margin-bottom: 8px; }
        body.dark-mode .letter-question { color: var(--dark-ink-muted); }

        .result-screen { text-align: center; padding: 20px 0; }
        .result-big { font-size: 5rem; margin-bottom: 20px; animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both; }
        @keyframes popIn { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .result-title { font-family: 'Cormorant Garamond', serif; font-size: 2.4rem; font-weight: 300; margin-bottom: 12px; color: var(--rose-deep); }
        body.dark-mode .result-title { color: var(--rose-light); }
        .result-msg { font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; font-style: italic; color: var(--ink-muted); line-height: 1.9; max-width: 420px; margin: 0 auto; }
        body.dark-mode .result-msg { color: var(--dark-ink-muted); }
        .email-badge { display: inline-flex; align-items: center; gap: 8px; margin-top: 28px; background: rgba(201,169,110,0.12); border: 1px solid rgba(201,169,110,0.3); border-radius: 40px; padding: 8px 20px; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: var(--gold); font-family: 'Inter', sans-serif; animation: fadeUp 0.6s ease 0.8s both; }

        .heart-bubble { position: absolute; pointer-events: none; animation: floatUp 3s ease-in forwards; will-change: transform, opacity; opacity: 0.9; }
        .angry-bubble { animation-name: floatUp, angryRotate; animation-duration: 2.2s, 0.9s; animation-timing-function: ease-in, ease-in-out; animation-fill-mode: forwards; }
        @keyframes angryRotate { 0% { transform: rotate(0deg); } 30% { transform: rotate(-20deg); } 60% { transform: rotate(20deg); } 100% { transform: rotate(0deg); } }
        @keyframes floatUp { 0% { opacity: 1; transform: translateY(0) translateX(0) scale(1); } 50% { opacity: 1; } 100% { opacity: 0; transform: translateY(-300px) translateX(var(--tx)) scale(0.4); } }

        /* ── Music Player ── */
        .music-player { position: fixed; bottom: 28px; left: 28px; z-index: 200; display: flex; align-items: center; gap: 0; background: var(--paper); border: 1.5px solid rgba(201,169,110,0.35); border-radius: 60px; box-shadow: 0 8px 32px rgba(80,40,30,0.18), 0 2px 8px rgba(80,40,30,0.08); transition: all 0.4s cubic-bezier(0.22,1,0.36,1), background 0.5s, border-color 0.5s; overflow: hidden; max-width: 56px; cursor: pointer; user-select: none; }
        body.dark-mode .music-player { background: var(--dark-paper); border-color: rgba(201,169,110,0.18); box-shadow: 0 8px 32px rgba(0,0,0,0.45), 0 2px 8px rgba(0,0,0,0.25); }
        .music-player.expanded { max-width: 340px; border-radius: 60px; }
        .vinyl-btn { width: 52px; height: 52px; min-width: 52px; border-radius: 50%; background: radial-gradient(circle at 35% 35%, #d4856a 0%, #9b3d52 35%, #6a2a3a 55%, #3a1520 70%, #2a1018 100%); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.3s ease; position: relative; flex-shrink: 0; }
        .vinyl-btn::before { content: ''; position: absolute; width: 14px; height: 14px; background: radial-gradient(circle, #fdf8f2 40%, #c9a96e 100%); border-radius: 50%; z-index: 2; }
        .vinyl-btn::after { content: ''; position: absolute; inset: 4px; border-radius: 50%; background: repeating-conic-gradient(rgba(255,255,255,0.04) 0deg 10deg, transparent 10deg 20deg); }
        .music-player.playing .vinyl-btn { animation: vinylSpin 3s linear infinite; }
        @keyframes vinylSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .play-icon { position: absolute; z-index: 3; font-size: 1rem; transition: all 0.3s ease; line-height: 1; }
        .music-inner { display: flex; align-items: center; gap: 10px; padding: 0 16px 0 10px; min-width: 0; opacity: 0; transform: translateX(-10px); transition: opacity 0.3s ease 0.05s, transform 0.3s ease 0.05s; pointer-events: none; }
        .music-player.expanded .music-inner { opacity: 1; transform: translateX(0); pointer-events: auto; }
        .music-info { min-width: 0; flex: 1; }
        .music-label { font-size: 0.6rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--rose); margin-bottom: 2px; }
        body.dark-mode .music-label { color: var(--rose-light); }
        .music-title { font-family: 'Cormorant Garamond', serif; font-size: 0.92rem; font-weight: 400; color: var(--ink-soft); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 130px; }
        body.dark-mode .music-title { color: var(--dark-ink-soft); }
        .waveform { display: flex; align-items: center; gap: 2px; height: 20px; }
        .wave-bar { width: 3px; border-radius: 3px; background: var(--rose); animation: none; height: 4px; transition: height 0.2s ease; }
        body.dark-mode .wave-bar { background: var(--rose-light); }
        .music-player.playing .wave-bar:nth-child(1) { animation: waveAnim 0.9s ease-in-out infinite; }
        .music-player.playing .wave-bar:nth-child(2) { animation: waveAnim 0.7s ease-in-out infinite 0.1s; }
        .music-player.playing .wave-bar:nth-child(3) { animation: waveAnim 1.1s ease-in-out infinite 0.2s; }
        .music-player.playing .wave-bar:nth-child(4) { animation: waveAnim 0.8s ease-in-out infinite 0.05s; }
        .music-player.playing .wave-bar:nth-child(5) { animation: waveAnim 1.0s ease-in-out infinite 0.15s; }
        @keyframes waveAnim { 0%, 100% { height: 4px; } 50% { height: 18px; } }
        .vol-wrap { display: flex; align-items: center; gap: 6px; }
        .vol-icon { font-size: 0.85rem; cursor: pointer; color: var(--ink-muted); flex-shrink: 0; transition: color 0.2s; }
        body.dark-mode .vol-icon { color: var(--dark-ink-muted); }
        .vol-icon:hover { color: var(--rose); }
        .vol-slider { -webkit-appearance: none; appearance: none; width: 60px; height: 3px; border-radius: 3px; background: rgba(196,101,122,0.2); outline: none; cursor: pointer; }
        .vol-slider::-webkit-slider-thumb { -webkit-appearance: none; width: 12px; height: 12px; border-radius: 50%; background: var(--rose); cursor: pointer; box-shadow: 0 1px 4px rgba(155,61,82,0.4); }
        .music-upload-link { font-size: 0.6rem; color: var(--gold); text-decoration: none; letter-spacing: 0.08em; white-space: nowrap; opacity: 0.7; transition: opacity 0.2s; flex-shrink: 0; }
        .music-upload-link:hover { opacity: 1; }
        #youtubePlayerContainer { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }

        @media (max-width: 640px) {
            .letter-card { padding: 40px 28px 36px; } .letter-card::after { left: 48px; } .prompt-title { font-size: 2.2rem; }
            .flap-triangle { border-left-width: 50vw; border-right-width: 50vw; border-top-width: 80px; } .emoji-icon { font-size: 64px; }
            .letter-body p { font-size: 1.05rem; } .letter-salutation { font-size: 1.35rem; }
        }
        @media (max-width: 480px) { .music-player { bottom: 16px; left: 16px; } .music-player.expanded { max-width: calc(100vw - 32px); } .music-title { max-width: 90px; } .vol-slider { width: 40px; } }
        @media (max-width: 400px) { body { padding: 50px 12px 30px; } .letter-card { padding: 36px 20px 28px; } }
    </style>
</head>
<body>

<button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
    <span class="toggle-icon">🌙</span><span class="toggle-text">Dark</span>
</button>

<div id="heartLayer" aria-hidden="true"></div>

<!-- ── Floating Music Player ── -->
<div class="music-player" id="musicPlayer" title="Click to expand">
    <div class="vinyl-btn" id="vinylBtn">
        <span class="play-icon" id="playIcon">▶</span>
    </div>
    <div class="music-inner">
        <div class="music-info">
            <div class="music-label">Now Playing</div>
            <div class="music-title" id="musicTitle"><?= $soundTitle ?></div>
        </div>
        <div class="waveform" id="waveform">
            <div class="wave-bar"></div><div class="wave-bar"></div><div class="wave-bar"></div><div class="wave-bar"></div><div class="wave-bar"></div>
        </div>
        <div class="vol-wrap">
            <span class="vol-icon" id="volIcon" title="Mute/Unmute">🔊</span>
            <input type="range" class="vol-slider" id="volSlider" min="0" max="100" step="5" value="50">
        </div>
        <a class="music-upload-link" href="upload_sound.php" title="Upload custom music">✦ Upload</a>
    </div>
</div>

<?php if ($soundFileUrl): ?>
<audio id="bgAudio" loop preload="auto" style="display:none">
    <source src="<?= $soundFileUrl ?>" type="audio/<?= pathinfo($soundFileUrl, PATHINFO_EXTENSION) ?>">
</audio>
<?php else: ?>
<!-- Hidden YouTube player for default music -->
<div id="youtubePlayerContainer"><div id="ytplayer"></div></div>
<script src="https://www.youtube.com/iframe_api"></script>
<?php endif; ?>

<div class="envelope-wrapper" role="main">
    <div class="envelope-flap">
        <div class="flap-triangle"></div>
        <div class="seal" title="A letter sealed with love">💌</div>
    </div>

    <div class="letter-card">
        <div class="postmark">Sealed with Love ♡</div>
        <div class="letter-content">

            <!-- ── STAGE 1: PROMPT ── -->
            <div id="section-prompt" class="view-section active">
                <div class="icon-area">
                    <div class="emoji-icon" id="emojiIcon">😊</div>
                    <div class="folder-msg" id="folderMsg"></div>
                </div>
                <div class="prompt-header">
                    <div class="prompt-eyebrow">A Personal Letter</div>
                    <h1 class="prompt-title">There's a <em>letter</em> for you</h1>
                    <p class="prompt-subtitle">A message is waiting for you.<br>Would you like to open it?</p>
                </div>
                <div class="divider"><div class="divider-line"></div><span class="divider-ornament">✦</span><div class="divider-line"></div></div>
                <div class="response-msg" id="promptErrorMsg"></div>
                <div class="actions">
                    <button type="button" class="btn btn-yes" id="yesBtn">Yes, Open It</button>
                    <button type="button" class="btn btn-no" id="noBtn">Not Yet</button>
                </div>
            </div>

            <!-- ── STAGE 2: LETTER ── -->
            <div id="section-letter" class="view-section">
                <div class="letter-view">
                    <div class="letter-date" id="letterDate"></div>
                    <div class="letter-salutation">Hi Baby,</div>
                    <div class="letter-body">
                        <p>Almost 5 years na din tayo magka-kilala and hindi ko pinag sisisihan na nakilala kita although nagkakaroon tayo ng tampuha, awayan ay we still understand each other.</p>
                        <p>Nag start lang tayo sa ML sa tropahan lang e HAHAHHHA ayaw mo pa nga non sakin dati kasi sabi mo babaero ako HAAHAHAH pero di naman totoo lahat ng yon, unang hit up ko sa'yo na umamin ako na may gusto ako sa'yo di kapa naniniwala e tapos nagulat nalang ako may jowa ka pala
                            HAHAHA ayon yung unang reject mo sa'kin and nasaktan ako sa part na 'yon na nauwi sa cut-off pero sa 2nd time ko this time di ko na pinahuli e nag take risk na talaga kasi i wanna be with you na. Kahit ngayon may gumugulo sa'tin, hayaan nalang natin 'yan basta masaya sa'yo sa sitwasyon natin pero eto na talaga ang pinaka purpose kung bakit ko ginawa 'to
                        </p>
                        <p>Tapos naman na siguro ang 3 month rule at this time ito na siguro yung tamang oras, seryoso ako sa'yo at seryoso ako sa'tin. Gusto ko na ikaw na ang makasama ko</p>
                        <span class="highlight">“Andrea, Baby. Pwede naba kitang ligawan?”</span>
                        <p>HAHAHAH nandyan lang naman pipili ka lang kung yes or no, mag notif naman sakin 'yan e eheheh mwaaamwaaaa</p>
                    </div>
                    <div class="letter-closing">
                        <p>Sincerly,</p>
                        <span class="letter-signature">Your sweetgab </span>
                    </div>
                    <div class="letter-actions">
                        <p class="letter-question">Would you accept it?</p>
                        <div class="actions" style="margin-top:0;">
    <button type="button" class="btn btn-yes" id="acceptBtn">Yes ❤️</button>
    <button type="button" class="btn btn-no" id="rejectBtn">No</button>
</div>
                    </div>
                </div>
            </div>

            <!-- ── STAGE 3: RESULT (Accept) ── -->
            <div id="section-result-accept" class="view-section">
                <div class="result-screen">
                    <div class="result-big">🥰</div>
                    <h1 class="result-title" style="color:var(--rose-deep);">THANK YOU BABY I WILL DO MY BEST</h1>
                    <p class="result-msg">You made the best decision. 💕</p>
                    <div class="email-badge" id="emailBadgeAccept" style="display:none;">
                        <span>✉️</span><span>Notification sent to your Gmail</span>
                    </div>
                </div>
            </div>

            <!-- ── STAGE 3: RESULT (Reject) ── -->
            <div id="section-result-reject" class="view-section">
                <div class="result-screen">
                    <div class="result-big">😢</div>
                    <h1 class="result-title" style="color:var(--ink-muted);">La iiyak ako nyan</h1>
                    <p class="result-msg"></p>
                    <div class="email-badge" id="emailBadgeReject" style="display:none;">
                        <span>✉️</span><span>Notification sent to your Gmail</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// ── Theme & Date ──
const themeToggle = document.getElementById('themeToggle');
if (localStorage.getItem('theme') === 'dark') applyDark(true);
themeToggle.addEventListener('click', () => {
    const dark = document.body.classList.toggle('dark-mode');
    applyDark(dark); localStorage.setItem('theme', dark ? 'dark' : 'light');
});
function applyDark(on) {
    document.body.classList.toggle('dark-mode', on);
    themeToggle.querySelector('.toggle-icon').textContent = on ? '☀️' : '🌙';
    themeToggle.querySelector('.toggle-text').textContent = on ? 'Light' : 'Dark';
}
document.getElementById('letterDate').textContent = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });

// ── Particles ──
function spawnBurst(type, cx, cy) {
    const layer = document.getElementById('heartLayer'); if (!layer) return;
    const variants = type === 'heart' ? ['❤️','💖','💕','💘','🌸'] : ['😠','😡','👿','😤'];
    for (let i = 0; i < 12; i++) {
        setTimeout(() => {
            const el = document.createElement('div'); el.className = type === 'angry' ? 'heart-bubble angry-bubble' : 'heart-bubble';
            el.textContent = variants[Math.floor(Math.random() * variants.length)];
            el.style.cssText = `left:${cx}px;top:${cy}px;font-size:${14+Math.random()*32}px;--tx:${(Math.random() - 0.5)*320}px;animation-duration:${(0.9+Math.random()*1.2).toFixed(2)}s;`;
            layer.appendChild(el); setTimeout(() => el.remove(), 2400);
        }, i * 35);
    }
}
function spawnRain(type) {
    const layer = document.getElementById('heartLayer'); if (!layer) return;
    const variants = type === 'angry' ? ['😠','😡','👿','😤'] : ['❤️','💖','💕','🌸','✨'];
    for (let i = 0; i < 18; i++) {
        setTimeout(() => {
            const el = document.createElement('div'); el.className = type === 'angry' ? 'heart-bubble angry-bubble' : 'heart-bubble';
            el.textContent = variants[Math.floor(Math.random() * variants.length)];
            el.style.cssText = `left:${Math.random()*window.innerWidth}px;top:${window.innerHeight}px;font-size:${14+Math.random()*28}px;--tx:${(Math.random() - 0.5)*200}px;animation-duration:${(1.8+Math.random()*1.4).toFixed(2)}s;`;
            layer.appendChild(el); setTimeout(() => el.remove(), 3200);
        }, i * 90);
    }
}

const sadGifs = [
    'https://media.tenor.com/P1v3t0Lz-a0AAAAi/crying-cat.gif',
    'https://media.tenor.com/5J3_iY8T3eIAAAAi/crying-dog.gif',
    'https://media.tenor.com/cWq9I2-b43MAAAAi/sad-cat.gif',
    'https://media.tenor.com/mU_Jp7U6WwQAAAAi/dog-crying.gif',
    'https://media.tenor.com/4l8XvMhP5J8AAAAi/banana-cat-crying.gif'
];
function spawnSadGif() {
    const img = document.createElement('img');
    img.src = sadGifs[Math.floor(Math.random() * sadGifs.length)];
    img.style.position = 'fixed';
    img.style.zIndex = '9999';
    img.style.width = (120 + Math.random() * 100) + 'px';
    img.style.pointerEvents = 'none';
    img.style.left = (Math.random() * (window.innerWidth - 220)) + 'px';
    img.style.top = (Math.random() * (window.innerHeight - 220)) + 'px';
    img.style.animation = 'popIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
    img.style.transition = 'opacity 0.5s ease';
    document.body.appendChild(img);
    setTimeout(() => img.style.opacity = '0', 2500);
    setTimeout(() => img.remove(), 3000);
}

// ── Background Ambient Hearts ──
let ambientHeartInterval;
function startAmbientHearts(type) {
    if (ambientHeartInterval) clearInterval(ambientHeartInterval);
    ambientHeartInterval = setInterval(() => {
        const layer = document.getElementById('heartLayer'); if (!layer) return;
        const el = document.createElement('div');
        const variants = type === 'reject' ? ['🌧️','🕊️','💭','🌿'] : ['❤️','💕','🌸','✨','💖'];
        el.className = 'heart-bubble'; el.textContent = variants[Math.floor(Math.random() * variants.length)];
        el.style.cssText = `left:${Math.random()*window.innerWidth}px;top:${window.innerHeight+20}px;font-size:${10+Math.random()*18}px;--tx:${(Math.random()-0.5)*160}px;animation-duration:${(3+Math.random()*2).toFixed(2)}s;opacity:0.5;`;
        layer.appendChild(el); setTimeout(() => el.remove(), 5200);
    }, 1400);
}

// ── SPA Logic & Transitions ──
const secPrompt        = document.getElementById('section-prompt');
const secLetter        = document.getElementById('section-letter');
const secResultAccept  = document.getElementById('section-result-accept');
const secResultReject  = document.getElementById('section-result-reject');

function switchSection(section) {
    document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
    section.classList.add('active');
}

async function sendAjax(action) {
    const fd = new FormData();
    fd.append('ajax', '1');
    fd.append('action', action);
    const response = await fetch(window.location.href, { method: 'POST', body: fd });
    return await response.json();
}

// Stage 1
let noCount = 0;
document.getElementById('noBtn').addEventListener('click', async () => {
    const emojiIcon = document.getElementById('emojiIcon');
    const folderMsg = document.getElementById('folderMsg');
    const yesBtn = document.getElementById('yesBtn');
    
    if (emojiIcon) { emojiIcon.textContent = '😠'; emojiIcon.classList.add('angry'); setTimeout(() => emojiIcon.classList.remove('angry'), 600); }
    const rect = emojiIcon ? emojiIcon.getBoundingClientRect() : { left: window.innerWidth/2, top: window.innerHeight/2, width: 0, height: 0 };
    spawnBurst('angry', rect.left + rect.width/2, rect.top + rect.height/2);
    spawnRain('angry');
    spawnSadGif();
    
    const msgs = ["Are you sure?","Really?","I'm getting mad...","Still a no?","This is your last chance!","PLEASE... YES! 🥺"];
    if (folderMsg && noCount < msgs.length) { folderMsg.textContent = msgs[noCount]; folderMsg.classList.add('angry-msg'); }
    
    const scale = Math.min(1.5 + noCount * 0.35, 3.2);
    yesBtn.classList.add('grow'); yesBtn.style.transform = `scale(${scale})`;
    noCount++;
    
    // Send background reject to log it (optional)
    await sendAjax('reject_open');
});

document.getElementById('yesBtn').addEventListener('click', async () => {
    const emojiIcon = document.getElementById('emojiIcon');
    if (emojiIcon) emojiIcon.textContent = '🥰';
    const rect = emojiIcon ? emojiIcon.getBoundingClientRect() : { left: window.innerWidth/2, top: window.innerHeight/2, width: 0, height: 0 };
    spawnBurst('heart', rect.left + rect.width/2, rect.top + rect.height/2);
    spawnRain('heart');
    
    tryAutoStartMusic(); // Start music on interact
    
    await sendAjax('open_letter');
    setTimeout(() => {
        switchSection(secLetter);
        startAmbientHearts('heart');
    }, 650);
});

// Stage 2
document.getElementById('acceptBtn').addEventListener('click', async () => {
    spawnRain('heart');
    const res = await sendAjax('accept');
    if (res.stage === 'result_accept') {
        if (res.emailSent) document.getElementById('emailBadgeAccept').style.display = 'inline-flex';
        switchSection(secResultAccept);
        startAmbientHearts('heart');
    }
});

document.getElementById('rejectBtn').addEventListener('click', async () => {
    spawnRain('rain');
    spawnSadGif();
    const res = await sendAjax('reject');
    if (res.stage === 'result_reject') {
        if (res.emailSent) document.getElementById('emailBadgeReject').style.display = 'inline-flex';
        switchSection(secResultReject);
        startAmbientHearts('reject');
    }
});

// ════════════════════════════════════════════════
//  MUSIC PLAYER (Custom Upload OR YouTube "Palagi" Chorus Loop)
// ════════════════════════════════════════════════
const player   = document.getElementById('musicPlayer');
const vinyl    = document.getElementById('vinylBtn');
const playIcon = document.getElementById('playIcon');
const volSlider= document.getElementById('volSlider');
const volIcon  = document.getElementById('volIcon');
const bgAudio  = document.getElementById('bgAudio');

let isPlaying  = false;
let isExpanded = false;
let isMuted    = false;
let ytPlayer   = null;

// The chorus loop for TJ Monterde - Palagi
// Chorus starts ~1:07 (67s) and we loop back after ~1:45 (105s)
const YT_VIDEO_ID = 'oguRGRv59W8';
const YT_START_SECONDS = 67; 
const YT_END_SECONDS = 105;

const hasCustomAudio = <?= json_encode(!empty($soundFileUrl)) ?>;

// Restore volume pref
const savedVol = parseFloat(localStorage.getItem('musicVol') ?? '50');
volSlider.value = savedVol;

// Handle Player UI
player.addEventListener('click', function(e) {
    if (e.target === volSlider || e.target === volIcon || e.target.classList.contains('music-upload-link')) return;
    if (!isExpanded) {
        player.classList.add('expanded'); isExpanded = true;
    } else if (e.target === vinyl || e.target === playIcon || vinyl.contains(e.target)) {
        togglePlay();
    }
});
document.addEventListener('click', function(e) {
    if (isExpanded && !player.contains(e.target)) { player.classList.remove('expanded'); isExpanded = false; }
});

function setPlayingUI(on) {
    isPlaying = on;
    player.classList.toggle('playing', on);
    playIcon.textContent = on ? '⏸' : '▶';
}

function togglePlay() {
    if (isPlaying) pauseMusic(); else startMusic();
}

function startMusic() {
    if (hasCustomAudio && bgAudio) {
        bgAudio.volume = volSlider.value / 100;
        bgAudio.play().then(() => setPlayingUI(true)).catch(() => {});
    } else if (ytPlayer && ytPlayer.playVideo) {
        ytPlayer.setVolume(volSlider.value);
        ytPlayer.playVideo();
        setPlayingUI(true);
    }
}

function pauseMusic() {
    if (hasCustomAudio && bgAudio) {
        bgAudio.pause(); setPlayingUI(false);
    } else if (ytPlayer && ytPlayer.pauseVideo) {
        ytPlayer.pauseVideo(); setPlayingUI(false);
    }
}

// Volume slider
volSlider.addEventListener('input', function(e) {
    e.stopPropagation();
    const v = parseInt(this.value);
    localStorage.setItem('musicVol', v);
    if (hasCustomAudio && bgAudio) bgAudio.volume = v / 100;
    else if (ytPlayer && ytPlayer.setVolume) ytPlayer.setVolume(v);
    
    isMuted = false;
    volIcon.textContent = v === 0 ? '🔇' : v < 40 ? '🔉' : '🔊';
});

volIcon.addEventListener('click', function(e) {
    e.stopPropagation();
    isMuted = !isMuted;
    if (hasCustomAudio && bgAudio) bgAudio.muted = isMuted;
    else if (ytPlayer && ytPlayer.isMuted) {
        if (isMuted) ytPlayer.mute(); else ytPlayer.unMute();
    }
    volIcon.textContent = isMuted ? '🔇' : (parseInt(volSlider.value) < 40 ? '🔉' : '🔊');
});

// HTML5 Audio Events
if (bgAudio) {
    bgAudio.addEventListener('play',  () => setPlayingUI(true));
    bgAudio.addEventListener('pause', () => setPlayingUI(false));
}

// YouTube Player Setup
if (!hasCustomAudio) {
    window.onYouTubeIframeAPIReady = function() {
        ytPlayer = new YT.Player('ytplayer', {
            height: '1', width: '1', videoId: YT_VIDEO_ID,
            playerVars: { 'autoplay': 0, 'controls': 0, 'start': YT_START_SECONDS, 'end': YT_END_SECONDS },
            events: {
                'onReady': onPlayerReady,
                'onStateChange': onPlayerStateChange
            }
        });
    };

    function onPlayerReady(event) {
        ytPlayer.setVolume(savedVol);
        if (isMuted) ytPlayer.mute();
        if (autoStartPending) {
            startMusic();
        }
    }

    function onPlayerStateChange(event) {
        if (event.data == YT.PlayerState.PLAYING) {
            setPlayingUI(true);
        } else if (event.data == YT.PlayerState.PAUSED || event.data == YT.PlayerState.ENDED) {
            setPlayingUI(false);
        }
        
        // Loop the chorus
        if (event.data == YT.PlayerState.ENDED) {
            ytPlayer.seekTo(YT_START_SECONDS);
            ytPlayer.playVideo();
        }
    }
    
    // Fallback checker for the loop (since end parameter sometimes stops video entirely)
    setInterval(() => {
        if (isPlaying && ytPlayer && ytPlayer.getCurrentTime) {
            const time = ytPlayer.getCurrentTime();
            if (time >= YT_END_SECONDS - 0.5) {
                ytPlayer.seekTo(YT_START_SECONDS);
            }
        }
    }, 500);
}

// Auto-start on first interaction
let autoStarted = false;
let autoStartPending = false;
function tryAutoStartMusic() {
    if (autoStarted) return;
    autoStarted = true;
    if (!hasCustomAudio && (!ytPlayer || !ytPlayer.playVideo)) {
        autoStartPending = true; // YT API not ready yet
    } else {
        startMusic();
    }
}

document.addEventListener('click', tryAutoStartMusic, { once: true });
document.addEventListener('keydown', tryAutoStartMusic, { once: true });

</script>
</body>
</html>
