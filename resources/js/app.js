import Alpine from 'alpinejs';
import AOS from 'aos';
import 'aos/dist/aos.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;
window.AOS = AOS;

// Initialize AOS
document.addEventListener('DOMContentLoaded', function () {
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 100,
    });
});

Alpine.start();
