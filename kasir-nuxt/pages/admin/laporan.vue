<template>
  <div>
    <SidebarAdmin :admin="admin" />

    <div class="ml-64 min-h-screen bg-gray-50 flex">
      <div class="flex-1 flex flex-col overflow-hidden">
        <!-- HEADER NAVBAR -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
          <div>
            <h1 class="text-xl font-semibold text-gray-900">Laporan</h1>
            <p class="text-xs text-gray-500 mt-0.5">
              Analisis penjualan dan aktivitas kasir.
            </p>
          </div>
          <div class="flex items-center gap-4">
            <div class="h-9 w-9 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-semibold shadow-sm">
              {{ admin?.username?.charAt(0).toUpperCase() }}
            </div>
          </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-y-auto pb-8">
          <section class="px-8 pt-4 pb-8">
            <!-- FILTER -->
            <div class="flex flex-col md:flex-row md:items-center justify-end gap-4 mb-4">
              <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center bg-white border border-blue-200 rounded-lg shadow-sm px-3 py-2">
                  <input type="date" v-model="dateStart" class="border-none text-xs text-gray-700 focus:ring-0 p-0 bg-transparent" />
                  <span class="mx-2 text-gray-400 text-xs">s/d</span>
                  <input type="date" v-model="dateEnd" class="border-none text-xs text-gray-700 focus:ring-0 p-0 bg-transparent" />
                </div>

                <button @click="fetchLaporan" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50 shadow-sm text-xs font-medium transition flex items-center gap-2">
                  <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                  Tampilkan
                </button>

                <button @click="exportExcel" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 shadow-sm text-xs font-semibold transition flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                  </svg>
                  Ekspor Excel
                </button>
              </div>
            </div>

            <!-- LOADING -->
            <div v-if="loading" class="py-20 text-center flex flex-col items-center justify-center">
              <div class="animate-spin rounded-full h-9 w-9 border-b-2 border-blue-600 mb-3"></div>
              <p class="text-gray-500 text-xs">
                Sedang memuat data laporan...
              </p>
            </div>

            <!-- KONTEN SETELAH LOADING -->
            <div v-else class="space-y-6">
              <!-- SUMMARY CARDS -->
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Total Transaksi -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                  <div class="h-1 w-full bg-gradient-to-r from-blue-500 to-blue-400"></div>
                  <div class="px-5 py-4 flex items-start justify-between">
                    <div>
                      <p class="text-[11px] font-medium text-gray-500 mb-1">
                        Total Transaksi
                      </p>
                      <h3 class="text-2xl font-semibold text-gray-900">{{ summary.transaksi }}</h3>
                    </div>
                    <div class="p-2 rounded-lg bg-blue-600 text-white flex items-center justify-center">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Total Omzet -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                  <div class="h-1 w-full bg-gradient-to-r from-blue-500 to-blue-400"></div>
                  <div class="px-5 py-4 flex items-start justify-between">
                    <div>
                      <p class="text-[11px] font-medium text-gray-500 mb-1">
                        Total Omzet
                      </p>
                      <h3 class="text-2xl font-semibold text-blue-600">
                        Rp {{ format(summary.omzet) }}
                      </h3>
                    </div>
                    <div class="p-2 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Produk Terjual -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                  <div class="h-1 w-full bg-gradient-to-r from-blue-500 to-blue-400"></div>
                  <div class="px-5 py-4 flex items-start justify-between">
                    <div>
                      <p class="text-[11px] font-medium text-gray-500 mb-1">
                        Produk Terjual
                      </p>
                      <h3 class="text-2xl font-semibold text-blue-600">{{ summary.produk_terjual }}</h3>
                    </div>
                    <div class="p-2 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Kasir Aktif -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                  <div class="h-1 w-full bg-gradient-to-r from-blue-500 to-blue-400"></div>
                  <div class="px-5 py-4 flex items-start justify-between">
                    <div>
                      <p class="text-[11px] font-medium text-gray-500 mb-1">
                        Kasir Aktif
                      </p>
                      <h3 class="text-2xl font-semibold text-blue-600">{{ summary.kasir_aktif }}</h3>
                    </div>
                    <div class="p-2 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 013-3h3m7 4V4a2 2 0 00-2-2H9a2 2 0 00-2 2v16a2 2 0 002 2h6a2 2 0 002-2z" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>

              <!-- TABEL DETAIL -->
              <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-3 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                  <h2 class="text-sm font-semibold text-gray-900">Detail Transaksi</h2>
                </div>
                <div class="overflow-x-auto">
                  <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-100 text-[11px] uppercase text-gray-500 tracking-wide">
                      <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Kasir</th>
                        <th class="px-6 py-3">Produk</th>
                        <th class="px-6 py-3 text-center">Jumlah</th>
                        <th class="px-6 py-3 text-right">Total</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                      <tr v-for="row in detail" :key="row.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-3 text-xs text-gray-600">{{ row.tanggal }}</td>
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">
                          <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-[11px] font-semibold">
                              {{ row.kasir.charAt(0).toUpperCase() }}
                            </div>
                            {{ row.kasir }}
                          </div>
                        </td>
                        <td class="px-6 py-3 text-xs text-gray-600">{{ row.produk }}</td>
                        <td class="px-6 py-3 text-center">
                          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700">
                            {{ row.jumlah }}
                          </span>
                        </td>
                        <td class="px-6 py-3 text-right text-sm font-semibold text-gray-900">
                          Rp {{ format(row.total) }}
                        </td>
                      </tr>
                      <tr v-if="detail.length === 0">
                        <td colspan="5" class="py-10 text-center">
                          <div class="flex flex-col items-center justify-center text-gray-400">
                            <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-xs">
                              Tidak ada data transaksi pada periode ini.
                            </p>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </section>
        </main>
      </div>
    </div>
  </div>
