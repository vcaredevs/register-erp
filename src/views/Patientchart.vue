<script setup>
import { ref, onMounted } from "vue";

const props = defineProps({
  clientId: { type: [Number, String], required: true },
});
const emit = defineEmits(["back"]);

const API_URL = import.meta.env.VITE_API_URL;

const activeTab = ref("overview");
const client = ref({
  name: "—",
  visits: 0,
  plans: 0,
  partner_id: null,
  clinical_client_id: null,
});
const billing = ref([]);
const plans = ref([]);
const visits = ref([]);
const loading = ref(true);
const billingError = ref(null);
const plansError = ref(null);
const visitsError = ref(null);

const tabs = [
  { id: "overview", label: "Overview" },
  { id: "plans", label: "Plans" },
  { id: "sessions", label: "Sessions" },
  { id: "photos", label: "Photos" },
  { id: "billing", label: "Billing" },
];
onMounted(async () => {
  try {
    // 1. Get client info first
    const cRes = await fetch(
      `${API_URL}/api/get-client.php?id=${props.clientId}`,
    );
    const cJson = await cRes.json();

    if (!cJson.success || !cJson.data) return;

    const d = cJson.data;
    client.value.name = d.name || "—";
    client.value.partner_id = d.partner_id;
    client.value.clinical_client_id = d.clinical_client_id ?? d.id;

    // 2. Fetch each independently — one failure won't block others
    try {
      const bRes = await fetch(
        `${API_URL}/api/billing.php?partner_id=${d.partner_id}`,
      );
      const bJson = await bRes.json();
      if (bJson.success) billing.value = bJson.data ?? [];
      else billingError.value = bJson.message;
    } catch (e) {
      billingError.value = e.message;
    }

    try {
      const pRes = await fetch(
        `${API_URL}/api/get-client-plans.php?client_id=${d.clinical_client_id ?? d.id}`,
      );
      const pJson = await pRes.json();
      if (pJson.success) plans.value = pJson.data ?? [];
      else plansError.value = pJson.message;
    } catch (e) {
      plans.value = [];
    }

    try {
      const vRes = await fetch(
        `${API_URL}/api/get-client-visits.php?client_id=${d.clinical_client_id ?? d.id}`,
      );
      const vJson = await vRes.json();
      if (vJson.success) {
        visits.value = vJson.data ?? [];
        client.value.visits = vJson.total ?? visits.value.length;
        client.value.plans = plans.value.length;
      } else visitsError.value = vJson.message;
    } catch (e) {
      visits.value = [];
    }
  } catch (e) {
    billingError.value = e.message;
  } finally {
    loading.value = false;
  }
});

// Flatten all sessions from all plans for the Sessions tab
function allSessions() {
  return plans.value.flatMap((p) =>
    (p.sessions || []).map((s) => ({
      ...s,
      plan_number: p.plan_number,
      plan_id: p.id,
    })),
  );
}

// ── Dummy photos ─────────────────────────────────────────────
const photos = ref([
  {
    id: 1,
    date: "2026-04-27",
    label: "Before — Hydrafacial",
    color: "#e0e7ff",
  },
  { id: 2, date: "2026-04-27", label: "After — Hydrafacial", color: "#d1fae5" },
  { id: 3, date: "2026-03-15", label: "Before — RF Session", color: "#fce7f3" },
  { id: 4, date: "2026-03-15", label: "After — RF Session", color: "#fef3c7" },
]);

// ── Helpers ──────────────────────────────────────────────────
function fmt(val) {
  const n = parseFloat(val);
  return isNaN(n) ? "—" : `₹${n.toFixed(4)}`;
}
function fmtDate(val) {
  if (!val || val === "—") return "—";
  const d = new Date(val);
  return isNaN(d)
    ? val
    : d.toLocaleDateString("en-IN", {
        year: "numeric",
        month: "short",
        day: "2-digit",
      });
}
function progressPct(done, total) {
  return total ? Math.round((done / total) * 100) : 0;
}
function paymentLabel(status) {
  const map = {
    paid: "Paid",
    in_payment: "In Payment",
    not_paid: "Not paid",
    partial: "Partial",
    reversed: "Reversed",
  };
  return map[status?.toLowerCase()] ?? status ?? "Not paid";
}
function isPaid(status) {
  return ["paid", "in_payment"].includes(status?.toLowerCase());
}
function statusClass(status) {
  const map = {
    completed: "pill-done",
    active: "pill-active",
    scheduled: "pill-scheduled",
    cancelled: "pill-cancelled",
    draft: "pill-draft",
    pending: "pill-pending",
    no_show: "pill-cancelled",
  };
  return map[status?.toLowerCase()] ?? "pill-draft";
}
</script>

