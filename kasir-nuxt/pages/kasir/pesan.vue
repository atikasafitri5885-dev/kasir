<template>
  <div class="ml-64 min-h-screen bg-gray-50 flex">
    <div class="flex-1 flex flex-col overflow-hidden">
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
        <div>
          <h1 class="text-xl font-semibold text-gray-900">Pesan Produk</h1>
          <p class="text-xs text-gray-500 mt-0.5">
            Kasir: {{ admin?.username || "Admin" }}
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

      <main class="flex-1 overflow-hidden flex flex-col lg:flex-row gap-8 px-8 py-6">
        <div class="flex-1 overflow-y-auto pr-2 custom-scrollbar" style="max-height: 100%">
          <section class="mb-6 flex gap-4">
            <div class="relative flex-1 max-w-md">
              <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <input
                type="text"
                v-model="searchQuery"
                placeholder="Cari produk..."
                class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-400 shadow-sm bg-white text-gray-900 outline-none text-sm placeholder-gray-400"
              />
            </div>
            <select
              v-model="filterKategori"
              class="px-4 py-2.5 border border-gray-200 rounded-lg bg-white shadow-sm text-sm text-gray-900 focus:ring-2 focus:ring-blue-200 focus:border-blue-400"
            >
              <option value="">Semua Kategori</option>
              <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">
                {{ kat.kategori }}
              </option>
            </select>
          </section>

          <div v-if="loading" class="flex justify-center items-center py-20">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 rounded-2xl">
              <svg class="animate-spin w-8 h-8 text-blue-500" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
            </div>
          </div>

          <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
              v-for="produk in filteredProduk"
              :key="produk.id"
              class="group bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-lg hover:border-blue-300 transition-all duration-300 overflow-hidden"
            >
              <div class="relative w-24 h-24 mx-auto mt-6 mb-4">
                <img
                  v-if="produk.gambar"
                  :src="produk.gambar"
                  alt=""
                  class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300"
                />
                <div v-else class="w-full h-full rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                  <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                  </svg>
                </div>
                <span class="absolute -top-3 -right-3 bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-sm">
                  {{ produk.stok }}
                </span>
              </div>
              <div class="p-6 pb-4">
                <h3 class="font-semibold text-base text-gray-900 mb-2 text-center line-clamp-2 leading-tight">
                  {{ produk.nama_produk }}
                </h3>
                <p class="text-xs text-gray-500 mb-3 text-center">
                  {{ produk.kategori_nama }}
                </p>
                <div class="text-sm font-bold text-blue-700 mb-3 text-center">
                  {{ formatRupiah(produk.harga_jual) }}
                </div>
                <div class="text-[11px] mb-4 text-center">
                  <span v-if="produk.estimasi === '7_hari_kerja'" class="inline-block px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700">Pre Order (7 Hari Kerja)</span>
                  <span v-else class="inline-block px-2 py-0.5 rounded-full bg-green-50 text-green-700">Tersedia (Hari Ini)</span>
                </div>
                <button
                  @click="addToCart(produk)"
                  :disabled="produk.stok <= 0"
                  class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold text-sm hover:bg-blue-700 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-100"
                >
                  {{ produk.stok <= 0 ? "Stok Habis" : "Tambah" }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="w-full lg:w-96 bg-white rounded-lg shadow-xl border border-gray-200 flex flex-col overflow-hidden" style="max-height: 100%">
          <div class="px-4 py-3 border-b border-gray-100">
            <h4 class="text-base font-semibold text-gray-900 mb-1">Pesanan</h4>
            <p class="text-[11px] text-gray-500">Jumlah item: {{ cart.length }}</p>
          </div>
          
          <div class="px-4 py-3 border-b border-gray-100 space-y-1.5">
            <label class="text-[11px] font-semibold text-gray-700">Scan / ketik Barcode</label>
            <div class="flex gap-2">
              <input
                v-model="barcodeInput"
                type="text"
                placeholder="Contoh: DKV850263349"
                class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-200 focus:border-blue-400"
                @keydown.enter.prevent="addToCartByBarcode"
              />
              <button @click="addToCartByBarcode" class="px-3 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700">Tambah</button>
            </div>
          </div>

          <div v-if="cart.length === 0" class="flex-1 flex items-center justify-center text-gray-400 p-8">
            <div class="text-center">
              <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-50 rounded-2xl mb-4 mx-auto">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
              </div>
              <p class="text-sm font-medium">Pesanan kosong</p>
            </div>
          </div>
          <div v-else class="flex-1 space-y-3 overflow-y-auto px-3 pb-4 pt-3 custom-scrollbar">
            <div
              v-for="item in cart"
              :key="item.id"
              class="flex items-start gap-3 px-3 py-3 bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg border border-gray-200"
            >
              <div class="flex-1 min-w-0">
                <div class="font-medium truncate text-[13px] text-gray-900 mb-0.5">{{ item.nama_produk }}</div>
                <div class="text-[11px] text-gray-500 mb-1.5">{{ formatRupiah(item.harga) }}</div>
                <div class="flex items-center gap-2">
                  <button @click="decreaseQty(item)" class="w-8 h-8 bg-white border border-gray-200 rounded-lg flex items-center justify-center shadow-sm">-</button>
                  <span class="text-sm font-semibold min-w-[20px] text-center">{{ item.qty }}</span>
                  <button @click="increaseQty(item)" class="w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center shadow-sm">+</button>
                </div>
              </div>
              <div class="text-right">
                <div class="font-semibold text-[13px] text-gray-900">{{ formatRupiah(item.qty * item.harga) }}</div>
                <button @click="removeFromCart(item)" class="text-gray-500 hover:text-red-500 mt-1">Hapus</button>
              </div>
            </div>
          </div>

          <div class="p-6 pt-4 border-t border-gray-100 space-y-3 bg-gradient-to-b from-white to-gray-50">
            <div class="flex justify-between font-bold text-xl">
              <span class="text-gray-900">Total</span>
              <span class="text-blue-600">{{ formatRupiah(totalHarga) }}</span>
            </div>
            <div class="space-y-2 mb-1">
              <div class="flex justify-between items-center text-xs">
                <span class="text-gray-600 font-medium">Uang bayar</span>
                <input v-model="uangBayar" type="number" class="w-32 px-2 py-1 border border-gray-200 rounded-lg text-right" placeholder="0" />
              </div>
              <div class="flex justify-between text-xs">
                <span class="text-gray-600 font-medium">Kembalian</span>
                <span class="font-semibold text-emerald-600">{{ formatRupiah(kembalian) }}</span>
              </div>
            </div>
            <button
              @click="handleCheckoutClick"
              :disabled="cart.length === 0 || checkoutLoading"
              class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 disabled:opacity-50"
            >
              {{ checkoutLoading ? "Memproses..." : "Checkout" }}
            </button>
          </div>
        </div>
      </main>

      <div v-if="showSuccessModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md p-8 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-green-50 rounded-2xl mb-6 mx-auto">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-3">Transaksi Berhasil!</h3>
          <p class="text-sm text-gray-600 mb-2">Nomor Transaksi: #{{ lastTransaksiId }}</p>
          <p class="text-3xl font-bold text-blue-600 mb-8">{{ formatRupiah(lastTotal) }}</p>
          <div class="flex gap-3">
            <button @click="printBill" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 text-sm shadow-sm">Cetak Struk</button>
            <button @click="closeSuccessModal" class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 text-sm shadow-sm">Tutup</button>
          </div>
        </div>
      </div>

      <div v-if="showCustomerModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md flex flex-col overflow-hidden">
          <div class="bg-blue-600 px-6 py-4 text-white font-semibold">Data Customer (Produk PO)</div>
          <div class="p-6 space-y-4">
            <div>
              <label class="text-xs font-semibold text-gray-600 block mb-1">Nama Customer</label>
              <input v-model="customerNama" placeholder="Contoh: Budi Santoso" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-200 outline-none" />
            </div>
            <div>
              <label class="text-xs font-semibold text-gray-600 block mb-1">No Telepon</label>
              <input v-model="customerPhone" placeholder="Contoh: 08123456789" class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-blue-200 outline-none" />
            </div>
          </div>
          <div class="px-6 py-4 bg-gray-50 flex gap-3">
            <button @click="showCustomerModal = false" class="flex-1 p-2 border rounded-lg bg-white text-gray-600 hover:bg-gray-50 transition-colors">Batal</button>
            <button @click="handleCheckoutWithCustomer" class="flex-1 p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Lanjutkan Checkout</button>
          </div>
        </div>
      </div>

      <div id="printBill" class="hidden">
        <div style="width: 80mm; font-family: 'Courier New', Courier, monospace; padding: 5px; font-size: 12px; color: #000; margin: 0 auto;">
          <div style="text-align: center; margin-bottom: 10px;">
            <h3 style="margin: 0; font-size: 16px;">TOKO VIVIAN</h3>
            <p style="margin: 2px 0;">Jl. Rindu No. 123</p>
            <p style="margin: 2px 0;">Telp: 0858-9143-5774</p>
          </div>
          <div style="border-top: 1px dashed #000; margin: 5px 0;"></div>
          <table style="width: 100%; font-size: 11px;">
            <tbody>
              <tr><td>No. Trans</td><td>: #{{ lastTransaksiId }}</td></tr>
              <tr><td>Tanggal</td><td>: {{ lastTransaksiDate }}</td></tr>
              <tr><td>Kasir</td><td>: {{ admin?.username }}</td></tr>
              <tr v-if="customerNama"><td>Customer</td><td>: {{ customerNama }}</td></tr>
            </tbody>
          </table>
          <div style="border-top: 1px dashed #000; margin: 5px 0;"></div>
          <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
            <tbody>
              <tr v-for="item in lastCartItems" :key="item.produk_id">
                <td colspan="2" style="padding-top: 5px;">
                  <div style="font-weight: bold;">{{ item.nama_produk }}</div>
                  <div style="font-size: 9px; font-style: italic;">
                    <span v-if="item.estimasi === '7_hari_kerja'">Keterangan: PO 7 Hari</span>
                    <span v-else>Estimasi: Hari Ini</span>
                  </div>
                  <div>{{ item.qty }} x {{ formatRupiah(item.harga) }}<span style="float: right;">{{ formatRupiah(item.subtotal) }}</span></div>
                </td>
              </tr>
            </tbody>
          </table>
          <div style="border-top: 1px dashed #000; margin: 10px 0 5px 0;"></div>
          <table style="width: 100%; font-size: 12px;">
            <tbody>
              <tr style="font-weight: bold;"><td>TOTAL</td><td style="text-align: right;">{{ formatRupiah(lastTotal) }}</td></tr>
              <tr><td>BAYAR</td><td style="text-align: right;">{{ formatRupiah(lastUangBayar) }}</td></tr>
              <tr><td>KEMBALI</td><td style="text-align: right;">{{ formatRupiah(lastKembalian) }}</td></tr>
            </tbody>
          </table>
          <div style="text-align: center; font-size: 10px; margin-top: 10px;">
            <p style="margin: 10px 0 0; font-weight: bold;">--- TERIMA KASIH ---</p>
          </div>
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

function formatRupiah(angka) {
  if (typeof angka !== "number") { angka = parseFloat(angka) || 0; }
  return "Rp " + angka.toLocaleString("id-ID");
}

const admin = ref(null);
const produkList = ref([]);
const kategoris = ref([]);
const searchQuery = ref("");
const filterKategori = ref("");
const cart = ref([]);
const loading = ref(true);
const checkoutLoading = ref(false);
const showSuccessModal = ref(false);
const showCustomerModal = ref(false);
const lastTotal = ref(0);
const lastTransaksiId = ref("");
const lastTransaksiDate = ref("");
const lastCartItems = ref([]);
const lastUangBayar = ref(0);
const lastKembalian = ref(0);
const currentDate = ref("");
const currentTime = ref("");
const barcodeInput = ref("");
const uangBayar = ref("");
const customerNama = ref("");
const customerPhone = ref("");

const totalHarga = computed(() =>
  cart.value.reduce((sum, item) => sum + item.qty * item.harga, 0)
);

const kembalian = computed(() => {
  const bayar = parseFloat(uangBayar.value || 0);
  const total = totalHarga.value || 0;
  return bayar >= total ? bayar - total : 0;
});

const filteredProduk = computed(() => {
  let filtered = produkList.value;
  if (searchQuery.value) {
    filtered = filtered.filter((p) => p.nama_produk.toLowerCase().includes(searchQuery.value.toLowerCase()));
  }
  if (filterKategori.value) {
    filtered = filtered.filter((p) => p.kategori_id == filterKategori.value);
  }
  return filtered;
});

const fetchProduks = async () => {
  loading.value = true;
  try {
    const { data } = await axios.get(`${config.public.apiBase}/produk`);
    produkList.value = data;
  } catch (error) { console.error("Error fetching produks:", error); }
  finally { loading.value = false; }
};

const fetchKategoris = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/kategori`);
    kategoris.value = data;
  } catch (error) { console.error("Error fetching kategoris:", error); }
};

function addToCart(produk) {
  if (!produk) return;
  const targetId = produk.id_produk || produk.id;
  if (!targetId) return;

  // Validasi jika stok produk benar-benar habis
  if (produk.stok <= 0) {
    alert("Produk Habis!");
    return;
  }

  const found = cart.value.find((item) => item.id === targetId);
  
  if (found) {
    if (found.qty >= (produk.stok || 999)) {
      alert("Stok tidak mencukupi!");
      return;
    }
    found.qty++;
  } else {
    cart.value.push({
      id: targetId,
      id_produk: targetId,
      nama_produk: produk.nama_produk,
      harga: parseFloat(produk.harga_jual || produk.harga || 0),
      stok: produk.stok || 0,
      qty: 1,
      ketersediaan: produk.ketersediaan || 'tersedia',
      estimasi: produk.estimasi || 'hari_ini',
    });
  }
}

async function addToCartByBarcode() {
  const code = barcodeInput.value.trim();
  if (!code) return;
  try {
    const response = await axios.get(`${config.public.apiBase}/produk/barcode/${code}`);
    const produkData = response.data.data || response.data;
    if (produkData && (produkData.id_produk || produkData.id)) {
        
        // PERBAIKAN: Jika stok 0, langsung tampilkan alert "Produk Habis"
        if (produkData.stok <= 0) {
            alert("Produk Habis!");
            barcodeInput.value = ""; 
            return; 
        }
        
        addToCart(produkData);
        barcodeInput.value = ""; 
    } else {
        alert("Produk tidak ditemukan.");
        barcodeInput.value = "";
    }
  } catch (error) {
    console.error("Barcode error:", error);
    alert("Produk tidak ditemukan.");
    barcodeInput.value = ""; 
  }
}

function increaseQty(item) { if (item.qty < item.stok) item.qty++; else alert("Stok tidak mencukupi!"); }
function decreaseQty(item) { if (item.qty > 1) item.qty--; else removeFromCart(item); }
function removeFromCart(item) { cart.value = cart.value.filter((i) => i.id !== item.id); }

function handleCheckoutClick() {
  if (cart.value.length === 0) return;
  const hasPO = cart.value.some((i) => i.estimasi === "7_hari_kerja");
  if (hasPO) { showCustomerModal.value = true; } else { checkout(); }
}

async function handleCheckoutWithCustomer() {
  if (!customerNama.value.trim() || !customerPhone.value.trim()) {
    alert("Nama dan nomor telepon wajib diisi.");
    return;
  }
  showCustomerModal.value = false;
  await checkout();
}

async function checkout() {
  const bayar = parseFloat(uangBayar.value || 0);
  if (bayar < totalHarga.value) { alert("Uang bayar kurang."); return; }
  checkoutLoading.value = true;
  try {
    const transaksiData = {
      admin_id: admin.value.id,
      total_harga: totalHarga.value,
      uang_bayar: bayar,
      kembalian: kembalian.value,
      customer_nama: customerNama.value || null,
      customer_phone: customerPhone.value || null,
      items: cart.value.map((item) => ({
        produk_id: item.id_produk,
        nama_produk: item.nama_produk,
        qty: item.qty,
        harga: item.harga,
        subtotal: item.qty * item.harga,
        ketersediaan: item.ketersediaan,
        estimasi: item.estimasi,
      })),
    };
    const { data } = await axios.post(`${config.public.apiBase}/transaksi`, transaksiData);
    lastTotal.value = totalHarga.value;
    lastTransaksiId.value = data.transaksi?.transaction_number || data.data?.transaction_number || "N/A";
    lastTransaksiDate.value = new Date().toLocaleString("id-ID");
    lastCartItems.value = transaksiData.items;
    lastUangBayar.value = bayar;
    lastKembalian.value = kembalian.value;
    cart.value = [];
    uangBayar.value = "";
    await fetchProduks();
    showSuccessModal.value = true;
  } catch (error) {
    alert("Gagal: " + (error.response?.data?.message || "Terjadi kesalahan server."));
  } finally { checkoutLoading.value = false; }
}

function printBill() {
  const printContent = document.getElementById("printBill").innerHTML;
  const printFrame = document.createElement("iframe");
  printFrame.style.position = "fixed"; printFrame.style.width = "0"; printFrame.style.height = "0";
  document.body.appendChild(printFrame);
  const doc = printFrame.contentWindow.document;
  doc.open();
  doc.write(`<html><head><title>Struk</title><style>body { margin: 0; }</style></head><body>${printContent}</body></html>`);
  doc.close();
  printFrame.contentWindow.focus();
  setTimeout(() => { printFrame.contentWindow.print(); document.body.removeChild(printFrame); }, 500);
}

function closeSuccessModal() {
  showSuccessModal.value = false;
  customerNama.value = "";
  customerPhone.value = "";
}

const updateDateTime = () => {
  const now = new Date();
  currentDate.value = now.toLocaleDateString("id-ID", { weekday: "long", year: "numeric", month: "long", day: "numeric" });
  currentTime.value = now.toLocaleTimeString("id-ID");
};

onMounted(() => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData) { router.push("/login"); return; }
  admin.value = JSON.parse(adminData);
  fetchKategoris();
  fetchProduks();
  updateDateTime();
  setInterval(updateDateTime, 1000);
});
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #888; border-radius: 10px; }
</style>