<script setup>
import { ref, nextTick, watch, onUnmounted } from "vue";
import { useSignaturePad } from "../../composables/useSignaturePad.js";
const API_URL = import.meta.env.VITE_API_URL;
const props = defineProps({
  consent: { type: Object, default: null },
  partnerId: { type: [Number, String], default: null },
  viewOnly: { type: Boolean, default: false },
});
const loading = ref(false);
const error = ref(null);
const emit = defineEmits(["close", "submit"]);
const pdfLoaded = ref(false)
let pdfTimer = null
const agreed = ref(false);

const {
  sigCanvas,
  hasSig,
  initCanvas,
  clearSig,
  startDraw,
  draw,
  stopDraw,
  startDrawTouch,
  drawTouch,
} = useSignaturePad();

// Reset state whenever modal opens/closes
watch(
  () => props.consent,
  () => {
    agreed.value = false;
    if (hasSig) hasSig.value = false;
  },
);
function blockShortcuts(e) {
  // Block Ctrl+S (save), Ctrl+P (print), Ctrl+C (copy), Ctrl+A (select all)
  if (e.ctrlKey && ['s', 'p', 'c', 'a', 'u'].includes(e.key.toLowerCase())) {
    e.preventDefault()
    e.stopPropagation()
  }
}

// ADD to watch when modal opens
watch(
  () => props.consent,
  (val) => {
    pdfLoaded.value = false
    clearTimeout(pdfTimer)
    if (val) {
      window.addEventListener('keydown', blockShortcuts)
      pdfTimer = setTimeout(() => {
        pdfLoaded.value = true
      }, 4000)
    } else {
      window.removeEventListener('keydown', blockShortcuts)
    }
    pdfLoaded.value = false
    agreed.value  = false
    error.value   = null
    loading.value = false
    if (hasSig) hasSig.value = false
  },
)
onUnmounted(() => {
  clearTimeout(pdfTimer)
  window.removeEventListener('keydown', blockShortcuts)
})
async function onAgreeChange(e) {
  agreed.value = e.target.checked;
  if (agreed.value) {
    await nextTick();
    initCanvas();
  }
}
// REPLACE your current handleSubmit with this:
async function handleSubmit() {
  if (!hasSig.value) return;

  const base64 = sigCanvas.value.toDataURL("image/png").split(",")[1];

  loading.value = true;
  error.value = null;

  try {
    const res = await fetch(`${API_URL}/api/save_consent.php`, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        partner_id: props.partnerId,
        consent_type: props.consent.id, // 'general' | 'medical' | 'diagnosis'
        signature_base64: base64,
      }),
    });

    const json = await res.json();
    if (!json.success) throw new Error(json.message || "Failed to save");

    emit("submit", { consentId: props.consent.id });
  } catch (err) {
    error.value = err.message || "Something went wrong. Please try again.";
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <Teleport to="body">
    <div v-if="consent" class="modal-backdrop" @click.self="emit('close')">
      <div class="modal-box">
        <!-- Header -->
        <div class="modal-header">
          <div>
            <h3>{{ consent.label }}</h3>
            <p>Read the document carefully before signing</p>
          </div>
          <button class="modal-close" @click="emit('close')">
            <svg
              width="16"
              height="16"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
            >
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          <!-- PDF-style document -->
     <div class="pdf-frame-wrap">
  <!-- Transparent overlay — blocks right-click, selection, download button -->
     <div v-if="!pdfLoaded" class="pdf-loader">
    <svg class="spin" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
      <path d="M21 12a9 9 0 11-6.22-8.56"/>
    </svg>
    <span>Loading document…</span>
  </div>
  <div
    class="pdf-overlay"
    @contextmenu.prevent
    @dragstart.prevent
    @selectstart.prevent
  ></div>

  <iframe
    :src="`https://docs.google.com/viewer?url=${encodeURIComponent(consent.pdfUrl)}&embedded=true`"
    class="pdf-frame"
    frameborder="0"
    sandbox="allow-scripts allow-same-origin"
  />
</div>

          <!-- Already signed notice (view-only) -->
          <div v-if="viewOnly" class="signed-notice">
            <svg
              width="18"
              height="18"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
            >
              <polyline points="20 6 9 17 4 12" />
            </svg>
            Consent signed and recorded
          </div>

          <!-- Agree checkbox + signature (sign mode) -->
          <template v-else>
            <!-- Agreement checkbox -->
            <label class="agree-row" :class="{ checked: agreed }">
              <div class="agree-checkbox-wrap">
                <input
                  type="checkbox"
                  :checked="agreed"
                  @change="onAgreeChange"
                />
                <div class="custom-check">
                  <svg
                    v-if="agreed"
                    width="11"
                    height="11"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="3.5"
                  >
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                </div>
              </div>
              <span>
                I have read and understood the above document and agree to the
                terms of
                <strong>{{ consent.label }}</strong
                >.
              </span>
            </label>

            <!-- Signature pad slides in after agree -->
            <Transition name="sig-slide">
              <div v-if="agreed" class="sig-section">
                <div class="sig-section-header">
                  <div>
                    <div class="sig-label">
                      Patient / Client Signature <span class="req">*</span>
                    </div>
                    <div class="sig-hint-text">
                      Draw your signature in the box below
                    </div>
                  </div>
                  <button class="btn-clear" @click="clearSig">
                    <svg
                      width="13"
                      height="13"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                    >
                      <polyline points="3 6 5 6 21 6" />
                      <path
                        d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"
                      />
                    </svg>
                    Clear
                  </button>
                </div>

                <div
                  class="sig-wrap"
                  @mousedown="startDraw"
                  @mousemove="draw"
                  @mouseup="stopDraw"
                  @mouseleave="stopDraw"
                  @touchstart.prevent="startDrawTouch"
                  @touchmove.prevent="drawTouch"
                  @touchend="stopDraw"
                >
                  <canvas
                    ref="sigCanvas"
                    class="sig-canvas"
                    width="666"
                    height="150"
                  />
                  <div v-if="!hasSig" class="sig-placeholder">
                    <svg
                      width="18"
                      height="18"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.5"
                    >
                      <path d="M12 19l7-7 3 3-7 7-3-3z" />
                      <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" />
                    </svg>
                    <span>Sign here</span>
                  </div>
                </div>
              </div>
            </Transition>
            <div v-if="error" class="error-banner">
              <svg
                width="15"
                height="15"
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
          </template>
        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <button class="btn btn-ghost" @click="emit('close')">Cancel</button>
          <!-- REPLACE your current submit button with this: -->
          <button
            v-if="!viewOnly"
            class="btn btn-success"
            :disabled="!agreed || !hasSig || loading"
            @click="handleSubmit"
          >
            <template v-if="loading">
              <svg
                class="spin"
                width="14"
                height="14"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.5"
              >
                <path d="M21 12a9 9 0 11-6.22-8.56" />
              </svg>
              Saving…
            </template>
            <template v-else>
              <svg
                width="14"
                height="14"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2.5"
              >
                <polyline points="20 6 9 17 4 12" />
              </svg>
              Submit &amp; Sign
            </template>
          </button>
          <button v-else class="btn btn-ghost" @click="emit('close')">
            Close
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<style scoped>
.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.45);
  backdrop-filter: blur(3px);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeIn 0.2s ease;
}
.modal-box {
  background: var(--surface);
  border-radius: 14px;
  box-shadow: var(--shadow-lg);
  width: 720px;
  max-width: 95vw;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
}

