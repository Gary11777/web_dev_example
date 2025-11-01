import './bootstrap';
import { createApp } from 'vue';
import CounterWidget from './components/CounterWidget.vue';

// Initialize Vue app if needed
document.addEventListener('DOMContentLoaded', () => {
    // Mount Vue components if they exist on the page
    const counterElement = document.getElementById('counter-widget');
    if (counterElement) {
        createApp(CounterWidget).mount('#counter-widget');
    }
});
