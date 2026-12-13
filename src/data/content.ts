export const features = [
  {
    icon: 'file',
    title: 'Rekam Medis Elektronik',
    desc: 'Pemeriksaan poliklinik & rawat inap, SOAP, diagnosis ICD-10, tindakan, hingga gabung RME pasien — sesuai standar Permenkes.',
  },
  {
    icon: 'shield',
    title: 'Bridging BPJS & SATUSEHAT',
    desc: 'Integrasi BPJS Kesehatan (PCare, Antrean Online, Applicare), SATUSEHAT Kemenkes, dan Dinas Kesehatan wilayah dengan monitoring real-time.',
  },
  {
    icon: 'pill',
    title: 'Farmasi & Stok Obat',
    desc: 'Master obat & BMHP, permintaan resep elektronik, margin farmasi, peringatan obat kedaluwarsa, dan pemakaian obat per pasien.',
  },
  {
    icon: 'users',
    title: 'Pendaftaran & Antrean',
    desc: 'Registrasi pasien baru/lama, poliklinik & rawat inap, mesin ambil antrean, serta layar display antrean admisi dan farmasi.',
  },
  {
    icon: 'flask',
    title: 'Laboratorium',
    desc: 'Permintaan pemeriksaan lab langsung dari dokter, input hasil, dan riwayat hasil tersimpan di rekam medis pasien.',
  },
  {
    icon: 'wallet',
    title: 'Kasir & Tarif',
    desc: 'Pengaturan tarif per layanan dan jenis bayar, penerimaan pembayaran pasien umum/BPJS/asuransi, serta laporan kasir harian.',
  },
  {
    icon: 'briefcase',
    title: 'HRD & Penggajian',
    desc: 'Data pegawai, jadwal shift, absensi sidik jari, pengajuan cuti & izin, hingga penggajian dalam satu modul.',
  },
  {
    icon: 'pen',
    title: 'Tanda Tangan Digital',
    desc: 'eKYC & TTE untuk surat keterangan, resume medis, dan dokumen klinik lain — sah, aman, dan tanpa kertas.',
  },
  {
    icon: 'chart',
    title: 'Laporan & Monitoring',
    desc: 'Laporan kunjungan, diagnosis, tindakan, resep, stok, kasir, monitoring Dinkes, hingga log aktivitas pengguna.',
  },
];

export const workflow = [
  { step: '01', title: 'Pendaftaran', desc: 'Pasien datang atau daftar via Mobile JKN, ambil nomor antrean, data otomatis tervalidasi BPJS.' },
  { step: '02', title: 'Pemeriksaan', desc: 'Dokter & nakes mengisi RME, diagnosis ICD-10, tindakan, resep, dan permintaan lab dari satu layar.' },
  { step: '03', title: 'Farmasi & Lab', desc: 'Resep dan permintaan lab masuk otomatis. Stok obat berkurang real-time, hasil lab tersimpan di RME.' },
  { step: '04', title: 'Kasir & Pulang', desc: 'Tagihan terhitung otomatis sesuai tarif & jenis bayar. Data kunjungan terkirim ke SATUSEHAT.' },
];

export const modules = [
  {
    id: 'admisi',
    label: 'Admisi',
    title: 'Pendaftaran cepat, antrean tertib',
    points: ['Registrasi pasien baru & lama', 'Pendaftaran poliklinik & rawat inap', 'Antrean Online Mobile JKN', 'Mesin ambil antrean & display TV', 'Status pulang rawat inap', 'Pembuatan surat keterangan'],
  },
  {
    id: 'dokter',
    label: 'Dokter',
    title: 'RME lengkap dalam satu layar',
    points: ['Pemeriksaan poliklinik & rawat inap', 'SOAP, diagnosis ICD-10 & ICD-9 CM', 'Resep elektronik ke farmasi', 'Permintaan pemeriksaan lab', 'Riwayat kunjungan pasien', 'Tanda tangan digital dokumen'],
  },
  {
    id: 'farmasi',
    label: 'Farmasi',
    title: 'Stok terkendali, resep tanpa salah baca',
    points: ['Master obat & BMHP', 'Permintaan resep real-time', 'Peringatan obat kedaluwarsa', 'Pemakaian obat per pasien', 'Pengaturan margin harga', 'Display antrean farmasi'],
  },
  {
    id: 'manajemen',
    label: 'Manajemen',
    title: 'Keputusan berbasis data',
    points: ['Dashboard kunjungan & pendapatan', 'Laporan diagnosis, tindakan & resep', 'Monitoring SATUSEHAT & Dinkes', 'Kontrak kerja sama', 'HRD, absensi & penggajian', 'Log aktivitas & audit pengguna'],
  },
];

