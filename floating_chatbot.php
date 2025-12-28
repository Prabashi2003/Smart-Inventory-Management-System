<!-- Floating Chatbot Widget -->
<div id="chatbotFloatingIcon" class="chatbot-floating-icon" title="Click to open HealStock Assistant">
  <span class="chatbot-icon-emoji">💬</span>
</div>

<!-- Chatbot Modal -->
<div id="chatbotModal" class="chatbot-modal">
  <div class="chatbot-modal-content">
    <!-- Modal Header -->
    <div class="chatbot-modal-header">
      <div class="chatbot-modal-title">
        <span class="chatbot-title-icon">🤖</span>
        <span class="chatbot-title-text">HealStock Assistant</span>
      </div>
      <button class="chatbot-modal-close" id="chatbotCloseBtn">&times;</button>
    </div>

    <!-- Chat Container -->
    <div class="chatbot-modal-body">
      <div class="chat-container">
        <div class="chat-messages" id="chatMessages">
          <div class="message bot-message">
            <div class="message-content">
              <strong>HealStock Inventory Assistant:</strong> Hello! I'm your HealStock warehouse inventory management assistant. I can help you with:
              <ul style="margin: 10px 0;">
                <li>Medicine information and stock levels</li>
                <li>Expired products alerts</li>
                <li>Supplier information</li>
                <li>Category-wise product queries</li>
                <li>Low stock alerts and restocking needs</li>
                <li>Sales data and purchase orders</li>
              </ul>
              Try asking: "How many antibiotics?" or "Show me expired products"
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Chat Input -->
    <div class="chatbot-modal-footer">
      <div class="chat-input-container">
        <div class="input-group">
          <input type="text" class="form-control" id="chatInput" placeholder="Ask me something..." maxlength="500">
          <span class="input-group-btn">
            <button class="btn btn-primary" type="button" id="sendMessage">
              <span class="glyphicon glyphicon-send"></span>
            </button>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Floating Chatbot Icon - Rounded */
.chatbot-floating-icon {
  position: fixed;
  bottom: 30px;
  right: 30px;
  width: 70px;
  height: 70px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
  z-index: 999;
  transition: all 0.3s ease;
  animation: floatingBounce 3s ease-in-out infinite;
  border: 2px solid white;
}

.chatbot-floating-icon:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.chatbot-floating-icon:active {
  transform: scale(0.95);
}

.chatbot-icon-emoji {
  font-size: 35px;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Floating Animation */
@keyframes floatingBounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-20px);
  }
}

/* Chatbot Modal */
.chatbot-modal {
  position: fixed;
  bottom: 120px;
  right: 30px;
  display: none;
  z-index: 998;
  max-width: 400px;
  width: 400px;
  max-height: 600px;
  animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(50px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.chatbot-modal-content {
  background: white;
  border-radius: 20px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
  display: flex;
  flex-direction: column;
  height: 100%;
  overflow: hidden;
  border: 1px solid rgba(0, 0, 0, 0.05);
}

/* Modal Header */
.chatbot-modal-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-radius: 20px 20px 0 0;
}

.chatbot-modal-title {
  display: flex;
  align-items: center;
  gap: 12px;
  flex: 1;
}

.chatbot-title-icon {
  font-size: 24px;
}

.chatbot-title-text {
  font-weight: 600;
  font-size: 16px;
  letter-spacing: 0.3px;
}

.chatbot-modal-close {
  background: none;
  border: none;
  color: white;
  font-size: 28px;
  cursor: pointer;
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.3s ease;
}

.chatbot-modal-close:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: rotate(90deg);
}

