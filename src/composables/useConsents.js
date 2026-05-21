import { ref } from 'vue'
import { CONSENT_DEFINITIONS } from '../data/clients.js'

export function useConsents() {
  function freshConsents() {
    return CONSENT_DEFINITIONS.map(d => ({ ...d, signed: false }))
  }

  const consents = ref(freshConsents())

  function resetConsents() {
    consents.value = freshConsents()
  }

  function signConsent(id) {
    const c = consents.value.find(c => c.id === id)
    if (c) c.signed = true
  }

  return { consents, resetConsents, signConsent }
}
