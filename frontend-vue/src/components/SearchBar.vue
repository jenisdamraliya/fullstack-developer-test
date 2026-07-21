<template>
  <input
    v-model="query"
    @input="debouncedSearch"
    placeholder="Search products..."
    class="search-input"
  />
</template>

<script>
import _ from "lodash";

export default {
  data() {
    return { query: "" };
  },
  methods: {
    debouncedSearch: _.debounce(function () {
      this.$emit("search", this.query);
    }, 500),
  },
};
</script>

<style scoped>

.search-input {
  width: 100%;
  max-width: 400px;        /* keeps it from stretching too wide */
  padding: 10px 14px;
  margin-bottom: 1rem;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 6px;
  outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
  box-sizing: border-box;  /* ensures padding stays inside */
}

.search-input:focus {
  border-color: #007bff;   /* blue highlight */
  box-shadow: 0 0 4px rgba(0, 123, 255, 0.4);
}

.search-input::placeholder {
  color: #999;
  font-style: italic;
}

</style>