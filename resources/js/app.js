require('./bootstrap');

window.Vue = require('vue');

Vue.component('login-page', require('./components/LoginPage.vue').default);
Vue.component('admin-navigation', require('./components/AdminNavigation.vue').default);
Vue.component('order-menu', require('./components/OrderMenu.vue').default);
Vue.component('settings-menu', require('./components/SettingsMenu.vue').default);
Vue.component('tailoring-menu', require('./components/TailoringMenu.vue').default);
Vue.component('dashboard-page', require('./components/DashboardPage.vue').default);
Vue.component('bank-accounts-page', require('./components/BankAccountsPage.vue').default);
Vue.component('expeditions-page', require('./components/ExpeditionsPage.vue').default);
Vue.component('public-home-page', require('./components/PublicHomePage.vue').default);
Vue.component('public-catalog-page', require('./components/PublicCatalogPage.vue').default);
Vue.component('telegram-settings-page', require('./components/TelegramSettingsPage.vue').default);
Vue.component('invoice-list-page', require('./components/InvoiceListPage.vue').default);
Vue.component('invoice-detail-page', require('./components/InvoiceDetailPage.vue').default);
Vue.component('customer-form-page', require('./components/CustomerFormPage.vue').default);
Vue.component('production-page', require('./components/ProductionPage.vue').default);
Vue.component('customer-list-page', require('./components/CustomerListPage.vue').default);
Vue.component('measurement-list-page', require('./components/MeasurementListPage.vue').default);
Vue.component('measurement-form-page', require('./components/MeasurementFormPage.vue').default);
Vue.component('book-order-page', require('./components/BookOrderPage.vue').default);
Vue.component('catalog-index-page', require('./components/CatalogIndexPage.vue').default);
Vue.component('catalog-form-page', require('./components/CatalogFormPage.vue').default);
Vue.component('tailoring-po-page', require('./components/TailoringPoPage.vue').default);
Vue.component('public-app-layout', require('./components/PublicAppLayout.vue').default);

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

const page = document.getElementById('kf-page');

if (page)
{
    new Vue({
        el: '#kf-page'
    });
}

if (window.Swal)
{
    window.alert = function (message)
    {
        window.Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: String(message),
            confirmButtonText: 'Mengerti',
            heightAuto: false
        });
    };

    document.addEventListener('submit', function (event)
    {
        var form = event.target.closest('form[data-confirm]');

        if (!form || form.dataset.confirmed === 'true')
        {
            return;
        }

        event.preventDefault();

        window.Swal.fire({
            icon: 'warning',
            title: form.dataset.confirmTitle || 'Konfirmasi tindakan',
            text: form.dataset.confirm,
            showCancelButton: true,
            confirmButtonText: form.dataset.confirmButton || 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusCancel: true,
            heightAuto: false
        }).then(function (result)
        {
            if (result.isConfirmed)
            {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    });
}
