export const AREA_OPTIONS = [
  'Chennai',
  'Anna Nagar (Chennai)',
  'Saidapet (Chennai)',
  'Nerkundram',
  'Rayapuram',
  'Vanagaram',
  'Adyar',
  'Tambaram',
]

export const CONSENT_DEFINITIONS = [
  {
    id: 'general',
    label: 'General Consent',
    description: 'General terms of treatment, data usage and patient rights.',
    content: `I hereby give consent for VCL Healthcare to provide medical treatment and services as deemed necessary by the attending physician. I understand that all treatment decisions will be made in consultation with me. I authorise the use of my personal and medical information for the purpose of providing healthcare services, billing, and regulatory compliance. I acknowledge that I have been informed about my rights as a patient, including the right to refuse treatment.

This document constitutes a formal agreement between the patient / client and VCL Healthcare. By providing your signature below, you acknowledge that you have read, understood, and agree to all terms described herein.

This consent remains valid unless withdrawn in writing. A copy of this signed consent will be maintained in your medical record.`,
  },
  {
    id: 'medical',
    label: 'Medical Consent',
    description: 'Consent for clinical procedures, investigations and prescriptions.',
    content: `I consent to the performance of medical examinations, diagnostic tests, laboratory investigations, imaging studies, and therapeutic procedures as recommended by the treating physician at VCL Healthcare. I understand the nature and purpose of these procedures and acknowledge that no guarantee of results has been made.

I accept the inherent risks associated with medical care and agree to follow prescribed treatment protocols. I consent to the administration of medications as prescribed by authorised medical personnel.

This document constitutes a formal agreement between the patient / client and VCL Healthcare. A copy of this signed consent will be maintained in your medical record.`,
  },
  {
    id: 'diagnosis',
    label: 'Diagnosis Consent',
    description: 'Consent for sharing diagnosis reports and clinical notes.',
    content: `I authorise VCL Healthcare to share my diagnosis, clinical findings, reports, and medical records with other treating physicians, specialists, or healthcare facilities as required for continuity of care.

I understand that my medical information may be disclosed for the purpose of referrals, insurance claims, or legal requirements as mandated by law. I consent to the electronic storage and retrieval of my health records within the VCL Healthcare information system, in compliance with applicable data protection regulations.

This document constitutes a formal agreement between the patient / client and VCL Healthcare. A copy of this signed consent will be maintained in your medical record.`,
  },
]

export const SAMPLE_CLIENTS = [
  { date: '2026-05-06', code: 'VCLTCHE26270506002', name: 'Pratheeban.v',      mobile: '7826041121', gender: 'female', area: 'Nerkundram' },
  { date: '2026-05-06', code: 'VCLTCHE26270506001', name: 'Jagajothi',          mobile: '9940080040', gender: 'female', area: 'Chennai' },
  { date: '2026-05-05', code: 'VCLTCHE26270505002', name: 'Jovita Livingston',  mobile: '9176666900', gender: 'female', area: 'Anna Nagar (Chennai)' },
  { date: '2026-05-05', code: 'VCLTCHE26270505001', name: 'Ajithkumar',         mobile: '8148403877', gender: 'male',   area: 'Saidapet (Chennai)' },
  { date: '2026-05-03', code: 'VCLTCHE26270503003', name: 'S.reena',            mobile: '9566130614', gender: 'female', area: 'Rayapuram' },
  { date: '2026-05-03', code: 'VCLTCHE26270503002', name: 'Cheril Ann',         mobile: '9384389274', gender: 'female', area: 'Vanagaram' },
]
