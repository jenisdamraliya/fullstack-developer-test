<template>
  <div>
    <div class="top-bar">
      <button v-if="loggedIn" class="btn logout" @click="logout">Logout</button>
      <button v-else class="btn login" @click="showLogin = true">Login</button>

      <button v-if="loggedIn" class="btn add" @click="openAddModal">Add Product</button>
    </div>

    <LoginForm 
      v-if="showLogin" 
      @logged-in="handleLogin" 
      @close="showLogin = false" 
    />

    <ProductForm 
      v-if="showModal && loggedIn" 
      :product="editing" 
      @saved="updateList" 
      @close="closeModal" 
    />

    <ProductList 
      :products="products" 
      :logged-in="loggedIn" 
      @edit="openEditModal" 
      @deleted="removeFromList" 
      @paginate="fetchProducts" 
      @update:products="products = $event" 
    />
  </div>
</template>

<script>
import LoginForm from "./components/LoginForm.vue";
import ProductList from "./components/ProductList.vue";
import ProductForm from "./components/ProductForm.vue";
import api from "./api";

export default {
  components: { LoginForm, ProductList, ProductForm },
  data() {
    return {
      loggedIn: !!localStorage.getItem("token"),
      showLogin: false,
      editing: {},
      products: [],
      showModal: false
    };
  },
  mounted() {
    this.fetchProducts();
  },
  methods: {
    async fetchProducts(page = 1) {
      const res = await api.get(`/products?page=${page}&limit=10`);
      this.products = res.data.data;
    },
    openAddModal() {
      if (!this.loggedIn) return;
      this.editing = {}; // empty product for add
      this.showModal = true;
    },
    openEditModal(p) {
      if (!this.loggedIn) return;
      this.editing = { ...p };
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    },
    updateList() {
      this.fetchProducts();
      this.editing = {};
      this.showModal = false;
    },
    removeFromList(id) {
      this.products = this.products.filter(p => p.id !== id);
    },
    handleLogin() {
      this.loggedIn = true;
      this.showLogin = false;
    },
    logout() {
      localStorage.removeItem("token");
      this.loggedIn = false;
    }
  }
};
</script>


<style scoped>
.top-bar {
  display: flex;
  justify-content: center; /* align buttons to the right */
  gap: 1rem;
  margin-bottom: 1rem;
}

.btn {
  padding: 0.6rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-family: "Segoe UI", sans-serif;
  font-weight: 500;
}

/* Logout button */
.btn.logout {
  background-color: #dc3545; /* red */
  color: #fff;
}

.btn.logout:hover {
  background-color: #c82333;
}

/* Add Product button */
.btn.add {
  background-color: #007bff; /* blue */
  color: #fff;
}

.btn.add:hover {
  background-color: #0069d9;
}
</style>