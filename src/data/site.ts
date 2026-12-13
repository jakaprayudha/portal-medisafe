// Ganti nilai di bawah sesuai kontak resmi Medisafe.
export const site = {
  name: 'Medisafe',
  tagline: 'Sistem Informasi Manajemen Klinik',
  appUrl: 'https://app.medisafe.id/',
  whatsapp: '6285361207805',
  email: 'halo@medisafe.id', // TODO: sesuaikan email resmi
};

export const waLink = (text = 'Halo Medisafe, saya ingin konsultasi & demo SIM Klinik.') =>
  `https://wa.me/${site.whatsapp}?text=${encodeURIComponent(text)}`;