</template>



<script setup>
import axios from 'axios'

const config = useRuntimeConfig()
const admin = ref(null)
const loading = ref(false)
const dateStart = ref('')
const dateEnd = ref('')
const summary = ref({
  transaksi: 0,
  omzet: 0,
  produk_terjual: 0,
  kasir_aktif: 0,
})
const detail = ref([])

const format = (num) => new Intl.NumberFormat('id-ID').format(num)

onMounted(() => {
  const d = sessionStorage.getItem('admin')
  if(!d || JSON.parse(d).level !== 'super_admin') {
    navigateTo('/login')
    return
  }
  admin.value = JSON.parse(d)
  
  // Set default range 30 hari
  const now = new Date()
  dateEnd.value = now.toISOString().substring(0,10)
  const past = new Date()
  past.setDate(past.getDate()-30)
  dateStart.value = past.toISOString().substring(0,10)
  
  fetchLaporan()
})

const fetchLaporan = async () => {
  loading.value = true
  try {
    const { data } = await axios.get(`${config.public.apiBase}/laporan`, {
      params: { start: dateStart.value, end: dateEnd.value }
    })
    
    // Pastikan data detail ada sebelum diassign
    if (data) {
      detail.value = data.detail || []
      summary.value = data.summary || { transaksi: 0, omzet: 0, produk_terjual: 0, kasir_aktif: 0 }
    }
  } catch (error) {
    console.error("Fetch Error:", error)
    detail.value = []
    summary.value = { transaksi: 0, omzet: 0, produk_terjual: 0, kasir_aktif: 0 }
  } finally {
    // Memberikan delay kecil agar transisi loading halus
    setTimeout(() => {
      loading.value = false
    }, 300)
  }
}

const exportExcel = () => {
  const url = `${config.public.apiBase}/laporan/export?start=${dateStart.value}&end=${dateEnd.value}`
  window.open(url, '_blank')
}
</script>