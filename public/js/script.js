document.addEventListener('DOMContentLoaded', () => {
    // بررسی می‌کند در کدام صفحه هستیم
    if (document.getElementById('map')) {
        initializeFormPage();
    }
    if (document.getElementById('requests-list')) {
        displayRequests();
    }
});

function initializeFormPage() {
    // موقعیت پیش‌فرض (تهران)
    const defaultPosition = [35.6892, 51.3890];

    // راه‌اندازی نقشه
    const map = L.map('map').setView(defaultPosition, 13);

    // افزودن لایه نقشه
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    let marker = L.marker(defaultPosition, { draggable: true }).addTo(map)
        .bindPopup('موقعیت شما')
        .openPopup();

    // به‌روزرسانی فیلدهای مخفی با موقعیت اولیه
    document.getElementById('latitude').value = defaultPosition[0];
    document.getElementById('longitude').value = defaultPosition[1];

    // آپدیت مختصات با کلیک روی نقشه
    map.on('click', function(e) {
        const { lat, lng } = e.latlng;
        marker.setLatLng(e.latlng);
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    });

    // آپدیت مختصات با جابجایی مارکر
    marker.on('dragend', function(e) {
        const { lat, lng } = marker.getLatLng();
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    });


}
