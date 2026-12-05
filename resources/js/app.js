import Alpine from 'alpinejs';
import { initCalculator, initMiniCalculator } from './calculator';

window.Alpine = Alpine;
Alpine.start();

initCalculator();
initMiniCalculator();