export const integrationGroups = [
  {
    name: 'BPJS Kesehatan',
    desc: 'Bridging layanan JKN',
    icon: 'shield',
    color: 'blue',
    items: [
      { name: 'PCare', desc: 'Pendaftaran, pelayanan, diagnosis & tindakan FKTP' },
      { name: 'Antrean Online', desc: 'Antrean FKTP terhubung Mobile JKN' },
      { name: 'Applicare', desc: 'Informasi ketersediaan tempat tidur' },
    ],
  },
  {
    name: 'SATUSEHAT',
    desc: 'Kementerian Kesehatan RI',
    icon: 'file',
    color: 'pink',
    items: [
      { name: '19 Resource RME', desc: 'Terkirim di environment production' },
      { name: 'Mapping IHS', desc: 'Dokter & pasien terpetakan otomatis' },
      { name: 'Monitoring SATUSEHAT', desc: 'Status pengiriman data real-time' },
    ],
  },
  {
    name: 'Dinas Kesehatan Wilayah',
    desc: 'Dinkes kabupaten/kota',
    icon: 'chart',
    color: 'blue',
    items: [
      { name: 'Pelaporan Kunjungan', desc: 'Data kunjungan & diagnosis terkirim ke Dinkes' },
      { name: 'Monitoring Dinkes', desc: 'Pantau status pengiriman dari satu halaman' },
    ],
  },
];

export const integrations = [
  { name: 'eKYC & TTE', desc: 'Tanda tangan elektronik', icon: 'pen' },
  { name: 'Sidik Jari', desc: 'Absensi pegawai', icon: 'briefcase' },
];

export const faqs = [
  { q: 'Apakah Medisafe cocok untuk klinik pratama maupun utama?', a: 'Ya. Medisafe mendukung poliklinik rawat jalan hingga rawat inap, sehingga bisa dipakai klinik pratama, klinik utama, maupun praktik dokter bersama.' },
  { q: 'Apakah sudah terintegrasi dengan BPJS, SATUSEHAT, dan Dinkes?', a: 'Sudah. Medisafe terhubung dengan BPJS Kesehatan (PCare, Antrean Online/Mobile JKN, dan Applicare), SATUSEHAT Kemenkes, serta Dinas Kesehatan wilayah, lengkap dengan halaman monitoring status pengiriman data.' },
  { q: 'Perlu install aplikasi atau server sendiri?', a: 'Tidak. Medisafe berbasis cloud dan bisa diakses dari browser di komputer, laptop, maupun tablet. Data dicadangkan secara berkala.' },
  { q: 'Bagaimana dengan migrasi data pasien lama?', a: 'Tim kami membantu impor data pasien dan master obat dari sistem lama atau Excel, serta mendampingi pelatihan staf hingga klinik siap go-live.' },
  { q: 'Apakah data pasien aman?', a: 'Akses dibatasi per peran pengguna (admin, admisi, dokter, farmasi, kasir), setiap aktivitas tercatat di log, dan koneksi terenkripsi.' },
];

// Sumber: https://satusehat.kemkes.go.id/platform/system-rme-list/1260
// "Rincian Kiriman Resource SATUSEHAT" — Environment Production
export const satusehatUrl = 'https://satusehat.kemkes.go.id/platform/system-rme-list/1260';
export const satusehatResources = [
  { name: 'Kunjungan Pasien', fhir: 'Encounter' },
  { name: 'Kondisi / Diagnosis', fhir: 'Condition' },
  { name: 'Observasi', fhir: 'Observation' },
  { name: 'Tindakan', fhir: 'Procedure' },
  { name: 'Resume Diet', fhir: 'Composition' },
  { name: 'Imunisasi', fhir: 'Immunization' },
  { name: 'Resep Obat', fhir: 'MedicationRequest' },
  { name: 'Tebus Obat', fhir: 'MedicationDispense' },
  { name: 'Alergi Intoleran', fhir: 'AllergyIntolerance' },
  { name: 'Radiologi', fhir: 'ImagingStudy' },
  { name: 'Permintaan Pemeriksaan', fhir: 'ServiceRequest' },
  { name: 'Impresi Klinis', fhir: 'ClinicalImpression' },
  { name: 'Spesimen', fhir: 'Specimen' },
  { name: 'Laporan Pemeriksaan', fhir: 'DiagnosticReport' },
  { name: 'Rencana Perawatan', fhir: 'CarePlan' },
  { name: 'Catatan Pengobatan', fhir: 'MedicationStatement' },
  { name: 'Respon Kuesioner', fhir: 'QuestionnaireResponse' },
  { name: 'Data Obat', fhir: 'Medication' },
  { name: 'Episode Perawatan', fhir: 'EpisodeOfCare' },
];

