<?php
$page_title = 'AI Inventory Assistant';
require_once('includes/load.php');
page_require_level(3);
?>
<?php include_once('layouts/header.php'); ?>

<style>
  .prompt-container {
    max-width: 1200px;
    margin: 0 auto;
    height: calc(100vh - 200px);
    display: flex;
    flex-direction: column;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
  }
  
  .prompt-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  
  .prompt-header h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
  }
  
  .prompt-header .status-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
  }
  
  .status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #48bb78;
    animation: pulse 2s infinite;
  }
  
  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }
  
  .chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px 30px;
    background: #f7fafc;
  }
  
  .message {
    margin-bottom: 20px;
    display: flex;
    animation: fadeIn 0.3s ease;
  }
  
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  .message.user {
    justify-content: flex-end;
  }
  
  .message.assistant {
    justify-content: flex-start;
  }
  
  .message-bubble {
    max-width: 70%;
    padding: 12px 18px;
    border-radius: 18px;
    word-wrap: break-word;
  }
  
  .message.user .message-bubble {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom-right-radius: 4px;
  }
  
  .message.assistant .message-bubble {
    background: white;
    color: #2d3748;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  }
  
  .message-time {
    font-size: 11px;
    color: #a0aec0;
    margin-top: 5px;
    text-align: right;
  }
  
  .message.assistant .message-time {
    text-align: left;
  }
  
  .typing-indicator {
    display: flex;
    gap: 5px;
    padding: 12px 18px;
    background: white;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
  }
  
  .typing-indicator span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #667eea;
    animation: typing 1.4s infinite;
  }
  
  .typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
  }
  
  .typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
  }
  
  @keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
  }
  
  .result-table {
    width: 100%;
    margin-top: 10px;
    border-collapse: collapse;
    font-size: 13px;
  }
  
  .result-table th {
    background: #f7fafc;
    padding: 8px 12px;
    text-align: left;
    font-weight: 600;
    color: #4a5568;
    border-bottom: 2px solid #e2e8f0;
  }
  
  .result-table td {
    padding: 8px 12px;
    border-bottom: 1px solid #e2e8f0;
  }
  
  .result-table tr:hover {
    background: #f7fafc;
  }
  
  .badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
  }
  
  .badge-success {
    background: #c6f6d5;
    color: #22543d;
  }
  
  .badge-warning {
    background: #feebc8;
    color: #7c2d12;
  }
  
  .badge-danger {
    background: #fed7d7;
    color: #742a2a;
  }
  
  .suggestion-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 15px;
  }
  
  .suggestion-chip {
    padding: 6px 12px;
    background: #edf2f7;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .suggestion-chip:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
  }
  
  .quick-actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
    flex-wrap: wrap;
  }
  
  .quick-action-btn {
    padding: 6px 12px;
    background: white;
    border: 1px solid #667eea;
    color: #667eea;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .quick-action-btn:hover {
    background: #667eea;
    color: white;
  }
  
  .prompt-input-area {
    padding: 20px 30px;
    background: white;
    border-top: 1px solid #e2e8f0;
  }
  
  .input-wrapper {
    display: flex;
    gap: 10px;
    align-items: center;
  }
  
  .prompt-input {
    flex: 1;
    padding: 12px 18px;
    border: 2px solid #e2e8f0;
    border-radius: 25px;
    font-size: 14px;
    outline: none;
    transition: all 0.3s;
  }
  
  .prompt-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  }
  
  .send-btn {
    padding: 12px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
  }
  
  .send-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
  }
  
  .send-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
  }
  
  .query-history {
    max-height: 200px;
    overflow-y: auto;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #e2e8f0;
  }
  
  .history-item {
    padding: 6px 12px;
    margin-bottom: 5px;
    background: #f7fafc;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s;
  }
  
  .history-item:hover {
    background: #edf2f7;
  }
  
  .error-message {
    color: #e53e3e;
    background: #fed7d7;
    padding: 10px 15px;
    border-radius: 8px;
    margin-top: 10px;
  }
  
  .info-box {
    background: #bee3f8;
    color: #2c5282;
    padding: 10px 15px;
    border-radius: 8px;
    margin-top: 10px;
    font-size: 13px;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <div class="prompt-container">
      <!-- Header -->
      <div class="prompt-header">
        <div>
          <h2><i class="glyphicon glyphicon-comment"></i> AI Inventory Assistant</h2>
          <div style="font-size: 12px; opacity: 0.9; margin-top: 5px;">
            Ask questions or give commands about your inventory
          </div>
        </div>
        <div class="status-indicator">
          <span class="status-dot"></span>
          <span>Online</span>
        </div>
      </div>
      
      <!-- Chat Messages -->
      <div class="chat-messages" id="chatMessages">
        <div class="message assistant">
          <div class="message-bubble">
            <div style="font-weight: 600; margin-bottom: 8px;">
              <i class="glyphicon glyphicon-ok-circle"></i> Welcome to AI Inventory Assistant!
            </div>
            <div style="margin-bottom: 10px;">
              I can help you with:
            </div>
            <ul style="margin: 0; padding-left: 20px; line-height: 1.8;">
              <li>Check stock levels and low inventory alerts</li>
              <li>View sales reports and statistics</li>
              <li>Query vendor information and products</li>
              <li>Generate purchase orders and invoices</li>
              <li>Get smart suggestions for reordering</li>
            </ul>
            <div class="suggestion-chips">
              <span class="suggestion-chip" onclick="sendSuggestion('Which products are low in stock?')">Low Stock Products</span>
              <span class="suggestion-chip" onclick="sendSuggestion('Show all sales from last week')">Last Week Sales</span>
              <span class="suggestion-chip" onclick="sendSuggestion('What should I reorder today?')">Reorder Suggestions</span>
              <span class="suggestion-chip" onclick="sendSuggestion('List top selling products')">Top Products</span>
            </div>
            <div class="message-time"><?php echo date('H:i'); ?></div>
          </div>
        </div>
      </div>
      
      <!-- Input Area -->
      <div class="prompt-input-area">
        <div class="input-wrapper">
          <input type="text" 
                 class="prompt-input" 
                 id="promptInput" 
                 placeholder="Ask me anything about your inventory..."
                 autocomplete="off">
          <button class="send-btn" id="sendBtn" onclick="sendMessage()">
            <i class="glyphicon glyphicon-send"></i> Send
          </button>
        </div>
        <div class="query-history" id="queryHistory" style="display: none;">
          <div style="font-size: 11px; color: #718096; margin-bottom: 8px; font-weight: 600;">
            Recent Queries:
          </div>
          <div id="historyList"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let queryHistory = JSON.parse(localStorage.getItem('inventory_prompt_history') || '[]');
let isProcessing = false;

// Load history on page load
window.addEventListener('DOMContentLoaded', function() {
  loadHistory();
  
  // Enter key to send
  document.getElementById('promptInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && !isProcessing) {
      sendMessage();
    }
  });
  
  // Show history on focus
  document.getElementById('promptInput').addEventListener('focus', function() {
    if (queryHistory.length > 0) {
      document.getElementById('queryHistory').style.display = 'block';
    }
  });
});

