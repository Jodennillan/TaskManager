<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { reactive, ref, watchEffect } from 'vue'

// Page props
const page = usePage()

const tasks = ref(page.props.tasks)
const counts = page.props.counts

const filters = reactive({
  search: page.props.filters?.search || '',
  status: page.props.filters?.status || 'all',
})

watchEffect(() => {
  tasks.value = page.props.tasks
})

function deleteTask(id) {
  if (confirm('Are you sure you want to delete this task?')) {
    router.delete(`/tasks/${id}`, { preserveState: true })
  }
}

function applyFilter() {
  router.get(route('simple'), filters, { preserveState: true, replace: true })
}

function goToPage(pageNumber) {
  router.get(route('simple'), { ...filters, page: pageNumber }, { preserveState: true })
}
</script>

<template>
  <Head title="My Tasks" />

  <AuthenticatedLayout>
    <!-- Task Overview Cards - Optimized design -->
    <div class="p-6">
      <h2 class="text-2xl font-semibold mb-6 text-gray-800">Task Overview</h2>

      <!-- Cards Row -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-1 justify-items-center">
        <!-- Pending -->
        <div
          class="w-full max-w-[280px] aspect-square bg-white border border-gray-200 shadow-md hover:shadow-lg hover:border-blue-300 transition-all duration-300 rounded-xl flex flex-col items-center justify-center p-6"
        >
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-clock text-orange-500 text-lg"></i>
          </div>
          <h3 class="text-base font-semibold text-gray-600 mb-2">Pending</h3>
          <p class="text-3xl font-bold text-gray-800">{{ counts.pending }}</p>
        </div>

        <!-- In Progress -->
        <div
          class="w-full max-w-[280px] aspect-square bg-white border border-gray-200 shadow-md hover:shadow-lg hover:border-blue-300 transition-all duration-300 rounded-xl flex flex-col items-center justify-center p-6"
        >
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-spinner text-blue-500 text-lg"></i>
          </div>
          <h3 class="text-base font-semibold text-gray-600 mb-2">In Progress</h3>
          <p class="text-3xl font-bold text-gray-800">{{ counts.progress }}</p>
        </div>

        <!-- Completed -->
        <div
          class="w-full max-w-[280px] aspect-square bg-white border border-gray-200 shadow-md hover:shadow-lg hover:border-blue-300 transition-all duration-300 rounded-xl flex flex-col items-center justify-center p-6"
        >
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-3">
            <i class="fas fa-check-circle text-green-500 text-lg"></i>
          </div>
          <h3 class="text-base font-semibold text-gray-600 mb-2">Completed</h3>
          <p class="text-3xl font-bold text-gray-800">{{ counts.complete }}</p>
        </div>
      </div>
    </div>

    <!-- Search & Filter -->
    <div class="flex gap-4 mb-6 px-6">
      <input
        type="text"
        v-model="filters.search"
        placeholder="🔍 Search by title..."
        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
      />
      <select 
        v-model="filters.status" 
        @change="applyFilter" 
        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
      >
        <option value="all">All</option>
        <option value="pending">Pending</option>
        <option value="progress">In Progress</option>
        <option value="complete">Completed</option>
      </select>
    </div>

    <!-- Rest of your existing table code remains the same -->
    <div class="py-6 px-4 sm:px-6 lg:px-8">
      <div class="bg-white p-6 shadow rounded-lg">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-bold flex items-center gap-2">
            <i class="fas fa-tasks text-blue-600"></i> My Tasks
          </h3>

          <div class="flex items-center gap-3">
            <!-- Total Tasks Button -->
            <button
              class="bg-gradient-to-r from-indigo-500 to-blue-600 text-white font-semibold px-5 py-2 rounded-full shadow hover:from-indigo-600 hover:to-blue-700 transition duration-300 flex items-center gap-2"
              title="Total tasks count"
            >
              <i class="fas fa-list-ol"></i> Total: <span class="font-bold">{{ counts.total }}</span>
            </button>

            <!-- New Task Button -->
            <Link
              href="/Tasks/create"
              prefetch="click"
              class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 shadow transition duration-300 flex items-center gap-2"
            >
              <i class="fas fa-plus-circle"></i> New Task
            </Link>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full border border-gray-200 table-fixed">
            <thead class="bg-gray-100">
              <tr>
                <th class="w-1/6 text-left px-4 py-2"><i class="fas fa-heading mr-2 text-gray-500"></i> Title</th>
                <th class="w-2/6 text-left px-4 py-2"><i class="fas fa-align-left mr-2 text-gray-500"></i> Description</th>
                <th class="w-1/6 text-left px-4 py-2"><i class="fas fa-spinner mr-2 text-gray-500"></i> Status</th>
                <th class="w-1/6 text-left px-4 py-2"><i class="fas fa-calendar-alt mr-2 text-gray-500"></i> Due Date</th>
                <th class="w-1/6 text-center px-4 py-2"><i class="fas fa-cogs mr-2 text-gray-500"></i> Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="task in tasks.data" :key="task.id" class="border-t">
                <td class="px-4 py-2">
                  <div class="truncate max-w-full" :title="task.title">{{ task.title }}</div>
                </td>
                <td class="px-4 py-2">
                  <div class="max-h-24 overflow-y-auto">{{ task.description }}</div>
                </td>
                <td class="px-4 py-2">
                  <div class="truncate max-w-full" :title="task.status">{{ task.status }}</div>
                </td>
                <td class="px-4 py-2">
                  <div class="truncate max-w-full" :title="task.due_date ? new Date(task.due_date).toLocaleDateString() : '-'">
                    {{ task.due_date ? new Date(task.due_date).toLocaleDateString() : '-' }}
                  </div>
                </td>
                <td class="px-4 py-2 text-center">
                  <div class="flex justify-center items-center gap-2 whitespace-nowrap">
                    <Link
                      :href="`/tasks/${task.id}`"
                      class="bg-gray-500 text-white px-2 py-1 rounded hover:bg-gray-600 text-xs flex items-center gap-1"
                    >
                      <i class="fas fa-eye"></i> View
                    </Link>
                    <Link
                      :href="`/tasks/${task.id}/edit`"
                      class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 text-xs flex items-center gap-1"
                    >
                      <i class="fas fa-edit"></i> Edit
                    </Link>
                    <button
                      @click="deleteTask(task.id)"
                      class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 text-xs flex items-center gap-1"
                    >
                      <i class="fas fa-trash-alt"></i> Delete
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-end space-x-2">
          <button
            v-if="tasks.prev_page_url"
            @click="goToPage(tasks.current_page - 1)"
            class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 flex items-center gap-1"
          >
            <i class="fas fa-arrow-left"></i> Previous
          </button>

          <span class="px-3 py-1">{{ tasks.current_page }} / {{ tasks.last_page }}</span>

          <button
            v-if="tasks.next_page_url"
            @click="goToPage(tasks.current_page + 1)"
            class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 flex items-center gap-1"
          >
            Next <i class="fas fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>