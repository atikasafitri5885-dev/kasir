<template>
  <div class="flex h-screen overflow-hidden">
    <!-- SIDEBAR FIXED -->
    <div class="fixed inset-y-0 left-0 w-64">
      <SidebarKasir :admin="admin" />
    </div>

    <!-- AREA KANAN (SCROLLABLE) -->
    <div class="ml-64 flex-1 flex flex-col min-h-0 bg-gray-50">
      <!-- HEADER NAVBAR -->
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0">
        <div>
          <h1 class="text-xl font-semibold text-gray-900">Kategori Produk</h1>
          <p class="text-xs text-gray-500 mt-0.5">
            Kelola kategori produk untuk penjualan kasir
          </p>
        </div>
        <div class="flex items-center gap-4">
          <div class="hidden md:block text-right">
            <p class="text-xs font-medium text-gray-900">{{ currentDate }}</p>
            <p class="text-[11px] text-gray-500">{{ currentTime }}</p>
          </div>
          <div class="h-9 w-9 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-semibold shadow-sm">
            {{ admin?.username?.charAt(0).toUpperCase() }}
          </div>
        </div>
      </header>

      <!-- CONTENT -->
      <main class="flex-1 overflow-y-auto pb-8">
        <!-- ACTION BAR -->
        <section class="px-8 pt-4 pb-6">
          <div class="flex items-center justify-between">
            <div class="relative">
              <Icon icon="lucide:search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" />
              <input
                type="text"
                v-model="searchQuery"
                placeholder="Cari kategori..."
                class="w-72 pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-400 shadow-sm bg-white text-gray-900 outline-none text-sm placeholder-gray-400"
              />
            </div>
            <button
              @click="openModal()"
              class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold text-sm hover:bg-blue-700 transition-all shadow-sm"
            >
              <Icon icon="lucide:plus-circle" class="w-4 h-4" />
              <span>Tambah Kategori</span>
            </button>
          </div>
        </section>

        <!-- Loading State -->
        <div v-if="loading" class="px-8 py-20 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-2xl mb-4 mx-auto">
            <Icon icon="lucide:loader-2" class="w-8 h-8 text-blue-500 animate-spin" />
          </div>
          <p class="text-sm text-gray-600 font-medium">
            Memuat data kategori...
          </p>
        </div>

        <!-- Empty State -->
        <div v-else-if="filteredKategoris.length === 0 && !searchQuery" class="px-8 py-20 text-center">
          <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 rounded-2xl mb-6 mx-auto">
            <Icon icon="lucide:package" class="w-10 h-10 text-blue-500" />
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">
            Belum Ada Kategori
          </h3>
          <p class="text-sm text-gray-500 mb-8 max-w-md mx-auto">
            Mulai dengan menambahkan kategori produk pertama untuk memudahkan pengelolaan
          </p>
          <button
            @click="openModal()"
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm text-sm"
          >
            <Icon icon="lucide:plus-circle" class="w-4 h-4" />
            <span>Tambah Kategori</span>
          </button>
        </div>

        <!-- No Search Results -->
        <div v-else-if="filteredKategoris.length === 0 && searchQuery" class="px-8 py-20 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-50 rounded-2xl mb-4 mx-auto">
            <Icon icon="lucide:search" class="w-8 h-8 text-gray-400" />
          </div>
          <h3 class="text-lg font-semibold text-gray-900 mb-2">
            Tidak Ditemukan
          </h3>
          <p class="text-sm text-gray-500">
            Tidak ada kategori dengan kata kunci "{{ searchQuery }}"
          </p>
        </div>

        <!-- KATEGORI GRID -->
        <div v-else class="px-8">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
              v-for="kategori in filteredKategoris"
              :key="kategori.id"
              class="group bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-lg hover:border-blue-300 transition-all duration-300 overflow-hidden cursor-pointer"
              @click="goToProdukByKategori(kategori.id)"
            >
              <!-- IMAGE CARD -->
              <div class="relative h-48 overflow-hidden bg-gradient-to-br from-blue-50 to-blue-100">
                <img
                  v-if="kategori.gambar"
                  :src="kategori.gambar"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  alt=""
                />
                <div v-else class="w-full h-full flex items-center justify-center p-8">
                  <Icon icon="lucide:package" class="w-16 h-16 text-blue-300 group-hover:text-blue-400 transition-colors" />
                </div>
                <div class="absolute inset-0 bg-blue-500/0 group-hover:bg-blue-500/5 transition-all duration-300"></div>
              </div>

              <!-- CONTENT -->
              <div class="p-5">
                <div class="flex items-center justify-between gap-3">
                  <h3 class="font-semibold text-base text-gray-900 leading-tight line-clamp-2 text-left">
                    {{ kategori.kategori }}
                  </h3>
                  <!-- Button aksi di kanan, horizontal -->
                  <div class="flex items-center gap-2 flex-shrink-0">
                    <button
                      @click.stop="openModal(kategori)"
                      class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-all text-xs font-semibold inline-flex items-center gap-1"
                      title="Edit Kategori"
                    >
                      <Icon icon="lucide:pencil" class="w-3.5 h-3.5" />
                      <span>Edit</span>
                    </button>
                    <button
                      @click.stop="confirmDelete(kategori)"
                      class="px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 transition-all text-xs font-semibold inline-flex items-center gap-1"
                      title="Hapus Kategori"
                    >
                      <Icon icon="lucide:trash-2" class="w-3.5 h-3.5" />
                      <span>Hapus</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- MODAL FORM -->
    <div v-if="showModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg shadow-2xl w-full max-w-md max-h-[90vh] flex flex-col overflow-hidden">
        <!-- MODAL HEADER -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-5 flex-shrink-0">
          <h3 class="text-lg font-semibold text-white">
            {{ editMode ? "Edit Kategori" : "Tambah Kategori Baru" }}
          </h3>
        </div>

        <!-- MODAL BODY -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
          <!-- IMAGE UPLOAD -->
          <div>
            <label class="block text-sm font-semibold text-gray-900 mb-3">Gambar Kategori</label>
            <!-- PREVIEW -->
            <div v-if="imagePreview" class="relative mb-4">
              <img
                :src="imagePreview"
                class="w-full h-48 object-cover rounded-lg border-2 border-blue-200 shadow-sm"
                alt="Preview"
              />
              <button
                @click="removeImage"
                class="absolute -top-2 -right-2 bg-red-500 text-white p-1.5 rounded-lg hover:bg-red-600 transition-all shadow-lg border-2 border-white"
              >
                <Icon icon="lucide:x-circle" class="w-5 h-5" />
              </button>
            </div>

            <!-- UPLOAD AREA -->
            <label
              class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-blue-200 rounded-lg cursor-pointer bg-blue-50 hover:bg-blue-50/80 transition-all group"
            >
              <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                <Icon
                  icon="lucide:cloud-upload"
                  class="w-10 h-10 mb-3 text-blue-500 group-hover:text-blue-600 transition-colors"
                />
                <p class="mb-1 text-sm text-gray-700 font-medium">
                  <span class="font-semibold">Click to upload</span> or drag & drop
                </p>
                <p class="text-xs text-gray-500">PNG, JPG, JPEG (max 2MB)</p>
              </div>
              <input
                type="file"
                class="hidden"
                accept="image/*"
                @change="handleImageUpload"
                ref="fileInput"
              />
            </label>
          </div>

          <!-- NAMA KATEGORI -->
          <div>
            <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Kategori</label>
            <input
              v-model="formKategori.kategori"
              type="text"
              placeholder="Contoh: Makanan, Minuman, Snack..."
              class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-400 focus:ring-2 focus:ring-blue-100/50 transition-all text-gray-900 bg-white text-sm shadow-sm"
              required
            />
          </div>
        </div>

        <!-- MODAL FOOTER -->
        <div class="px-6 py-5 bg-gray-50 border-t border-gray-100 flex gap-3">
          <button
            @click="closeModal"
            class="flex-1 px-4 py-2.5 border border-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-all text-sm shadow-sm"
          >
            Batal
          </button>
          <button
            @click="saveKategori"
            :disabled="saving"
            class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all shadow-sm text-sm disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
          >
            <Icon v-if="saving" icon="lucide:loader-2" class="w-4 h-4 animate-spin" />
            <span>{{ saving ? "Menyimpan..." : editMode ? "Update" : "Simpan" }}</span>
          </button>
        </div>
      </div>
    </div>

    <!-- DELETE MODAL -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-50 rounded-2xl mb-6 mx-auto">
          <Icon icon="lucide:alert-circle" class="w-8 h-8 text-red-500" />
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Konfirmasi Hapus</h3>
        <p class="text-sm text-gray-600 mb-8 leading-relaxed">
          Apakah Anda yakin ingin menghapus kategori
          <span class="font-semibold text-gray-900 block mt-1">{{ deleteTarget?.kategori }}</span>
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
            <Icon v-if="deleting" icon="lucide:loader-2" class="w-4 h-4 animate-spin" />
            <span>{{ deleting ? "Menghapus..." : "Ya, Hapus" }}</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>


