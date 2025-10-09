<template>
  <div class="login-page">
    <h1>Login</h1>

    <form @submit.prevent="handleLogin">
      <input v-model="email" type="email" placeholder="Email" required>
      <input v-model="name" type="text" placeholder="name" required>
      <input v-model="password" type="password" placeholder="Password" required>
      <button type="submit" :disabled="loading">
        {{ loading ? 'Loading...' : 'Register' }}
      </button>
    </form>

    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>

<script setup>
const email = ref('');
const password = ref('');
const name = ref('');
const loading = ref(false);
const error = ref('');

const { register } = useAuth()

const handleLogin = async () => {
  loading.value = true
  error.value = ''

  try {
    await register(email.value, password.value, name.value)
    await navigateTo('/admin')
  } catch (err) {
    error.value = 'Login failed'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-page {
  max-width: 300px;
  margin: 100px auto;
  padding: 20px;
}

input {
  display: block;
  width: 100%;
  margin: 10px 0;
  padding: 10px;
  border: 1px solid #ccc;
}

button {
  width: 100%;
  padding: 10px;
  background: blue;
  color: white;
  border: none;
}

.error {
  color: red;
  margin-top: 10px;
}
</style>