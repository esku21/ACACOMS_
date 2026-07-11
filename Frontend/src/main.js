import { createApp } from 'vue';
// Change this line:
import App from './App.vue'; 
// Ensure this line matches your actual file location (it seems correct now):
import router from './assets/router/index.js';

// Import your global CSS
import './style.css'; 

const app = createApp(App);
app.use(router);
app.mount('#app');