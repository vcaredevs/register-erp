<script setup>
defineProps({
  currentPage: { type: String, default: "List" },
  showBack: { type: Boolean, default: false },
});
const emit = defineEmits(["back"]);
</script>

<template>
  <div class="topbar">
    <span
      :class="['topbar-link', { clickable: showBack }]"
      @click="showBack && emit('back')"
      >Clients</span
    >
    <span class="sep">›</span>
    <span class="current">{{ currentPage }}</span>
  </div>
</template>

<style scoped>
.topbar {
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  padding: 0 32px;
  height: 56px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  color: var(--muted);
  position: sticky;
  top: 0;
  z-index: 10;
}
.sep {
  color: var(--border);
}
.current {
  color: var(--text);
  font-weight: 600;
}
.clickable {
  color: var(--accent);
  cursor: pointer;
}
.clickable:hover {
  text-decoration: underline;
}
</style>
