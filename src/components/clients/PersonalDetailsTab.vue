<script setup>
import { ref } from 'vue'
import { AREA_OPTIONS } from '../../data/clients.js'

const API_URL = import.meta.env.VITE_API_URL
const props = defineProps({
  modelValue: {
    type: Object,
    required: true
  },
  states: {
    type: Array,
    default: () => []
  },
   errors: {
    type: Object,
    default: () => ({})
  }
})
const emit = defineEmits(['update:modelValue','check-mobile'])

const areas = ref([]);
const district=ref(" ");
const state=ref(" ");

function update(field, value) {

  emit('update:modelValue', {
    ...props.modelValue,
    [field]: value
  })
}
const mobileError = ref('')

function handleMobileInput(event) {

  let value = event.target.value

  // allow only numbers
  value = value.replace(/\D/g, '')

  // max 10 digits
  value = value.slice(0, 10)

  update('mobile', value)

  if (!value) {

    mobileError.value = 'Mobile number is required'

  } else if (value.length < 10) {

    mobileError.value = 'Mobile number must be 10 digits'

  } else {

    mobileError.value = ''
  }
}

async function fetchPincodeDetails(pincode) {
  if (pincode.length !== 6) return

  try {
    const response = await fetch(
      `${API_URL}/api/pincode.php?pincode=${pincode}`
    )

    if (!response.ok) return

    const text = await response.text()

    let result
    try {
      result = JSON.parse(text)
    } catch (e) {
      console.error("Invalid JSON:", text)
      return
    }

    console.log(result)

    if (result.success) {
      areas.value = result.areas || []

    

      const matchedState = props.states?.find(
        s =>
          s.name?.toLowerCase().trim() ===
          result.state?.toLowerCase().trim()
      )

      emit('update:modelValue', {
        ...props.modelValue,
        district: result.district,
        state: result.state,
        state_id: matchedState ? matchedState.id : ''
      })
    }
  } catch (err) {
    console.error("PINCODE ERROR:", err)
  }
}
function handleDobChange(event) {

  const dob = event.target.value

  const birthDate = new Date(dob)
  const today = new Date()

  let age = today.getFullYear() - birthDate.getFullYear()

  const monthDiff = today.getMonth() - birthDate.getMonth()

  if (
    monthDiff < 0 ||
    (monthDiff === 0 && today.getDate() < birthDate.getDate())
  ) {
    age--
  }

  emit('update:modelValue', {
    ...props.modelValue,
    date_of_birth: dob,
    age: age
  })
}
let pincodeTimer

function handlePincodeInput(event) {
  const value = event.target.value

  update('zip', value)

  clearTimeout(pincodeTimer)

  pincodeTimer = setTimeout(() => {
    fetchPincodeDetails(value)
  }, 300)
}
</script>

<template>
  <div class="panels">
    <!-- Personal -->
    <div class="panel">
      <h3>Personal Details</h3>
      <div class="fields">
        <div class="field">
          <label>Name <span class="req">*</span></label>
          <input :value="modelValue.name" @input="update('name', $event.target.value)" placeholder="Full name" />
            <small
    v-if="props.errors.name"
    class="error-text"
  >
    {{ props.errors.name }}
  </small>
        </div>
       <div class="field">
  <label>Mobile <span class="req">*</span></label>

  <input
    :value="modelValue.mobile"
    @input="handleMobileInput"
      @blur="$emit('check-mobile')" 
    placeholder="Mobile number"
    maxlength="10"
  />

 <small
    v-if="props.errors.mobile"
    class="error-text"
  >
    {{ props.errors.mobile }}
  </small>
</div>
        <div class="field">
          <label>Gender <span class="req">*</span></label>
          <select :value="modelValue.gender" @change="update('gender', $event.target.value)">
            <option value="">Select an option</option>
            <option>male</option>
            <option>female</option>
            <option>other</option>
          </select>
            <small
    v-if="props.errors.gender"
    class="error-text"
  >
    {{ props.errors.gender }}
  </small>
        </div>
        <div class="field">
          <label>Date of Birth <span class="req">*</span></label>
          <input type="date" :value="modelValue.date_of_birth" @change="handleDobChange" />
        </div>
        <div class="field">
          <label>Age</label>
          <input  :value="modelValue.age"
    readonly
    placeholder="Auto-calculated" />
        </div>
        <div class="field">
          <label>Email <span class="req">*</span></label>
          <input :value="modelValue.email" @input="update('email', $event.target.value)" placeholder="Email address" />
            <small
    v-if="props.errors.email"
    class="error-text"
  >
    {{ props.errors.email }}
  </small>
        </div>
  <div class="field">
  <label>Occupation <span class="req">*</span></label>

  <select
    :value="modelValue.job_title"
    @change="update('job_title', $event.target.value)"
  >
    <option value="">Select Occupation</option>

    <option value="Student">Student</option>

    <option value="Homemaker">Homemaker</option>

    <option value="Self Employed">Self Employed</option>

    <option value="Business Owner">Business Owner</option>

    <option value="Private Employee">Private Employee</option>

    <option value="Government Employee">Government Employee</option>

    <option value="Doctor / Healthcare">Doctor / Healthcare</option>

    <option value="Nurse">Nurse</option>

    <option value="Engineer">Engineer</option>

    <option value="IT Professional">IT Professional</option>

    <option value="Teacher / Professor">Teacher / Professor</option>

    <option value="Sales & Marketing">Sales & Marketing</option>

    <option value="Technician / Skilled Worker">
      Technician / Skilled Worker
    </option>

    <option value="Driver">Driver</option>

    <option value="Security Staff">Security Staff</option>

    <option value="Retired">Retired</option>

    <option value="Unemployed">Unemployed</option>

    <option value="Other">Other</option>
  </select>
    <small
    v-if="props.errors.job_title"
    class="error-text"
  >
    {{ props.errors.job_title }}
  </small>
