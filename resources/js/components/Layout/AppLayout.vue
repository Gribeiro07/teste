<template>
  <div class="flex h-screen overflow-hidden bg-slate-50">
    <Sidebar :collapsed="sidebarCollapsed" @toggle="sidebarCollapsed = !sidebarCollapsed" />

    <div :class="['flex-1 flex flex-col overflow-hidden transition-all duration-300', sidebarCollapsed ? 'ml-[72px]' : 'ml-64']">
      <Navbar @toggle-sidebar="sidebarCollapsed = !sidebarCollapsed" />

      <main class="flex-1 overflow-y-auto">
        <div class="p-6 lg:p-8 max-w-[1600px] mx-auto animate-fade-in">
          <router-view />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import Sidebar from './Sidebar.vue';
import Navbar from './Navbar.vue';

const sidebarCollapsed = ref(false);
</script>