// Fitur dipetakan dari menu app.medisafe.id. Nilai: true = termasuk, false = tidak, string = keterangan.
export const plans = [
  {
    id: 'mandiri',
    name: 'Praktik Mandiri',
    for: 'Untuk dokter praktik perorangan',
    price: 150000,
    period: '/bulan',
    features: [
      '1 akun dokter',
      'Pasien unlimited',
      'Registrasi pasien & poliklinik',
      'Antrean + display antrean',
      'RME poliklinik (SOAP, ICD-10, tindakan)',
      'Resep elektronik',
      'Surat keterangan',
      'Kasir & pengaturan tarif',
      'Integrasi SATUSEHAT',
      'Laporan kunjungan, diagnosis & kasir',
    ],
  },
  {
    id: 'pratama',
    name: 'Klinik Pratama',
    for: 'Untuk klinik pratama rawat jalan & rawat inap',
    price: 500000,
    period: '/bulan',
    featured: true,
    features: [
      'Akun dokter & nakes unlimited',
      'Pasien unlimited',
      'Semua modul Praktik Mandiri',
      'RME rawat inap & manajemen kamar',
      'Laboratorium',
      'Farmasi: stok, expired & display',
      'Integrasi BPJS: PCare, Antrean, Applicare',
      'Monitoring SATUSEHAT & Dinkes',
      'Tanda tangan digital (eKYC & TTE)',
      'Laporan lengkap & log aktivitas',
      'Dukungan teknis 24/7',
    ],
  },
  {
    id: 'utama',
    name: 'Klinik Utama',
    for: 'Untuk klinik utama dengan layanan tindakan',
    price: null,
    period: '',
    highlight: ['RME operasi', 'RME anestesi', 'HRD & penggajian'],
    features: [
      'RME operasi',
      'RME anestesi',
      'HRD & penggajian',
      'Semua modul Klinik Pratama',
      'Akun dokter & nakes unlimited',
      'Pasien unlimited',
      'RME poliklinik & rawat inap',
      'Laboratorium & farmasi',
      'Integrasi BPJS, SATUSEHAT & Dinkes',
      'Dukungan teknis 24/7',
    ],
  },
];

type Cell = boolean | string;
export const comparison: { group: string; rows: { label: string; v: [Cell, Cell, Cell]; soon?: boolean }[] }[] = [
  {
    group: 'Akun & Pengguna',
    rows: [
      { label: 'Akun dokter', v: ['1 akun', 'Unlimited', 'Unlimited'] },
      { label: 'Akun tenaga kesehatan & staf', v: [false, 'Unlimited', 'Unlimited'] },
      { label: 'Data pasien', v: ['Unlimited', 'Unlimited', 'Unlimited'] },
      { label: 'Hak akses per peran', v: [true, true, true] },
    ],
  },
  {
    group: 'Pendaftaran & Antrean',
    rows: [
      { label: 'Registrasi pasien baru & lama', v: [true, true, true] },
      { label: 'Pendaftaran poliklinik', v: [true, true, true] },
      { label: 'Ambil antrean & display antrean', v: [true, true, true] },
      { label: 'Pendaftaran rawat inap & kamar', v: [false, true, true] },
      { label: 'Status pulang rawat inap', v: [false, true, true] },
    ],
  },
  {
    group: 'Rekam Medis Elektronik',
    rows: [
      { label: 'RME poliklinik (SOAP, ICD-10, tindakan)', v: [true, true, true] },
      { label: 'Resep elektronik', v: [true, true, true] },
      { label: 'Surat keterangan & penomoran surat', v: [true, true, true] },
      { label: 'RME rawat inap', v: [false, true, true] },
      { label: 'Gabung RME pasien', v: [false, true, true] },
      { label: 'Tanda tangan digital (eKYC & TTE)', v: [false, true, true] },
      { label: 'RME operasi', v: [false, false, true] },
      { label: 'RME anestesi', v: [false, false, true] },
    ],
  },
  {
    group: 'Penunjang',
    rows: [
      { label: 'Permintaan & hasil laboratorium', v: [false, true, true] },
      { label: 'Master obat & BMHP, stok farmasi', v: [false, true, true] },
      { label: 'Permintaan resep & display farmasi', v: [false, true, true] },
      { label: 'Obat expired & pemakaian obat pasien', v: [false, true, true] },
      { label: 'Pengaturan margin farmasi', v: [false, true, true] },
    ],
  },
  {
    group: 'Kasir & Keuangan',
    rows: [
      { label: 'Kasir / penerimaan pembayaran', v: [true, true, true] },
      { label: 'Pengaturan tarif & jenis bayar', v: [true, true, true] },
      { label: 'Laporan kasir', v: [true, true, true] },
    ],
  },
  {
    group: 'Integrasi',
    rows: [
      { label: 'SATUSEHAT Kemenkes', v: [true, true, true] },
      { label: 'Monitoring SATUSEHAT & mapping IHS', v: [false, true, true] },
      { label: 'BPJS PCare', v: [false, true, true] },
      { label: 'BPJS Antrean Online (Mobile JKN)', v: [false, true, true] },
      { label: 'BPJS Applicare', v: [false, true, true] },
      { label: 'Pelaporan & monitoring Dinkes', v: [false, true, true] },
    ],
  },
  {
    group: 'SDM & Manajemen',
    rows: [
      { label: 'Dashboard klinik', v: [true, true, true] },
      { label: 'Laporan kunjungan & diagnosis ICD-10', v: [true, true, true] },
      { label: 'Laporan tindakan, resep, farmasi & rawat inap', v: [false, true, true] },
      { label: 'Log kunjungan & log aktivitas', v: [false, true, true] },
      { label: 'HRD: pegawai, shift, cuti & penggajian', v: [false, false, true] },
      { label: 'Absensi sidik jari', v: [false, false, true] },
    ],
  },
  {
    group: 'Dukungan',
    rows: [
      { label: 'Dukungan teknis 24/7', v: [false, true, true] },
    ],
  },
];
