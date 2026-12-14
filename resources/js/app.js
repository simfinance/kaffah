require('./bootstrap');

window.Vue = require('vue');

Vue.component('login-page', require('./components/LoginPage.vue').default);

const app = new Vue({
    el: '#app'
});
