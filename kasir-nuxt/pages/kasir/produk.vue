<template>
  <div class="ml-64 min-h-screen bg-gray-50 flex">
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- HEADER NAVBAR -->
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
        <div>
          <h1 class="text-xl font-semibold text-gray-900">Produk</h1>
          <p class="text-xs text-gray-500 mt-0.5">Kelola produk</p>
        </div>
        <div class="flex items-center gap-4">
          <div class="text-right">
            <p class="text-xs font-medium text-gray-900">{{ currentDate }}</p>
            <p class="text-[11px] text-gray-500">{{ currentTime }}</p>
          </div>
        </div>
      </header>

      <main class="flex-1 overflow-y-auto pb-8">
        <!-- ACTION BAR -->
        <section class="px-8 pt-4 pb-6">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="relative">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                  type="text"
                  v-model="searchQuery"
                  placeholder="Cari produk..."
                  class="w-72 pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-400 shadow-sm bg-white text-gray-900 outline-none text-sm placeholder-gray-400"
                />
              </div>
              <select
                v-model="filterKategori"
                class="px-4 py-2.5 border border-gray-200 rounded-lg bg-white text-gray-900 outline-none text-sm"
              >
                <option value="">Semua Kategori</option>
                <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">
                  {{ kat.kategori }}
                </option>
              </select>
            </div>
            <button
              @click="openModal()"
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold text-sm hover:bg-blue-700 transition-all shadow-sm"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              <span>Tambah Produk</span>
            </button>
          </div>
        </section>

        <!-- Loading -->
        <div v-if="loading" class="px-8 py-20 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-2xl mb-4 mx-auto">
            <svg class="animate-spin w-8 h-8 text-blue-500" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <p class="text-sm text-gray-600 font-medium">Memuat data produk...</p>
        </div>

        <!-- Empty states -->
        <div v-else-if="filteredProduks.length === 0 && !searchQuery && !filterKategori" class="px-8 py-20 text-center">
          <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 rounded-2xl mb-6 mx-auto">
            <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Produk</h3>
          <p class="text-sm text-gray-500 mb-8 max-w-md mx-auto">
            Mulai dengan menambahkan produk pertama anda
          </p>
          <button
            @click="openModal()"
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm text-sm"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            <span>Tambah Produk</span>
          </button>
        </div>

        <div v-else-if="filteredProduks.length === 0 && (searchQuery || filterKategori)" class="px-8 py-20 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-50 rounded-2xl mb-4 mx-auto">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak Ada Hasil</h3>
          <p class="text-sm text-gray-500">
            {{
              filterKategori
                ? "Belum ada produk di kategori ini"
                : `Tidak ditemukan produk dengan kata kunci "${searchQuery}"`
            }}
          </p>
        </div>

        <!-- Grid produk -->
        <div v-else class="px-8">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            <div
              v-for="produk in filteredProduks"
              :key="produk.id"
              class="group bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-lg hover:border-blue-300 transition-all duration-300 overflow-hidden"
            >
              <div class="relative h-40 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center overflow-hidden">
                <img
                  v-if="produk.gambar"
                  :src="produk.gambar"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  alt=""
                />
                <div v-else class="w-full h-full flex items-center justify-center p-8">
                  <svg class="w-16 h-16 text-blue-300 group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                  </svg>
                </div>
              </div>
              <div class="p-6 pb-8">
                <h3 class="font-semibold text-base text-gray-900 mb-2 truncate">{{ produk.nama_produk }}</h3>
                <p class="text-sm text-gray-500 mb-4">{{ produk.kategori_nama }}</p>
                <div class="flex justify-between items-center mb-3">
                  <span class="text-lg font-bold text-gray-900">Rp {{ formatRupiah(produk.harga_jual || produk.harga) }}</span>
                  <span class="text-sm text-gray-600">Stok: {{ produk.stok }}</span>
                </div>
                <div class="text-[11px] mb-4">
                  <span
                    v-if="!produk.stok || parseInt(produk.stok) === 0"
                    class="inline-block px-2 py-0.5 rounded-full bg-red-50 text-red-700 font-medium"
                  >
                    Stok Habis
                  </span>
                  <span
                    v-else-if="produk.estimasi === '7_hari_kerja'"
                    class="inline-block px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700"
                  >
                    Pre Order
                  </span>
                  <span v-else class="inline-block px-2 py-0.5 rounded-full bg-green-50 text-green-700">
                    Tersedia
                  </span>
                </div>
                <div class="flex gap-2">
                  <button
                    @click="openModal(produk)"
                    class="flex-1 flex items-center justify-center gap-2 p-2.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-all group/edit text-xs font-medium"
                  >
                    <svg class="w-3.5 h-3.5 group-hover/edit:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.5H3v-3.572L16.732 3.732z" />
                    </svg>
                    <span>Edit</span>
                  </button>
                  <button
                    @click="confirmDelete(produk)"
                    :disabled="produk.stok && parseInt(produk.stok) > 0"
                    class="flex-1 flex items-center justify-center gap-2 p-2.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-all group/delete text-xs font-medium disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed"
                  >
                    <svg class="w-3.5 h-3.5 group-hover/delete:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Hapus</span>
                  </button>
                  <button
                    @click="openBarcodeModal(produk)"
                    class="flex-1 flex items-center justify-center gap-2 p-2.5 bg-emerald-50 text-emerald-700 rounded-lg hover:bg-emerald-100 transition-all text-xs font-medium"
                  >
                    <span>Barcode</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <!-- Modal Form -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
          <!-- MODAL HEADER -->
          <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5 flex-shrink-0">
            <h3 class="text-lg font-semibold text-white">
              {{ editMode ? "Edit Produk" : "Tambah Produk" }}
            </h3>
          </div>
          <!-- MODAL BODY -->
          <div class="flex-1 overflow-y-auto p-6 space-y-6">
            <!-- Gambar -->
            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-3">Gambar Produk</label>
              <div v-if="imagePreview" class="relative mb-4">
                <img :src="imagePreview" class="w-full h-48 object-cover rounded-lg border-2 border-blue-200 shadow-sm" alt="Preview" />
                <button
                  type="button"
                  @click="removeImage"
                  class="absolute -top-2 -right-2 bg-red-500 text-white p-1.5 rounded-lg hover:bg-red-600 transition-all shadow-lg border-2 border-white"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <div class="flex items-center justify-center w-full">
                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-blue-200 rounded-lg cursor-pointer bg-blue-50 hover:bg-blue-50/80 transition-all group">
                  <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                    <svg class="w-10 h-10 mb-3 text-blue-500 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <p class="mb-1 text-sm text-gray-700 font-medium">
                      <span class="font-semibold">Click to upload</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-500">PNG, JPG, JPEG (MAX. 2MB)</p>
                  </div>
                  <input type="file" class="hidden" accept="image/*" @change="handleImageUpload" ref="fileInput" />
                </label>
              </div>
            </div>
            <!-- Nama -->
            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Produk</label>
              <input
                v-model="formProduk.nama_produk"
                type="text"
                placeholder="Contoh: Nasi Goreng"
                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-400 focus:ring-2 focus:ring-blue-100/50 transition-all text-gray-900 bg-white text-sm shadow-sm"
                required
              />
            </div>
            <!-- Kategori -->
            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">Kategori</label>
              <select
                v-model="formProduk.fid_kategori"
                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-400 focus:ring-2 focus:ring-blue-100/50 transition-all text-gray-900 bg-white text-sm shadow-sm"
                required
              >
                <option value="">Pilih Kategori</option>
                <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">{{ kat.kategori }}</option>
              </select>
            </div>
            <!-- Harga & Stok -->
            <div class="grid grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Harga</label>
                <input
                  v-model="formProduk.harga_jual"
                  type="number"
                  placeholder="0"
                  class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-400 focus:ring-2 focus:ring-blue-100/50 transition-all text-gray-900 bg-white text-sm shadow-sm"
                  required
                />
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Stok</label>
                <input
                  v-model="formProduk.stok"
                  type="number"
                  placeholder="0"
                  class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-400 focus:ring-2 focus:ring-blue-100/50 transition-all text-gray-900 bg-white text-sm shadow-sm"
                  required
                />
              </div>
            </div>
            <!-- Ketersediaan & Estimasi -->
            <div>
              <label class="block text-sm font-semibold text-gray-900 mb-2">Estimasi</label>
              <select
                v-model="formProduk.estimasi"
                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-400 focus:ring-2 focus:ring-blue-100/50 transition-all text-gray-900 bg-white text-sm shadow-sm"
              >
                <option value="langsung_ambil">Tersedia</option>
                <option value="7_hari_kerja">PO (Selesai max 7 hari kerja)</option>
              </select>
            </div>
          </div>
          <!-- MODAL FOOTER -->
          <div class="px-6 py-5 bg-gray-50 border-t border-gray-100 flex gap-3">
            <button
              type="button"
              @click="closeModal"
              class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-all text-sm shadow-sm"
            >
              Batal
            </button>
            <button
              @click="saveProduk"
              :disabled="saving"
              class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all shadow-sm text-sm disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
            >
              <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>{{ saving ? "Menyimpan..." : editMode ? "Update" : "Simpan" }}</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Modal Delete -->
      <div v-if="showDeleteModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-red-50 rounded-2xl mb-6 mx-auto">
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
          <h3 class="text-lg font-semibold text-gray-900 mb-3">Konfirmasi Hapus</h3>
          <p class="text-sm text-gray-600 mb-8 leading-relaxed">
            Apakah Anda yakin ingin menghapus produk
            <span class="font-semibold text-gray-900 block mt-1">{{ deleteTarget?.nama_produk }}</span>
            ? Aksi ini tidak dapat dibatalkan.
          </p>
          <div class="flex gap-3">
            <button
              @click="showDeleteModal = false"
              class="flex-1 px-6 py-3 bg-gray-50 text-gray-700 rounded-lg font-semibold hover:bg-gray-100 transition-all text-sm shadow-sm"
            >
              Batal
            </button>
            <button
              @click="handleDelete"
              :disabled="deleting"
              class="flex-1 px-6 py-3 bg-red-500 text-white rounded-lg font-semibold hover:bg-red-600 transition-all shadow-sm text-sm disabled:opacity-50 flex items-center justify-center gap-2"
            >
              <svg v-if="deleting" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>{{ deleting ? "Menghapus..." : "Ya, Hapus" }}</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Modal Barcode -->
      <div v-if="showBarcodeModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8 text-center">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Barcode Produk</h3>
          <p class="text-sm text-gray-600 mb-4">{{ barcodeTarget?.nama_produk }} (ID: {{ barcodeTarget?.id }})</p>
          <canvas ref="barcodeCanvas" class="mx-auto mb-4"></canvas>
          <p class="text-xs text-gray-500 mb-6">{{ barcodeTarget?.barcode }}</p>
          <div class="flex gap-3">
            <button
              @click="showBarcodeModal = false"
              class="flex-1 px-4 py-2.5 bg-gray-50 text-gray-700 rounded-lg font-semibold hover:bg-gray-100 transition-all text-sm"
            >
              Tutup
            </button>
            <button
              @click="printBarcode"
              class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all text-sm"
            >
              Print
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>


