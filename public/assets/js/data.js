/**
 * data.js
 * Dummy product data for Aisybina Seragam Sekolah.
 *
 * Struktur data ini dibuat agar mudah diganti dengan hasil response API.
 * Setiap produk memiliki array `images` (bukan single `image`) agar siap
 * mendukung image slider/carousel dan gallery pada halaman detail.
 */

const products = [
  {
    id: 1,
    name: "Seragam SD Putih Merah",
    category: "Seragam SD",
    category_slug: "seragam-sd",
    price: 125000,
    description:
      "Seragam sekolah dasar dengan bahan katun combed yang nyaman dan adem, cocok untuk penggunaan sehari-hari di sekolah.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SD+Putih+Merah+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SD+Putih+Merah+2",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SD+Putih+Merah+3",
    ],
    created_at: "2026-09-01",
  },
  {
    id: 2,
    name: "Seragam SD Batik",
    category: "Seragam SD",
    category_slug: "seragam-sd",
    price: 135000,
    description:
      "Seragam batik untuk siswa SD dengan motif khas dan jahitan rapi, digunakan untuk kegiatan sekolah tertentu.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SD+Batik+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SD+Batik+2",
    ],
    created_at: "2026-08-20",
  },
  {
    id: 3,
    name: "Seragam SMP Putih Biru",
    category: "Seragam SMP",
    category_slug: "seragam-smp",
    price: 140000,
    description:
      "Seragam identitas SMP dengan kombinasi putih biru, bahan tidak mudah kusut dan nyaman dipakai seharian.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMP+Putih+Biru+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMP+Putih+Biru+2",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMP+Putih+Biru+3",
    ],
    created_at: "2026-09-05",
  },
  {
    id: 4,
    name: "Seragam SMP Batik",
    category: "Seragam SMP",
    category_slug: "seragam-smp",
    price: 145000,
    description:
      "Seragam batik siswa SMP dengan bahan halus dan motif standar sekolah, cocok untuk kegiatan formal sekolah.",
    images: ["https://placehold.co/700x525/eef1f4/1b3a5c?text=SMP+Batik+1"],
    created_at: "2026-07-15",
  },
  {
    id: 5,
    name: "Seragam SMA Putih Abu",
    category: "Seragam SMA",
    category_slug: "seragam-sma",
    price: 150000,
    description:
      "Seragam identitas SMA putih abu dengan potongan standar, bahan adem dan tahan lama untuk penggunaan harian.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMA+Putih+Abu+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMA+Putih+Abu+2",
    ],
    created_at: "2026-09-10",
  },
  {
    id: 6,
    name: "Seragam SMA Batik",
    category: "Seragam SMA",
    category_slug: "seragam-sma",
    price: 155000,
    description:
      "Seragam batik siswa SMA dengan motif khas sekolah, nyaman dipakai untuk kegiatan formal maupun harian.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMA+Batik+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMA+Batik+2",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=SMA+Batik+3",
    ],
    created_at: "2026-06-28",
  },
  {
    id: 7,
    name: "Gamis Sekolah Anak Perempuan",
    category: "Seragam Muslim",
    category_slug: "seragam-muslim",
    price: 160000,
    description:
      "Gamis seragam sekolah untuk siswi muslimah, bahan lembut dan tidak menerawang, cocok untuk kegiatan belajar sehari-hari.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Gamis+Sekolah+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Gamis+Sekolah+2",
    ],
    created_at: "2026-08-02",
  },
  {
    id: 8,
    name: "Jilbab Seragam Sekolah",
    category: "Seragam Muslim",
    category_slug: "seragam-muslim",
    price: 45000,
    description:
      "Jilbab segiempat bahan katun paris untuk kelengkapan seragam sekolah, tersedia mengikuti warna identitas sekolah.",
    images: ["https://placehold.co/700x525/eef1f4/1b3a5c?text=Jilbab+Sekolah+1"],
    created_at: "2026-09-12",
  },
  {
    id: 9,
    name: "Koko Sekolah Anak Laki-laki",
    category: "Seragam Muslim",
    category_slug: "seragam-muslim",
    price: 150000,
    description:
      "Baju koko seragam sekolah dengan bahan adem dan jahitan rapi, cocok untuk kegiatan keagamaan di sekolah.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Koko+Sekolah+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Koko+Sekolah+2",
    ],
    created_at: "2026-05-18",
  },
  {
    id: 10,
    name: "Seragam Pramuka Lengkap",
    category: "Seragam Pramuka",
    category_slug: "seragam-pramuka",
    price: 165000,
    description:
      "Seragam pramuka lengkap dengan atribut standar, bahan tebal dan kuat untuk kegiatan lapangan.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Pramuka+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Pramuka+2",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Pramuka+3",
    ],
    created_at: "2026-09-15",
  },
  {
    id: 11,
    name: "Topi Pramuka",
    category: "Seragam Pramuka",
    category_slug: "seragam-pramuka",
    price: 35000,
    description:
      "Topi pramuka standar sekolah dengan bahan kanvas yang kokoh dan nyaman digunakan saat kegiatan luar ruangan.",
    images: ["https://placehold.co/700x525/eef1f4/1b3a5c?text=Topi+Pramuka+1"],
    created_at: "2026-04-22",
  },
  {
    id: 12,
    name: "Seragam Olahraga Sekolah",
    category: "Seragam Olahraga",
    category_slug: "seragam-olahraga",
    price: 110000,
    description:
      "Seragam olahraga dengan bahan dry-fit yang menyerap keringat, nyaman digunakan untuk kegiatan fisik di sekolah.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Olahraga+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Olahraga+2",
    ],
    created_at: "2026-09-08",
  },
  {
    id: 13,
    name: "Training Pack Sekolah",
    category: "Seragam Olahraga",
    category_slug: "seragam-olahraga",
    price: 175000,
    description:
      "Training pack lengkap atasan dan bawahan untuk kegiatan olahraga sekolah, bahan ringan dan fleksibel.",
    images: [
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Training+Pack+1",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Training+Pack+2",
      "https://placehold.co/700x525/eef1f4/1b3a5c?text=Training+Pack+3",
    ],
    created_at: "2026-03-11",
  },
  {
    id: 14,
    name: "Kaos Kaki Sekolah",
    category: "Seragam SD",
    category_slug: "seragam-sd",
    price: 20000,
    description:
      "Kaos kaki sekolah bahan katun dengan daya serap baik, tersedia dalam warna sesuai identitas sekolah.",
    images: ["https://placehold.co/700x525/eef1f4/1b3a5c?text=Kaos+Kaki+1"],
    created_at: "2026-02-10",
  },
];

/**
 * loadProducts()
 * Untuk saat ini mengembalikan dummy data secara langsung.
 * Ketika API sudah tersedia, cukup ganti isi function ini menjadi:
 *
 *   async function loadProducts() {
 *     const response = await fetch('/api/products');
 *     return await response.json();
 *   }
 *
 * Semua kode UI (app.js, detail.js) tidak boleh mengakses array `products`
 * secara langsung — selalu melalui loadProducts() agar mudah diganti API.
 */
function loadProducts() {
  return Promise.resolve(products);
}

/**
 * Daftar kategori untuk filter. Dipisahkan agar mudah diganti
 * menjadi hasil dari endpoint /api/categories jika diperlukan.
 */
const categories = [
  { label: "Semua Kategori", slug: "all" },
  { label: "Seragam SD", slug: "seragam-sd" },
  { label: "Seragam SMP", slug: "seragam-smp" },
  { label: "Seragam SMA", slug: "seragam-sma" },
  { label: "Seragam Muslim", slug: "seragam-muslim" },
  { label: "Seragam Pramuka", slug: "seragam-pramuka" },
  { label: "Seragam Olahraga", slug: "seragam-olahraga" },
];

function loadCategories() {
  return Promise.resolve(categories);
}
