import './bootstrap';

// Import CSS Swiper langsung dari JS (Ini cara paling ampuh di Vite)
import 'swiper/css';
import 'swiper/css/navigation';

// Import Swiper JS-nya
import Swiper from 'swiper';
import { Navigation } from 'swiper/modules';

// Inisialisasi Swiper
const swiper = new Swiper('.mySwiper', {
    modules: [Navigation],
    loop: true,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
});