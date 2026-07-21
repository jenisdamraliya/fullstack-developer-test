<template>
  <div class="page-container">
    <div class="search-wrapper">
    <SearchBar @search="searchProducts" class="search-bar" />
      </div>
    <div class="product-grid">
      <div v-for="p in products" :key="p.id" class="product-card">
        <img 
          :src="p.image ? p.image : 'https://picsum.photos/300/200?grayscale&blur=2'" 
          alt="Product image" 
          class="product-image" 
        />

        <div class="product-details">
          <h3 class="product-name">{{ p.name }}</h3>
          <p class="product-description">
            {{ p.description || "No description available." }}
          </p>
          <p class="product-price">₹{{ p.price }}</p>
          <p class="product-stock">Stock: {{ p.stock }}</p>
        </div>

        <!-- Only show edit/delete if logged in -->
        <div class="actions" v-if="loggedIn">
          <button class="btn edit" @click="$emit('edit', p)">Edit</button>
          <button class="btn delete" @click="deleteProduct(p.id)">Delete</button>
        </div>
      </div>
    </div>

    <div class="pagination">
      <button class="btn" @click="prevPage" :disabled="page===1">Prev</button>
      <button class="btn" @click="nextPage">Next</button>
    </div>
  </div>
</template>

<script>
import api from "../api";
import SearchBar from "./SearchBar.vue";
import Swal from "sweetalert2";

export default {
  components: { SearchBar },
  props: {
    products: Array,
    loggedIn: Boolean
  },
  data() {
    return { page: 1 };
  },
  methods: {
    async deleteProduct(id) {
      if (!this.loggedIn) return;

      const result = await Swal.fire({
        title: "Are you sure?",
        text: "This product will be permanently deleted.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel"
      });

      if (result.isConfirmed) {
        try {
          const res = await api.delete(`/products/${id}`);
          this.$emit("deleted", id);
          Swal.fire("Deleted!", res.data.message, "success");
        } catch (err) {
          Swal.fire("Error", err.response?.data?.message || "Failed to delete", "error");
        }
      }
    },

    async searchProducts(query) {
      const res = await api.get(`/products/search?q=${query}`);
      this.$emit("update:products", res.data.data || res.data);
    },
    
    nextPage() {
      this.page++;
      this.$emit("paginate", this.page);
    },
    prevPage() {
      if (this.page > 1) {
        this.page--;
        this.$emit("paginate", this.page);
      }
    },
  },
};
</script>

<style scoped>
.page-container {
  max-width: 1200px;
  margin: 2rem auto;
  font-family: "Segoe UI", sans-serif;
  padding: 1rem;
}

/* two-column layout */
.layout {
  display: flex;
  gap: 2rem;
}

/* left sidebar */
.sidebar {
  flex: 0 0 250px; /* fixed width for desktop */
}

.search-bar {
  width: 100%;
}

/* right content */
.content {
  flex: 1;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 4 columns = 25% each */
  gap: 1rem;
}

/* Tablet screens: 2 cards per row */
@media (max-width: 992px) {
  .product-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Mobile screens: 1 card per row */
@media (max-width: 576px) {
  .product-grid {
    grid-template-columns: 1fr;
  }
}

.product-card {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: box-shadow 0.2s ease;
}

.product-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.product-image {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.product-details {
  padding: 1rem;
  flex-grow: 1;
}

.product-name {
  margin: 0;
  font-size: 1.2rem;
  font-weight: 600;
}

.product-description {
  font-size: 0.9rem;
  color: #555;
  margin: 0.5rem 0;
}

.product-price {
  font-weight: bold;
  color: #007bff;
}

.product-stock {
  font-size: 0.85rem;
  color: #666;
}

.actions {
  display: flex;
  justify-content: space-between;
  padding: 0.75rem;
  border-top: 1px solid #eee;
}

.btn {
  padding: 0.4rem 0.8rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn.edit {
  background-color: #007bff;
  color: white;
}

.btn.delete {
  background-color: #dc3545;
  color: white;
}

.pagination {
  display: flex;
  justify-content: center;
  gap: 1rem;
  margin: 1.5rem 0;
}

/* responsive: stack on mobile */
@media (max-width: 768px) {
  .layout {
    flex-direction: column;
  }
  .sidebar {
    flex: 1;
  }
}

.search-wrapper {
  display: flex;
  justify-content: flex-end; /* push search bar to right */
  flex: 1;
}

.search-bar {
  width: 100%;
  max-width: 400px;   /* desktop limit */
}

@media (max-width: 768px) {
  .top-bar {
    flex-direction: column;
    align-items: stretch;
    gap: 1rem;
  }
  .search-bar {
    max-width: 100%;  /* mobile full width */
  }
}
</style>