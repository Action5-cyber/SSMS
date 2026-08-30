<?php
// ai_tutor.php

// 1. Safely include database connection at the very top
if (file_exists('db_connect.php')) {
    @include_once 'db_connect.php';
}

// Handle API requests via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ajax"])) {
    header("Content-Type: application/json");
    
    $userQuery = trim($_POST['query'] ?? '');
    $subject = $_POST['subject'] ?? 'General';
    $rawHistory = $_POST['history'] ?? '[]';
    
    // Put your valid Google AI Studio API Key starting with AIzaSy... here
    $apiKey = "YOUR_GEMINI_API_KEY_HERE";

    if (empty($userQuery)) {
        echo json_encode(["status" => "error", "message" => "Please enter a question."]);
        exit;
    }

    // Decode existing conversation history passed from frontend
    $history = json_decode($rawHistory, true);
    if (!is_array($history)) {
        $history = [];
    }

    // System instruction prompt context
    $systemPrompt = "You are a concise AI tutor for a School Management System. "
                  . "Subject context: '{$subject}'. "
                  . "Answer clearly, directly, and keep explanations brief using bold text or bullet points.";

    // Build contents array supporting conversation history
    $contents = [];
    $recentHistory = array_slice($history, -6);
    foreach ($recentHistory as $turn) {
        if (isset($turn['role']) && isset($turn['text'])) {
            $contents[] = [
                "role" => $turn['role'] === 'user' ? 'user' : 'model',
                "parts" => [["text" => $turn['text']]]
            ];
        }
    }

    // Append current query
    $currentPrompt = ($subject !== 'General' ? "[Subject: {$subject}] " : "") . $userQuery;
    if (empty($contents)) {
        $currentPrompt = "{$systemPrompt}\n\nQuestion: " . $currentPrompt;
    }

    $contents[] = [
        "role" => "user",
        "parts" => [["text" => $currentPrompt]]
    ];

    $data = ["contents" => $contents];

    // Priority valid model list
    $modelsToTry = ["gemini-1.5-flash", "gemini-2.0-flash", "gemini-1.5-pro"];
    $responseFound = false;
    $lastErrorDetail = "";

    foreach ($modelsToTry as $model) {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 12);

        $apiResponse = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode === 200 && $apiResponse) {
            $json = json_decode($apiResponse, true);
            if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
                $rawText = $json['candidates'][0]['content']['parts'][0]['text'];
                $formattedText = htmlspecialchars($rawText);
                $formattedText = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $formattedText);
                $formattedText = nl2br($formattedText);
                
                // --- SAFE DATABASE LOGGING IN PHP ---
                if (isset($conn) && $conn instanceof mysqli && !$conn->connect_error) {
                    try {
                        $stmt = $conn->prepare("INSERT INTO ai_logs (subject, user_query, ai_response) VALUES (?, ?, ?)");
                        if ($stmt) {
                            $stmt->bind_param("sss", $subject, $userQuery, $rawText);
                            $stmt->execute();
                            $stmt->close();
                        }
                    } catch (Exception $e) {
                        error_log("DB Insert Failed: " . $e->getMessage());
                    }
                }

                echo json_encode([
                    "status" => "success", 
                    "reply" => $formattedText,
                    "rawText" => $rawText
                ]);
                $responseFound = true;
                break;
            }
        } else {
            $lastErrorDetail = "Model: {$model} | HTTP {$httpCode} | Error: " . ($apiResponse ?: $curlError);
        }
    }

    if (!$responseFound) {
        echo json_encode(["status" => "error", "message" => $lastErrorDetail ?: "Could not reach AI servers."]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Study Assistant | SSMS</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #2c3e50; color: #fff; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 22px; }
        .chat-box { padding: 25px; min-height: 320px; max-height: 500px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; }
        .message { padding: 15px; border-radius: 8px; line-height: 1.6; max-width: 85%; }
        .user-msg { background: #e3f2fd; color: #0d47a1; border-left: 5px solid #2196f3; align-self: flex-end; }
        .bot-msg { background: #f1f8e9; color: #1b5e20; border-left: 5px solid #4caf50; align-self: flex-start; }
        .loading-msg { background: #fff3e0; color: #e65100; border-left: 5px solid #ff9800; font-style: italic; }
        
        .chip-container { padding: 10px 20px; background: #f8f9fa; border-top: 1px solid #eee; display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .chip-label { font-size: 12px; font-weight: bold; color: #7f8c8d; margin-right: 5px; }
        .chip { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; padding: 6px 12px; border-radius: 16px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .chip:hover { background: #0284c7; color: #fff; border-color: #0284c7; }

        form { padding: 15px 20px 20px 20px; background: #fafafa; border-top: 1px solid #eee; display: flex; flex-direction: column; gap: 12px; }
        .form-row { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        select { padding: 10px; border: 1px solid #ccc; border-radius: 5px; background: #fff; outline: none; }
        textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; resize: vertical; min-height: 80px; font-size: 14px; outline: none; }
        textarea:focus, select:focus { border-color: #3498db; }
        .btn-send { background: #27ae60; color: #fff; border: none; padding: 12px 24px; border-radius: 5px; font-weight: bold; cursor: pointer; align-self: flex-end; transition: background 0.2s; }
        .btn-send:hover { background: #219150; }
        .btn-send:disabled { background: #95a5a6; cursor: not-allowed; }
        .btn-clear { background: transparent; color: #e74c3c; border: 1px solid #e74c3c; padding: 6px 12px; border-radius: 5px; font-size: 12px; cursor: pointer; transition: all 0.2s; }
        .btn-clear:hover { background: #e74c3c; color: #fff; }
        .nav-back { color: #ecf0f1; text-decoration: none; font-size: 14px; }
        .nav-back:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>🤖 SSMS Live AI Assistant</h2>
        <a href="dashboard.html" class="nav-back">← Back to Dashboard</a>
    </div>

    <div class="chat-box" id="chatBox">
        <div class="message bot-msg">
            👋 <strong>Welcome to the Live AI Tutor!</strong><br>
            Ask me any question on Building Technology, Mathematics, Science, or General Studies.
        </div>
    </div>

    <div class="chip-container">
        <span class="chip-label">Quick Actions:</span>
        <button type="button" class="chip" onclick="applyTemplate('Summarize in 3 bullet points: ')">📝 Summarize</button>
        <button type="button" class="chip" onclick="applyTemplate('Quiz me with 3 practice questions on: ')">❓ Quiz Me</button>
        <button type="button" class="chip" onclick="applyTemplate('Explain this concept simply: ')">💡 Explain Simply</button>
        <button type="button" class="chip" onclick="applyTemplate('Create a 1-week study plan for: ')">📅 Study Plan</button>
    </div>

    <form id="aiForm">
        <div class="form-row">
            <select name="subject" id="subject" required>
                <option value="General">General Inquiry</option>
                <option value="Building Tech">Building & Technology</option>
                <option value="Mathematics">Mathematics</option>
                <option value="Science">Science</option>
                <option value="English">English & Literature</option>
            </select>
            <button type="button" class="btn-clear" onclick="clearConversation()">🧹 New Chat</button>
        </div>
        <textarea name="query" id="query" placeholder="Ask any question..." required></textarea>
        <button type="submit" class="btn-send" id="sendBtn">Ask AI 🚀</button>
    </form>
</div>

<script>
let conversationHistory = [];

function applyTemplate(prefix) {
    const queryInput = document.getElementById('query');
    queryInput.value = prefix;
    queryInput.focus();
}

function clearConversation() {
    conversationHistory = [];
    const chatBox = document.getElementById('chatBox');
    chatBox.innerHTML = `
        <div class="message bot-msg">
            👋 <strong>Conversation reset!</strong><br>
            Start a new session by asking a question above.
        </div>
    `;
}

document.getElementById('aiForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const queryInput = document.getElementById('query');
    const subjectInput = document.getElementById('subject');
    const sendBtn = document.getElementById('sendBtn');
    const chatBox = document.getElementById('chatBox');

    const queryText = queryInput.value.trim();
    const subjectText = subjectInput.value;

    if (!queryText) return;

    const userMsgDiv = document.createElement('div');
    userMsgDiv.className = 'message user-msg';
    userMsgDiv.innerHTML = `<strong>You (${subjectText}):</strong><br>${queryText.replace(/\n/g, '<br>')}`;
    chatBox.appendChild(userMsgDiv);

    const loadingDiv = document.createElement('div');
    loadingDiv.className = 'message bot-msg loading-msg';
    loadingDiv.id = 'loadingState';
    loadingDiv.innerHTML = '⚡ <em>AI Tutor is thinking...</em>';
    chatBox.appendChild(loadingDiv);

    chatBox.scrollTop = chatBox.scrollHeight;

    sendBtn.disabled = true;
    queryInput.disabled = true;

    const formData = new FormData();
    formData.append('ajax', '1');
    formData.append('query', queryText);
    formData.append('subject', subjectText);
    formData.append('history', JSON.stringify(conversationHistory));

    fetch('ai_tutor.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const activeLoading = document.getElementById('loadingState');
        if (activeLoading) activeLoading.remove();

        const botMsgDiv = document.createElement('div');
        botMsgDiv.className = 'message bot-msg';

        if (data.status === 'success') {
            botMsgDiv.innerHTML = `<strong>AI Tutor:</strong><br><br>${data.reply}`;
            conversationHistory.push({ role: 'user', text: queryText });
            conversationHistory.push({ role: 'model', text: data.rawText });
        } else {
            botMsgDiv.innerHTML = `<strong style="color:red;">Error:</strong> ${data.message}`;
        }

        chatBox.appendChild(botMsgDiv);
        queryInput.value = '';
    })
    .catch(err => {
        const activeLoading = document.getElementById('loadingState');
        if (activeLoading) activeLoading.remove();

        const botMsgDiv = document.createElement('div');
        botMsgDiv.className = 'message bot-msg';
        botMsgDiv.innerHTML = `<strong style="color:red;">Network Error:</strong> Failed to reach local server.`;
        chatBox.appendChild(botMsgDiv);
    })
    .finally(() => {
        sendBtn.disabled = false;
        queryInput.disabled = false;
        queryInput.focus();
        chatBox.scrollTop = chatBox.scrollHeight;
    });
});
</script>

</body>
</html>