{{-- Propertify Free Chatbot --}}
<div id="propertify-chat" style="position:fixed;bottom:24px;right:90px;z-index:9999;font-family:sans-serif;">

  {{-- Chat Window --}}
  <div id="chat-window" style="display:none;width:320px;background:#fff;border-radius:16px;
    box-shadow:0 8px 32px rgba(0,0,0,0.15);margin-bottom:12px;flex-direction:column;
    overflow:hidden;border:1px solid #eee;">

    {{-- Header with Close Button --}}
    <div style="background:#6936d8;padding:14px 16px;display:flex;align-items:center;gap:10px;">
      <div style="width:36px;height:36px;background:rgba(255,255,255,0.2);border-radius:50%;
        display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
      </div>
      <div style="flex:1;">
        <div style="color:white;font-weight:600;font-size:14px;">Propertify Assistant</div>
        <div style="color:rgba(255,255,255,0.8);font-size:11px;">Online - Ready to help!</div>
      </div>
      <button onclick="closeChat()" style="background:rgba(255,255,255,0.2);border:none;
        cursor:pointer;color:white;font-size:18px;width:28px;height:28px;border-radius:50%;
        display:flex;align-items:center;justify-content:center;flex-shrink:0;line-height:1;">
        &#x2715;
      </button>
    </div>

    {{-- Messages Area --}}
    <div id="chat-messages" style="height:300px;overflow-y:auto;padding:14px;background:#f8f9fa;">
      <div style="display:flex;gap:8px;margin-bottom:12px;">
        <div style="width:28px;height:28px;background:#6936d8;border-radius:50%;flex-shrink:0;
          display:flex;align-items:center;justify-content:center;">
          <svg width="13" height="13" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
          </svg>
        </div>
        <div style="background:white;border:1px solid #e9ecef;border-radius:0 12px 12px 12px;
          padding:10px 13px;font-size:13px;color:#333;max-width:230px;line-height:1.5;">
          Assalam o Alaikum! 👋 Main Propertify Assistant hoon. Property ke baare mein koi bhi sawaal poochhein!
        </div>
      </div>
    </div>

    {{-- Quick Questions --}}
    <div style="padding:10px 14px;background:#fff;border-top:1px solid #f0f0f0;">
      <p style="font-size:11px;color:#999;margin:0 0 8px;">Quick sawaal:</p>
      <div style="display:flex;flex-wrap:wrap;gap:5px;">
        <button onclick="ask('rent')" class="qbtn">Rent kaise karun?</button>
        <button onclick="ask('buy')" class="qbtn">Buy kaise karun?</button>
        <button onclick="ask('agent')" class="qbtn">Agent contact?</button>
        <button onclick="ask('list')" class="qbtn">Property list karun?</button>
        <button onclick="ask('search')" class="qbtn">Property search?</button>
        <button onclick="ask('chat')" class="qbtn">Agent se chat?</button>
        <button onclick="ask('wishlist')" class="qbtn">Wishlist kya hai?</button>
        <button onclick="ask('schedule')" class="qbtn">Visit schedule?</button>
      </div>
    </div>

    {{-- Input --}}
    <div style="padding:10px 12px;background:white;border-top:1px solid #eee;display:flex;gap:8px;">
      <input id="chat-input" type="text" placeholder="Sawaal likhein..."
        onkeydown="if(event.key==='Enter') sendMsg()"
        style="flex:1;border:1px solid #ddd;border-radius:20px;padding:8px 13px;
        font-size:13px;outline:none;color:#333;"/>
      <button onclick="sendMsg()" style="background:#6936d8;border:none;border-radius:50%;
        width:36px;height:36px;cursor:pointer;flex-shrink:0;display:flex;
        align-items:center;justify-content:center;">
        <svg width="15" height="15" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
          <line x1="22" y1="2" x2="11" y2="13"/>
          <polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Toggle Button --}}
  <button id="chat-toggle" onclick="openChat()" style="
    width:56px;height:56px;border-radius:50%;background:#6936d8;
    border:none;cursor:pointer;box-shadow:0 4px 12px rgba(105,54,216,0.4);
    display:flex;align-items:center;justify-content:center;margin-left:auto;">
    <svg width="24" height="24" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
      <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
  </button>

