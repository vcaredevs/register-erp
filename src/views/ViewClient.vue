<script setup>
import { ref, onMounted } from "vue";

const props = defineProps({
  clientId: { type: [Number, String], required: true },
});
const emit = defineEmits(["back", "edit", "delete", "patient-chart"]);

const API_URL = import.meta.env.VITE_API_URL;
const client = ref(null);
const loading = ref(true);
const error = ref(null);

onMounted(async () => {
  try {
    const res = await fetch(
      `${API_URL}/api/get-client.php?id=${props.clientId}`,
    );
    const json = await res.json();
    if (json.success) {
      client.value = json.data; // fields: code, name, mobile, email, gender,
      // date_of_birth, age, job_title, marital_status,
      // street1, city, state_name/state, zip,
      // district, source, status, created_at, updated_at
    } else {
      error.value = json.message || "Failed to load client";
    }
  } catch (e) {
    error.value = e.message;
  } finally {
    loading.value = false;
  }
});

function formatDate(val) {
  if (!val) return "—";
  const d = new Date(val);
  return isNaN(d)
    ? val
    : d.toLocaleDateString("en-IN", {
        year: "numeric",
        month: "long",
        day: "numeric",
      });
}
function formatDateTime(val) {
  if (!val) return "—";
  const d = new Date(val);
  return isNaN(d)
    ? val
    : d.toLocaleString("en-IN", {
        year: "numeric",
        month: "short",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false,
      });
}
</script>

<template>
  <div class="view-page">
    <!-- Breadcrumb + header -->
    <div class="page-header">
      <h1>View Client</h1>
      <div class="header-actions" v-if="!loading && client">
        <button class="btn btn-chart" @click="emit('patient-chart', clientId)">
          <svg
            width="14"
            height="14"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M23 21v-2a4 4 0 00-3-3.87" />
            <path d="M16 3.13a4 4 0 010 7.75" />
          </svg>
          Patient Chart
        </button>
      </div>
    </div>

    <!-- Loading -->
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
      Loading client details…
    </div>

    <!-- Error -->
    <div v-else-if="error" class="state-box state-error">
      <svg
        width="20"
        height="20"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
      >
        <circle cx="12" cy="12" r="10" />
        <line x1="12" y1="8" x2="12" y2="12" />
        <line x1="12" y1="16" x2="12.01" y2="16" />
      </svg>
      {{ error }}
    </div>

    <template v-else-if="client">
      <!-- ── Personal Information ── -->
      <div class="info-card">
        <div class="card-title">Personal Information</div>
        <div class="info-grid">
          <div class="info-field">
            <div class="f-label">Registration ID</div>
            <div class="f-value mono">{{ client.code || "—" }}</div>
          </div>
          <div class="info-field">
            <div class="f-label">Name</div>
            <div class="f-value">{{ client.name || "—" }}</div>
          </div>
          <div class="info-field">
            <div class="f-label">Mobile</div>
            <div class="f-value">{{ client.mobile || "—" }}</div>
          </div>

          <div class="info-field">
            <div class="f-label">Email</div>
            <div class="f-value">{{ client.email || "—" }}</div>
          </div>
          <div class="info-field">
            <div class="f-label">Gender</div>
            <div class="f-value">
              <span
                v-if="client.gender"
                class="pill"
                :class="
                  client.gender === 'female'
                    ? 'pill-female'
                    : client.gender === 'male'
                      ? 'pill-male'
                      : 'pill-other'
                "
              >
                {{ client.gender }}
              </span>
              <span v-else>—</span>
            </div>
          </div>
          <div class="info-field">
            <div class="f-label">Date of birth</div>
            <div class="f-value">{{ formatDate(client.date_of_birth) }}</div>
          </div>

          <div class="info-field">
            <div class="f-label">Age</div>
            <div class="f-value">
              {{ client.age ? client.age + " years" : "—" }}
            </div>
          </div>
          <div class="info-field">
            <div class="f-label">Job title</div>
            <div class="f-value">{{ client.job_title || "—" }}</div>
          </div>
          <div class="info-field">
            <div class="f-label">Marital status</div>
            <div class="f-value">{{ client.marital_status || "—" }}</div>
          </div>
        </div>
      </div>

      <!-- ── Address ── -->
      <div class="info-card">
        <div class="card-title">Address</div>
        <div class="info-grid">
          <div class="info-field">
            <div class="f-label">Address</div>
            <div class="f-value">{{ client.street1 || "—" }}</div>
          </div>
          <div class="info-field">
            <div class="f-label">City</div>
            <div class="f-value">{{ client.city || "—" }}</div>
          </div>

          <div class="info-field"></div>
          <div class="info-field">
            <div class="f-label">Zip</div>
            <div class="f-value">{{ client.zip || "—" }}</div>
          </div>

          <div class="info-field">
            <div class="f-label">District</div>
            <div class="f-value">{{ client.district || "—" }}</div>
          </div>
          <div class="info-field"></div>
        </div>
      </div>

      <!-- ── System Information ── -->
      <div class="info-card">
        <div class="card-title">System Information</div>
        <div class="info-grid">
          <div class="info-field">
            <div class="f-label">Source</div>
            <div class="f-value">
              <span v-if="client.source" class="pill pill-source">{{
                client.source
              }}</span>
              <span v-else>—</span>
            </div>
          </div>
          <div class="info-field">
            <div class="f-label">Status</div>
            <div class="f-value">
              <span
                v-if="client.status"
                class="pill"
                :class="
                  client.status === 'active' ? 'pill-active' : 'pill-inactive'
                "
              >
                {{ client.status }}
              </span>
              <span v-else>—</span>
            </div>
          </div>
          <div class="info-field"></div>
          <!-- spacer -->

          <div class="info-field">
            <div class="f-label">Created at</div>
            <div class="f-value">{{ formatDateTime(client.created_at) }}</div>
          </div>
          <div class="info-field">
            <div class="f-label">Updated at</div>
            <div class="f-value">{{ formatDateTime(client.updated_at) }}</div>
          </div>
          <div class="info-field"></div>
        </div>
      </div>
    </template>
  </div>
