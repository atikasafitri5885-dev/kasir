<template>
  <div class="flex min-h-screen bg-gray-50">
    <!-- Sidebar (Collapsible) -->
    <div class="w-64 bg-white border-r border-gray-200 flex-shrink-0">
      <SidebarAdmin :admin="admin" />
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
      <!-- Header -->
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
        <div>
          <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
          <p class="text-xs text-gray-500 mt-0.5">
            Kelola admin & pantau aktivitas sistem kasir.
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

      <!-- Main Content Area -->
      <main class="flex-1 overflow-y-auto p-6">

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

          <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Total Admin</p>
                <p class="text-2xl font-semibold text-blue-900">{{ stats.total }}</p>
              </div>
              <div class="h-10 w-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <Icon icon="solar:users-group-two-rounded-bold" class="w-5 h-5" />
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Admin Aktif</p>
                <p class="text-2xl font-semibold text-blue-600">{{ stats.active }}</p>
              </div>
              <div class="h-10 w-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <Icon icon="solar:check-circle-bold" class="w-5 h-5" />
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Menunggu Persetujuan</p>
                <p class="text-2xl font-semibold text-blue-600">{{ stats.pending }}</p>
              </div>
              <div class="h-10 w-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <Icon icon="solar:clock-circle-bold" class="w-5 h-5" />
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Admin Terblokir</p>
                <p class="text-2xl font-semibold text-blue-600">{{ stats.blocked }}</p>
              </div>
              <div class="h-10 w-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                <Icon icon="solar:forbidden-circle-bold" class="w-5 h-5" />
              </div>
            </div>
          </div>

        </div>

        <!-- Chart -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

          <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-sm font-semibold text-gray-900">Riwayat Penjualan 7 Hari Terakhir</h3>
              <span class="text-[11px] text-gray-400">Data dari laporan transaksi</span>
            </div>
            <div class="w-full h-56 rounded-lg bg-white border border-gray-100 p-3">
              <SalesLineChart :labels="chartLabels" :values="chartData" />
            </div>
          </div>

          <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <h4 class="text-sm font-semibold text-gray-900 mb-2">Insight Penjualan</h4>
            <p class="text-xs text-gray-600 mb-3">Chart menunjukkan jumlah transaksi per hari.</p>
            <ul class="space-y-1.5 text-xs text-gray-600">
              <li>• Puncak transaksi: <span class="font-semibold">{{ chartMaxLabel }}</span></li>
              <li>• Total 7 hari: <span class="font-semibold">{{ totalSales7Days }} transaksi</span></li>
            </ul>

            <NuxtLink
              to="/admin/laporan"
              class="mt-4 inline-flex items-center justify-center px-3 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition"
            >
              Buka Laporan Detail
              <Icon icon="solar:alt-arrow-right-linear" class="w-3.5 h-3.5 ml-1" />
            </NuxtLink>
          </div>

        </div>

        <!-- Pending -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

          <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200 shadow-sm">

            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between bg-gray-50/60">
              <div class="flex items-center gap-2">
                <h3 class="text-sm font-semibold text-gray-900">Admin Pending</h3>
                <span class="text-[11px] text-gray-400">{{ pendingAdmins.length }} user</span>
              </div>

              <NuxtLink
                to="/admin/admin"
                class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:text-blue-700"
              >
                Lihat Semua
                <Icon icon="solar:alt-arrow-right-linear" class="w-3.5 h-3.5" />
              </NuxtLink>
            </div>

            <div class="flex-1">
              <table class="w-full text-sm">

                <thead class="bg-gray-50 text-[11px] uppercase text-gray-500 border-b border-gray-100">
                  <tr>
                    <th class="px-5 py-2 text-left font-semibold">Nama</th>
                    <th class="px-5 py-2 text-left font-semibold hidden md:table-cell">Email</th>
                    <th class="px-5 py-2 text-right font-semibold">Aksi</th>
                  </tr>
                </thead>

                <tbody>

                  <tr
                    v-for="adm in pendingAdmins.slice(0, 8)"
                    :key="adm.id"
                    class="hover:bg-blue-50/60 transition-colors"
                  >

                    <td class="px-5 py-3 border-b border-gray-50">

                      <div class="flex items-center gap-3">

                        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-semibold">
                          {{ adm.username.charAt(0).toUpperCase() }}
                        </div>

                        <div>
                          <p class="text-sm font-medium text-gray-900">{{ adm.username }}</p>
                          <p class="text-[11px] text-gray-500 md:hidden">{{ adm.email }}</p>
                          <p class="text-[11px] text-blue-600">
                            {{ adm.status === "pending" ? "Akun baru" : "Edit profil pending" }}
                          </p>
                        </div>

                      </div>

                    </td>

                    <td class="px-5 py-3 border-b border-gray-50 text-xs text-gray-500 hidden md:table-cell">
                      {{ adm.email }}
                    </td>

                    <td class="px-5 py-3 border-b border-gray-50 text-right">

                      <div class="inline-flex items-center gap-1.5">

                        <button
                          v-if="adm.status === 'pending'"
                          @click="approveAdmin(adm.id)"
                          class="p-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 transition"
                          title="Setujui akun baru"
                        >
                          <Icon icon="solar:check-circle-linear" class="w-4 h-4" />
                        </button>

                        <button
                          v-if="adm.status === 'pending'"
                          @click="rejectAdmin(adm.id)"
                          class="p-1.5 rounded-md bg-gray-900 text-amber-300 hover:bg-black transition"
                          title="Blokir akun"
                        >
                          <Icon icon="solar:close-circle-linear" class="w-4 h-4" />
                        </button>

                        <NuxtLink
                          v-if="adm.status === 'active' && adm.edit_request_status === 'pending'"
                          to="/admin/admin"
                          class="p-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 transition inline-flex items-center"
                          title="Review permintaan edit profil"
                        >
                          <Icon icon="solar:pen-2-linear" class="w-4 h-4" />
                        </NuxtLink>

                      </div>

                    </td>

                  </tr>

                  <tr v-if="pendingAdmins.length === 0">
                    <td colspan="3" class="px-5 py-10 text-center text-gray-400 text-sm">
                      Tidak ada admin menunggu persetujuan.
                    </td>
                  </tr>

                </tbody>

              </table>
            </div>

          </div>

          <!-- Quick Access -->
          <div class="space-y-4">

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">

              <h3 class="text-sm font-semibold text-gray-900 mb-4">Akses Cepat</h3>

              <div class="space-y-3">

                <NuxtLink
                  to="/admin/admin"
                  class="flex items-center p-3 rounded-lg border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition group"
                >
                  <div class="p-2 mr-3 rounded-lg bg-blue-100 text-blue-700 group-hover:bg-blue-400 group-hover:text-white transition">
                    <Icon icon="solar:users-group-rounded-bold" class="w-4.5 h-4.5" />
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-gray-900">Kelola Admin</p>
                    <p class="text-[11px] text-gray-500">Tambah, edit, atau blokir pengguna</p>
                  </div>
                </NuxtLink>

                <NuxtLink
                  to="/admin/laporan"
                  class="flex items-center p-3 rounded-lg border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition group"
                >
                  <div class="p-2 mr-3 rounded-lg bg-blue-100 text-blue-700 group-hover:bg-blue-400 group-hover:text-white transition">
                    <Icon icon="solar:chart-square-bold" class="w-4.5 h-4.5" />
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-gray-900">Lihat Laporan</p>
                    <p class="text-[11px] text-gray-500">Statistik penjualan & ekspor</p>
                  </div>
                </NuxtLink>

                <NuxtLink
                  to="/admin/profile"
                  class="flex items-center p-3 rounded-lg border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition group"
                >
                  <div class="p-2 mr-3 rounded-lg bg-blue-100 text-blue-700 group-hover:bg-blue-400 group-hover:text-white transition">
                    <Icon icon="solar:user-rounded-bold" class="w-4.5 h-4.5" />
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-gray-900">Profil Saya</p>
                    <p class="text-[11px] text-gray-500">Kelola data dan password akun</p>
                  </div>
                </NuxtLink>

              </div>

            </div>

          </div>

        </div>

      </main>
    </div>
  </div>