<template>
  <div class="chart-page">
    <!-- Client hero -->
    <div class="client-hero">
      <div class="hero-name">{{ client.name }}</div>
      <div class="hero-meta">
        Visits: {{ client.visits }} • Plans: {{ client.plans }}
      </div>
    </div>

    <!-- Tab bar -->
    <div class="tab-bar">
      <button
        v-for="t in tabs"
        :key="t.id"
        class="tab-pill"
        :class="{ active: activeTab === t.id }"
        @click="activeTab = t.id"
      >
        {{ t.label }}
      </button>
    </div>

    <!-- Global loading -->
    <div v-if="loading" class="state-box">
      <svg
        class="spin"
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
      >
        <path d="M21 12a9 9 0 11-6.22-8.56" />
      </svg>
      Loading…
    </div>

    <template v-else>
      <!-- ══ OVERVIEW ══ -->
      <div v-if="activeTab === 'overview'" class="tab-pane">
        <div class="ov-grid">
          <div class="ov-card">
            <div class="ov-label">Total Visits</div>
            <div class="ov-value big">{{ client.visits }}</div>
          </div>
          <div class="ov-card">
            <div class="ov-label">Total Plans</div>
            <div class="ov-value big">{{ plans.length }}</div>
          </div>
          <div class="ov-card">
            <div class="ov-label">Last Visit</div>
            <div class="ov-value">
              {{ visits.length ? fmtDate(visits[0].visit_date) : "—" }}
            </div>
          </div>
          <div class="ov-card">
            <div class="ov-label">Active Plans</div>
            <div class="ov-value">
              {{ plans.filter((p) => p.status === "active").length }}
            </div>
          </div>
          <div class="ov-card">
            <div class="ov-label">Completed Plans</div>
            <div class="ov-value">
              {{ plans.filter((p) => p.status === "completed").length }}
            </div>
          </div>
          <div class="ov-card">
            <div class="ov-label">Total Sessions</div>
            <div class="ov-value">{{ allSessions().length }}</div>
          </div>
        </div>

        <!-- Recent visits -->
        <div class="section-title">Recent Visits</div>
        <div v-if="!visits.length" class="state-box small">No visits found</div>
        <div v-else class="visit-list">
          <div v-for="v in visits.slice(0, 5)" :key="v.id" class="visit-row">
            <div class="visit-left">
              <div class="visit-num">
                #{{ v.visit_number || v.token_number }}
              </div>
              <div class="visit-date">{{ fmtDate(v.visit_date) }}</div>
            </div>
            <span class="pill" :class="statusClass(v.status)">{{
              v.status
            }}</span>
            <span
              class="pill"
              :class="
                v.payment_status === 'paid' ? 'pill-active' : 'pill-pending'
              "
            >
              {{ v.payment_status }}
            </span>
          </div>
        </div>
      </div>

      <!-- ══ PLANS ══ -->
      <div v-if="activeTab === 'plans'" class="tab-pane">
        <div v-if="!plans.length" class="state-box">No plans found</div>
        <div v-else class="plan-list">
          <div v-for="p in plans" :key="p.id" class="plan-card">
            <div class="plan-top">
              <div>
                <div class="plan-name">
                  Plan #{{ p.plan_number }}
                  <span class="plan-type" v-if="p.plan_type"
                    >— {{ p.plan_type }}</span
                  >
                </div>
                <div class="plan-meta">
                  {{ fmtDate(p.start_date) }}
                  <span v-if="p.end_date"> → {{ fmtDate(p.end_date) }}</span>
                </div>
              </div>
              <span class="pill" :class="statusClass(p.status)">{{
                p.status
              }}</span>
            </div>
            <div class="plan-progress-label">
              Sessions completed: {{ p.sessions_done }} / {{ p.sessions_total }}
            </div>
            <div class="progress-bar">
              <div
                class="progress-fill"
                :style="{
                  width: progressPct(p.sessions_done, p.sessions_total) + '%',
                }"
              ></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ SESSIONS ══ -->
      <div v-if="activeTab === 'sessions'" class="tab-pane">
        <div v-if="!allSessions().length" class="state-box">
          No sessions found
        </div>
        <div v-else class="ses-table-wrap">
          <table class="ses-table">
            <thead>
              <tr>
                <th>Session #</th>
                <th>Plan #</th>
                <th>Scheduled Date</th>
                <th>Status</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="s in allSessions()" :key="s.id">
                <td class="mono">{{ s.session_number }}</td>
                <td class="mono">{{ s.plan_number }}</td>
                <td>{{ fmtDate(s.scheduled_date) }}</td>
                <td>
                  <span class="pill" :class="statusClass(s.status)">{{
                    s.status
                  }}</span>
                </td>
                <td class="ses-notes">{{ s.notes || "—" }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ══ PHOTOS ══ -->
      <div v-if="activeTab === 'photos'" class="tab-pane">
        <div class="photo-grid">
          <div v-for="p in photos" :key="p.id" class="photo-card">
            <div class="photo-placeholder" :style="{ background: p.color }">
              <svg
                width="28"
                height="28"
                viewBox="0 0 24 24"
                fill="none"
                stroke="#94a3b8"
                stroke-width="1.5"
              >
                <rect x="3" y="3" width="18" height="18" rx="2" />
                <circle cx="8.5" cy="8.5" r="1.5" />
                <polyline points="21 15 16 10 5 21" />
              </svg>
            </div>
            <div class="photo-meta">
              <div class="photo-label">{{ p.label }}</div>
              <div class="photo-date">{{ fmtDate(p.date) }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- ══ BILLING ══ -->
      <div v-if="activeTab === 'billing'" class="tab-pane">
        <div v-if="billingError" class="state-box state-error">
          {{ billingError }}
        </div>
        <div v-else-if="!billing.length" class="state-box">
          No billing records found
        </div>
        <div v-else class="invoice-list">
          <div v-for="inv in billing" :key="inv.id" class="invoice-card">
            <div class="inv-header">
              <div>
                <div class="inv-number">{{ inv.invoice_number }}</div>
                <div class="inv-date">{{ inv.date }}</div>
              </div>
              <span
                class="inv-status"
                :class="
                  isPaid(inv.payment_status) ? 'status-paid' : 'status-unpaid'
                "
              >
                {{ paymentLabel(inv.payment_status) }}
              </span>
            </div>
            <div class="inv-items">
              <div v-for="(item, i) in inv.items" :key="i" class="inv-item">
                <span class="item-name">
                  {{ item.name }}
                  <span class="item-type">{{ item.type }}</span>
                </span>
                <span class="item-price"
                  >₹{{ Number(item.price).toLocaleString("en-IN") }}.00</span
                >
              </div>
              <div v-if="!inv.items.length" class="no-items">No line items</div>
            </div>
            <div class="inv-divider"></div>
            <div class="inv-totals">
              <div class="total-col">
                <div class="total-label">Total</div>
                <div class="total-val">{{ fmt(inv.total) }}</div>
              </div>
              <div class="total-col">
                <div class="total-label">Tax</div>
                <div class="total-val">{{ fmt(inv.tax) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<style scoped>
.chart-page {
  animation: fadeUp 0.25s ease;
}

.client-hero {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 20px 24px;
  margin-bottom: 16px;
  box-shadow: var(--shadow);
}
.hero-name {
  font-size: 20px;
  font-weight: 700;
}
.hero-meta {
  font-size: 13px;
  color: var(--muted);
  margin-top: 4px;
}

.tab-bar {
  display: flex;
  gap: 2px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 10px;
  box-shadow: var(--shadow);
  padding: 5px;
  margin-bottom: 20px;
  width: fit-content;
}
.tab-pill {
  padding: 7px 20px;
  border-radius: 7px;
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 500;
  color: var(--muted);
  background: transparent;
  border: none;
  cursor: pointer;
  transition:
    background 0.15s,
    color 0.15s;
  white-space: nowrap;
}
.tab-pill:hover:not(.active) {
  background: var(--bg);
  color: var(--text);
}
.tab-pill.active {
  background: var(--surface);
  color: var(--text);
  font-weight: 600;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
  border: 1px solid var(--border);
}
.tab-pane {
  animation: fadeUp 0.18s ease;
}

/* State boxes */
.state-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 60px 24px;
  color: var(--muted);
  font-size: 14px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
}
.state-box.small {
  padding: 24px;
}
.state-error {
  color: var(--danger);
  background: var(--danger-light);
  border-color: #fca5a5;
}

/* Overview grid */
.ov-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  box-shadow: var(--shadow);
  margin-bottom: 20px;
}
.ov-card {
  padding: 18px 24px;
  border-right: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
}
.ov-card:nth-child(3n) {
  border-right: none;
}
.ov-card:nth-last-child(-n + 3) {
  border-bottom: none;
}
.ov-label {
  font-size: 12px;
  color: var(--muted);
  font-weight: 500;
  margin-bottom: 5px;
}
.ov-value {
  font-size: 14px;
  font-weight: 500;
  color: var(--text);
}
.ov-value.big {
  font-size: 22px;
  font-weight: 700;
  color: var(--accent);
}

/* Section title */
.section-title {
  font-size: 13.5px;
  font-weight: 700;
  margin-bottom: 10px;
  color: var(--text);
}

/* Visit list */
.visit-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.visit-row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 20px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 8px;
}
.visit-left {
  flex: 1;
}
.visit-num {
  font-size: 14px;
  font-weight: 600;
}
.visit-date {
  font-size: 12px;
  color: var(--muted);
  margin-top: 2px;
}

/* Plans */
.plan-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}
.plan-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 20px 24px;
  box-shadow: var(--shadow);
}
.plan-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 14px;
}
.plan-name {
  font-size: 15px;
  font-weight: 700;
}
.plan-type {
  font-weight: 400;
  color: var(--muted);
  font-size: 13px;
}
.plan-meta {
  font-size: 12px;
  color: var(--muted);
  margin-top: 3px;
}
.plan-progress-label {
  font-size: 12.5px;
  color: var(--muted);
  margin-bottom: 7px;
}
.progress-bar {
  height: 8px;
  background: var(--bg);
  border-radius: 99px;
  overflow: hidden;
  border: 1px solid var(--border);
}
.progress-fill {
  height: 100%;
  background: var(--accent);
  border-radius: 99px;
  transition: width 0.3s;
}

