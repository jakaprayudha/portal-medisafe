// Ganti nilai di bawah sesuai kontak resmi Medisafe.
export const site = {
  name: 'Medisafe',
  tagline: 'Sistem Informasi Manajemen Klinik',
  appUrl: 'https://app.medisafe.id/',
  whatsapp: '6285361207805',
  email: 'halo@medisafe.id', // TODO: sesuaikan email resmi
};

export const waLink = (text = 'Halo Admin Medisafe, saya ingin tahu lebih lanjut tentang SIM Klinik Medisafe.') =>
  `https://wa.me/${site.whatsapp}?text=${encodeURIComponent(text)}`;
