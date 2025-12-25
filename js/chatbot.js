function toggleChatbot() {
    var chatbot = document.getElementById('chatbot');
    if (chatbot.style.display === 'none' || chatbot.style.display === '') {
       chatbot.style.display = 'flex';
    } else {
       chatbot.style.display = 'none';
    }
 }

 // Function to handle sending messages in the chatbot
 document.getElementById('chatbot-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
       var input = document.getElementById('chatbot-input').value;
       if (input.trim() !== '') {
          var messageContainer = document.getElementById('chatbot-messages');
          var userMessage = document.createElement('div');
          userMessage.classList.add('message', 'user');
          userMessage.innerText = input;
          messageContainer.appendChild(userMessage);
          document.getElementById('chatbot-input').value = ''; // Clear input field
       }
    }
 });