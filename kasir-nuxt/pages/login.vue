<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4">
    <div class="bg-white shadow-2xl rounded-2xl px-10 py-12 w-full max-w-md border border-gray-100">
      
      <div class="text-center mb-10">
        <h1 class="text-3xl font-black text-blue-600 tracking-tighter uppercase">KASIR 71</h1>
        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[3px]">Enterprise System</p>
      </div>

      <div v-if="error" class="mb-4 bg-red-50 text-red-700 p-3 rounded-lg text-xs font-bold border border-red-200">⚠️ {{ error }}</div>
      <div v-if="success" class="mb-4 bg-green-50 text-green-700 p-3 rounded-lg text-xs font-bold border border-green-200">✅ {{ success }}</div>

      <form v-if="activeTab === 'login'" @submit.prevent="handleLogin" class="space-y-6">
        <input v-model="form.email" type="email" placeholder="Email" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" required />
        <input v-model="form.password" type="password" placeholder="Password" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" required />
        <button type="submit" :disabled="loading" class="w-full bg-blue-600 text-white font-black py-4 rounded-xl shadow-lg active:scale-95 transition">
          {{ loading ? 'LOADING...' : 'MASUK' }}
        </button>
        <div class="flex justify-between text-[11px] font-bold uppercase">
          <button type="button" @click="activeTab = 'register'" class="text-gray-400 hover:text-blue-600">Daftar</button>
          <button type="button" @click="openForgotFlow" class="text-blue-600 hover:underline">Lupa password?</button>
        </div>
      </form>

      <form v-else-if="activeTab === 'register'" @submit.prevent="handleRegister" class="space-y-5">
        <div class="text-center mb-2">
          <h3 class="text-lg font-black text-gray-900 uppercase">Daftar Kasir Baru</h3>
        </div>
        <input v-model="regForm.username" type="text" placeholder="Nama Lengkap" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" required />
        <input v-model="regForm.email" type="email" placeholder="Email" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" required />
        <input v-model="regForm.password" type="password" placeholder="Password" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" required />
        
        <button type="submit" :disabled="loading" class="w-full bg-blue-600 text-white font-black py-4 rounded-xl shadow-lg active:scale-95 transition">
          {{ loading ? 'MENDAFTAR...' : 'DAFTAR SEKARANG' }}
        </button>
        
        <button type="button" @click="backToLogin" class="w-full text-center text-[10px] text-gray-400 font-bold hover:text-gray-600 uppercase">
          Sudah punya akun? Kembali ke Login
        </button>
      </form>

      <div v-else-if="activeTab === 'forgot'" class="space-y-6">
        <div class="text-center">
          <h3 class="text-lg font-black text-gray-900 uppercase">Pemulihan Akun</h3>
          <div class="flex justify-center gap-1 mt-2">
            <div v-for="i in 4" :key="i" class="h-1 w-8 rounded" :class="forgotStep >= i ? 'bg-blue-600' : 'bg-gray-200'"></div>
          </div>
          <p class="mt-2 text-[10px] text-gray-400 font-bold uppercase">Langkah {{ forgotStep }} dari 4</p>
        </div>

        <div v-if="forgotStep === 1" class="space-y-4">
          <label class="text-[10px] font-bold text-gray-400 uppercase">Email Akun Kasir/Admin</label>
          <input v-model="targetEmail" type="email" placeholder="akun.kasir@email.com" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" />
          <button @click="nextToStep2" :disabled="loading" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl uppercase text-xs shadow-md disabled:opacity-50">
            {{ loading ? 'MENGECEK...' : 'Lanjut' }}
          </button>
        </div>

        <div v-if="forgotStep === 2" class="space-y-4">
          <label class="text-[10px] font-bold text-gray-400 uppercase">Kirim Kode OTP ke Email Anda</label>
          <p class="text-[9px] text-gray-500 italic lowercase">* Masukkan email pribadi Anda untuk menerima kode.</p>
          <input v-model="senderEmail" type="email" placeholder="email.pribadi@gmail.com" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-blue-500" />
          <div class="grid grid-cols-2 gap-2">
            <button @click="forgotStep = 1" class="bg-gray-200 text-gray-600 font-bold py-3 rounded-xl uppercase text-xs">Kembali</button>
            <button @click="handleRequestOtp" :disabled="loading" class="bg-blue-600 text-white font-bold py-3 rounded-xl uppercase text-xs shadow-md">
              {{ loading ? 'MENGIRIM...' : 'Kirim OTP' }}
            </button>
          </div>
        </div>

        <div v-if="forgotStep === 3" class="space-y-4">
          <label class="text-[10px] font-bold text-gray-400 uppercase">Masukkan Kode OTP</label>
          <p class="text-[10px] text-gray-500 italic">Cek kode di email: <b>{{ senderEmail }}</b></p>
          <input v-model="otpCode" type="text" placeholder="000000" class="w-full px-4 py-3 border rounded-xl bg-gray-50 text-center font-bold tracking-[1em]" maxlength="6" />
          <button @click="verifyOtpFrontend" class="w-full bg-orange-500 text-white font-bold py-3 rounded-xl uppercase text-xs shadow-md">Verifikasi Kode</button>
        </div>

        <div v-if="forgotStep === 4" class="space-y-4">
          <label class="text-[10px] font-bold text-gray-400 uppercase">Password Baru</label>
          <input v-model="newPassword" type="password" placeholder="Min. 6 Karakter" class="w-full px-4 py-3 border rounded-xl bg-gray-50 outline-none focus:border-red-500" />
          <button @click="handleResetFinal" :disabled="loading" class="w-full bg-red-600 text-white font-bold py-3 rounded-xl uppercase text-xs shadow-md">Simpan Password</button>
        </div>

        <button @click="backToLogin" class="w-full text-center text-[10px] text-gray-400 font-bold hover:text-gray-600 uppercase">Batal & Kembali</button>
      </div>

    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