</template>

<style scoped>
.view-page {
  animation: fadeUp 0.25s ease;
}

/* Header */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}
.page-header h1 {
  font-size: 28px;
  font-weight: 700;
  letter-spacing: -0.5px;
}
.header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

/* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 18px;
  border-radius: 8px;
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  transition:
    background 0.15s,
    transform 0.1s;
}
.btn:active {
  transform: scale(0.975);
}
.btn-outline {
  background: #fff;
  color: var(--accent);
  border: 1.5px solid var(--accent);
}
.btn-outline:hover {
  background: var(--accent-light);
}
.btn-danger {
  background: var(--danger);
  color: #fff;
  border: none;
}
.btn-danger:hover {
  background: #dc2626;
}
.btn-chart {
  background: var(--accent);
  color: #fff;
  border: none;
  box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
}
.btn-chart:hover {
  background: var(--accent-hover);
}

/* Info card */
.info-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  margin-bottom: 20px;
  overflow: hidden;
}
.card-title {
  padding: 16px 24px;
  font-size: 14px;
  font-weight: 700;
  border-bottom: 1px solid var(--border);
  background: #fafbfc;
}

/* Grid */
.info-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
}
.info-field {
  padding: 18px 24px;
  border-right: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
}
/* Remove right border on every 3rd column */
.info-field:nth-child(3n) {
  border-right: none;
}
/* Remove bottom border on last row (last 3 or fewer items) */
.info-field:nth-last-child(-n + 3):nth-child(3n + 1),
.info-field:nth-last-child(-n + 3):nth-child(3n + 2),
.info-field:nth-last-child(-n + 3):nth-child(3n) {
  border-bottom: none;
}
.info-field:last-child {
  border-bottom: none;
  border-right: none;
}

.f-label {
  font-size: 12px;
  color: var(--muted);
  font-weight: 500;
  margin-bottom: 6px;
}
.f-value {
  font-size: 14px;
  color: var(--text);
  font-weight: 500;
}
.f-value.mono {
  font-family: "DM Mono", monospace;
  font-size: 13px;
}

/* Pills / badges */
.pill {
  display: inline-block;
  padding: 2px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}
.pill-female {
  background: #fce7f3;
  color: #be185d;
}
.pill-male {
  background: #dbeafe;
  color: #1d4ed8;
}
.pill-other {
  background: #f3f4f6;
  color: #374151;
}
.pill-active {
  background: var(--success-light);
  color: var(--success);
}
.pill-inactive {
  background: #f3f4f6;
  color: var(--muted);
}
.pill-source {
  background: #ede9fe;
  color: #5b21b6;
}

/* States */
.state-box {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 60px;
  color: var(--muted);
  font-size: 14px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
}
.state-error {
  color: var(--danger);
  background: var(--danger-light);
  border-color: #fca5a5;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
.spin {
  animation: spin 0.8s linear infinite;
}

@media (max-width: 768px) {
  .info-grid {
    grid-template-columns: 1fr 1fr;
  }
  .info-field:nth-child(3n) {
    border-right: 1px solid var(--border);
  }
  .info-field:nth-child(2n) {
    border-right: none;
  }
  .page-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }
  .header-actions {
    flex-wrap: wrap;
  }
}
</style>
