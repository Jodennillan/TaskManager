<script setup>
import { Head, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref } from 'vue'

const { task } = defineProps({ task: Object })

const form = ref({
  title: task.title,
  description: task.description,
  status: task.status,
  due_date: task.due_date
})

function submit() {
  router.put(`/tasks/${task.id}`, form.value)
}
</script>

<template>
  <Head title="Edit Task" />

  <AuthenticatedLayout>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white p-6 shadow rounded-lg">
        <h2 class="text-xl font-bold mb-4">Edit Task</h2>

        <div class="space-y-4">
          <div>
            <label class="block text-gray-700">Title</label>
            <input type="text" v-model="form.title" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
          </div>

          <div>
            <label class="block text-gray-700">Description</label>
            <textarea v-model="form.description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
          </div>

          <div>
            <label class="block text-gray-700">Status</label>
            <select v-model="form.status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
              <option value="pending">Pending</option>
              <option value="progress">In Progress</option>
              <option value="complete">Completed</option>
            </select>
          </div>

          <div>
            <label class="block text-gray-700">Due Date</label>
            <input type="date" v-model="form.due_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
          </div>

          <div class="mt-6 space-x-2">
            <button @click="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update</button>
            <Link href="/tasks" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</Link>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
