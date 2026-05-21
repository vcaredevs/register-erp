<script setup>
import { onMounted, ref } from "vue";
import ClientsTable from "../components/clients/ClientsTable.vue";
const searchTimeout = ref(null);
function onSearchInput(val) {
  clearTimeout(searchTimeout.value);
  searchTimeout.value = setTimeout(() => {
    emit("update:search", val);
  }, 400);
}
defineProps({
  clients: Array,
  search: String,

  currentPage: Number,
  totalPages: Number,
  perPage: Number,
});
const emit = defineEmits([
  "view-client",
  "update:search",
  "update:currentPage",
  "update:perPage",
]);
</script>

<template>
  <div>
    <div class="page-header">
      <h1>Clients</h1>
      <button class="btn btn-primary" @click="emit('new-client')">
        <svg
          width="15"
          height="15"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.5"
        >
          <line x1="12" y1="5" x2="12" y2="19" />
          <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        New Client
      </button>
    </div>

    <div class="card">
      <!-- Toolbar -->
      <div class="toolbar">
        <div class="search-wrap">
          <svg
            width="14"
            height="14"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <circle cx="11" cy="11" r="8" />
            <line x1="21" y1="21" x2="16.65" y2="16.65" />
          </svg>
          <input
            class="search-input"
            :value="search"
            @input="onSearchInput($event.target.value)"
            placeholder="Search clients…"
          />
        </div>
      </div>

      <ClientsTable
        :clients="clients"
        :currentPage="currentPage"
        :totalPages="totalPages"
        :perPage="perPage"
        @view-client="emit('view-client', $event)"
        @update:currentPage="emit('update:currentPage', $event)"
        @update:perPage="emit('update:perPage', $event)"
      />
    </div>
  </div>
</template>

<style scoped>
.toolbar {
  display: flex;
  justify-content: flex-end;
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
}
.search-wrap {
  position: relative;
}
.search-wrap svg {
  position: absolute;
  left: 10px;
  top: 50%;
  transform: translateY(-50%);
  color: var(--muted);
  pointer-events: none;
}
.search-input {
  padding: 8px 12px 8px 34px;
  border: 1px solid var(--border);
  border-radius: 8px;
  font-family: inherit;
  font-size: 13px;
  width: 240px;
  outline: none;
  background: var(--bg);
  transition: border-color 0.15s;
}
.search-input:focus {
  border-color: var(--border-focus);
  background: #fff;
}
</style>
