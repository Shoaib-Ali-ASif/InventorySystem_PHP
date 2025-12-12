<?php
$page_title = 'Inventory Chatbot';
require_once('includes/load.php');
include_once('layouts/header.php');
?>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-comment"></span>
          <span>Inventory Chatbot Assistant</span>
        </strong>
      </div>
      <div class="panel-body">
        <div id="chat-box"
          style="max-width: 600px; margin:auto; padding:20px; border:1px solid #ccc; border-radius:8px;">
          <div id="messages"
            style="height: 250px; overflow-y: auto; background: #f9f9f9; padding:10px; margin-bottom:10px; border-radius:4px;">
            <div><i>Ask questions like:</i></div>
            <div>- Stock of Items</div>
            <div>- clear / reset chat</div>
            <hr>
          </div>

          <div class="input-group" style="max-width:600px; margin:auto;">
            <input type="text" id="user-input" class="form-control" placeholder="Ask about inventory...">

            <span class="input-group-btn" style="display: flex; align-items: center;">
              <button onclick="sendMessage()" class="btn btn-primary">Send</button>
              <button type="button" id="micBtn" title="Voice Search"
                style="background:none; border:none; cursor:pointer; font-size:20px; color:#333; margin-left:8px;">
                <i class="fa">&#xf130;</i>
              </button>
            </span>
          </div>



        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById('user-input');
    input.addEventListener("keydown", function (event) {
      if (event.key === "Enter") {
        event.preventDefault();
        sendMessage();
      }
    });
  });

  // Helper: current time in hh:mm format
  function getTimeStamp() {
    const now = new Date();
    return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  }

  // Scroll chat to bottom
  function scrollToBottom() {
    const chat = document.getElementById("messages");
    chat.scrollTo({
      top: chat.scrollHeight,
      behavior: 'smooth'
    });
  }

  // Send message function
  function sendMessage() {
    const input = document.getElementById('user-input');
    const msg = input.value.trim();
    const lowerMsg = msg.toLowerCase();
    const chat = document.getElementById("messages");

    if (!msg) return;

    // Clear chat
    if (lowerMsg === 'clear' || lowerMsg === 'reset') {
      chat.innerHTML = `<div><i>Chat cleared at ${getTimeStamp()}</i></div>`;
      input.value = '';
      return;
    }

    // Add user message
    chat.innerHTML += `<div><b>You:</b> ${msg} <small style="color:gray;">(${getTimeStamp()})</small></div>`;
    scrollToBottom();
    input.value = '';

    // Typing indicator
    const typingEl = document.createElement("div");
    typingEl.id = "typing-indicator";
    typingEl.innerHTML = `<i>Bot is typing...</i>`;
    chat.appendChild(typingEl);
    scrollToBottom();

    // Send to chatbot API
    fetch("chatbot_api.php", {
      method: "POST",
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: msg })
    })
      .then(res => res.json())
      .then(data => {
        const typing = document.getElementById("typing-indicator");
        if (typing) typing.remove();
        chat.innerHTML += `<div><b>Bot:</b> ${data.reply} <small style="color:gray;">(${getTimeStamp()})</small></div>`;
        scrollToBottom();
      });
  }

  // -----------------------------
  // Voice Search Integration
  // -----------------------------
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (SpeechRecognition) {
    const recognition = new SpeechRecognition();
    recognition.lang = 'en-US';
    recognition.interimResults = false;
    recognition.maxAlternatives = 1;

    const micBtn = document.getElementById('micBtn');
    const userInput = document.getElementById('user-input');

    micBtn.addEventListener('click', () => {
      recognition.start();
      micBtn.style.color = 'red';
      micBtn.title = "Listening...";
    });

    recognition.addEventListener('result', (event) => {
      const speechToText = event.results[0][0].transcript;
      userInput.value = speechToText;
      micBtn.style.color = '';
      micBtn.title = "Voice Search";
      sendMessage();
    });

    recognition.addEventListener('speechend', () => {
      recognition.stop();
      micBtn.style.color = '';
      micBtn.title = "Voice Search";
    });

    recognition.addEventListener('error', (event) => {
      micBtn.style.color = '';
      micBtn.title = "Voice Search";
      alert('Speech recognition error: ' + event.error);
    });
  } else {
    document.getElementById('micBtn').style.display = 'none'; // hide if not supported
  }
</script>

<?php include_once('layouts/footer.php'); ?>