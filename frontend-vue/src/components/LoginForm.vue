LoginForm.vue

<template>
  <div class="page-container">
    <h2 class="page-title">Login</h2>
    <form class="form" @submit.prevent="login">
      <input v-model="email" type="email" placeholder="Email" class="input" />
      <input v-model="password" type="password" placeholder="Password" class="input" />
      <button class="btn primary">Login</button>
    </form>
    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>

<script>
import api from "../api";

export default {
  data() {
    return { email: "", password: "", error: "" };
  },
  methods: {
    async login() {
      try {
        const res = await api.post("/auth/login", {
          email: this.email,
          password: this.password,
        });
        localStorage.setItem("token", res.data.token);
        this.$emit("logged-in");
      } catch (err) {
        this.error = err.response?.data?.error || "Login failed";
      }
    },
  },
};
</script>

<style scoped>
.page-container {
  max-width: 400px;
  margin: 3rem auto;
  padding: 2rem;
  background: #f8f9fa;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-family: "Segoe UI", sans-serif;
}

.page-title {
  text-align: center;
  margin-bottom: 1.5rem;
  color: #333;
}

.form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.input {
  padding: 0.6rem;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.btn {
  padding: 0.6rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn.primary {
  background-color: #007bff;
  color: white;
  font-weight: 500;
}

.btn.primary:hover {
  background-color: #0056b3;
}

.error {
  margin-top: 1rem;
  color: #dc3545;
  text-align: center;
}
</style>