function sendSuggestion(text) {
  document.getElementById('promptInput').value = text;
  sendMessage();
}

function sendMessage() {
  const input = document.getElementById('promptInput');
  const message = input.value.trim();
  
  if (!message || isProcessing) return;
  
  // Add user message to chat
  addMessage('user', message);
  
  // Clear input
  input.value = '';
  isProcessing = true;
  document.getElementById('sendBtn').disabled = true;
  
  // Show typing indicator
  const typingId = showTypingIndicator();
  
  // Save to history
  addToHistory(message);
  
  // Send to backend
  fetch('ajax/process_prompt.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ query: message })
  })
  .then(response => response.json())
  .then(data => {
    removeTypingIndicator(typingId);
    isProcessing = false;
    document.getElementById('sendBtn').disabled = false;
    
    if (data.success) {
      addMessage('assistant', data.response, data.data, data.suggestions, data.actions);
    } else {
      addMessage('assistant', data.error || 'Sorry, I encountered an error processing your query.', null, null, null, true);
    }
    
    // Scroll to bottom
    scrollToBottom();
  })
  .catch(error => {
    removeTypingIndicator(typingId);
    isProcessing = false;
    document.getElementById('sendBtn').disabled = false;
    addMessage('assistant', 'Sorry, I encountered an error. Please try again.', null, null, null, true);
    scrollToBottom();
  });
}