/* Modal Body - Chat Messages */
.chatbot-modal-body {
  flex: 1;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.chat-container {
  height: 100%;
  display: flex;
  flex-direction: column;
}

.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 20px;
  background-color: #f9f9f9;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* Messages */
.message {
  display: flex;
  margin-bottom: 0;
  animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.user-message {
  justify-content: flex-end;
}

.bot-message {
  justify-content: flex-start;
}

.message-content {
  display: inline-block;
  max-width: 85%;
  padding: 12px 16px;
  border-radius: 18px;
  word-wrap: break-word;
  line-height: 1.4;
  font-size: 14px;
}

.user-message .message-content {
  background-color: #667eea;
  color: white;
  border-radius: 18px 4px 18px 18px;
}

.bot-message .message-content {
  background-color: #e8e8e8;
  color: #333;
  border-radius: 4px 18px 18px 18px;
}

.message-content strong {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
}

.message-content ul {
  padding-left: 20px;
  margin: 10px 0;
}

.message-content li {
  margin: 5px 0;
}

/* Modal Footer - Input */
.chatbot-modal-footer {
  padding: 0;
  background: white;
  border-top: 1px solid #e0e0e0;
  border-radius: 0 0 20px 20px;
}

.chat-input-container {
  padding: 15px 20px;
  background: white;
  border-radius: 0 0 20px 20px;
}

.chat-input-container .input-group {
  display: flex;
  gap: 8px;
}

.chat-input-container .form-control {
  border: 1px solid #ddd;
  border-radius: 25px;
  padding: 12px 16px;
  font-size: 14px;
  resize: none;
  transition: all 0.3s ease;
}

.chat-input-container .form-control:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  outline: none;
}

.chat-input-container .input-group-btn .btn {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  border-radius: 50%;
  width: 42px;
  height: 42px;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  cursor: pointer;
  transition: all 0.3s ease;
}

.chat-input-container .input-group-btn .btn:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.chat-input-container .input-group-btn .btn:active {
  transform: scale(0.95);
}

/* Scrollbar Styling */
.chat-messages::-webkit-scrollbar {
  width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.chat-messages::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Data Table Display */
.data-table {
  margin-top: 10px;
  font-size: 12px;
}

.data-table table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 8px;
  overflow: hidden;
}

.data-table th,
.data-table td {
  padding: 8px;
  border: 1px solid #ddd;
  text-align: left;
}

.data-table th {
  background-color: #f5f5f5;
  font-weight: bold;
  color: #333;
}

.data-table td {
  color: #666;
}

/* Typing Indicator */
.typing-indicator {
  display: none;
  padding: 10px 15px;
  color: #999;
  font-style: italic;
  font-size: 13px;
}

.typing-indicator.show {
  display: block;
}

/* Responsive Design */
@media (max-width: 768px) {
  .chatbot-modal {
    width: 100%;
    max-width: 100%;
    right: 10px;
    left: 10px;
    bottom: 100px;
    max-height: 500px;
  }
  
  .message-content {
    max-width: 90%;
  }
  
  .chatbot-floating-icon {
    width: 65px;
    height: 65px;
  }
  
  .chatbot-icon-emoji {
    font-size: 32px;
  }
  
  .chatbot-modal-header {
    padding: 15px;
  }
  
  .chatbot-title-text {
    font-size: 15px;
  }
}

@media (max-width: 480px) {
  .chatbot-floating-icon {
    width: 60px;
    height: 60px;
    bottom: 20px;
    right: 20px;
  }
  
  .chatbot-icon-emoji {
    font-size: 28px;
  }
  
  .chatbot-modal {
    width: calc(100% - 20px);
    right: 10px;
    left: 10px;
    bottom: 80px;
    max-height: 450px;
  }
  
  .chat-input-container .form-control {
    font-size: 13px;
    padding: 10px 14px;
  }
  
  .message-content {
    font-size: 13px;
    padding: 10px 14px;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const floatingIcon = document.getElementById('chatbotFloatingIcon');
  const chatbotModal = document.getElementById('chatbotModal');
  const closeBtn = document.getElementById('chatbotCloseBtn');
  const chatMessages = document.getElementById('chatMessages');
  const chatInput = document.getElementById('chatInput');
  const sendButton = document.getElementById('sendMessage');
  
  let isTyping = false;
  
  // Toggle modal on icon click
  floatingIcon.addEventListener('click', function() {
    const isDisplayed = chatbotModal.style.display === 'block';
    chatbotModal.style.display = isDisplayed ? 'none' : 'block';
    
    if (!isDisplayed) {
      setTimeout(() => chatInput.focus(), 300);
    }
  });
  
  // Close modal on close button click
  closeBtn.addEventListener('click', function() {
    chatbotModal.style.display = 'none';
  });
  
  // Close modal when clicking outside
  window.addEventListener('click', function(event) {
    if (event.target == chatbotModal) {
      chatbotModal.style.display = 'none';
    }
  });
  
  // Send message function
  function sendMessage() {
    const message = chatInput.value.trim();
    if (!message || isTyping) return;
    
    // Add user message to chat
    addMessage(message, 'user');
    chatInput.value = '';
    
    // Show typing indicator
    showTypingIndicator();
    
    // Send to API
    fetch('updated_chatbot.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ message: message })
    })
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      hideTypingIndicator();
      
      if (data.success) {
        addMessage(data.response, 'bot');
        
        // If there's data, display it in a table
        if (data.data && data.data.length > 0) {
          displayDataTable(data.data);
        }
      } else {
        addMessage('Sorry, I encountered an error: ' + (data.error || 'Unknown error'), 'bot');
      }
    })
    .catch(error => {
      hideTypingIndicator();
      addMessage('Sorry, I\'m having trouble connecting. Please try again later.', 'bot');
    });
  }
  
  // Add message to chat
  function addMessage(content, sender) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${sender}-message`;
    
    const contentDiv = document.createElement('div');
    contentDiv.className = 'message-content';
    contentDiv.innerHTML = content;
    
    messageDiv.appendChild(contentDiv);
    chatMessages.appendChild(messageDiv);
    
    // Scroll to bottom
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }
  
  // Show typing indicator
  function showTypingIndicator() {
    isTyping = true;
    const typingDiv = document.createElement('div');
    typingDiv.className = 'typing-indicator show';
    typingDiv.id = 'typingIndicator';
    typingDiv.innerHTML = '<em>Assistant is typing...</em>';
    chatMessages.appendChild(typingDiv);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }
  
  // Hide typing indicator
  function hideTypingIndicator() {
    isTyping = false;
    const typingIndicator = document.getElementById('typingIndicator');
    if (typingIndicator) {
      typingIndicator.remove();
    }
  }
  
  // Display data in table format
  function displayDataTable(data) {
    if (!data || data.length === 0) return;
    
    const tableDiv = document.createElement('div');
    tableDiv.className = 'data-table';
    
    let table = '<table><thead><tr>';
    
    // Get headers from first object
    const headers = Object.keys(data[0]);
    headers.forEach(header => {
      table += `<th>${header.replace(/_/g, ' ').toUpperCase()}</th>`;
    });
    table += '</tr></thead><tbody>';
    
    // Add data rows
    data.forEach(row => {
      table += '<tr>';
      headers.forEach(header => {
        table += `<td>${row[header] || ''}</td>`;
      });
      table += '</tr>';
    });
    
    table += '</tbody></table>';
    tableDiv.innerHTML = table;
    
    // Add to last bot message
    const lastMessage = chatMessages.querySelector('.bot-message:last-child .message-content');
    if (lastMessage) {
      lastMessage.appendChild(tableDiv);
    }
  }
  
  // Event listeners
  sendButton.addEventListener('click', sendMessage);
  
  chatInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      sendMessage();
    }
  });
});
</script>
