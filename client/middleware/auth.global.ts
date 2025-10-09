export default defineNuxtRouteMiddleware(async (to) => {
    const auth = useAuth()

    // Проверяем авторизацию при каждом переходе
    await auth.checkAuth();

    // Защищаем /admin
    if (to.path.startsWith('/admin') && !auth.isAuthenticated.value) {
        return navigateTo('/login')
    }

    // Редирект если уже авторизован
    if ((to.path === '/login' || to.path === '/register') && auth.isAuthenticated.value) {
        return navigateTo('/admin')
    }
})