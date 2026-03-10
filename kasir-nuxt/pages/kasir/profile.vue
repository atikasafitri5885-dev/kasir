<template>
  <div class="ml-64 min-h-screen bg-gray-50">
    <div class="max-w-7xl px-8 py-8 mx-auto">
      <!-- Header -->
      <div class="flex items-center justify-between mb-8">
        <div>
          <h2 class="text-3xl font-extrabold text-gray-900">Profil Saya</h2>
          <p class="text-sm text-gray-500 mt-1">Informasi akun.</p>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-20">
        <svg class="animate-spin h-12 w-12 text-blue-500 mx-auto mb-6" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V1.5C6.201 1.5 1.5 6.201 1.5 12H4z"></path>
        </svg>
        <p class="text-gray-600 font-semibold">Memuat data profil...</p>
      </div>

      <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Card kiri: Avatar/info -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-0 text-center relative overflow-hidden">
            <!-- Cover Gradient -->
            <div class="h-28 bg-gradient-to-r from-blue-500 to-blue-600 w-full rounded-t-lg"></div>
            <div class="relative z-10 -mt-14 flex flex-col items-center px-6 pb-8">
              <div class="w-32 h-32 rounded-full bg-white p-3 shadow-xl border-8 border-white flex items-center justify-center text-5xl font-extrabold text-blue-600">
                {{ inisial(profile.username) }}
              </div>
              <h2 class="text-2xl font-extrabold text-gray-900 mt-6 truncate max-w-xs">
                {{ profile.username }}
              </h2>
              <p class="text-sm text-gray-500 mb-3 truncate max-w-xs">
                {{ profile.email }}
              </p>
              <span class="inline-block px-4 py-1 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold uppercase tracking-wider border border-blue-200 mb-3">
                {{ profile.level || "Kasir" }}
              </span>
              <span
                :class="profile.status === 'active' ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-700 border-red-100'"
                class="inline-block px-4 py-1 rounded-full text-sm font-semibold border"
              >
                {{ profile.status === "active" ? "Aktif" : "Tidak Aktif" }}
              </span>
            </div>
          </div>
        </div>

        <!-- Card kanan: Edit profil -->
        <div class="lg:col-span-2 flex items-center">
          <div class="w-full">
            <div class="bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden">
              <div class="px-6 py-5 border-b border-gray-100 bg-blue-50 flex items-center gap-4">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <h3 class="font-bold text-gray-900 text-lg">Edit Data Profil</h3>
              </div>
              <div class="p-8">
                <!-- Alert status approval -->
                <div v-if="showPendingAlert && editRequestStatus === 'pending'" class="bg-yellow-50 text-yellow-700 px-5 py-3 rounded-lg text-sm mb-5 font-semibold shadow-inner flex items-center justify-between">
                  <span>Perubahan profil menunggu persetujuan Super Admin.</span>
                  <button @click="showPendingAlert = false" class="ml-4 text-yellow-800 hover:text-yellow-900">✕</button>
                </div>
                <div v-if="showRejectedAlert && editRequestStatus === 'rejected'" class="bg-red-50 text-red-700 px-5 py-3 rounded-lg text-sm mb-5 font-semibold shadow-inner flex items-center justify-between">
                  <span>Perubahan profil sebelumnya ditolak oleh Super Admin. Silakan ajukan lagi.</span>
                  <button @click="showRejectedAlert = false" class="ml-4 text-red-800 hover:text-red-900">✕</button>
                </div>
                <div v-if="showLockedAlert && isLocked" class="bg-blue-50 text-blue-700 px-5 py-3 rounded-lg text-sm mb-5 font-semibold shadow-inner flex items-center justify-between">
                  <span>Anda baru dapat mengajukan perubahan profil lagi setelah 2 hari sejak perubahan terakhir disetujui.</span>
                  <button @click="showLockedAlert = false" class="ml-4 text-blue-800 hover:text-blue-900">✕</button>
                </div>

                <form @submit.prevent="updateProfile" class="space-y-7">
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
                    <input
                      v-model="formProfile.username"
                      required
                      :disabled="editRequestStatus === 'pending' || isLocked"
                      class="w-full border border-gray-300 rounded-lg shadow-sm focus:ring-blue-400 focus:border-blue-400 text-sm px-5 py-3 bg-white focus:bg-white transition disabled:bg-gray-100 disabled:cursor-not-allowed"
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input
                      v-model="formProfile.email"
                      type="email"
                      required
                      :disabled="editRequestStatus === 'pending' || isLocked"
                      class="w-full border border-gray-300 rounded-lg shadow-sm focus:ring-blue-400 focus:border-blue-400 text-sm px-5 py-3 bg-white focus:bg-white transition disabled:bg-gray-100 disabled:cursor-not-allowed"
                    />
                  </div>
                  <div class="pt-3 text-right">
                    <button
                      type="submit"
                      :disabled="updating || editRequestStatus === 'pending' || isLocked"
                      class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-md transition disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                      {{ updating ? "Menyimpan..." : "Simpan" }}
                    </button>
                  </div>
                  <div v-if="profileSuccess" class="bg-green-50 text-green-600 px-4 py-3 rounded-lg text-sm mt-3 shadow-inner font-semibold">
                    {{ profileSuccess }}
                  </div>
                  <div v-if="profileError" class="bg-red-50 text-red-600 px-4 py-3 rounded-lg text-sm mt-3 shadow-inner font-semibold">
                    {{ profileError }}
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({ layout: "kasir" });

