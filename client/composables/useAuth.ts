import type {User} from "~/types/User";

export const useAuth = () => {
    const user = ref<User | null>(null)
    const token = useCookie('auth-token')

    const login = async (email: string, password: string) => {
        const { data } = await useApi<{ token: string, user: User }>('/auth/login', {
            method: 'POST',
            body: { email, password }
        })

        token.value = data.token
        user.value = data.user

        return data
    }

    const register = async (email: string, password: string, name: string) => {
        const { data } = await useApi<{ token: string, user: User }>('/auth/register', {
            method: 'POST',
            body: { email, password, name }
        })

        token.value = data.token
        user.value = data.user

        return data;
    }

    const logout = async () => {
        await useApi('/auth/logout', { method: 'POST' })
        token.value = null;
        user.value = null;
        await navigateTo('/login')
    }

    const checkAuth = async () => {
        if (token.value && !user.value) {
            try {
                const { data } = await useApi<User>('/auth/user');
                user.value = data;
            } catch {
                token.value = null
            }
        }
    }

    return {
        user: readonly(user),
        isAuthenticated: computed(() => !!user.value),
        login,
        logout,
        checkAuth,
        register,
    }
}