<script setup>
definePageMeta({ layout: "kasir" });
import axios from "axios";
import { ref, computed, onMounted } from "vue";
import { Icon } from "@iconify/vue";
import { useRouter } from "vue-router";

const config = useRuntimeConfig();
const router = useRouter();

const kategoris = ref([]);
const admin = ref(null);
const showModal = ref(false);
const showDeleteModal = ref(false);
const deleteTarget = ref(null);
const editMode = ref(false);
const formKategori = ref({ kategori: "" });
const loading = ref(true);
const saving = ref(false);
const deleting = ref(false);
const searchQuery = ref("");
const currentDate = ref("");
const currentTime = ref("");

const imageFile = ref(null);
const imagePreview = ref(null);
const fileInput = ref(null);

const filteredKategoris = computed(() => {
  if (!searchQuery.value) return kategoris.value;
  return kategoris.value.filter((k) =>
    k.kategori.toLowerCase().includes(searchQuery.value.toLowerCase())
  );
});

const updateDateTime = () => {
  const now = new Date();
  currentDate.value = now.toLocaleDateString("id-ID", {
    weekday: "long",
    year: "numeric",
    month: "long",
    day: "numeric",
  });
  currentTime.value = now.toLocaleTimeString("id-ID", {
    hour: "2-digit",
    minute: "2-digit",
  });
};

