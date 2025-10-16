self.addEventListener('push', function(event) {
    const data = event.data ? event.data.json() : {};

    const title = data.title || 'ข่าวประชาสัมพันธ์ใหม่';
    const options = {
        body: data.body || 'คลิกเพื่ออ่านรายละเอียดข่าว',
        icon: '/icon-192x192.png', // ✅ ใส่ไอคอนของเว็บคุณเอง
        badge: '/icon-72x72.png',
        data: {
            url: data.url || '/'
        }
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function(event) {
    event.notification.close();
    event.waitUntil(clients.openWindow(event.notification.data.url));
});
