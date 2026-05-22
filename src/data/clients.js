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
  pdfUrl:'https://vcarecoe.s3.ap-south-1.amazonaws.com/consents/general_consent.pdf'
  },
  {
    id: 'medical',
    label: 'Medical Consent',
    description: 'Consent for clinical procedures, investigations and prescriptions.',
    pdfUrl:'https://vcarecoe.s3.ap-south-1.amazonaws.com/consents/medical_history.pdf'
  },
  {
    id: 'diagnosis',
    label: 'Diagnosis Consent',
    description: 'Consent for sharing diagnosis reports and clinical notes.',
   pdfUrl:'https://vcarecoe.s3.ap-south-1.amazonaws.com/consents/diagnosis.pdf'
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