definePageMeta({ layout: false })
const config = useRuntimeConfig()

const activeTab = ref('login')
const forgotStep = ref(1)
const loading = ref(false)
const error = ref("")
const success = ref("")

const form = ref({ email: "", password: "" })
const regForm = ref({ username: "", email: "", password: "" })
const targetEmail = ref("")
const senderEmail = ref("")
const otpCode = ref("")
const newPassword = ref("")
const resetUserId = ref(null)

const openForgotFlow = () => {
  activeTab.value = 'forgot'
  forgotStep.value = 1
  error.value = ""
  success.value = ""
}

const backToLogin = () => {
  activeTab.value = 'login'
  forgotStep.value = 1
  error.value = ""
  success.value = ""
}

const nextToStep2 = async () => {
  if (!targetEmail.value) {
    error.value = "Email akun target wajib diisi!"
    return
  }
  loading.value = true; error.value = "";
  try {
    await axios.post(`${config.public.apiBase}/check-email`, { email: targetEmail.value })
    forgotStep.value = 2
  } catch (err) {
    error.value = err.response?.data?.message || "Email tidak terdaftar!"
  } finally { loading.value = false }
}

// PERBAIKAN UTAMA PADA FUNGSI LOGIN
const handleLogin = async () => {
  loading.value = true; 
  error.value = "";
  try {
    const { data } = await axios.post(`${config.public.apiBase}/login`, form.value)
    sessionStorage.setItem("admin", JSON.stringify(data.admin))
    navigateTo(data.admin.level === "super_admin" ? "/admin/dashboard" : "/kasir/kategori")
  } catch (err) {
    // Menampilkan pesan error asli dari Laravel (Sisa percobaan/Akun Terblokir)
    if (err.response && err.response.data && err.response.data.message) {
      error.value = err.response.data.message
    } else {
      error.value = "Gagal terhubung ke server."
    }
  } finally { 
    loading.value = false 
  }
}

const handleRegister = async () => {
  loading.value = true; error.value = ""; success.value = "";
  try {
    const response = await axios.post(`${config.public.apiBase}/register`, regForm.value)
    success.value = response.data.message
    setTimeout(() => {
      backToLogin()
      regForm.value = { username: "", email: "", password: "" }
    }, 3000)
  } catch (err) {
    error.value = err.response?.data?.message || "Pendaftaran gagal!"
  } finally { loading.value = false }
}

const handleRequestOtp = async () => {
  if (!senderEmail.value) { error.value = "Email penerima OTP wajib diisi!"; return; }
  loading.value = true; error.value = ""; success.value = "";
  try {
    const { data } = await axios.post(`${config.public.apiBase}/forgot-password`, { 
      target_email: targetEmail.value,
      sender_email: senderEmail.value 
    })
    resetUserId.value = data.user_id
    forgotStep.value = 3
    success.value = "OTP telah dikirim ke " + senderEmail.value
  } catch (err) {
    error.value = err.response?.data?.message || "Terjadi kesalahan!"
  } finally { loading.value = false }
}

const verifyOtpFrontend = () => {
  if (otpCode.value.length < 6) { error.value = "Masukkan 6 digit kode OTP!"; return; }
  error.value = ""; forgotStep.value = 4
}

const handleResetFinal = async () => {
  if (!otpCode.value) { error.value = "Kode OTP tidak boleh kosong!"; forgotStep.value = 3; return; }
  if (newPassword.value.length < 6) { error.value = "Password minimal 6 karakter!"; return; }
  loading.value = true; error.value = "";
  try {
    await axios.post(`${config.public.apiBase}/verify-otp`, { 
      user_id: resetUserId.value, 
      otp: otpCode.value.trim(),
      password: newPassword.value 
    })
    success.value = "Password berhasil diperbarui!"
    setTimeout(() => {
      activeTab.value = 'login'
      forgotStep.value = 1
      success.value = "Silakan login dengan password baru Anda."
    }, 2000)
  } catch (err) {
    error.value = err.response?.data?.message || "Verifikasi gagal!"
  } finally { loading.value = false }
}
</script>