</template>

<script setup>
import axios from "axios";
import { Icon } from "@iconify/vue";
import SalesLineChart from "~/components/SalesLineChart.vue";

const config = useRuntimeConfig();
const admin = ref(null);
const stats = ref({
  total: 0,
  active: 0,
  pending: 0,
  blocked: 0,
  total_transaksi: 0,
  total_omzet: 0,
  produk_terjual: 0
});

const pendingAdmins = ref([]);
const currentDate = ref("");
const currentTime = ref("");

const chartLabels = ref([]);
const chartData = ref([]);

const chartMaxLabel = computed(() => {
  if (!chartData.value.length || Math.max(...chartData.value) === 0) return "-";
  const max = Math.max(...chartData.value);
  const idx = chartData.value.indexOf(max);
  return `${chartLabels.value[idx]} (${max})`;
});

const totalSales7Days = computed(() =>
  chartData.value.reduce((a, b) => a + b, 0)
);

const updateDateTime = () => {
  const now = new Date();
  currentDate.value = now.toLocaleDateString("id-ID", {
    weekday: "long", year: "numeric", month: "long", day: "numeric",
  });
  currentTime.value = now.toLocaleTimeString("id-ID", {
    hour: "2-digit", minute: "2-digit",
  });
};

onMounted(() => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData) return navigateTo("/login");
  admin.value = JSON.parse(adminData);
  
  if (admin.value.level !== "super_admin") return navigateTo("/kasir/kategori");

  fetchStats();
  fetchPendingAdmins();
  fetchSalesHistory();
  updateDateTime();
  setInterval(updateDateTime, 60000);
});

