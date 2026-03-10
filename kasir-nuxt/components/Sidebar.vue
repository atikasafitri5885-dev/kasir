<template>
  <aside class="fixed top-0 left-0 w-64 h-screen bg-gradient-to-b from-gray-50 to-white border-r border-gray-100 flex flex-col z-30 shadow-sm">
    <!-- Logo / brand bar - PROFESSIONAL STYLE -->
    <div class="flex items-center h-16 px-5 border-b border-gray-100">
      <div class="relative w-10 h-10 mr-3 flex items-center justify-center">
        <!-- Background shape dengan subtle shadow -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl shadow-sm"></div>
        
        <!-- Optional: Decorative accent -->
        <div class="absolute -top-1 -right-1 w-3 h-3 bg-blue-400 rounded-full opacity-70"></div>
        
        <!-- Logo container -->
        <div class="relative w-8 h-8 bg-white/10 backdrop-blur-[1px] rounded-lg flex items-center justify-center overflow-hidden border border-white/20">
          <img 
            :src="logoKasir71" 
            alt="Logo Kasir 71" 
            class="w-6 h-6 object-contain filter brightness-110"
          />
        </div>
      </div>
      
      <!-- Brand text dengan professional typography -->
      <div class="flex flex-col">
        <span class="font-bold text-[15px] tracking-tight text-gray-900 leading-tight">Kasir 71</span>
        <span class="text-[11px] text-gray-500 font-medium tracking-wide uppercase mt-[-2px]">Point of Sale</span>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-3 pt-6 pb-4">
      <ul class="space-y-1">
        <!-- Kategori Produk -->
        <li>
          <NuxtLink
            to="/kasir/kategori"
            :class="navClass('/kasir/kategori')"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[14px] font-medium transition-all duration-200 group"
          >
            <span
              class="w-1 h-6 rounded-r-full transition-all duration-300"
              :class="route.path === '/kasir/kategori' ? 'bg-gradient-to-b from-purple-500 to-purple-600' : 'bg-transparent group-hover:bg-purple-200'"
            ></span>
            <Icon
              :icon="route.path === '/kasir/kategori' ? 'solar:archive-bold' : 'solar:archive-linear'"
              class="w-5 h-5 transition-all duration-200"
              :class="route.path === '/kasir/kategori' ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-500'"
            />
            <span class="transition-all duration-200"
              :class="route.path === '/kasir/kategori' ? 'text-gray-900 font-semibold' : 'text-gray-700 group-hover:text-gray-900'">
              Kategori Produk
            </span>
          </NuxtLink>
        </li>

        <!-- Produk -->
        <li>
          <NuxtLink
            to="/kasir/produk"
            :class="navClass('/kasir/produk')"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[14px] font-medium transition-all duration-200 group"
          >
            <span
              class="w-1 h-6 rounded-r-full transition-all duration-300"
              :class="route.path === '/kasir/produk' ? 'bg-gradient-to-b from-blue-500 to-blue-600' : 'bg-transparent group-hover:bg-blue-200'"
            ></span>
            <Icon
              :icon="route.path === '/kasir/produk' ? 'solar:box-bold' : 'solar:box-linear'"
              class="w-5 h-5 transition-all duration-200"
              :class="route.path === '/kasir/produk' ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-500'"
            />
            <span class="transition-all duration-200"
              :class="route.path === '/kasir/produk' ? 'text-gray-900 font-semibold' : 'text-gray-700 group-hover:text-gray-900'">
              Produk
            </span>
          </NuxtLink>
        </li>

        <!-- Pesan Produk -->
        <li>
          <NuxtLink
            to="/kasir/pesan"
            :class="navClass('/kasir/pesan')"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[14px] font-medium transition-all duration-200 group"
          >
            <span
              class="w-1 h-6 rounded-r-full transition-all duration-300"
              :class="route.path === '/kasir/pesan' ? 'bg-gradient-to-b from-blue-500 to-blue-600' : 'bg-transparent group-hover:bg-blue-200'"
            ></span>
            <Icon
              :icon="route.path === '/kasir/pesan' ? 'solar:cart-3-bold' : 'solar:cart-3-linear'"
              class="w-5 h-5 transition-all duration-200"
              :class="route.path === '/kasir/pesan' ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-500'"
            />
            <span class="transition-all duration-200"
              :class="route.path === '/kasir/pesan' ? 'text-gray-900 font-semibold' : 'text-gray-700 group-hover:text-gray-900'">
              Pesan Produk
            </span>
          </NuxtLink>
        </li>

        <!-- Riwayat -->
        <li>
          <NuxtLink
            to="/kasir/riwayat"
            :class="navClass('/kasir/riwayat')"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[14px] font-medium transition-all duration-200 group"
          >
            <span
              class="w-1 h-6 rounded-r-full transition-all duration-300"
              :class="route.path === '/kasir/riwayat' ? 'bg-gradient-to-b from-blue-500 to-blue-600' : 'bg-transparent group-hover:bg-blue-200'"
            ></span>
            <Icon
              :icon="route.path === '/kasir/riwayat' ? 'solar:clipboard-list-bold' : 'solar:clipboard-list-linear'"
              class="w-5 h-5 transition-all duration-200"
              :class="route.path === '/kasir/riwayat' ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-500'"
            />
            <span class="transition-all duration-200"
              :class="route.path === '/kasir/riwayat' ? 'text-gray-900 font-semibold' : 'text-gray-700 group-hover:text-gray-900'">
              Riwayat
            </span>
          </NuxtLink>
        </li>

        <!-- Profil Saya -->
        <li>
          <NuxtLink
            to="/kasir/profile"
            :class="navClass('/kasir/profile')"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[14px] font-medium transition-all duration-200 group"
          >
            <span
              class="w-1 h-6 rounded-r-full transition-all duration-300"
              :class="route.path === '/kasir/profile' ? 'bg-gradient-to-b from-blue-500 to-blue-600' : 'bg-transparent group-hover:bg-blue-200'"
            ></span>
            <Icon
              :icon="route.path === '/kasir/profile' ? 'solar:user-rounded-bold' : 'solar:user-rounded-linear'"
              class="w-5 h-5 transition-all duration-200"
              :class="route.path === '/kasir/profile' ? 'text-blue-600' : 'text-gray-500 group-hover:text-blue-500'"
            />
            <span class="transition-all duration-200"
              :class="route.path === '/kasir/profile' ? 'text-gray-900 font-semibold' : 'text-gray-700 group-hover:text-gray-900'">
              Profil Saya
            </span>
          </NuxtLink>
        </li>
      </ul>
    </nav>

    <!-- Logout -->
    <div class="px-5 pb-6 pt-2 mt-auto">
      <button
        @click="handleLogout"
        class="group flex items-center w-full px-4 py-2.5 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-gray-100 hover:to-gray-200 rounded-lg font-semibold gap-3 text-gray-700 hover:text-gray-900 text-sm transition-all duration-200 border border-gray-200 hover:border-gray-300 shadow-sm hover:shadow"
      >
        <Icon icon="lucide:log-out" class="w-5 h-5 text-gray-600 group-hover:text-red-600 transition-all duration-200" />
        <span class="transition-all duration-200">Logout</span>
      </button>
    </div>
  </aside>
</template>

<script setup>
import { Icon } from "@iconify/vue";
import logoKasir71 from "@/assets/logo_kasir71.png";

const route = useRoute();

const props = defineProps({
  admin: Object,
});

function navClass(path) {
  return route.path === path
    ? "bg-gradient-to-r from-blue-50 to-blue-50/50 border border-blue-100"
    : "text-gray-700 hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-50/50 hover:border hover:border-gray-100";
}

function handleLogout() {
  sessionStorage.removeItem("admin");
  navigateTo("/login");
}
</script>