.modal-header {
  padding: 20px 24px;
  border-bottom: 1px solid var(--border);
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
  flex-shrink: 0;
}
.modal-header h3 {
  font-size: 17px;
  font-weight: 700;
}
.modal-header p {
  font-size: 12.5px;
  color: var(--muted);
  margin-top: 3px;
}
.modal-close {
  width: 32px;
  height: 32px;
  flex-shrink: 0;
  border-radius: 8px;
  border: none;
  background: var(--bg);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--muted);
  transition: background 0.12s;
}
.modal-close:hover {
  background: var(--border);
  color: var(--text);
}

.modal-body {
  padding: 24px;
  overflow-y: auto;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* PDF Viewer */
.pdf-viewer {
  background: #f8f8f8;
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 24px;
  max-height: 260px;
  overflow-y: auto;
  font-size: 13px;
  line-height: 1.8;
  color: #374151;
  font-family: "DM Mono", monospace;
  flex-shrink: 0;
}
.pdf-header {
  text-align: center;
  font-weight: 700;
  font-size: 14px;
  margin-bottom: 16px;
  padding-bottom: 14px;
  border-bottom: 1px dashed #d1d5db;
  font-family: "DM Sans", sans-serif;
  line-height: 1.5;
  color: var(--text);
}
.pdf-header small {
  font-weight: 400;
  font-size: 11px;
  color: var(--muted);
}
.doc-footer {
  color: #9ca3af;
  font-size: 11px;
}

/* Signed notice */
.signed-notice {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 18px;
  color: var(--success);
  font-weight: 600;
  font-size: 14px;
  background: var(--success-light);
  border-radius: 10px;
  border: 1px solid #6ee7b7;
}

/* Agree row */
.agree-row {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px 18px;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  cursor: pointer;
  background: #fafbfc;
  transition:
    border-color 0.15s,
    background 0.15s;
  user-select: none;
  flex-shrink: 0;
}
.agree-row:hover {
  border-color: var(--accent);
  background: var(--accent-light);
}
.agree-row.checked {
  border-color: var(--accent);
  background: var(--accent-light);
}

.agree-checkbox-wrap {
  position: relative;
  flex-shrink: 0;
  margin-top: 1px;
}
.agree-checkbox-wrap input[type="checkbox"] {
  position: absolute;
  opacity: 0;
  width: 0;
  height: 0;
}
.custom-check {
  width: 20px;
  height: 20px;
  border: 2px solid var(--border);
  border-radius: 5px;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  transition:
    background 0.15s,
    border-color 0.15s;
}
.agree-row:hover .custom-check {
  border-color: var(--accent);
}
.agree-row.checked .custom-check {
  background: var(--accent);
  border-color: var(--accent);
  color: #fff;
}
.agree-row span {
  font-size: 13.5px;
  color: var(--text);
  line-height: 1.5;
}
.agree-row strong {
  font-weight: 700;
}

/* Signature section */
.sig-section {
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.sig-section-header {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
}
.sig-label {
  font-size: 13px;
  font-weight: 700;
  color: var(--text);
}
.req {
  color: var(--danger);
  margin-left: 2px;
}
.sig-hint-text {
  font-size: 12px;
  color: var(--muted);
  margin-top: 2px;
}

.btn-clear {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 5px 11px;
  border: 1px solid var(--border);
  border-radius: 6px;
  font-family: inherit;
  font-size: 12px;
  font-weight: 500;
  color: var(--muted);
  background: var(--surface);
  cursor: pointer;
  transition:
    background 0.12s,
    color 0.12s,
    border-color 0.12s;
}
.btn-clear:hover {
  background: var(--danger-light);
  color: var(--danger);
  border-color: #fca5a5;
}

.sig-wrap {
  border: 2px dashed #d1d5db;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
  background: #fff;
  cursor: crosshair;
  transition:
    border-color 0.15s,
    box-shadow 0.15s;
}
.sig-wrap:hover {
  border-color: var(--accent);
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}
.sig-canvas {
  display: block;
  width: 100%;
  height: 150px;
}
.sig-placeholder {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  pointer-events: none;
  color: #d1d5db;
  gap: 6px;
  font-size: 13px;
}

/* Footer */
.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid var(--border);
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  background: #fafbfc;
  flex-shrink: 0;
}
.error-banner {
  display: flex;
  align-items: center;
  gap: 9px;
  padding: 12px 16px;
  background: var(--danger-light);
  border: 1px solid #fca5a5;
  border-radius: 8px;
  color: #b91c1c;
  font-size: 13px;
  font-weight: 500;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
.spin {
  animation: spin 0.8s linear infinite;
}

/* Slide transition */
.sig-slide-enter-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  overflow: hidden;
}
.sig-slide-leave-active {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  overflow: hidden;
}
.sig-slide-enter-from {
  opacity: 0;
  max-height: 0;
  transform: translateY(-8px);
}
.sig-slide-enter-to {
  opacity: 1;
  max-height: 320px;
  transform: translateY(0);
}
.sig-slide-leave-from {
  opacity: 1;
  max-height: 320px;
}
.sig-slide-leave-to {
  opacity: 0;
  max-height: 0;
}
.pdf-frame-wrap {
  border: 1px solid var(--border);
  border-radius: 10px;
  overflow: hidden;
  flex-shrink: 0;
  height: 350px;
  position: relative;   /* ← needed for overlay */
}

.pdf-frame {
  width: 100%;
  height: 100%;
  display: block;
  
}

/* Sits on top of iframe — blocks right-click and toolbar */
.pdf-overlay {
 position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 40px;   /* covers only the toolbar area */
  z-index: 10;
  background: transparent;
  cursor: default;
}
.pdf-loader {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 10px;
 
  color: var(--accent);
  font-size: 13.5px;
  font-weight: 500;
  border-radius: 10px;
  z-index: 5;
}

@keyframes spin { to { transform: rotate(360deg); } }
.spin { animation: spin .8s linear infinite; }
</style>