import axios from "axios";
import { ref, reactive, onMounted } from "vue";
import { useRouter } from "vue-router";

const config = useRuntimeConfig();
const router = useRouter();

const admin = ref(null);
const profile = reactive({
  id: null,
  username: "",
  email: "",
  level: "",
  status: "",
});
const formProfile = reactive({
  username: "",
  email: "",
});

const profileSuccess = ref("");
const profileError = ref("");
const updating = ref(false);
const loading = ref(true);

// status approval
const editRequestStatus = ref("");
const lastEditRequest = ref("");
const isLocked = ref(false);

// Variabel untuk kontrol visibility alert
const showPendingAlert = ref(false);
const showRejectedAlert = ref(false);
const showLockedAlert = ref(false);

// Method untuk auto-hide alert
const showTemporaryAlert = (alertType, duration = 5000) => {
  if (alertType === "pending") {
    showPendingAlert.value = true;
    setTimeout(() => {
      showPendingAlert.value = false;
    }, duration);
  } else if (alertType === "rejected") {
    showRejectedAlert.value = true;
    setTimeout(() => {
      showRejectedAlert.value = false;
    }, duration);
  } else if (alertType === "locked") {
    showLockedAlert.value = true;
    setTimeout(() => {
      showLockedAlert.value = false;
    }, duration);
  }
};

onMounted(async () => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData) {
    router.push("/login");
    return;
  }
  admin.value = JSON.parse(adminData);

  await fetchProfile();
});

const fetchProfile = async () => {
  loading.value = true;
  try {
    const { data } = await axios.get(
      `${config.public.apiBase}/admin/profile/${admin.value.id}`
    );

    profile.id = data.id_admin;
    profile.username = data.username;
    profile.email = data.email;
    profile.level = data.level;
    profile.status = data.status;

    // jika ada pending data, tampilkan di form
    formProfile.username = data.pending_username || data.username;
    formProfile.email = data.pending_email || data.email;

    editRequestStatus.value = data.edit_request_status || "";
    lastEditRequest.value = data.last_edit_request;

    // Trigger alert berdasarkan status
    if (editRequestStatus.value === "pending") {
      showTemporaryAlert("pending", 5000);
    } else if (editRequestStatus.value === "rejected") {
      showTemporaryAlert("rejected", 5000);
    }

    // hitung lock 2 hari setelah approved
    isLocked.value = false;
    if (editRequestStatus.value === "approved" && lastEditRequest.value) {
      const twoDays = 1000 * 60 * 60 * 24 * 2;
      const diff = new Date() - new Date(lastEditRequest.value);
      if (diff < twoDays) {
        isLocked.value = true;
        showTemporaryAlert("locked", 5000);
      }
    }
  } catch (error) {
    console.error("Error fetching profile:", error);
    profileError.value = "Gagal memuat data profil";
    setTimeout(() => {
      profileError.value = "";
    }, 5000);
  } finally {
    loading.value = false;
  }
};

function inisial(nama) {
  if (!nama) return "";
  return nama
    .trim()
    .split(" ")
    .map((x) => x[0].toUpperCase())
    .join("")
    .slice(0, 2);
}

async function updateProfile() {
  updating.value = true;
  profileSuccess.value = "";
  profileError.value = "";

  if (editRequestStatus.value === "pending") {
    profileError.value =
      "Perubahan sebelumnya masih menunggu persetujuan Super Admin.";
    updating.value = false;
    setTimeout(() => {
      profileError.value = "";
    }, 5000);
    return;
  }

  if (isLocked.value) {
    profileError.value =
      "Perubahan hanya bisa diajukan lagi setelah 2 hari sejak disetujui.";
    updating.value = false;
    setTimeout(() => {
      profileError.value = "";
    }, 5000);
    return;
  }

  try {
    const { data } = await axios.post(
      `${config.public.apiBase}/admin/profile/${admin.value.id}/request-edit`,
      {
        username: formProfile.username,
        email: formProfile.email,
      }
    );

    profileSuccess.value =
      data.message || "Perubahan dikirim untuk persetujuan.";
    editRequestStatus.value = "pending";

    await fetchProfile();

    setTimeout(() => {
      profileSuccess.value = "";
    }, 3000);
  } catch (error) {
    console.error("Error updating profile:", error);
    if (error.response?.status === 422) {
      const errs = error.response?.data?.errors;
      if (errs) {
        profileError.value = Object.values(errs)
          .map((arr) => arr.join(", "))
          .join(" ");
      } else {
        profileError.value = error.response?.data?.message || "Validasi gagal.";
      }
    } else {
      profileError.value =
        error.response?.data?.message || "Gagal memperbarui profil.";
    }
    setTimeout(() => {
      profileError.value = "";
    }, 5000);
  } finally {
    updating.value = false;
  }
}
</script>
