<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stream Debugger</title>
</head>
<body style="background:#0f172a; color:white; font-family:sans-serif; text-align:center; padding:20px;">
    <h2>Mobile Camera Debugger</h2>
    <video id="v" autoplay playsinline muted style="width:280px; height:210px; background:#000; border-radius:8px;"></video>
    <canvas id="c" style="display:none;"></canvas>
    <h3 id="out" style="color:#fbbf24; margin-top:15px; font-size: 0.9rem;">Initializing...</h3>

    <script>
    const v = document.getElementById('v');
    const c = document.getElementById('c');
    const out = document.getElementById('out');

    navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false })
    .then(stream => {
        v.srcObject = stream;
        v.play();
        out.innerText = "Camera granted! Attempting upload...";
        setInterval(uploadFrame, 2000);
    })
    .catch(err => {
        out.innerText = "Camera Access Error: " + err.message + "\n(Note: Chrome blocks HTTP IP addresses by default)";
        out.style.color = "#ef4444";
    });

    function uploadFrame() {
        if (!v.videoWidth) return;
        c.width = 320; c.height = 240;
        c.getContext('2d').drawImage(v, 0, 0, 320, 240);
        
        const frameData = c.toDataURL('image/jpeg', 0.3);

        fetch('update_stream.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'student_id=STU-2026-004&frame=' + encodeURIComponent(frameData)
        })
        .then(res => res.text())
        .then(res => {
            out.innerText = "Server Response: [" + res + "] at " + new Date().toLocaleTimeString();
            out.style.color = "#4ade80";
        })
        .catch(err => {
            out.innerText = "Network Error: " + err;
            out.style.color = "#ef4444";
        });
    }
    </script>
</body>
</html>