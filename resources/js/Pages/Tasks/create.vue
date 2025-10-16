<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const form = useForm({
  title: '',
  description: '',
  status: '',
  due_date: ''
})

function submit() {
  form.post('/simple', { onSuccess: () => form.reset() })
}
</script>

<template>
  <Head title="Create Task" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Task</h2>
    </template>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white p-6 shadow rounded-lg">
        <form @submit.prevent="submit" class="space-y-4">
          <div>
            <label class="block font-medium">Title</label>
            <input
              v-model="form.title"
              type="text"
              class="border-gray-300 rounded-md w-full mt-1"
            />
            <div v-if="form.errors.title" class="text-red-600 text-sm mt-1">
              {{ form.errors.title }}
            </div>
          </div>

          <div>
            <label class="block font-medium">Description</label>
            <textarea
              v-model="form.description"
              class="border-gray-300 rounded-md w-full mt-1"
            ></textarea>
          </div>
          <div>
            <label class="block font-medium text-gray-700">Status</label>
             <select v-model="form.status" class="mt-1 block w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                <option value="pending">Pending</option>
                <option value="progress">In Progress</option>
                <option value="complete">Complete</option>
             </select>
            <span v-if="form.errors.status" class="text-red-500 text-sm">{{ form.errors.status }}</span>
          </div>

          <div class="mb-4">
  <label for="due_date" class="block text-gray-700 font-medium mb-2">Due Date</label>
  <input type="date" id="due_date" v-model="form.due_date"
         class="border border-gray-300 rounded px-3 py-2 w-full" />
</div>



          <button
            type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
          >
            Save
          </button>
        </form>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
