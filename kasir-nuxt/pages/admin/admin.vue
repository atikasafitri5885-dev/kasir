<template>
  <div>
    <SidebarAdmin :admin="admin" />

    <div class="ml-64 flex min-h-screen bg-gray-50">
      <div class="flex-1 flex flex-col">
        <!-- Top bar -->
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
          <div>
            <h1 class="text-xl font-semibold text-gray-900">Manajemen Admin</h1>
            <p class="text-xs text-gray-500 mt-0.5">
              Kelola akun admin dan kasir di sistem kasir.
            </p>
          </div>
        </header>

        <!-- Konten -->
        <main class="flex-1 px-8 py-6">
          <!-- Header: title + tombol -->
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-800">Daftar Admin</h2>
            <button
              @click="showAddModal = true"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold shadow-sm hover:bg-blue-700 transition"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Add Admin
            </button>
          </div>

          <!-- Permintaan Ganti Password -->
          <div v-if="pendingPasswordRequests.length" class="mb-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
              <div class="px-6 py-3 border-b border-blue-100 bg-blue-50 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-800">
                  Permintaan Ganti Password Kasir ({{ pendingPasswordRequests.length }})
                </span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead class="text-gray-700 text-xs uppercase font-semibold tracking-wide">
                    <tr>
                      <th class="px-6 py-3 border-b border-gray-100">Kasir</th>
                      <th class="px-6 py-3 border-b border-gray-100">Email</th>
                      <th class="px-6 py-3 border-b border-gray-100 text-right">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="text-sm">
                    <tr v-for="kas in pendingPasswordRequests" :key="kas.id" class="hover:bg-blue-50/40 transition-colors">
                      <td class="px-6 py-3 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                          <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold text-xs">
                            {{ kas.username.charAt(0).toUpperCase() }}
                          </div>
                          <div>
                            <p class="font-medium text-gray-900 text-sm">{{ kas.username }}</p>
                            <p class="text-gray-500 text-xs">Kasir</p>
                          </div>
                        </div>
                      </td>
                      <td class="px-6 py-3 border-b border-gray-100">
                        <p class="text-sm text-gray-800">{{ kas.email }}</p>
                      </td>
                      <td class="px-6 py-3 border-b border-gray-100 text-right">
                        <div class="flex items-center justify-end gap-2">
                          <button
                            @click="approvePassword(kas.id)"
                            class="px-3 py-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 text-xs font-medium"
                          >
                            Setujui
                          </button>
                          <button
                            @click="rejectPassword(kas.id)"
                            class="px-3 py-1.5 rounded-lg bg-red-600 text-white hover:bg-red-700 text-xs font-medium"
                          >
                            Tolak
                          </button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Permintaan Edit Profil -->
          <div v-if="pendingRequests.length > 0" class="mb-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
              <div class="px-6 py-3 border-b border-orange-100 bg-orange-50 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-800">
                  <svg class="w-4 h-4 inline ml-1 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                  </svg>
                  Permintaan Edit Profil ({{ pendingRequests.length }})
                </span>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead class="text-gray-700 text-xs uppercase font-semibold tracking-wide">
                    <tr>
                      <th class="px-6 py-3 border-b border-gray-100">Admin</th>
                      <th class="px-6 py-3 border-b border-gray-100">Data Lama</th>
                      <th class="px-6 py-3 border-b border-gray-100">Data Baru</th>
                      <th class="px-6 py-3 border-b border-gray-100 text-right">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="text-sm">
                    <tr v-for="req in pendingRequests" :key="req.id" class="hover:bg-orange-50/40 transition-colors">
                      <td class="px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                          <div class="w-9 h-9 rounded-full bg-orange-600 flex items-center justify-center text-white font-semibold text-xs">
                            {{ req.username.charAt(0).toUpperCase() }}
                          </div>
                          <div>
                            <p class="font-medium text-gray-900">{{ req.username }}</p>
                            <p class="text-gray-500 text-xs">{{ req.level === "super_admin" ? "Super Admin" : "Kasir" }}</p>
                          </div>
                        </div>
                      </td>
                      <td class="px-6 py-4 border-b border-gray-100">
                        <div>
                          <p class="font-medium text-sm text-gray-900 mb-0.5">{{ req.username }}</p>
                          <p class="text-xs text-gray-500">{{ req.email }}</p>
                        </div>
                      </td>
                      <td class="px-6 py-4 border-b border-gray-100">
                        <div v-if="req.pending_username || req.pending_email" class="space-y-0.5">
                          <p v-if="req.pending_username" class="font-medium text-sm text-orange-700">
                            {{ req.pending_username }} <span class="text-xs text-orange-500">(username)</span>
                          </p>
                          <p v-if="req.pending_email" class="font-medium text-sm text-orange-700">
                            {{ req.pending_email }} <span class="text-xs text-orange-500">(email)</span>
                          </p>
                        </div>
                        <p v-else class="text-xs text-gray-400 italic">Tidak ada perubahan</p>
                      </td>
                      <td class="px-6 py-4 border-b border-gray-100 text-right">
                        <div class="flex items-center justify-end gap-2">
                          <button
                            @click="approveProfileEdit(req.id)"
                            class="p-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 transition font-medium text-xs px-3 py-1.5"
                          >
                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Setujui
                          </button>
                          <button
                            @click="rejectProfileEdit(req.id)"
                            class="p-1.5 rounded-lg bg-red-600 text-white hover:bg-red-700 transition font-medium text-xs px-3 py-1.5"
                          >
                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Tolak
                          </button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Tabel Admin -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-3 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
              <span class="text-sm font-medium text-gray-800">Semua Admin</span>
              <span class="text-xs text-gray-500">
                Total: <span class="font-semibold text-gray-800">{{ admins.length }}</span>
              </span>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="text-gray-700 text-xs uppercase font-semibold tracking-wide">
                  <tr>
                    <th class="px-6 py-3 border-b border-gray-100">Admin</th>
                    <th class="px-6 py-3 border-b border-gray-100">Peran</th>
                    <th class="px-6 py-3 border-b border-gray-100">Status</th>
                    <th class="px-6 py-3 border-b border-gray-100 text-center">Edit Profil</th>
                    <th class="px-6 py-3 border-b border-gray-100 text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody class="text-sm">
                  <tr v-for="adm in admins" :key="adm.id" class="hover:bg-gray-50/40 transition-colors">
                    <td class="px-6 py-3 border-b border-gray-100">
                      <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold text-xs">
                          {{ adm.username.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                          <p class="font-medium text-gray-900 text-sm">{{ adm.username }}</p>
                          <p class="text-gray-500 text-xs">{{ adm.email }}</p>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-3 border-b border-gray-100">
                      <span
                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-medium border capitalize"
                        :class="adm.level === 'super_admin' ? 'bg-gray-900 text-white border-gray-900' : 'bg-blue-50 text-blue-700 border-blue-200'"
                      >
                        {{ adm.level === "super_admin" ? "Super Admin" : "Kasir" }}
                      </span>
                    </td>
                    <td class="px-6 py-3 border-b border-gray-100">
                      <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-medium border capitalize"
                        :class="{
                          'bg-green-50 text-green-700 border-green-200': adm.status === 'active',
                          'bg-yellow-50 text-yellow-700 border-yellow-200': adm.status === 'pending',
                          'bg-red-50 text-red-600 border-red-200': adm.status === 'blocked',
                        }"
                      >
                        <span
                          class="w-1.5 h-1.5 rounded-full"
                          :class="{
                            'bg-green-500': adm.status === 'active',
                            'bg-yellow-500': adm.status === 'pending',
                            'bg-red-500': adm.status === 'blocked',
                          }"
                        ></span>
                        {{ adm.status === "active" ? "Active" : adm.status === "pending" ? "Pending" : "Blocked" }}
                      </span>
                    </td>
                    <td class="px-6 py-3 border-b border-gray-100 text-center">
                      <div v-if="adm.edit_request_status === 'pending'" class="inline-flex items-center gap-1.5 bg-orange-50 px-2 py-1 rounded-lg border border-orange-200">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        <span class="text-xs font-medium text-orange-700">Pending</span>
                      </div>
                      <div v-else-if="adm.edit_request_status === 'approved'" class="inline-flex items-center gap-1 bg-green-50 px-2 py-1 rounded-lg border border-green-200">
                        <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-xs font-medium text-green-700">Approved</span>
                      </div>
                      <div v-else-if="adm.edit_request_status === 'rejected'" class="inline-flex items-center gap-1 bg-red-50 px-2 py-1 rounded-lg border border-red-200">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="text-xs font-medium text-red-700">Rejected</span>
                      </div>
                      <div v-else class="text-xs text-gray-400">—</div>
                    </td>
                    <td class="px-6 py-3 border-b border-gray-100 text-right">
                      <div class="flex items-center justify-end gap-1.5">
                        <button v-if="adm.status === 'pending'" @click="approveAdmin(adm.id)" title="Setujui" class="p-1.5 rounded-lg text-green-600 hover:bg-green-50 transition">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                          </svg>
                        </button>
                        <button v-if="adm.status === 'active' && adm.level !== 'super_admin'" @click="blockAdmin(adm.id)" title="Blokir" class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 transition">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                          </svg>
                        </button>
                        <button v-if="adm.status === 'blocked'" @click="unblockAdmin(adm.id)" title="Buka Blokir" class="p-1.5 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0v4h8zM6 13a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2H6z" />
                          </svg>
                        </button>
                        <button v-if="adm.edit_request_status === 'pending'" @click="showProfileEditDetail(adm)" title="Lihat detail perubahan" class="p-1.5 rounded-lg text-blue-500 hover:bg-blue-50 transition">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                          </svg>
                        </button>
                        <button @click="editAdminModal(adm)" title="Edit" class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 transition">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                          </svg>
                        </button>
                        <button v-if="adm.level !== 'super_admin'" @click="deleteAdmin(adm.id)" title="Hapus" class="p-1.5 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </main>
      </div>
    </div>

    <!-- Modal Add Admin -->
    <div v-if="showAddModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4" @click.self="closeModal">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700">
          <h3 class="text-lg font-semibold text-white">Tambah Admin Baru</h3>
        </div>
        <div class="p-6 space-y-6 max-h-[60vh] overflow-y-auto">
          <div v-if="formError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            {{ formError }}
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
              <input v-model="form.username" type="text" placeholder="admin123" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <input v-model="form.email" type="email" placeholder="admin@example.com" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm" />
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input v-model="form.password" type="password" placeholder="Minimal 6 karakter" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Level Akses</label>
            <select v-model="form.level" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm">
              <option value="kasir">Kasir</option>
              <option value="super_admin">Super Admin</option>
            </select>
          </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t flex gap-3 justify-end">
          <button @click="closeModal" class="px-6 py-2.5 border border-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-100 transition-all duration-200 text-sm">
            Batal
          </button>
          <button @click="submitAddAdmin" :disabled="!form.username || !form.email || !form.password" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all duration-200 text-sm disabled:opacity-50 disabled:cursor-not-allowed">
            Tambah Admin
          </button>
        </div>
      </div>
    </div>

    <!-- Modal Edit Admin -->
    <div v-if="showEditModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 p-4" @click.self="closeModal">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700">
          <h3 class="text-lg font-semibold text-white">Edit Admin</h3>
        </div>
        <div class="p-6 space-y-6 max-h-[60vh] overflow-y-auto">
          <div v-if="formError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            {{ formError }}
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Username Baru</label>
              <input v-model="form.username" type="text" placeholder="admin123" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email Baru</label>
              <input v-model="form.email" type="email" placeholder="admin@example.com" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm" />
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru (kosongkan jika tidak diubah)</label>
            <input v-model="form.password" type="password" placeholder="Kosongkan untuk tetap sama" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-200 text-sm" />
          </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t flex gap-3 justify-end">
          <button @click="closeModal" class="px-6 py-2.5 border border-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-100 transition-all duration-200 text-sm">
            Batal
          </button>
          <button @click="submitEditAdmin" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-all duration-200 text-sm">
            Update Admin
          </button>
        </div>
      </div>
    </div>

    <!-- Modal Detail Edit Profil -->
    <div v-if="showProfileEditDetailModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[80vh] overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-orange-600 to-orange-700">
          <h3 class="text-xl font-bold text-white">Detail Perubahan</h3>
        </div>
        <div class="p-6 space-y-4">
          <div>
            <p class="text-sm text-gray-500 mb-2">Admin:</p>
            <p class="font-semibold text-lg text-gray-900">{{ selectedEditDetail?.username }}</p>
          </div>
          <div v-if="selectedEditDetail?.pending_username">
            <p class="text-sm font-medium text-gray-700 mb-1">Username Baru:</p>
            <div class="bg-orange-50 p-3 rounded-lg border border-orange-200">
              <p class="font-semibold text-orange-800">{{ selectedEditDetail.pending_username }}</p>
              <p class="text-xs text-orange-600 mt-1">Sekarang: {{ selectedEditDetail.username }}</p>
            </div>
          </div>
          <div v-if="selectedEditDetail?.pending_email">
            <p class="text-sm font-medium text-gray-700 mb-1">Email Baru:</p>
            <div class="bg-orange-50 p-3 rounded-lg border border-orange-200">
              <p class="font-semibold text-orange-800">{{ selectedEditDetail.pending_email }}</p>
              <p class="text-xs text-orange-600 mt-1">Sekarang: {{ selectedEditDetail.email }}</p>
            </div>
          </div>
          <div class="text-xs text-gray-500 text-center pt-4 border-t border-gray-200">
            <p>Diajukan: {{ selectedEditDetail?.last_edit_request ? new Date(selectedEditDetail.last_edit_request).toLocaleDateString("id-ID") : "—" }}</p>
          </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t flex gap-3">
          <button @click="showProfileEditDetailModal = false" class="flex-1 bg-white border border-gray-200 text-gray-700 rounded-lg py-2.5 font-medium hover:bg-gray-50 transition">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";

