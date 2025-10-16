<script setup>
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import { Link } from '@inertiajs/vue3';
import FlashAlert from '@/Components/FlashAlert.vue';
import { HomeIcon, CheckSquare, ClipboardList, PlusCircle } from 'lucide-vue-next';

const showingNavigationDropdown = ref(false);
</script>

<template>
  <div class="min-h-screen flex bg-gray-100">
    <!-- Sidebar -->
   <aside class="w-64 bg-gradient-to-b from-gray-800 to-gray-900 text-white flex flex-col shadow-lg fixed top-0 left-0 h-screen z-20">
  <!-- Header -->
  <div class="p-4 text-2xl font-semibold text-center border-b border-gray-700">
    Task Manager
  </div>

  <!-- Navigation -->
  <nav class="flex-1 mt-4 space-y-2 overflow-y-auto">
    <!-- simple -->
    <Link
      href="/simple"
      :class="[
        'flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition rounded-lg',
        route().current('simple') ? 'bg-gray-700 text-white' : ''
      ]"
    >
      <i class="fas fa-home mr-3"></i> HOME
    </Link>

    <!-- My Tasks -->
    <div class="px-6 mt-4 mb-1 text-xs uppercase tracking-wider text-gray-400">My Tasks</div>

    <Link
      href="/Tasks/create"
      :class="[
        'flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition rounded-lg',
        route().current('tasks.create') ? 'bg-gray-700 text-white' : ''
      ]"
    >
      <i class="fas fa-plus-circle mr-3"></i> Create Task
    </Link>

    <Link
      href="/simple"
      :class="[
        'flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition rounded-lg',
        route().current('tasks.index') ? 'bg-gray-700 text-white' : ''
      ]"
    >
      <i class="fas fa-list mr-3"></i> View All Tasks
    </Link>

    <!-- Reports -->
    <div class="px-6 mt-4 mb-1 text-xs uppercase tracking-wider text-gray-400">Analytics</div>
    <Link
      href="/reports"
      :class="[
        'flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition rounded-lg',
        route().current('reports') ? 'bg-gray-700 text-white' : ''
      ]"
    >
      <i class="fas fa-chart-line mr-3"></i> Reports
    </Link>

    <!-- Settings -->
    <div class="px-6 mt-4 mb-1 text-xs uppercase tracking-wider text-gray-400">System</div>
    <Link
      href="/settings"
      :class="[
        'flex items-center px-6 py-3 text-gray-300 hover:bg-gray-700 hover:text-white transition rounded-lg',
        route().current('settings') ? 'bg-gray-700 text-white' : ''
      ]"
    >
      <i class="fas fa-cog mr-3"></i> Settings
    </Link>
  </nav>
</aside>


    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col ml-64">
      <!-- Top Navigation -->
      <nav class="bg-white border-b border-gray-100 fixed top-0 left-64 right-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between h-16">
            <!-- Page Title -->
            <div class="flex items-center">
              <h2 class="text-lg font-semibold text-gray-700">Welcome, {{ $page.props.auth.user.name }}</h2>
            </div>

            <!-- User Dropdown -->
<div class="hidden sm:flex sm:items-center">
  <Dropdown align="right" width="48">
    <template #trigger>
      <button
        type="button"
        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 hover:bg-gray-300 transition"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="w-5 h-5 text-gray-600"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 19.5a8.25 8.25 0 1115 0"
          />
        </svg>
      </button>
    </template>

    <template #content>
      <DropdownLink :href="route('profile.edit')">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="w-4 h-4 inline-block mr-2 text-gray-500"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15.232 5.232a3 3 0 114.243 4.243L7.5 21H3v-4.5L15.232 5.232z"
          />
        </svg>
        Profile
      </DropdownLink>

      <DropdownLink :href="route('logout')" method="post" as="button">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="w-4 h-4 inline-block mr-2 text-gray-500"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3H6A2.25 2.25 0 003.75 5.25v13.5A2.25 2.25 0 006 21h7.5a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H3"
          />
        </svg>
        Log Out
      </DropdownLink>
    </template>
  </Dropdown>
</div>

          </div>
        </div>
      </nav>

      <!-- Main Content -->
      <main class="flex-1 p-6 pt-20 bg-gray-50 overflow-y-auto">
        <slot />
      </main>

      <FlashAlert />
    </div>
  </div>
</template>