function addMessage(type, text, data = null, suggestions = null, actions = null, isError = false) {
  const messagesDiv = document.getElementById('chatMessages');
  const messageDiv = document.createElement('div');
  messageDiv.className = `message ${type}`;
  
  let bubbleContent = '';
  
  if (isError) {
    bubbleContent = `<div class="error-message">${text}</div>`;
  } else {
    bubbleContent = `<div class="message-bubble">${text}`;
    
    // Add data table if present
    if (data && data.length > 0) {
      bubbleContent += '<table class="result-table">';
      bubbleContent += '<thead><tr>';
      Object.keys(data[0]).forEach(key => {
        bubbleContent += `<th>${key.charAt(0).toUpperCase() + key.slice(1).replace(/_/g, ' ')}</th>`;
      });
      bubbleContent += '</tr></thead><tbody>';
      data.forEach(row => {
        bubbleContent += '<tr>';
        Object.values(row).forEach(value => {
          let displayValue = value;
          if (typeof value === 'number' && value.toString().includes('.')) {
            displayValue = parseFloat(value).toFixed(2);
          }
          bubbleContent += `<td>${displayValue}</td>`;
        });
        bubbleContent += '</tr>';
      });
      bubbleContent += '</tbody></table>';
    }
    
    // Add suggestions
    if (suggestions && suggestions.length > 0) {
      bubbleContent += '<div class="suggestion-chips">';
      suggestions.forEach(suggestion => {
        bubbleContent += `<span class="suggestion-chip" onclick="sendSuggestion('${suggestion}')">${suggestion}</span>`;
      });
      bubbleContent += '</div>';
    }
    
    // Add quick actions
    if (actions && actions.length > 0) {
      bubbleContent += '<div class="quick-actions">';
      actions.forEach(action => {
        bubbleContent += `<button class="quick-action-btn" onclick="${action.onclick}">${action.label}</button>`;
      });
      bubbleContent += '</div>';
    }
    
    bubbleContent += `<div class="message-time">${new Date().toLocaleTimeString()}</div>`;
    bubbleContent += '</div>';
  }
  
  messageDiv.innerHTML = bubbleContent;
  messagesDiv.appendChild(messageDiv);
  scrollToBottom();
}

function showTypingIndicator() {
  const messagesDiv = document.getElementById('chatMessages');
  const typingDiv = document.createElement('div');
  typingDiv.className = 'message assistant';
  typingDiv.id = 'typing-indicator';
  typingDiv.innerHTML = `
    <div class="typing-indicator">
      <span></span>
      <span></span>
      <span></span>
    </div>
  `;
  messagesDiv.appendChild(typingDiv);
  scrollToBottom();
  return 'typing-indicator';
}

function removeTypingIndicator(id) {
  const indicator = document.getElementById(id);
  if (indicator) {
    indicator.remove();
  }
}

function scrollToBottom() {
  const messagesDiv = document.getElementById('chatMessages');
  messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function addToHistory(query) {
  // Remove if already exists
  queryHistory = queryHistory.filter(q => q !== query);
  // Add to beginning
  queryHistory.unshift(query);
  // Keep only last 10
  queryHistory = queryHistory.slice(0, 10);
  // Save to localStorage
  localStorage.setItem('inventory_prompt_history', JSON.stringify(queryHistory));
  loadHistory();
}

function loadHistory() {
  const historyList = document.getElementById('historyList');
  if (queryHistory.length === 0) {
    document.getElementById('queryHistory').style.display = 'none';
    return;
  }
  
  historyList.innerHTML = '';
  queryHistory.forEach(query => {
    const item = document.createElement('div');
    item.className = 'history-item';
    item.textContent = query;
    item.onclick = () => {
      document.getElementById('promptInput').value = query;
      sendMessage();
    };
    historyList.appendChild(item);
  });
}
</script>

<?php include_once('layouts/footer.php'); ?>