const config = useRuntimeConfig();
const router = useRouter();

const admins = ref([]);
const pendingRequests = ref([]);
const pendingPasswordRequests = ref([]); // PERMINTAAN GANTI PASSWORD
const admin = ref(null);
const showAddModal = ref(false);
const showEditModal = ref(false);
const showProfileEditDetailModal = ref(false); // Modal detail edit profil
const selectedEditDetail = ref(null); // Data detail yang dipilih
const form = ref({
  email: "",
  username: "",
  password: "",
  level: "kasir",
});
const editingId = ref(null);
const formError = ref("");

onMounted(() => {
  const adminData = sessionStorage.getItem("admin");
  if (!adminData || JSON.parse(adminData).level !== "super_admin") {
    router.push("/login");
    return;
  }
  admin.value = JSON.parse(adminData);
  getAdmins();
  fetchPendingRequests();
  fetchPendingPasswordRequests(); // ambil permintaan ganti password
});

const getAdmins = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/admin`);
    admins.value = data;
  } catch (e) {
    alert("Gagal mengambil data admin!");
  }
};

// Ambil daftar permintaan edit profil
const fetchPendingRequests = async () => {
  try {
    const { data } = await axios.get(
      `${config.public.apiBase}/admin/profile-edit/pending`
    );
    pendingRequests.value = data;
  } catch (e) {
    console.error("Gagal ambil pending requests:", e);
  }
};

// Ambil daftar permintaan ganti password kasir
const fetchPendingPasswordRequests = async () => {
  try {
    const { data } = await axios.get(`${config.public.apiBase}/admin`);
    pendingPasswordRequests.value = data.filter(
      (a) =>
        a.level === "kasir" &&
        a.password_request_status === "pending" &&
        a.pending_password
    );
  } catch (e) {
    console.error("Gagal ambil pending password:", e);
  }
};

// Approve edit profil
const approveProfileEdit = async (id) => {
  if (confirm("Setujui perubahan profil ini?")) {
    try {
      await axios.post(
        `${config.public.apiBase}/admin/profile/${id}/approve-edit`
      );
      fetchPendingRequests();
      getAdmins();
      alert("Perubahan profil disetujui!");
    } catch (e) {
      alert("Gagal menyetujui!");
    }
  }
};

// Reject edit profil
const rejectProfileEdit = async (id) => {
  if (confirm("Tolak perubahan profil ini?")) {
    try {
      await axios.post(
        `${config.public.apiBase}/admin/profile/${id}/reject-edit`
      );
      fetchPendingRequests();
      getAdmins();
      alert("Perubahan profil ditolak!");
    } catch (e) {
      alert("Gagal menolak!");
    }
  }
};

// Approve permintaan ganti password kasir
const approvePassword = async (id) => {
  if (!confirm("Setujui permintaan ganti password kasir ini?")) return;
  try {
    await axios.post(`${config.public.apiBase}/admin/${id}/approve-password`);
    await getAdmins();
    await fetchPendingPasswordRequests();
    alert("Password berhasil diganti. Kasir bisa login dengan password baru.");
  } catch (e) {
    alert(
      e.response?.data?.message || "Gagal menyetujui permintaan ganti password."
    );
  }
};

// Reject permintaan ganti password kasir
const rejectPassword = async (id) => {
  if (!confirm("Tolak permintaan ganti password kasir ini?")) return;
  try {
    await axios.post(`${config.public.apiBase}/admin/${id}/reject-password`);
    await getAdmins();
    await fetchPendingPasswordRequests();
    alert("Permintaan ganti password ditolak.");
  } catch (e) {
    alert(
      e.response?.data?.message || "Gagal menolak permintaan ganti password."
    );
  }
};

// Tampilkan detail perubahan profil
const showProfileEditDetail = (adm) => {
  selectedEditDetail.value = adm;
  showProfileEditDetailModal.value = true;
};

// Cek duplikat email/username
const checkDuplicate = (email, username, ignoreId = null) => {
  return admins.value.find((a) => {
    if (ignoreId && a.id === parseInt(ignoreId)) return false;
    return a.email === email || a.username === username;
  });
};

const approveAdmin = async (id) => {
  if (confirm("Setujui admin ini menjadi aktif?")) {
    await axios.post(`${config.public.apiBase}/admin/${id}/approve`);
    getAdmins();
  }
};

const blockAdmin = async (id) => {
  if (confirm("Yakin ingin blokir admin ini?")) {
    await axios.post(`${config.public.apiBase}/admin/${id}/block`);
    getAdmins();
  }
};

const unblockAdmin = async (id) => {
  if (confirm("Buka blokir admin ini?")) {
    await axios.post(`${config.public.apiBase}/admin/${id}/unblock`);
    getAdmins();
  }
};

const editAdminModal = (adm) => {
  form.value = { ...adm, password: "" };
  formError.value = "";
  editingId.value = adm.id;
  showEditModal.value = true;
};

const submitEditAdmin = async () => {
  formError.value = "";
  if (checkDuplicate(form.value.email, form.value.username, editingId.value)) {
    formError.value = "Email atau Username sudah digunakan admin lain!";
    return;
  }
  try {
    await axios.put(
      `${config.public.apiBase}/admin/${editingId.value}`,
      form.value
    );
    closeModal();
    getAdmins();
  } catch (e) {
    formError.value = e.response?.data?.message || "Gagal mengupdate admin!";
  }
};

const submitAddAdmin = async () => {
  formError.value = "";

  if (checkDuplicate(form.value.email, form.value.username)) {
    formError.value = "Email atau username sudah terdaftar. Gunakan yang lain.";
    return;
  }

  try {
    await axios.post(`${config.public.apiBase}/admin`, {
      ...form.value,
      created_from_panel: true,
    });
    closeModal();
    getAdmins();
  } catch (e) {
    const status = e.response?.status;
    const message = e.response?.data?.message;

    if (status === 422 && message === "Maksimal super admin adalah 4 akun.") {
      formError.value =
        "Gagal menambah admin: jumlah Super Admin sudah mencapai batas maksimal (4 akun).";
    } else if (status === 422) {
      formError.value =
        "Data tidak valid. Periksa kembali username, email, password, dan level.";
    } else {
      formError.value =
        message || "Terjadi kesalahan saat menambah admin. Coba lagi nanti.";
    }
  }
};

const deleteAdmin = async (id) => {
  if (confirm("Yakin ingin hapus admin ini? Data akan terhapus permanen.")) {
    await axios.delete(`${config.public.apiBase}/admin/${id}`);
    getAdmins();
  }
};

const closeModal = () => {
  showAddModal.value = false;
  showEditModal.value = false;
  showProfileEditDetailModal.value = false;
  form.value = { email: "", username: "", password: "", level: "kasir" };
  editingId.value = null;
  selectedEditDetail.value = null;
  formError.value = "";
};
</script>
