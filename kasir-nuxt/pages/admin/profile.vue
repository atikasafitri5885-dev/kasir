<template>
  <div>
    <SidebarAdmin :admin="admin" />

    <div class="ml-64 flex min-h-screen bg-gray-50">
      <div class="flex-1 px-10 py-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
          <div>
            <h1 class="text-xl font-semibold text-gray-900">Profil Admin</h1>
            <p class="text-xs text-gray-500 mt-1">
              Kelola informasi akun, foto profil, dan keamanan Anda.
            </p>
          </div>
        </div>

        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
          <!-- Kartu Profil Samping -->
          <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
              <div class="h-1 w-full bg-blue-600"></div>
              <div class="p-6 text-center">
                <div class="relative w-28 h-28 mx-auto mb-4 group">
                  <div class="w-full h-full rounded-full bg-blue-600 flex items-center justify-center text-3xl font-semibold text-white border-4 border-blue-600">
                    <img
                      v-if="previewImage || admin?.image_url"
                      :src="previewImage || admin.image_url"
                      alt="Foto Profil"
                      class="w-full h-full rounded-full object-cover border-[3px] border-blue-600"
                    />
                    <span v-else>
                      {{ admin?.username?.substring(0, 2).toUpperCase() }}
                    </span>
                  </div>
                  <label class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-full opacity-0 group-hover:opacity-100 transition cursor-pointer">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <input type="file" class="hidden" accept="image/*" @change="handleFileChange" />
                  </label>
                </div>
                <h2 class="text-lg font-semibold text-gray-900">{{ admin?.username }}</h2>
                <p class="text-xs text-gray-500 mb-4">{{ admin?.email }}</p>
                <div class="flex justify-center gap-2 mb-4">
                  <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-semibold uppercase tracking-wide border border-blue-200">
                    {{ admin?.level === 'super_admin' ? 'Super Admin' : 'Kasir' }}
                  </span>
                  <span
                    :class="admin?.status === 'active' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200'"
                    class="px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide border"
                  >
                    {{ admin?.status === 'active' ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </div>
                <button
                  v-if="selectedFile"
                  @click="uploadPhoto"
                  class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition flex items-center justify-center gap-2"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                  </svg>
                  Simpan Foto
                </button>
              </div>
            </div>
          </div>

          <!-- Kolom Form -->
          <div class="lg:col-span-2 space-y-6">
            <!-- Edit Profil -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
              <div class="px-6 py-3 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Edit Profil</h3>
              </div>
              <div class="p-6">
                <form @submit.prevent="updateProfile" class="space-y-6">
                  <div class="grid grid-cols-1 gap-6 border-b border-dashed border-gray-200 pb-4">
                    <div>
                      <label class="block text-xs font-semibold text-gray-700 mb-1.5">Username</label>
                      <input
                        type="text"
                        v-model="form.username"
                        required
                        class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2.5 bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-400 focus:border-blue-400 transition"
                      />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-gray-700 mb-1.5">Email</label>
                      <input
                        type="email"
                        v-model="form.email"
                        required
                        class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2.5 bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-400 focus:border-blue-400 transition"
                      />
                    </div>
                  </div>
                  <div v-if="formError" class="text-xs text-red-600 mt-1">
                    {{ formError }}
                  </div>
                  <div class="pt-3 flex justify-end">
                    <button
                      type="submit"
                      class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition"
                    >
                      Simpan Profil
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Password -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
              <div class="px-6 py-3 border-b border-gray-100 bg-gray-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                </div>
                <h3 class="text-sm font-semibold text-gray-900">Keamanan & Password</h3>
              </div>
              <div class="p-6">
                <form @submit.prevent="changePassword" class="space-y-6">
                  <div class="border-b border-dashed border-gray-200 pb-4 space-y-4">
                    <div>
                      <label class="block text-xs font-semibold text-gray-700 mb-1.5">Password Lama</label>
                      <input
                        type="password"
                        v-model="formPass.old_password"
                        required
                        placeholder="••••••••"
                        class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2.5 bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-400 focus:border-blue-400 transition"
                      />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Password Baru</label>
                        <input
                          type="password"
                          v-model="formPass.new_password"
                          required
                          placeholder="••••••••"
                          class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2.5 bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-400 focus:border-blue-400 transition"
                        />
                      </div>
                      <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                        <input
                          type="password"
                          v-model="formPass.confirm_password"
                          required
                          placeholder="••••••••"
                          class="w-full border border-gray-200 rounded-lg text-sm px-3 py-2.5 bg-gray-50 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-400 focus:border-blue-400 transition"
                        />
                      </div>
                    </div>
                  </div>
                  <div class="pt-3 flex justify-end">
                    <button
                      type="submit"
                      class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition"
                    >
                      Simpan Password
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <!-- end kolom form -->
        </div>
      </div>
    </div>
  </div>
</template>


<script setup>
import axios from "axios";
const config = useRuntimeConfig();
const admin = ref(null);
const admins = ref([]);
const form = ref({ username: "", email: "" });
const formPass = ref({
  old_password: "",
  new_password: "",
  confirm_password: "",
});
const selectedFile = ref(null);
const previewImage = ref(null);
const formError = ref("");

onMounted(async () => {
  const d = sessionStorage.getItem("admin");
  if (!d || JSON.parse(d).level !== "super_admin") {
    navigateTo("/login");
    return;
  }
  admin.value = JSON.parse(d);
  form.value.username = admin.value.username;
  form.value.email = admin.value.email;

  try {
    const { data } = await axios.get(`${config.public.apiBase}/admin`);
    admins.value = data;
  } catch {
    admins.value = [];
  }
});

const handleFileChange = (event) => {
  const file = event.target.files[0];
  if (file) {
    selectedFile.value = file;
    previewImage.value = URL.createObjectURL(file);
  }
};

const uploadPhoto = async () => {
  if (!selectedFile.value) return;
  const formData = new FormData();
  formData.append("image", selectedFile.value);
  formData.append("_method", "PUT");
  try {
    const { data } = await axios.post(
      `${config.public.apiBase}/admin/${admin.value.id}/photo`,
      formData,
      {
        headers: { "Content-Type": "multipart/form-data" },
      }
    );
    alert("Foto profil berhasil diperbarui!");
    admin.value.image_url = data.image_url;
    sessionStorage.setItem("admin", JSON.stringify(admin.value));
    selectedFile.value = null;
  } catch {
    alert("Gagal upload foto. Pastikan ukuran file tidak terlalu besar.");
  }
};

// ✅ FIXED: checkDuplicate
const checkDuplicate = (email, username, ignoreId) => {
  return admins.value.find(
    (a) => (a.email === email || a.username === username) && a.id !== ignoreId
  );
};

const getAdmins = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/admin`);
    admins.value = data;
  } catch {
    admins.value = [];
  }
};

// ✅ FIXED: updateProfile - kirim FULL data sesuai backend
const updateProfile = async () => {
  formError.value = "";
  
  if (checkDuplicate(form.value.email, form.value.username, admin.value.id)) {
    formError.value = "Email atau Username sudah dipakai admin lain!";
    return;
  }
  
  try {
    // ✅ FULL DATA sesuai backend update()
    const response = await axios.put(`${config.public.apiBase}/admin/${admin.value.id}`, {
      username: form.value.username,
      email: form.value.email,
      level: admin.value.level,  // ✅ tambah level
      password: "",              // ✅ kosong = tidak update password
    });
    
    alert("Profil berhasil diperbarui!");
    
    // ✅ FIXED: sessionStorage benar
    admin.value.username = form.value.username;
    admin.value.email = form.value.email;
    sessionStorage.setItem("admin", JSON.stringify(admin.value));
    
    // Refresh admins untuk validasi
    await getAdmins();
    
  } catch (error) {
    // ✅ ERROR HANDLING lengkap
    if (error.response?.status === 422) {
      formError.value = error.response.data.message || 'Validasi gagal!';
    } else {
      formError.value = 'Gagal memperbarui profil. Silakan coba lagi.';
    }
    console.error('Update error:', error.response?.data);
  }
};

// ✅ FIXED: changePassword
const changePassword = async () => {
  if (formPass.value.new_password !== formPass.value.confirm_password) {
    alert("Password baru tidak sama.");
    return;
  }
  
  if (formPass.value.new_password.length < 6) {
    alert("Password minimal 6 karakter.");
    return;
  }
  
  try {
    await axios.put(`${config.public.apiBase}/admin/${admin.value.id}`, {
      password: formPass.value.new_password,
      username: form.value.username,  // kirim data lengkap
      email: form.value.email,
      level: admin.value.level,
    });
    
    alert("Password berhasil diubah!");
    formPass.value = {
      old_password: "",
      new_password: "",
      confirm_password: "",
    };
  } catch (error) {
    if (error.response?.status === 422) {
      alert(error.response.data.message || 'Password tidak valid!');
    } else {
      alert("Gagal mengubah password.");
    }
  }
};
</script>
