require('./bootstrap');

window.Vue = require('vue');

Vue.component('login-page', require('./components/LoginPage.vue').default);
Vue.component('admin-navigation', require('./components/AdminNavigation.vue').default);

if (document.getElementById('app'))
{
    new Vue({
        el: '#app'
    });
}

const navigation = document.getElementById('kf-nav');

if (navigation && window.kfData)
{
    new Vue({
        render(createElement)
        {
            return createElement('admin-navigation', {
                props: {
                    config: window.kfData
                }
            });
        }
    }).$mount(navigation);
}
