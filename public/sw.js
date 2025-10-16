// public/sw.js
self.addEventListener('push', event => {
  let data = {};
  try { data = event.data.json(); } catch(e) {}
  const title = data.title || 'มีข่าวใหม่!';
  const options = {
    body: data.body || 'กดเพื่อดูรายละเอียด',
    icon: data.icon || '/icons/notification-192.png',
    badge: '/icons/notification-72.png',
    data: { url: data.url || '/' },
    tag: data.tag || 'news',
    renotify: true
  };
  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', event => {
  event.notification.close();
  const target = event.notification.data?.url || '/';
  event.waitUntil(clients.openWindow(target));
});
