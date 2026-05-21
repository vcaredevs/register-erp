<script setup>
const props = defineProps({
  clients: Array,
  currentPage: Number,
  totalPages: Number,
  perPage: Number,
});

const emit = defineEmits([
  "view-client",
  "delete",
  "update:perPage",
  "update:currentPage",
]);
function formatDate(date) {
  return new Date(date).toLocaleDateString("en-GB", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });
}
</script>

<template>
  <table>
    <thead>
      <tr>
        <th class="cb-cell"><input type="checkbox" /></th>
        <th>Registration Date ↕</th>
        <th>Customer Code ↕</th>
        <th>Name ↕</th>
        <th>Mobile</th>
        <th>Gender</th>
        <th>Area</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="c in clients" :key="c.code">
        <td class="cb-cell"><input type="checkbox" /></td>
        <td>{{ formatDate(c.created_at) }}</td>
        <td class="mono">{{ c.code }}</td>
        <td class="name">{{ c.name }}</td>
        <td class="mobile">
          <span class="mobile-wrap">
            <svg
              width="13"
              height="13"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.7 10.8 19.79 19.79 0 01.67 2.17 2 2 0 012.65.01h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.9 7.91a16 16 0 006.29 6.29l.97-.97a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"
              />
            </svg>
            {{ c.mobile }}
          </span>
        </td>
        <td>
          <span
            class="badge"
            :class="c.gender === 'female' ? 'badge-female' : 'badge-male'"
          >
            {{ c.gender }}
          </span>
        </td>
        <td>{{ c.district }}</td>
        <td>
          <span class="badge badge-active">{{ c.status }}</span>
        </td>
        <td>
          <div class="row-actions">
            <button
              class="action-btn view"
              @click="emit('view-client', c.code)"
            >
              <svg
                width="13"
                height="13"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <path d="M1 12S5 4 12 4s11 8 11 8-4 8-11 8S1 12 1 12z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
              View
            </button>
          </div>
        </td>
      </tr>
      <tr v-if="!clients.length">
        <td
          colspan="9"
          style="text-align: center; padding: 40px; color: var(--muted)"
        >
          No clients found.
        </td>
      </tr>
    </tbody>
  </table>
  <!-- ADD this below your </table> closing tag -->
<div class="mobile-cards">
  <div v-for="c in clients" :key="c.code" class="mobile-card">
    <div class="mc-top">
      <div>
        <div class="mc-name">{{ c.name }}</div>
        <div class="mc-code">{{ c.code }}</div>
      </div>
      <span class="badge badge-active">{{ c.status }}</span>
    </div>
    <div class="mc-row">
      <span class="mc-label">Mobile</span>
      <span class="mc-val">{{ c.mobile }}</span>
    </div>
    <div class="mc-row">
      <span class="mc-label">Gender</span>
      <span class="mc-val">
        <span class="badge" :class="c.gender === 'female' ? 'badge-female' : 'badge-male'">
          {{ c.gender }}
        </span>
      </span>
    </div>
    <div class="mc-row">
      <span class="mc-label">Area</span>
      <span class="mc-val">{{ c.district }}</span>
    </div>
    <div class="mc-row">
      <span class="mc-label">Date</span>
      <span class="mc-val">{{ formatDate(c.created_at) }}</span>
    </div>
    <div class="mc-actions">
      <button class="action-btn view" @click="emit('view-client', c.code)">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M1 12S5 4 12 4s11 8 11 8-4 8-11 8S1 12 1 12z"/>
          <circle cx="12" cy="12" r="3"/>
        </svg>
        View
      </button>
    </div>
  </div>
</div>
  <div class="pagination-wrapper">
    <div class="per-page">
      <label>Show</label>

      <select
        :value="perPage"
        @change="emit('update:perPage', Number($event.target.value))"
      >
        <option :value="10">10</option>
        <option :value="25">25</option>
        <option :value="50">50</option>
      </select>

      <span>entries</span>
    </div>

    <div class="pagination-buttons">
      <button
        :disabled="currentPage === 1"
        @click="emit('update:currentPage', currentPage - 1)"
      >
        Prev
      </button>

      <span> Page {{ currentPage }} of {{ totalPages }} </span>

      <button
        :disabled="currentPage === totalPages"
        @click="emit('update:currentPage', currentPage + 1)"
      >
         Next
      </button>
    </div>
  </div>
</template>

<style scoped>
table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13.5px;
}
thead tr {
  background: #fafbfc;
}
th {
  text-align: left;
  padding: 12px 16px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: var(--muted);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}
td {
  padding: 14px 16px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
}
tr:last-child td {
  border-bottom: none;
}
tbody tr {
  transition: background 0.1s;
}
tbody tr:hover {
  background: #fafbfc;
}

.cb-cell {
  width: 36px;
}
input[type="checkbox"] {
  width: 15px;
  height: 15px;
  accent-color: var(--accent);
  cursor: pointer;
}
.mono {
  font-family: "DM Mono", monospace;
  font-size: 12px;
}
.name {
  font-weight: 600;
}
.mobile {
  color: var(--muted);
}
.mobile-wrap {
  display: flex;
  align-items: center;
  gap: 5px;
}

.row-actions {
  display: flex;
  align-items: center;
  gap: 2px;
}
.action-btn {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 5px 9px;
  border-radius: 6px;
  font-size: 12.5px;
  font-weight: 500;
  cursor: pointer;
  border: none;
  background: transparent;
  font-family: inherit;
  transition:
    background 0.12s,
    color 0.12s;
}
.action-btn.view {
  color: var(--muted);
}
.action-btn.view:hover {
  background: var(--bg);
  color: var(--text);
}
.action-btn.edit {
  color: var(--accent);
}
.action-btn.edit:hover {
  background: var(--accent-light);
}
.action-btn.delete {
  color: var(--danger);
}
.action-btn.delete:hover {
  background: var(--danger-light);
}

@media (max-width: 768px) {
  table {
    font-size: 12px;
  }
  td,
  th {
    padding: 10px 10px;
  }
}
.pagination-wrapper {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px;
  border-top: 1px solid var(--border);
}

.per-page {
  display: flex;
  align-items: center;
  gap: 8px;
}

.per-page select {
  padding: 6px 10px;
  border: 1px solid var(--border);
  border-radius: 6px;
}

.pagination-buttons {
  display: flex;
  align-items: center;
  gap: 10px;
}

.pagination-buttons button {
  padding: 6px 12px;
  border: 1px solid var(--border);
  background: white;
  border-radius: 6px;
  cursor: pointer;
}

.pagination-buttons button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
/* ADD to <style scoped> */

/* Hide table on mobile, show cards */
@media (max-width: 768px) {
  table { display: none; }
  .mobile-cards { display: flex; flex-direction: column; gap: 12px; padding: 12px; }
}

/* Hide cards on desktop */
@media (min-width: 769px) {
  .mobile-cards { display: none; }
}

/* Card styles */
.mobile-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 14px 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.mc-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}
.mc-name { font-size: 15px; font-weight: 700; }
.mc-code { font-size: 11px; color: var(--muted); font-family: 'DM Mono', monospace; margin-top: 2px; }
.mc-row  { display: flex; justify-content: space-between; align-items: center; font-size: 13px; }
.mc-label { color: var(--muted); font-weight: 500; }
.mc-val   { font-weight: 500; color: var(--text); }
.mc-actions { padding-top: 4px; border-top: 1px solid var(--border); }
</style>
