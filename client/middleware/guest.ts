export default defineNuxtRouteMiddleware(() => {
    const token = useCookie('') // cookie token name 

    if (token.value) {
        return navigateTo('/')
    }
})