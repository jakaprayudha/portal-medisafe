// Snapshot faskes aktif dari app.medisafe.id (menu Data Faskes), diambil 13 Des 2026.
// Hanya nama & logo klinik — data kontrak, PIC, dan kredensial sengaja tidak disimpan.
// Logo ada di public/clients/<slug>.png; klinik tanpa logo tampil dengan inisial.
export interface Client { name: string; logo?: string }
export const clients: Client[] = [
  { name: 'Klinik Amanah' },
  { name: 'Klinik Anugerah' },
  { name: 'Klinik Cahaya 2', logo: '/clients/klinik-cahaya-2.png' },
  { name: 'Klinik Dewina' },
  { name: 'Klinik Dita Husada', logo: '/clients/klinik-dita-husada.png' },
  { name: 'Klinik Hamidah' },
  { name: 'Klinik Hamidah 2' },
  { name: 'Klinik Ira Medical Center', logo: '/clients/klinik-ira-medical-center.png' },
  { name: 'Klinik Mahdalena Pane', logo: '/clients/klinik-mahdalena-pane.png' },
  { name: 'Klinik Pratama Delima', logo: '/clients/klinik-pratama-delima.png' },
  { name: 'Klinik Pratama Hasanah Husada', logo: '/clients/klinik-pratama-hasanah-husada.png' },
  { name: 'Klinik Pratama Kasih Ibu', logo: '/clients/klinik-pratama-kasih-ibu.png' },
  { name: 'Klinik Pratama Lestari' },
  { name: 'Klinik Pratama Madina', logo: '/clients/klinik-pratama-madina.png' },
  { name: 'Klinik Pratama Mayen', logo: '/clients/klinik-pratama-mayen.png' },
  { name: 'Klinik Pratama Mitra Sehat', logo: '/clients/klinik-pratama-mitra-sehat.png' },
  { name: 'Klinik Pratama Nanta', logo: '/clients/klinik-pratama-nanta.png' },
  { name: 'Klinik Pratama Rawat Inap Mars', logo: '/clients/klinik-pratama-rawat-inap-mars.png' },
  { name: 'Klinik Pratama Rizki' },
  { name: 'Klinik Pratama Romana', logo: '/clients/klinik-pratama-romana.png' },
  { name: 'Klinik Pratama Salbiyana', logo: '/clients/klinik-pratama-salbiyana.png' },
  { name: 'Klinik Pratama Sehati Husada', logo: '/clients/klinik-pratama-sehati-husada.png' },
  { name: 'Klinik Pratama Sunartik', logo: '/clients/klinik-pratama-sunartik.png' },
  { name: 'Klinik Pratama Talia', logo: '/clients/klinik-pratama-talia.png' },
  { name: 'Klinik Pratama Tampukasih', logo: '/clients/klinik-pratama-tampukasih.png' },
  { name: 'Klinik Salsabila Sehati', logo: '/clients/klinik-salsabila-sehati.png' },
  { name: 'Klinik Sejati', logo: '/clients/klinik-sejati.png' },
  { name: 'Klinik Siti Rahmah', logo: '/clients/klinik-siti-rahmah.png' },
  { name: 'Klinik Syifa Sukamaju' },
  { name: 'Klinik Tiara Medistra', logo: '/clients/klinik-tiara-medistra.png' },
  { name: 'Klinik Tutun Sehati', logo: '/clients/klinik-tutun-sehati.png' },
];
export const clientArea = 'Kabupaten Deli Serdang, Sumatera Utara';
