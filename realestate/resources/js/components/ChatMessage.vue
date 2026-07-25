<template>
  <div class="row" style="width:100%; max-width:873px;">
    <div class="col-md-3 myUser">
      <ul class="user">
        <strong>Chat List</strong>
        <hr>
        <li v-if="users.length === 0">
          <p style="color:#999; font-size:13px; padding:10px;">No conversations yet</p>
        </li>
        <li v-for="(user, index) in users" :key="index">
          <a href="" @click.prevent="userMessage(user.id)">
            <img v-if="user.photo" 
              :src="user.role === 'user' ? '/upload/user_images/'+user.photo : user.role === 'admin' ? '/upload/admin_images/'+user.photo : '/upload/agent_images/'+user.photo"
              alt="User" class="userImg" @error="onImgError($event)" />
            <img v-else src="/upload/no_image.jpg" alt="User" class="userImg" />
            <span class="username text-center">{{ user.name }}</span>
          </a>
        </li>
      </ul>
    </div>

    <div class="col-md-9" v-if="allmessages.user">
      <div class="card">
        <div class="card-header text-center myrow">
          <strong>Chat with {{ allmessages.user.name }}</strong>
        </div>
        <div class="card-body chat-msg" id="chatBox">
          <ul class="chat" v-for="(msg, index) in allmessages.messages" :key="index">
            <li class="sender clearfix" v-if="allmessages.user.id === msg.sender_id">
              <span class="chat-img left clearfix mx-2"></span>
              <div class="chat-body2 clearfix">
                <div class="header clearfix">
                  <strong class="primary-font">{{ msg.user ? msg.user.name : 'User' }}</strong>
                  <small class="right text-muted">{{ dateTime(msg.created_at) }}</small>
                </div>
                {{ msg.msg }}
              </div>
            </li>
            <li class="buyer clearfix" v-else>
              <span class="chat-img right clearfix mx-2"></span>
              <div class="chat-body clearfix">
                <div class="header clearfix">
                  <small class="left text-muted">{{ dateTime(msg.created_at) }}</small>
                  <strong class="right primary-font">{{ msg.user ? msg.user.name : 'Me' }}</strong>
                </div>
                <p>{{ msg.msg }}</p>
              </div>
            </li>
          </ul>
          <p v-if="allmessages.messages && allmessages.messages.length === 0" style="text-align:center;color:#999;padding:20px;">
            No messages yet. Say hello!
          </p>
        </div>
        <div class="card-footer">
          <div class="input-group">
            <input
              id="btn-input"
              type="text"
              v-model="msg"
              class="form-control input-sm"
              placeholder="Type your message here..."
              @keyup.enter="sendMsg()"
            />
            <span class="input-group-btn">
              <button class="btn btn-primary" @click.prevent="sendMsg()" :disabled="!msg.trim()">Send</button>
            </span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-9" v-else style="display:flex;align-items:center;justify-content:center;min-height:200px;">
      <p style="color:#999;">Select a user from the left to start chatting.</p>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      users: [],
      allmessages: {},
      selectedUser: '',
      msg: '',
      pollingInterval: null,
    }
  },
  created() {
    this.getAllUser();
    // Poll every 3 seconds (not 1 second - too aggressive)
    this.pollingInterval = setInterval(() => {
      this.getAllUser();
      if (this.selectedUser) {
        this.userMessage(this.selectedUser, false);
      }
    }, 3000);
  },
  beforeUnmount() {
    if (this.pollingInterval) clearInterval(this.pollingInterval);
  },
  methods: {
    getAllUser() {
      axios.get('/user-all')
        .then((res) => {
          this.users = res.data || [];
        }).catch(() => {});
    },
    userMessage(userId, scroll = true) {
      if (!userId) return;
      axios.get('/user-message/' + userId)
        .then((res) => {
          this.allmessages = res.data;
          this.selectedUser = userId;
          if (scroll) {
            this.$nextTick(() => {
              const box = document.getElementById('chatBox');
              if (box) box.scrollTop = box.scrollHeight;
            });
          }
        }).catch(() => {});
    },
    sendMsg() {
      if (!this.msg.trim()) return;
      axios.post('/send-message', { receiver_id: this.selectedUser, msg: this.msg })
        .then((res) => {
          this.msg = '';
          this.userMessage(this.selectedUser);
        }).catch((err) => {
          console.error('Send failed:', err.response ? err.response.data : err);
        });
    },
    dateTime(value) {
      if (!value) return '';
      const d = new Date(value);
      return d.toLocaleDateString('en-PK', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
    },
    onImgError(e) {
      e.target.src = '/upload/no_image.jpg';
    }
  },
};
</script>

<style>
.username { color: #000; }
.myrow { background: #F3F3F3; padding: 25px; }
.myUser { padding-top: 30px; overflow-y: scroll; height: 450px; background: #F2F6FA; }
.user li { list-style: none; margin-top: 20px; }
.user li a:hover { text-decoration: none; color: red; }
.userImg { height: 35px; border-radius: 50%; object-fit: cover; }
.chat { list-style: none; margin: 0; padding: 0; }
.chat li { margin-bottom: 40px; padding-bottom: 5px; margin-top: 20px; width: 80%; min-height: 40px; }
.chat-msg { overflow-y: scroll; height: 350px; background: #F2F6FA; padding: 10px; }
.chat-msg .chat-body {
  display: inline-block; max-width: 60%;
  background-color: #6936d8; color: #fff;
  border-radius: 12px; padding: 10px 15px;
}
.chat-msg .chat-body2 {
  display: inline-block; max-width: 60%;
  background-color: #333; color: #fff;
  border-radius: 12px; padding: 10px 15px;
}
.chat-msg .chat-body strong, .chat-msg .chat-body2 strong { color: #ccc; font-size: 12px; }
.chat-msg .buyer { text-align: right; float: right; clear: both; }
.chat-msg .buyer p { text-align: left; color: #fff; }
.chat-msg .sender { text-align: left; float: left; clear: both; }
.chat-msg .left { float: left; }
.chat-msg .right { float: right; }
</style>