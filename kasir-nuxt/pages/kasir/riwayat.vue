<template>
  <div class="pl-64 min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto p-8">
      <div class="mb-6 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <div>
          <h2 class="text-2xl font-bold text-gray-800 mb-1">Riwayat Transaksi</h2>
          <p class="text-sm text-gray-500">Daftar semua transaksi yang telah dilakukan</p>
        </div>
      </div>

      <!-- Search & Filter Bar -->
      <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <div class="relative flex-1">
          <input
            type="text"
            v-model="searchQuery"
            placeholder="Cari transaksi (ID/kasir)..."
            class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-300 shadow-sm"
          />
          <svg
            class="w-5 h-5 text-gray-400 absolute left-3 top-2.5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
        <div class="flex gap-2">
          <input
            type="date"
            v-model="filterDate"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-300"
          />
          <button
            @click="resetFilter"
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition"
          >
            Reset
          </button>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500">Total Transaksi</p>
              <p class="text-2xl font-bold text-gray-800">{{ stats.total }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500">Total Pendapatan</p>
              <p class="text-2xl font-bold text-green-600">{{ formatRupiah(stats.pendapatan) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-500">Hari Ini</p>
              <p class="text-2xl font-bold text-blue-600">{{ stats.today }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
        <svg class="animate-spin h-10 w-10 text-blue-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-gray-600">Memuat data transaksi...</p>
      </div>

      <!-- Table -->
      <div v-else class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="h-[500px] overflow-y-auto no-scrollbar">
          <table class="min-w-[900px] w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-wider">ID Transaksi</th>
                <th class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-wider">Kasir</th>
                <th class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-wider">Produk</th>
                <th class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-wider">Total</th>
                <th class="px-6 py-3 text-xs font-bold text-gray-600 uppercase tracking-wider text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
              <tr v-if="filteredRiwayat.length === 0">
                <td colspan="6" class="text-center py-12">
                  <svg class="w-16 h-16 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                  </svg>
                  <p class="text-gray-400">Tidak ada transaksi ditemukan</p>
                </td>
              </tr>
              <tr
                v-for="trx in filteredRiwayat"
                :key="trx.id"
                class="hover:bg-blue-50 transition"
              >
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                  {{ formatDate(trx.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="font-mono font-semibold text-blue-700">{{ trx.id }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                  {{ trx.admin_nama || "Unknown" }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                  {{ trx.produk_nama || "-" }}
                  <span
                    v-if="getDetailParsed(trx.detail)?.tipe_order === 'PO_7_hari'"
                    class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-700"
                  >
                    PO
                  </span>
                  <span
                    v-else-if="trx.detail"
                    class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-green-100 text-green-700"
                  >
                    Tersedia
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="font-bold text-green-600">
                    {{ formatRupiah(trx.total_harga) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  <button
                    @click="viewDetail(trx)"
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-400 text-white hover:bg-blue-500 transition shadow-sm text-sm font-medium"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Detail
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div v-if="showDetailModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl overflow-hidden">
        <div class="bg-blue-400 px-6 py-4 flex justify-between items-center">
          <h3 class="text-lg font-bold text-white">Detail Transaksi {{ selectedTrx?.id }}</h3>
          <button @click="closeDetailModal" class="text-white hover:text-gray-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="p-6 space-y-4 max-h-[70vh] overflow-y-scroll no-scrollbar">
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
              <p class="text-gray-500">Tanggal</p>
              <p class="font-semibold">{{ formatDate(selectedTrx?.created_at) }}</p>
            </div>
            <div>
              <p class="text-gray-500">Kasir</p>
              <p class="font-semibold">{{ selectedTrx?.admin_nama || "-" }}</p>
            </div>
            <div>
              <p class="text-gray-500">Tanggal Ambil</p>
              <p class="font-semibold">{{ selectedTrx ? getTanggalAmbil(selectedTrx) : "-" }}</p>
            </div>
          </div>
          <div class="border-t pt-4">
            <p class="font-semibold mb-2">Detail Produk:</p>
            <div v-if="selectedTrx?.detail" class="space-y-2">
              <div class="flex justify-between text-sm bg-gray-50 p-3 rounded">
                <div>
                  <p class="font-medium">{{ getDetailParsed(selectedTrx.detail)?.nama_produk || "-" }}</p>
                  <p class="text-gray-500 text-xs">Qty: {{ getDetailParsed(selectedTrx.detail)?.qty || 0 }}</p>
                  <p class="text-xs mt-1">
                    <span
                      v-if="getDetailParsed(selectedTrx.detail)?.tipe_order === 'PO_7_hari'"
                      class="px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700"
                    >
                      PO (estimasi 7 hari kerja)
                    </span>
                    <span v-else class="px-2 py-0.5 rounded-full bg-green-100 text-green-700">
                      Tersedia (langsung ambil)
                    </span>
                  </p>
                </div>
                <span class="font-semibold">
                  {{ formatRupiah(getDetailParsed(selectedTrx.detail)?.subtotal || 0) }}
                </span>
              </div>
            </div>
            <div v-else class="text-sm text-gray-500">Tidak ada detail produk</div>
          </div>
          <div class="border-t pt-4 flex justify-between items-center">
            <span class="font-bold text-lg">Total</span>
            <span class="font-bold text-2xl text-blue-600">
              {{ formatRupiah(selectedTrx?.total_harga) }}
            </span>
          </div>
          <button
            @click="printStruk(selectedTrx)"
            class="w-full mt-4 px-6 py-3 bg-blue-400 text-white rounded-lg font-semibold hover:bg-blue-500 transition"
          >
            Cetak Struk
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
import { useRouter } from "vue-router";

const config = useRuntimeConfig();
const router = useRouter();

const admin = ref(null);
const riwayatTransaksi = ref([]);
const searchQuery = ref("");
const filterDate = ref("");
const loading = ref(true);
const showDetailModal = ref(false);
const selectedTrx = ref(null);
const lastFetchTime = ref(0);

const stats = computed(() => {
  const total = riwayatTransaksi.value.length;
  const pendapatan = riwayatTransaksi.value.reduce(
    (sum, trx) => sum + parseFloat(trx.total_harga || 0),
    0
  );
  const today = riwayatTransaksi.value.filter((trx) => {
    const trxDate = new Date(trx.created_at).toDateString();
    const nowDate = new Date().toDateString();
    return trxDate === nowDate;
  }).length;
  return { total, pendapatan, today };
});

const filteredRiwayat = computed(() => {
  let filtered = riwayatTransaksi.value;

  if (searchQuery.value) {
    filtered = filtered.filter(
      (trx) =>
        trx.id?.toString().includes(searchQuery.value) ||
        trx.admin_nama?.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
  }
  if (filterDate.value) {
    filtered = filtered.filter((trx) => {
      const trxDate = new Date(trx.created_at).toISOString().split("T")[0];
      return trxDate === filterDate.value;
    });
  }
  return filtered;
});

onMounted(() => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData) {
    router.push("/login");
    return;
  }
  admin.value = JSON.parse(adminData);
  fetchTransaksi();

  setInterval(() => {
    if (Date.now() - lastFetchTime.value > 30000) {
      fetchTransaksi();
    }
  }, 10000);
});

const fetchTransaksi = async () => {
  loading.value = true;
  try {
    console.log("🔄 Fetching transaksi untuk admin:", admin.value.id);

    // ✅ KIRIM admin_id sebagai query parameter
    const { data } = await axios.get(`${config.public.apiBase}/transaksi`, {
      params: {
        admin_id: admin.value.id,
      },
    });

    riwayatTransaksi.value = Array.isArray(data) ? data : [];
    lastFetchTime.value = Date.now();
    console.log(`✅ Loaded ${riwayatTransaksi.value.length} transaksi`);
  } catch (error) {
    console.error("❌ Error fetch transaksi:", error);
    riwayatTransaksi.value = [];
  } finally {
    loading.value = false;
  }
};

function getDetailParsed(detailString) {
  try {
    if (typeof detailString === "string") {
      return JSON.parse(detailString);
    }
    return detailString;
  } catch (e) {
    return null;
  }
}

function getTanggalAmbil(trx) {
  const detail = getDetailParsed(trx.detail);
  if (!detail || detail.tipe_order !== "PO_7_hari") {
    return formatDate(trx.created_at);
  }
  const d = new Date(trx.created_at);
  d.setDate(d.getDate() + 7);
  return d.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "long",
    year: "numeric",
  });
}

function resetFilter() {
  searchQuery.value = "";
  filterDate.value = "";
}

function viewDetail(trx) {
  selectedTrx.value = trx;
  showDetailModal.value = true;
}

function closeDetailModal() {
  showDetailModal.value = false;
  selectedTrx.value = null;
}

function printStruk(trx) {
  const detail = getDetailParsed(trx.detail);
  const strukWindow = window.open("", "_blank");
  strukWindow.document.write(`
    <html>
      <head>
        <title>Struk Transaksi ${trx.id}</title>
        <style>
          body { font-family: monospace; padding: 20px; max-width: 400px; margin: 0 auto; }
          h2 { text-align: center; margin-bottom: 20px; }
          .line { border-top: 1px dashed #000; margin: 10px 0; }
          .row { display: flex; justify-content: space-between; margin: 5px 0; }
          .total { font-weight: bold; font-size: 1.2em; margin-top: 10px; }
          .footer { text-align: center; margin-top: 20px; }
          .badge-po { font-size: 10px; padding: 2px 4px; border-radius: 999px; background:#FEF3C7; color:#92400E; }
        </style>
      </head>
      <body>
        <h2>KASIR ENTERPRISE</h2>
        <p>ID: ${trx.id}</p>
        <p>Tanggal: ${formatDate(trx.created_at)}</p>
        <p>Tanggal Ambil: ${getTanggalAmbil(trx)}</p>
        <p>Kasir: ${trx.admin_nama || "-"}</p>
        <div class="line"></div>
        ${
          Array.isArray(detail)
            ? detail
                .map(
                  (item) => `
              <div class="row">
                <span>${item.nama_produk} x${item.qty}
                  ${
                    item.tipe_order === "PO_7_hari"
                      ? '<span class="badge-po">PO 7 hari</span>'
                      : ""
                  }
                </span>
                <span>${formatRupiah(item.subtotal)}</span>
              </div>
            `
                )
                .join("")
            : detail
            ? `
                <div class="row">
                  <span>${detail.nama_produk} x${detail.qty}
                    ${
                      detail.tipe_order === "PO_7_hari"
                        ? '<span class="badge-po">PO 7 hari</span>'
                        : ""
                    }
                  </span>
                  <span>${formatRupiah(detail.subtotal)}</span>
                </div>
              `
            : "<p>Tidak ada detail produk</p>"
        }
        <div class="line"></div>
        <div class="row total">
          <span>TOTAL</span>
          <span>${formatRupiah(trx.total_harga)}</span>
        </div>
        <div class="footer">
          <p>Item bertanda "PO" adalah pre-order (estimasi 7 hari kerja)</p>
          <p>Terima Kasih</p>
          <p>Barang yang sudah dibeli tidak dapat ditukar</p>
        </div>
      </body>
    </html>
  `);
  strukWindow.document.close();
  strukWindow.print();
}

function formatRupiah(angka) {
  if (typeof angka !== "number") {
    angka = parseFloat(angka) || 0;
  }
  return "Rp " + angka.toLocaleString("id-ID");
}

function formatDate(dt) {
  if (!dt) return "-";
  const d = new Date(dt);
  return d.toLocaleString("id-ID", {
    day: "2-digit",
    month: "long",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
