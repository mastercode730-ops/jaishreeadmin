importScripts("https://www.gstatic.com/firebasejs/9.6.1/firebase-app-compat.js");
importScripts("https://www.gstatic.com/firebasejs/9.6.1/firebase-messaging-compat.js");

const firebaseConfig = {
  apiKey: "AIzaSyDLhzkc0vYksbojxkrPh9188Hw7kURL9to",
  authDomain: "aghorimatka-2697d.firebaseapp.com",
  projectId: "aghorimatka-2697d",
  storageBucket: "aghorimatka-2697d.firebasestorage.app",
  messagingSenderId: "743507339143",
  appId: "1:743507339143:web:e43e31af0574dd9eb11522",
  measurementId: "G-ZWWLEK1WW6",
};

firebase.initializeApp(firebaseConfig);
const messaging = firebase.messaging();

// Background notification handling with AGNI BABA branding
messaging.onBackgroundMessage((payload) => {
  const title = payload?.notification?.title || payload?.data?.title || "AGNI BABA";
  const body = payload?.notification?.body || payload?.data?.body || "";
  self.registration.showNotification(title, {
    body,
    icon: "https://agnibaba.com/agni-baba-logo.png",
    badge: "https://agnibaba.com/agni-baba-logo.png",
    data: { url: payload?.data?.click_action || "https://agnibaba.com/dashboard" },
    requireInteraction: true,
  });
});

self.addEventListener("notificationclick", (event) => {
  event.notification.close();
  const targetUrl = event.notification?.data?.url || "https://agnibaba.com/dashboard";
  event.waitUntil(clients.openWindow(targetUrl));
});