</div>
        <div class="field">
          <label>GSTIN</label>
          <input :value="modelValue.tax_id" @input="update('tax_id', $event.target.value)" placeholder="GST number (optional)" />
        </div>
      </div>
    </div>

    <!-- Contact -->
    <div class="panel">
      <h3>Contact Details</h3>
      <div class="fields">
        <div class="field full">
          <label>Address <span class="req">*</span></label>
          <input :value="modelValue.street1" @input="update('street1', $event.target.value)" placeholder="Street address" />
           <small
    v-if="props.errors.street1"
    class="error-text"
  >
    {{ props.errors.street1 }}
  </small>
        </div>
        <div class="field">
          <label>Pincode <span class="req">*</span></label>
          <input
  :value="modelValue.zip"
 @input="handlePincodeInput"
  placeholder="Pincode"
/>
     <small
    v-if="props.errors.zip"
    class="error-text"
  >
    {{ props.errors.zip }}
  </small>
        </div>
        <div class="field">
          <label>Area / City <span class="req">*</span></label>
       <select
  :value="modelValue.city"
  @change="update('city', $event.target.value)"
>
  <option value="">Select an option</option>

  <option
    v-for="opt in areas"
    :key="opt"
    :value="opt"
  >
    {{ opt }}
  </option>
</select>
     <small
    v-if="props.errors.city"
    class="error-text"
  >
    {{ props.errors.city }}
  </small>
        </div>
        <div class="field">
          <label>District <span class="req">*</span></label>
          <!-- <input   :value="district" placeholder="District" /> -->
           <input :value="modelValue.district" readonly placeholder="District" />
        </div>
        <div class="field">
          <label>State <span class="req">*</span></label>
          <input :value="modelValue.state" readonly placeholder="State" />
      <!-- <input
     :value="state"
   
    placeholder="State"
  /> -->
        </div>
          <div class="field">
          <label>Marital Status <span class="req">*</span></label>
          
           <select
    :value="modelValue.marital_status"
    @change="update('marital_status', $event.target.value)"
  >
    <option value="">Select Option</option>

    <option value="Married">Married</option>

    <option value="Unmarried">Unmarried</option>
    </select>
        </div>
        <div class="field">
          <label>Source <span class="req">*</span></label>
  <select
  :value="modelValue.source"
  @change="update('source', $event.target.value)"
>
  <option value="">Select Source</option>

  <option value="Walk-in">Walk-in</option>

  <option value="Referral">Referral</option>

  <option value="Online">Online</option>

  <option value="Phone">Phone</option>

  <option value="WhatsApp">WhatsApp</option>

  <option value="Campaign / Advertisement">
    Campaign / Advertisement
  </option>

  <option value="Social Media">Social Media</option>

  <option value="Google Search / Maps">
    Google Search / Maps
  </option>

  <option value="Converted from Lead">
    Converted from Lead
  </option>

  <option value="Follow Up">Follow Up</option>

  <option value="Regular Client">Regular Client</option>

  <option value="Corporate / Insurance Reference">
    Corporate / Insurance Reference
  </option>
</select>
<small
    v-if="props.errors.source"
    class="error-text"
  >
    {{ props.errors.source }}
  </small>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.panels { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.panel { border: 1px solid var(--border); border-radius: 8px; padding: 20px; }
.panel h3 { font-size: 13.5px; font-weight: 700; margin-bottom: 18px; }

.fields { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.field { display: flex; flex-direction: column; gap: 5px; }
.field.full { grid-column: 1 / -1; }

.field label { font-size: 12.5px; font-weight: 600; color: var(--text); }
.req { color: var(--danger); margin-left: 2px; }

.field input,
.field select {
  padding: 9px 12px;
  border: 1px solid var(--border);
  border-radius: 8px;
  font-family: inherit;
  font-size: 13.5px;
  outline: none;
  background: #fafbfc;
  transition: border-color .15s, background .15s, box-shadow .15s;
  color: var(--text);
}
.field input:focus,
.field select:focus {
  border-color: var(--border-focus);
  background: #fff;
  box-shadow: 0 0 0 3px rgba(99,102,241,.1);
}
.field select {
  appearance: none;
  cursor: pointer;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  background-color: #fafbfc;
}

@media (max-width: 768px) {
  .panels { grid-template-columns: 1fr; }
  .fields { grid-template-columns: 1fr; }
}
.error-text {
  color: red;
  font-size: 12px;
}
</style>