onMounted(() => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData) {
    router.push("/login");
    return;
  }
  admin.value = JSON.parse(adminData);

  fetchKategoris();
  updateDateTime();
  setInterval(updateDateTime, 60000);
});

const fetchKategoris = async () => {
  loading.value = true;
  try {
    const { data } = await axios.get(`${config.public.apiBase}/kategori`);
    kategoris.value = data;
  } catch (error) {
    console.error("Error fetching kategoris:", error);
    alert("Gagal memuat data kategori");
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
  if (fileInput.value) {
    fileInput.value.value = "";
  }
};

const openModal = (kategori = null) => {
  if (kategori) {
    formKategori.value = { ...kategori };
    editMode.value = true;
    if (kategori.gambar) {
      imagePreview.value = kategori.gambar;
    }
  } else {
    formKategori.value = { kategori: "" };
    editMode.value = false;
    imagePreview.value = null;
    imageFile.value = null;
  }
  showModal.value = true;
};

const saveKategori = async () => {
  if (
    !formKategori.value.kategori ||
    formKategori.value.kategori.trim() === ""
  ) {
    alert("Nama kategori tidak boleh kosong!");
    return;
  }

  const namaKategoriBaru = formKategori.value.kategori.trim().toLowerCase();
  const isDuplicate = kategoris.value.some((k) => {
    if (editMode.value && k.id === formKategori.value.id) return false;
    return k.kategori.trim().toLowerCase() === namaKategoriBaru;
  });

  if (isDuplicate) {
    alert(
      `Kategori "${formKategori.value.kategori}" sudah ada! Silakan gunakan nama lain.`
    );
    return;
  }

  saving.value = true;
  try {
    const formData = new FormData();
    formData.append("kategori", formKategori.value.kategori.trim());

    if (imageFile.value) {
      formData.append("gambar", imageFile.value);
    }

    if (editMode.value) {
      await axios.post(
        `${config.public.apiBase}/kategori/${formKategori.value.id}?_method=PUT`,
        formData,
        { headers: { "Content-Type": "multipart/form-data" } }
      );
    } else {
      await axios.post(`${config.public.apiBase}/kategori`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
    }
    closeModal();
    fetchKategoris();
  } catch (error) {
    console.error("Error saving kategori:", error);
    const errorMsg = error.response?.data?.message || error.message;
    alert("Gagal menyimpan kategori: " + errorMsg);
  } finally {
    saving.value = false;
  }
};

const confirmDelete = async (kategori) => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/produk`);
    const produkDiKategori = data.filter((p) => p.fid_kategori == kategori.id);

    if (produkDiKategori.length > 0) {
      alert(
        `Kategori "${kategori.kategori}" tidak bisa dihapus karena masih memiliki ${produkDiKategori.length} produk!\n\nHapus atau pindahkan semua produk di kategori ini terlebih dahulu.`
      );
      return;
    }

    deleteTarget.value = kategori;
    showDeleteModal.value = true;
  } catch (error) {
    console.error("Error checking produk:", error);
    alert("Gagal memeriksa produk di kategori ini");
  }
};

const handleDelete = async () => {
  deleting.value = true;
  try {
    await axios.delete(
      `${config.public.apiBase}/kategori/${deleteTarget.value.id}`
    );
    showDeleteModal.value = false;
    fetchKategoris();
  } catch (error) {
    console.error("Error deleting kategori:", error);
    alert("Gagal menghapus kategori");
  } finally {
    deleting.value = false;
  }
};

const closeModal = () => {
  showModal.value = false;
  editMode.value = false;
  formKategori.value = { kategori: "" };
  imageFile.value = null;
  imagePreview.value = null;
  if (fileInput.value) {
    fileInput.value.value = "";
  }
};

const goToProdukByKategori = (kategoriId) => {
  router.push({ path: "/kasir/produk", query: { kategori: kategoriId } });
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