/* Sessions */
.ses-table-wrap {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
}
.ses-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13.5px;
}
.ses-table thead tr {
  background: #fafbfc;
}
.ses-table th {
  text-align: left;
  padding: 12px 16px;
  font-size: 11.5px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  color: var(--muted);
  border-bottom: 1px solid var(--border);
}
.ses-table td {
  padding: 13px 16px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
}
.ses-table tbody tr:last-child td {
  border-bottom: none;
}
.ses-table tbody tr:hover {
  background: #fafbfc;
}
.ses-notes {
  color: var(--muted);
  font-size: 12.5px;
  max-width: 280px;
}
.mono {
  font-family: "DM Mono", monospace;
  font-size: 12px;
}

/* Photos */
.photo-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
}
.photo-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  box-shadow: var(--shadow);
}
.photo-placeholder {
  height: 160px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.photo-meta {
  padding: 12px 14px;
}
.photo-label {
  font-size: 13px;
  font-weight: 600;
}
.photo-date {
  font-size: 11.5px;
  color: var(--muted);
  margin-top: 2px;
}

/* Pills */
.pill {
  display: inline-block;
  padding: 2px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}
.pill-active {
  background: var(--success-light);
  color: var(--success);
}
.pill-done {
  background: #f3f4f6;
  color: var(--muted);
}
.pill-scheduled {
  background: #dbeafe;
  color: #1d4ed8;
}
.pill-cancelled {
  background: var(--danger-light);
  color: var(--danger);
}
.pill-draft {
  background: #fef9c3;
  color: #854d0e;
}
.pill-pending {
  background: #fef3c7;
  color: #d97706;
}

/* Billing */
.invoice-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.invoice-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
}
.inv-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  padding: 18px 24px 14px;
}
.inv-number {
  font-size: 15px;
  font-weight: 700;
}
.inv-date {
  font-size: 12px;
  color: var(--muted);
  margin-top: 2px;
}
.inv-status {
  font-size: 12.5px;
  font-weight: 600;
  padding: 3px 12px;
  border-radius: 20px;
}
.status-paid {
  background: var(--success-light);
  color: var(--success);
}
.status-unpaid {
  background: #f3f4f6;
  color: var(--muted);
}
.inv-items {
  padding: 0 24px 14px;
  display: flex;
  flex-direction: column;
  gap: 9px;
}
.inv-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 14px;
}
.item-name {
  display: flex;
  align-items: center;
  gap: 8px;
  color: var(--text);
}
.item-type {
  font-size: 11.5px;
  color: var(--muted);
  background: var(--bg);
  border: 1px solid var(--border);
  padding: 1px 7px;
  border-radius: 4px;
}
.item-price {
  font-size: 14px;
  font-weight: 500;
}
.no-items {
  font-size: 13px;
  color: var(--muted);
}
.inv-divider {
  height: 1px;
  background: var(--border);
  margin: 0 24px;
}
.inv-totals {
  display: flex;
  gap: 60px;
  padding: 14px 24px 18px;
}
.total-label {
  font-size: 12px;
  color: var(--muted);
  margin-bottom: 3px;
}
.total-val {
  font-size: 14px;
  font-weight: 600;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
.spin {
  animation: spin 0.8s linear infinite;
}

@media (max-width: 900px) {
  .photo-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .tab-bar {
    flex-wrap: wrap;
    width: 100%;
  }
  .ov-grid {
    grid-template-columns: 1fr 1fr;
  }
}
</style>
