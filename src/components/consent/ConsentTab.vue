<script setup>
const props = defineProps({
  consents: { type: Array, required: true },
});
const emit = defineEmits(["open-consent"]);
function handleCheckboxChange(event, consent) {
  if (event.target.checked && !consent.signed) {
    emit("open-consent", consent);
  }
}
</script>

<template>
  <div class="consent-list">
    <div
      v-for="c in consents"
      :key="c.id"
      class="consent-item"
      :class="{ signed: c.signed }"
    >
      <input
        type="checkbox"
        :checked="c.signed"
        :disabled="c.signed"
        @change="handleCheckboxChange($event, c)"
      />
      <div class="consent-info">
        <strong>{{ c.label }}</strong>
        <p>{{ c.description }}</p>
      </div>
      <span class="consent-badge" :class="c.signed ? 'signed' : 'pending'">
        {{ c.signed ? "✓ Signed" : "Pending" }}
      </span>
      <button
        v-if="c.signed"
        class="btn btn-ghost btn-sm"
        @click="emit('open-consent', c, true)"
      >
        View
      </button>
      <button
        v-else
        class="btn btn-primary btn-sm"
        @click="emit('open-consent', c)"
      >
        Sign
      </button>
    </div>
  </div>
</template>

<style scoped>
.consent-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.consent-item {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 16px 20px;
  border: 1px solid var(--border);
  border-radius: 10px;
  background: var(--bg);
  transition:
    border-color 0.15s,
    background 0.15s;
}
.consent-item.signed {
  background: var(--success-light);
  border-color: #6ee7b7;
}
.consent-item input[type="checkbox"] {
  width: 18px;
  height: 18px;
  flex-shrink: 0;
  accent-color: var(--accent);
}
.consent-item input[type="checkbox"]:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}
.consent-info {
  flex: 1;
}
.consent-info strong {
  font-size: 14px;
  font-weight: 600;
}
.consent-info p {
  font-size: 12.5px;
  color: var(--muted);
  margin-top: 2px;
}

.consent-badge {
  font-size: 11.5px;
  font-weight: 600;
  padding: 3px 10px;
  border-radius: 20px;
  white-space: nowrap;
}
.consent-badge.pending {
  background: #fef3c7;
  color: #d97706;
}
.consent-badge.signed {
  background: var(--success-light);
  color: var(--success);
}
</style>