const fetchStats = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/admin/stats`);
    stats.value = {
      total: data.total || 0,
      active: data.active || 0,
      pending: data.pending || 0,
      blocked: data.blocked || 0,
      total_transaksi: data.total_transaksi || 0,
      total_omzet: data.total_omzet || 0,
      produk_terjual: data.produk_terjual || 0
    };
  } catch (error) {
    console.error("Gagal mengambil statistik:", error);
  }
};

const fetchPendingAdmins = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/admin/pending`);
    pendingAdmins.value = Array.isArray(data) ? data : [];
  } catch (error) {
    console.error("Gagal mengambil data pending:", error);
  }
};

const fetchSalesHistory = async () => {
  try {
    const today = new Date();
    const startDate = new Date(today.getTime() - 6 * 24 * 60 * 60 * 1000);
    
    const start = startDate.toISOString().split('T')[0];
    const end = today.toISOString().split('T')[0];

    const { data } = await axios.get(`${config.public.apiBase}/laporan`, {
      params: { start, end },
    });

    if (data && data.detail) {
      const perTanggal = {};
      
      for (let i = 0; i < 7; i++) {
        const d = new Date(startDate);
        d.setDate(d.getDate() + i);
        perTanggal[d.toISOString().split('T')[0]] = 0;
      }

      data.detail.forEach((row) => {
        const tglKey = row.tanggal.split(" ")[0]; 
        if (perTanggal.hasOwnProperty(tglKey)) {
          perTanggal[tglKey] += 1;
        }
      });

      const sortedKeys = Object.keys(perTanggal).sort();
      chartLabels.value = sortedKeys.map(k => {
        const [y, m, d] = k.split("-");
        return `${d}/${m}`;
      });
      chartData.value = sortedKeys.map((k) => perTanggal[k]);
    }
  } catch (error) {
    console.error("Sales history error:", error);
  }
};

const approveAdmin = async (id) => {
  try {
    await axios.post(`${config.public.apiBase}/admin/${id}/approve`);
    fetchStats();
    fetchPendingAdmins();
  } catch {
    alert("Gagal menyetujui admin!");
  }
};

const rejectAdmin = async (id) => {
  if (confirm("Yakin ingin blokir admin ini?")) {
    try {
      await axios.post(`${config.public.apiBase}/admin/${id}/block`);
      fetchStats();
      fetchPendingAdmins();
    } catch {
      alert("Gagal memblokir admin!");
    }
  }
};
</script>