</div>

<style>
.qbtn{background:white;border:1px solid #6936d8;color:#6936d8;border-radius:20px;
  padding:4px 10px;font-size:11px;cursor:pointer;transition:all .15s;}
.qbtn:hover{background:#6936d8;color:white;}
#chat-messages::-webkit-scrollbar{width:3px;}
#chat-messages::-webkit-scrollbar-thumb{background:#6936d8;border-radius:2px;}
</style>

<script>
var answers = {
  rent: {
    q: "Rent kaise karun?",
    a: "Rent karne ke liye:\n1. Homepage pe 'RENT' tab select karein\n2. City ya location search karein\n3. Filters lagayen (price, rooms etc.)\n4. Property pe click karein details dekhne ke liye\n5. Agent ko message karein ya visit schedule karein!"
  },
  buy: {
    q: "Buy kaise karun?",
    a: "Property buy karne ke liye:\n1. Homepage pe 'BUY' tab select karein\n2. Location, price range, type filter karein\n3. Property details mein sab info milegi\n4. Agent se live chat karein ya message karein\n5. Visit schedule karke ghar dekhne jao!"
  },
  agent: {
    q: "Agent se contact kaise karun?",
    a: "Agent se contact karne ke 3 tarike:\n1. Property page pe 'Chat Now' button — live chat\n2. Property page pe message form — direct message\n3. Agents page pe jaao — agent ki profile dekhein\n\nAgent jawab dega aur visit confirm karega!"
  },
  list: {
    q: "Property list kaise karun?",
    a: "Property list karne ke liye:\n1. /agent/register pe agent account banao\n2. Admin se approval ka wait karo\n3. Agent dashboard mein 'Add Property' click karo\n4. Pehli listing bilkul FREE hai!\n5. Zyada listings ke liye package kharido"
  },
  search: {
    q: "Property search kaise karun?",
    a: "Property search karne ke tarike:\n1. Homepage search bar — city ya location likhein\n2. /property pe jaao — side filter se search karein\n3. Filters: Price, Type, Bedrooms, Bathrooms\n4. BUY ya RENT tab se filter karein\n5. Results mein 'See Details' click karein!"
  },
  chat: {
    q: "Agent se live chat kaise karun?",
    a: "Live chat ke liye:\n1. Pehle /login se login karein\n2. Kisi property details page pe jaao\n3. 'Chat Now' button dabao\n4. Message likhein aur send karein\n5. Ya /live/chat pe seedha jaao!"
  },
  wishlist: {
    q: "Wishlist kya hai?",
    a: "Wishlist mein apni pasand ki properties save kar sakte hain!\n1. Property pe heart icon click karein\n2. /user/wishlist pe jaao saved properties dekhne ke liye\n3. Baad mein compare aur contact karne ke liye useful\n4. Login zaroori hai wishlist use karne ke liye!"
  },
  schedule: {
    q: "Visit schedule kaise karun?",
    a: "Property visit schedule karne ke liye:\n1. Property details page pe jaao\n2. 'Schedule Visit' form bharo\n3. Date aur time select karein\n4. Submit karein — agent ko request jayegi\n5. Agent confirm kare ga toh email aayega!"
  }
};

function openChat() {
  document.getElementById('chat-window').style.display = 'flex';
  document.getElementById('chat-toggle').style.display = 'none';
  document.getElementById('chat-input').focus();
}

function closeChat() {
  document.getElementById('chat-window').style.display = 'none';
  document.getElementById('chat-toggle').style.display = 'flex';
}

function addMessage(text, isUser) {
  var msgs = document.getElementById('chat-messages');
  var wrap = document.createElement('div');
  wrap.style.cssText = 'display:flex;gap:8px;margin-bottom:12px;' + (isUser ? 'flex-direction:row-reverse;' : '');

  var avatar = document.createElement('div');
  avatar.style.cssText = 'width:28px;height:28px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;';

  if(isUser) {
    avatar.style.background = '#e9ecef';
    avatar.style.color = '#555';
    avatar.textContent = 'U';
  } else {
    avatar.style.background = '#6936d8';
    avatar.innerHTML = '<svg width="13" height="13" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>';
  }

  var bubble = document.createElement('div');
  bubble.style.cssText = 'padding:10px 13px;font-size:13px;max-width:220px;line-height:1.6;white-space:pre-line;' +
    (isUser
      ? 'background:#6936d8;color:white;border-radius:12px 0 12px 12px;'
      : 'background:white;border:1px solid #e9ecef;border-radius:0 12px 12px 12px;color:#333;');
  bubble.textContent = text;

  wrap.appendChild(avatar);
  wrap.appendChild(bubble);
  msgs.appendChild(wrap);
  msgs.scrollTop = msgs.scrollHeight;
}

function getReply(msg) {
  msg = msg.toLowerCase();
  if(msg.includes('rent') || msg.includes('kiraye') || msg.includes('kiraya')) return answers.rent.a;
  if(msg.includes('buy') || msg.includes('kharid') || msg.includes('purchase')) return answers.buy.a;
  if(msg.includes('agent') || msg.includes('contact') || msg.includes('owner')) return answers.agent.a;
  if(msg.includes('list') || msg.includes('sell') || msg.includes('bechna')) return answers.list.a;
  if(msg.includes('search') || msg.includes('dhund') || msg.includes('find') || msg.includes('filter')) return answers.search.a;
  if(msg.includes('chat') || msg.includes('message') || msg.includes('baat')) return answers.chat.a;
  if(msg.includes('wishlist') || msg.includes('save') || msg.includes('favorite')) return answers.wishlist.a;
  if(msg.includes('visit') || msg.includes('schedule') || msg.includes('dekhna')) return answers.schedule.a;
  if(msg.includes('price') || msg.includes('cost') || msg.includes('qeemat')) return "Property ki price location aur type ke mutabiq alag hoti hai. Search mein Min/Max price filter lagayen! 💰";
  if(msg.includes('register') || msg.includes('signup') || msg.includes('account') || msg.includes('login')) return "Account banane ke liye /register pe jayen. Login ke liye /login use karein. Agent account ke liye /agent/register pe jayen. Bilkul free! 👤";
  if(msg.includes('hello') || msg.includes('hi') || msg.includes('salam') || msg.includes('assalam')) return "Walaikum Assalam! 😊 Propertify mein khush aamdeed! Kya main aapki property related help kar sakta hoon?";
  if(msg.includes('thanks') || msg.includes('shukriya') || msg.includes('thank')) return "Khushi hui help karke! 😊 Koi aur sawaal ho toh zaroor poochhein!";
  if(msg.includes('package') || msg.includes('payment') || msg.includes('plan')) return "Agent packages ke liye Agent Dashboard mein 'Buy Package' mein jayen. Business aur Professional plans available hain. Stripe se payment hoti hai! 💳";
  return "Samajh nahi aaya. 😊 Neeche quick buttons use karein ya in topics pe poochhein:\n• Rent/Buy property\n• Agent se contact\n• Property list karna\n• Search karna\n• Visit schedule";
}

function ask(key) {
  addMessage(answers[key].q, true);
  setTimeout(function() { addMessage(answers[key].a, false); }, 400);
}

function sendMsg() {
  var input = document.getElementById('chat-input');
  var msg = input.value.trim();
  if(!msg) return;
  input.value = '';
  addMessage(msg, true);
  setTimeout(function() { addMessage(getReply(msg), false); }, 500);
}
</script>