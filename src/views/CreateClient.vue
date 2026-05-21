<script setup>
import { onMounted, ref } from "vue";
import PersonalDetailsTab from "../components/clients/PersonalDetailsTab.vue";
import ConsentTab from "../components/consent/ConsentTab.vue";
import ConsentModal from "../components/consent/ConsentModal.vue";
import { useConsents } from "../composables/useConsents.js";
const API_URL = import.meta.env.VITE_API_URL;
const emit = defineEmits(["cancel", "save"]);
const users = ref([]);
const tab = ref("personal");
const loading = ref(false);
const states = ref([]);
const errors = ref({});
const form = ref({
  code: "",

  name: "",
  mobile: "",
  gender: "",
  dob: "",
  age: "",
  creator_id: 1,
  account_type: "individual",
  email: "",
  job_title: "",
  tax_id: "",
  date_of_birth: "",
  age: "",
  street1: "",
  zip: "",
  city: "",
  district: "",
  state: "",
  country_id: 104,
  state_id: "",
  source: "",
  marital_status: "",
  status: "active",
});
function resetForm() {
  form.value = {
    code: "",

    name: "",
    mobile: "",
    gender: "",
    dob: "",
    age: "",
    creator_id: 1,
    source: "",
    marital_status: "",
    account_type: "individual",

    email: "",
    job_title: "",

    tax_id: "",

    date_of_birth: "",

    street1: "",

    zip: "",

    city: "",

    district: "",

    state: "",

    country_id: 104,

    state_id: "",

    status: "active",
  };
}
const checkingMobile = ref(false);
async function checkMobileDuplicate() {
  const mobile = form.value.mobile;
  if (!mobile || !/^\d{10}$/.test(mobile)) return;

  checkingMobile.value = true;
  try {
    const res = await fetch(`${API_URL}/api/check-mobile.php?mobile=${mobile}`);
    const json = await res.json();
    if (json.exists) {
      errors.value.mobile = "Mobile number already registered";
    } else {
      // clear only the duplicate error if mobile is valid
      if (errors.value.mobile === "Mobile number already registered") {
        errors.value.mobile = "";
      }
    }
  } catch (e) {
    // silent fail — validation will still catch on submit
  } finally {
    checkingMobile.value = false;
  }
}
function clearClientSession() {
  localStorage.removeItem("vcl_partner_id");

  partnerId.value = null;

  clientSaved.value = false;
}
const { consents, resetConsents, signConsent } = useConsents();
const partnerId = ref(null);
const clientSaved = ref(false);
// Modal
const activeConsent = ref(null);

const viewOnly = ref(false);

function openConsent(consent, isView = false) {
  activeConsent.value = consent;
  viewOnly.value = isView || consent.signed;
}
function closeModal() {
  activeConsent.value = null;
}
function handleConsentSubmit({ consentId }) {
  signConsent(consentId);
  closeModal();
}

//Fetch Users
const fetchUsers = async () => {
  const response = await fetch(`${API_URL}/api/user-list.php`);

  const res = await response.json();

  users.value = res.users;
  console.log("users.value", users.value);
};
const fetchStates = async () => {
  const response = await fetch(`${API_URL}/api/states.php`);
  states.value = await response.json();
  console.log("users.value", states.value);
};
onMounted(() => {
  fetchUsers();
  fetchStates();
  const stored = localStorage.getItem("vcl_partner_id");
  if (stored) {
    partnerId.value = Number(stored);
    clientSaved.value = true;
  }
});


