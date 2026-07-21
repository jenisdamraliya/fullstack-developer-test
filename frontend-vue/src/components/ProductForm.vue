<template>
  <div class="modal-backdrop">
    <div class="modal">
      <h2 class="page-title">{{ localProduct.id ? "Edit" : "Add" }} Product</h2>
      <form class="form" @submit.prevent="saveProduct">
        <input v-model="localProduct.name" placeholder="Name" class="input" />
        <input v-model.number="localProduct.price" placeholder="Price" class="input" />
        <input v-model.number="localProduct.stock" placeholder="Stock" class="input" />
        <input v-model="localProduct.image" placeholder="Image URL" class="input" />
        <textarea v-model="localProduct.description" placeholder="Description" class="input"></textarea>

        <div class="actions">
          <button class="btn primary">Save</button>
          <button type="button" class="btn" @click="$emit('close')">Cancel</button>
        </div>
      </form>

    </div>
  </div>
</template>


<script>
import api from "../api";
import Swal from "sweetalert2";

export default {
  props: ["product"],
  data() {
    return { localProduct: { ...this.product } };
  },
  watch: {
    product: {
      handler(newVal) {
        this.localProduct = { ...newVal };
      },
      deep: true,
    },
  },
  methods: {
    async saveProduct() {
      try {
        if (!this.localProduct.name || this.localProduct.name.trim().length < 3) {
          Swal.fire("Error", "Name must be at least 3 characters", "error");
          return;
        }
        if (!this.localProduct.price || this.localProduct.price <= 0) {
          Swal.fire("Error", "Price must be greater than 0", "error");
          return;
        }
        if (this.localProduct.stock == null || this.localProduct.stock < 0) {
          Swal.fire("Error", "Stock must be 0 or more", "error");
          return;
        }
        const urlPattern = /^(https?:\/\/.*\.(?:png|jpg|jpeg|gif))$/i;
        if (!this.localProduct.image || !urlPattern.test(this.localProduct.image)) {
          Swal.fire("Error", "Image URL must be valid and end with .jpg/.jpeg/.png/.gif", "error");
          return;
        }
        if (!this.localProduct.description || this.localProduct.description.trim().length < 10) {
          Swal.fire("Error", "Description must be at least 10 characters", "error");
          return;
        }

        let res;
        if (this.localProduct.id) {
          res = await api.put(`/products/${this.localProduct.id}`, this.localProduct);
        } else {
          res = await api.post("/products", this.localProduct);
        }
        this.$emit("saved", res.data.data);
        Swal.fire("Success", res.data.message, "success");
      } catch (err) {
        Swal.fire("Error", err.response?.data?.message || "Failed to save product", "error");
      }
    },

  },
};
</script>

<style scoped>

/* Modal backdrop */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 999;
}

/* Modal box */
.modal {
  background: #fff;
  border-radius: 8px;
  padding: 24px;
  width: 100%;
  max-width: 500px; /* wider so inputs fit */
  box-shadow: 0 8px 20px rgba(0,0,0,0.25);
  animation: fadeIn 0.3s ease-out;
  box-sizing: border-box; /* ensures padding doesn’t push content out */
}

/* Title */
.page-title {
  margin-bottom: 16px;
  font-size: 1.4rem;
  font-weight: 600;
  color: #333;
}

/* Form inputs */
.form .input {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 0.95rem;
  transition: border-color 0.2s;
  box-sizing: border-box; /* keeps inputs inside modal */
}

.form .input:focus {
  border-color: #007bff; /* blue focus */
  outline: none;
}

/* Actions */
.actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 16px;
}

/* Buttons */
.btn {
  padding: 8px 16px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-size: 0.9rem;
  transition: background-color 0.2s;
}

.btn.primary {
  background-color: #007bff; /* primary blue */
  color: #fff;
}

.btn.primary:hover {
  background-color: #0056b3; /* darker blue on hover */
}

.btn:hover {
  background-color: #eee;
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}

</style>