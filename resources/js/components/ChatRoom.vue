<template>
  <div class="container py-4">
    <!-- دردشة -->
    <div class="mb-4">
      <h4>📨 الدردشة</h4>
      <ul class="border p-3" style="max-height: 200px; overflow-y: scroll">
        <li v-for="(msg, index) in messages" :key="index">{{ msg }}</li>
      </ul>
      <input
        v-model="newMessage"
        @keyup.enter="sendMessage"
        placeholder="اكتب رسالة..."
        class="form-control mt-2"
      />
    </div>

    <!-- فيديو -->
    <div class="mb-4 row">
      <div class="col-md-6">
        <h5>🧍‍♂️ أنت</h5>
        <video ref="localVideo" autoplay playsinline class="w-100 border"></video>
        <button class="btn btn-danger mt-2" @click="stopLocalStream">✋ إيقاف الكاميرا والميكروفون</button>
      </div>
      <div class="col-md-6">
        <h5>👤 الطرف الآخر</h5>
        <video ref="remoteVideo" autoplay playsinline class="w-100 border"></video>
      </div>
    </div>

    <button class="btn btn-success me-2" @click="startCall">🎥 ابدأ مكالمة عشوائية</button>
    <button class="btn btn-primary" @click="switchRandomUser">🔄 الاتصال بمستخدم جديد</button>
  </div>
</template>

<script>
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import axios from 'axios';

window.Pusher = Pusher;

const echo = new Echo({
  broadcaster: 'pusher',
  key: import.meta.env.VITE_PUSHER_APP_KEY || 'e6c491967c0c9ab0655a',
  wsHost: window.location.hostname,
  wsPort: 6001,
  forceTLS: false,
  disableStats: true,
  enabledTransports: ['ws', 'wss'],
  cluster: '',
});

export default {
  data() {
    return {
      messages: [],
      newMessage: '',
      peer: null,
      localStream: null,
      signalingChannel: null,
      echo,
      connectedUsers: [],  // قائمة المستخدمين المتصلين (تحتاج تحديث من السيرفر)
      currentPeerId: null,  // المستخدم الحالي المتصل معه
    };
  },
  mounted() {
    this.listenForMessages();
    this.setupLocalVideo();
    this.setupSignaling();
    this.listenForUsers(); // تحديث قائمة المستخدمين المتصلين
  },
  methods: {
    listenForMessages() {
      this.echo.channel('chat-room')
        .listen('NewChatMessage', (e) => {
          this.messages.push(e.message);
        });
    },
    async sendMessage() {
      if (!this.newMessage) return;
      await axios.post('/api/send-message', { message: this.newMessage });
      this.messages.push(this.newMessage);
      this.newMessage = '';
    },
    //// عرض واظهار الفيديو 
    async setupLocalVideo() {
      try {
        this.localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
        this.$refs.localVideo.srcObject = this.localStream;
      } catch (err) {
        alert('لم يتم السماح بالكاميرا أو المايكروفون');
      }
    },
    stopLocalStream() {
      if (!this.localStream) return;
      this.localStream.getTracks().forEach(track => track.stop());
      this.localStream = null;
      this.$refs.localVideo.srcObject = null;
      if(this.peer) {
        this.peer.close();
        this.peer = null;
      }
    },
    setupSignaling() {
      const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY || 'e6c491967c0c9ab0655a';
      this.signalingChannel = new WebSocket(`ws://localhost:6001/app/${pusherKey}?protocol=7&client=js&version=4.3.1&flash=false`);

      this.signalingChannel.onmessage = async (message) => {
        const data = JSON.parse(message.data);
        if (!data.event) return;

        const event = data.event;
        const payload = data.data ? JSON.parse(data.data) : {};

        if (event === 'signal-offer') {
          this.createPeer(false);
          await this.peer.setRemoteDescription(new RTCSessionDescription(payload));
          const answer = await this.peer.createAnswer();
          await this.peer.setLocalDescription(answer);
          this.sendSignal('signal-answer', answer);
        } else if (event === 'signal-answer') {
          await this.peer.setRemoteDescription(new RTCSessionDescription(payload));
        } else if (event === 'signal-ice') {
          if (this.peer) {
            this.peer.addIceCandidate(new RTCIceCandidate(payload));
          }
        }
      };
    },
    sendSignal(event, data) {
      this.signalingChannel.send(JSON.stringify({
        event,
        data: JSON.stringify(data),
      }));
    },
    async startCall() {
      if (!this.localStream) await this.setupLocalVideo();
      this.createPeer(true);
      const offer = await this.peer.createOffer();
      await this.peer.setLocalDescription(offer);
      this.sendSignal('signal-offer', offer);
    },
    createPeer(isCaller) {
      this.peer = new RTCPeerConnection({
        iceServers: [{ urls: 'stun:stun.l.google.com:19302' }],
      });

      this.peer.ontrack = (event) => {
        this.$refs.remoteVideo.srcObject = event.streams[0];
      };

      this.peer.onicecandidate = (event) => {
        if (event.candidate) {
          this.sendSignal('signal-ice', event.candidate);
        }
      };

      if (this.localStream) {
        this.localStream.getTracks().forEach(track => {
          this.peer.addTrack(track, this.localStream);
        });
      }
    },
    // --- هنا افتراضيا: نجيب المستخدمين المتصلين من سيرفر أو عبر الـ echo channel
    listenForUsers() {
      this.echo.channel('online-users')
        .listen('UsersUpdated', (e) => {
          this.connectedUsers = e.users;
          console.log('Connected users updated:', this.connectedUsers);
        });
    },
    // للتبديل لمستخدم عشوائي من قائمة المتصلين
    switchRandomUser() {
        console.log(this.connectedUsers);
      if (!this.connectedUsers.length) {
        alert('لا يوجد مستخدمين متصلين حاليا');
        return;
      }
      // اختر مستخدم عشوائي غير المستخدم الحالي
      let randomUser;
      do {
        randomUser = this.connectedUsers[Math.floor(Math.random() * this.connectedUsers.length)];
      } while (randomUser.id === this.currentPeerId && this.connectedUsers.length > 1);

      this.currentPeerId = randomUser.id;
      alert(`التبديل للمستخدم: ${randomUser.name || randomUser.id}`);

      // أوقف الاتصال الحالي أولاً
      if(this.peer) {
        this.peer.close();
        this.peer = null;
      }
      // ثم ابدأ مكالمة جديدة (يفترض أن هناك منطق على السيرفر يربطك مع هذا المستخدم)
      this.startCall();
    },
  },
};
</script>

<style>
video {
  height: 250px;
  background-color: #000;
}
</style>