<script setup>
definePageMeta({ layout: "kasir" });
import axios from "axios";
import { ref, computed, onMounted, nextTick } from "vue";
import { useRouter, useRoute } from "vue-router";

const config = useRuntimeConfig();
const router = useRouter();
const route = useRoute();

const produks = ref([]);
const kategoris = ref([]);
const admin = ref(null);
const showModal = ref(false);
const showDeleteModal = ref(false);
const deleteTarget = ref(null);
const editMode = ref(false);
const formProduk = ref({
  id: null,
  nama_produk: "",
  fid_kategori: "",
  harga_jual: "",
  stok: "",
  ketersediaan: "tersedia",
  estimasi: "langsung_ambil",
});
const loading = ref(true);
const saving = ref(false);
const deleting = ref(false);
const searchQuery = ref("");
const filterKategori = ref("");
const currentDate = ref("");
const currentTime = ref("");
const imageFile = ref(null);
const imagePreview = ref(null);
const fileInput = ref(null);

// BARCODE state
const showBarcodeModal = ref(false);
const barcodeTarget = ref(null);
const barcodeCanvas = ref(null);

function isEmpty(val) {
  return val === "" || val === null || val === undefined;
}

const filteredProduks = computed(() => {
  let filtered = produks.value;
  if (searchQuery.value) {
    filtered = filtered.filter((p) =>
      (p.nama_produk || "")
        .toLowerCase()
        .includes(searchQuery.value.toLowerCase())
    );
  }
  if (filterKategori.value) {
    filtered = filtered.filter((p) => p.fid_kategori == filterKategori.value);
  }
  return filtered;
});