// SAVE CLIENT
function validateForm() {
  errors.value = {};

  if (!form.value.name?.trim()) {
    errors.value.name = "Name is required";
  }

  if (!form.value.mobile) {
    errors.value.mobile = "Mobile number is required";
  } else if (!/^\d{10}$/.test(form.value.mobile)) {
    errors.value.mobile = "Mobile number must be 10 digits";
  }
  if (errors.value.mobile === "Mobile number already registered") {
    // keep the error, just return false
    return false;
  }
  if (!form.value.gender) {
    errors.value.gender = "Gender is required";
  }
  if (!form.value.source) {
    errors.value.source = "Source is required";
  }

  if (!form.value.date_of_birth) {
    errors.value.date_of_birth = "Date of Birth is required";
  }

  if (!form.value.email) {
    errors.value.email = "Email is required";
  } else {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(form.value.email)) {
      errors.value.email = "Invalid email address";
    }
  }

  if (!form.value.job_title) {
    errors.value.job_title = "Occupation is required";
  }

  if (!form.value.street1) {
    errors.value.street1 = "Address is required";
  }

  if (!form.value.zip) {
    errors.value.zip = "Pincode is required";
  }

  if (!form.value.city) {
    errors.value.city = "City is required";
  }

  return Object.keys(errors.value).length === 0;
}
async function handleSave() {
  if (!validateForm()) {
    return;
  }

  try {
    loading.value = true;

    

    const payload = {
      

      name: form.value.name,
      mobile: form.value.mobile,
      gender: form.value.gender,
      creator_id: form.value.creator_id,
      district: form.value.district,
      status: form.value.status,
      source: form.value.source,
      marital_status: form.value.marital_status,
      account_type: form.value.account_type,
      email: form.value.email,
      age: form.value.age,
      job_title: form.value.job_title,
      tax_id: form.value.tax_id,
      date_of_birth: form.value.date_of_birth,
      street1: form.value.street1,
      city: form.value.city,

      zip: form.value.zip,
      state: form.value.state,
      country_id: form.value.country_id,
      state_id: form.value.state_id,
    };
    console.log("payload", payload);

    const response = await fetch(`${API_URL}/api/create-client.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(payload),
    });

    const result = await response.json();

    if (result.success) {
      partnerId.value = result.partner_id;
      clientSaved.value = true;
      console.log("API RESULT:", result);
      console.log("PARTNER ID:", result.partner_id);
      localStorage.setItem("vcl_partner_id", result.partner_id);
      console.log(
        "LOCAL STORAGE VALUE:",
        localStorage.getItem("vcl_partner_id"),
      );
      alert("Client created successfully");
      resetForm();
      resetConsents();

      emit('save')  
    } else {
      alert(result.message || "Failed to create client");
    }
  } catch (err) {
    console.error("SAVE ERROR:", err);

    alert("Something went wrong");
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="form-page">
    <div class="page-header">
      <h1>Create Client</h1>
    </div>

    <div class="section-card">
      <div
        class="section-header d-flex justify-content-between align-items-center"
      >
        <div>
          <h2>Registration Details</h2>
          <p>Basic identity and contact details</p>
        </div>

        <div>
          <select v-model="form.creator_id" class="form-select">
            <option v-for="u in users" :key="u.id" :value="u.id">
              {{ u.name }}
            </option>
          </select>
        </div>
      </div>

      <!-- Tab bar -->
      <div class="tabs">
        <button
          class="tab-btn"
          :class="{ active: tab === 'personal' }"
          @click="tab = 'personal'"
        >
          Personal Details
        </button>
        <button
          class="tab-btn"
          :class="{ active: tab === 'consent' }"
          @click="tab = 'consent'"
        >
          Consent
        </button>
      </div>

      <!-- Tab content -->
      <div class="tab-content">
        <PersonalDetailsTab
          v-if="tab === 'personal'"
          v-model="form"
          :states="states"
          :errors="errors"
          @check-mobile="checkMobileDuplicate"
        />
        <ConsentTab
          v-if="tab === 'consent'"
          :consents="consents"
          @open-consent="openConsent"
        />
      </div>

      <!-- Footer -->
      <div class="form-footer">
        <button class="btn btn-ghost" @click="emit('cancel')">Cancel</button>
        <button class="btn btn-primary" @click="handleSave" :disabled="loading">
          {{ loading ? "Saving..." : "Save Client" }}
        </button>
      </div>
    </div>

    <!-- Consent Modal -->
    <ConsentModal
      :consent="activeConsent"
      :partner-id="partnerId"
      :view-only="viewOnly"
      @close="closeModal"
      @submit="handleConsentSubmit"
    />
  </div>
</template>

<style scoped>
.form-page {
  animation: fadeUp 0.25s ease;
}

.section-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.section-header {
  padding: 20px 24px 16px;
  border-bottom: 1px solid var(--border);
}
.section-header h2 {
  font-size: 15px;
  font-weight: 700;
}
.section-header p {
  font-size: 12.5px;
  color: var(--muted);
  margin-top: 2px;
}

.tabs {
  display: flex;
  padding: 0 24px;
  border-bottom: 1px solid var(--border);
  background: #fafbfc;
}
.tab-btn {
  padding: 13px 18px;
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 500;
  color: var(--muted);
  background: transparent;
  border: none;
  border-bottom: 2px solid transparent;
  cursor: pointer;
  transition:
    color 0.15s,
    border-color 0.15s;
  margin-bottom: -1px;
}
.tab-btn.active {
  color: var(--accent);
  border-bottom-color: var(--accent);
  font-weight: 600;
}
.tab-btn:hover:not(.active) {
  color: var(--text);
}

.tab-content {
  padding: 24px;
}

.form-footer {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  padding: 20px 24px;
  background: #fafbfc;
  border-top: 1px solid var(--border);
  border-radius: 0 0 var(--radius) var(--radius);
}
</style>