const updateDateTime = () => {
  const now = new Date();
  currentDate.value = now.toLocaleDateString("id-ID", {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  });
  currentTime.value = now.toLocaleTimeString("id-ID");
};

const fetchKategoris = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/kategori`);
    kategoris.value = data;
  } catch (error) {
    console.error("Error fetching kategoris:", error);
  }
};

const fetchProduks = async () => {
  loading.value = true;
  try {
    const { data } = await axios.get(`${config.public.apiBase}/produk`);
    produks.value = data;
  } catch (error) {
    console.error("Error fetching produks:", error);
    alert("Gagal memuat data produk");
  } finally {
    loading.value = false;
  }
};

const handleImageUpload = (event) => {
  const file = event.target.files[0];
  if (!file) return;
  if (!file.type.startsWith("image/")) {
    alert("File harus berupa gambar!");
    return;
  }
  if (file.size > 2 * 1024 * 1024) {
    alert("Ukuran gambar maksimal 2MB!");
    return;
  }
  imageFile.value = file;
  const reader = new FileReader();
  reader.onload = (e) => {
    imagePreview.value = e.target.result;
  };
  reader.readAsDataURL(file);
};

const removeImage = () => {
  imageFile.value = null;
  imagePreview.value = null;
  if (fileInput.value) fileInput.value.value = "";
};

const openModal = (produk = null) => {
  if (produk) {
    formProduk.value = {
      id: produk.id,
      nama_produk: produk.nama_produk || "",
      fid_kategori: produk.fid_kategori || produk.kategori_id || "",
      harga_jual: produk.harga_jual || produk.harga || "",
      stok: produk.stok != null ? produk.stok : "",
      ketersediaan: produk.ketersediaan || "tersedia",
      estimasi: produk.estimasi || "langsung_ambil",
    };
    editMode.value = true;
    imagePreview.value = produk.gambar || null;
    imageFile.value = null;
  } else {
    formProduk.value = {
      id: null,
      nama_produk: "",
      fid_kategori: "",
      harga_jual: "",
      stok: "",
      ketersediaan: "tersedia",
      estimasi: "langsung_ambil",
    };
    editMode.value = false;
    imagePreview.value = null;
    imageFile.value = null;
  }
  showModal.value = true;
};

const isNamaProdukDuplikat = (namaBaru, idSedangEdit = null) => {
  const namaTrim = (namaBaru || "").trim().toLowerCase();
  if (!namaTrim) return false;
  return produks.value.some((p) => {
    const namaLama = (p.nama_produk || "").trim().toLowerCase();
    if (idSedangEdit && p.id === idSedangEdit) return false;
    return namaLama === namaTrim;
  });
};

const saveProduk = async () => {
  saving.value = true;
  try {
    if (
      !formProduk.value.nama_produk.trim() ||
      isEmpty(formProduk.value.fid_kategori) ||
      isEmpty(formProduk.value.harga_jual) ||
      isEmpty(formProduk.value.stok)
    ) {
      alert("Semua field wajib diisi!");
      saving.value = false;
      return;
    }

    const namaBaru = formProduk.value.nama_produk;
    const idEdit = editMode.value ? formProduk.value.id : null;
    if (isNamaProdukDuplikat(namaBaru, idEdit)) {
      alert("Nama produk sudah ada di sistem. Gunakan nama lain.");
      saving.value = false;
      return;
    }

    const stok = parseInt(formProduk.value.stok) || 0;
    formProduk.value.ketersediaan = stok > 0 ? "tersedia" : "tidaktersedia";

    const formData = new FormData();
    formData.append("nama_produk", formProduk.value.nama_produk);
    formData.append("fid_kategori", formProduk.value.fid_kategori);
    formData.append("stok", formProduk.value.stok);
    formData.append("harga_jual", formProduk.value.harga_jual);
    formData.append("ketersediaan", formProduk.value.ketersediaan);
    formData.append("estimasi", formProduk.value.estimasi);
    if (imageFile.value) {
      formData.append("gambar", imageFile.value);
    }

    if (editMode.value && formProduk.value.id) {
      await axios.post(
        `${config.public.apiBase}/produk/${formProduk.value.id}?_method=PUT`,
        formData,
        { headers: { "Content-Type": "multipart/form-data" } }
      );
    } else {
      await axios.post(`${config.public.apiBase}/produk`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
    }
    closeModal();
    fetchProduks();
  } catch (error) {
    let msg = "Gagal menyimpan produk. ";
    if (error.response?.status === 422) {
      const errs = error.response?.data?.errors;
      if (errs)
        msg += Object.values(errs)
          .map((arr) => arr.join(", "))
          .join(" ");
    }
    alert(msg);
    console.error("Error saving produk:", error);
  } finally {
    saving.value = false;
  }
};

const confirmDelete = (produk) => {
  if (produk.stok && parseInt(produk.stok) > 0) {
    alert(
      `Produk "${produk.nama_produk}" masih tersedia (stok: ${produk.stok}).\nHapus stok dulu atau edit jadi 0 untuk bisa dihapus.`
    );
    return;
  }

  deleteTarget.value = produk;
  showDeleteModal.value = true;
};

const handleDelete = async () => {
  deleting.value = true;
  try {
    await axios.delete(
      `${config.public.apiBase}/produk/${deleteTarget.value.id}`
    );
    showDeleteModal.value = false;
    fetchProduks();
  } catch (error) {
    console.error("Error deleting produk:", error);
    alert("Gagal menghapus produk");
  } finally {
    deleting.value = false;
  }
};

const closeModal = () => {
  showModal.value = false;
  editMode.value = false;
  formProduk.value = {
    id: null,
    nama_produk: "",
    fid_kategori: "",
    harga_jual: "",
    stok: "",
    ketersediaan: "tersedia",
    estimasi: "langsung_ambil",
  };
  imageFile.value = null;
  imagePreview.value = null;
  if (fileInput.value) fileInput.value.value = "";
};

const formatRupiah = (angka) => {
  return new Intl.NumberFormat("id-ID").format(angka);
};

// BARCODE: buka modal dan render barcode dari produk.id / produk.barcode
const openBarcodeModal = (produk) => {
  if (!produk.barcode) {
    alert("Produk ini belum memiliki barcode.");
    return;
  }
  barcodeTarget.value = produk;
  showBarcodeModal.value = true;

  nextTick(() => {
    if (window.JsBarcode && barcodeCanvas.value) {
      JsBarcode(barcodeCanvas.value, produk.barcode, {
        format: "CODE128",
        lineColor: "#000",
        width: 2,
        height: 80,
        displayValue: true,
      });
    }
  });
};

const printBarcode = () => {
  if (!barcodeCanvas.value) return;

  const dataUrl = barcodeCanvas.value.toDataURL("image/png");
  const w = window.open("", "_blank");

  // kalau popup diblokir
  if (!w) {
    alert("Popup diblokir browser. Izinkan popup untuk situs ini dulu.");
    return;
  }

  w.document.write(`
    <html>
      <head>
        <title>Print Barcode</title>
        <style>
          body {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
          }
          img {
            width: 300px;
          }
        </style>
      </head>
      <body>
        <img id="barcodeImg" src="${dataUrl}" />
      </body>
    </html>
  `);

  w.document.close();

  w.onload = () => {
    w.focus();
    w.print();
    w.close();
  };
};

onMounted(() => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData) {
    router.push("/login");
    return;
  }
  admin.value = JSON.parse(adminData);

  if (route.query.kategori) {
    filterKategori.value = route.query.kategori;
  }

  fetchKategoris();
  fetchProduks();
  updateDateTime();
  setInterval(updateDateTime, 1000);
});
</script>
