<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const { task } = defineProps({
  task: Object
})
</script>

<template>
  <Head title="View Task" />

  <AuthenticatedLayout>
    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white p-6 shadow rounded-lg">
        <h2 class="text-xl font-bold mb-4">Task Details</h2>

        <div class="space-y-2">
          <div><strong>Title:</strong> {{ task.title }}</div>
          <div><strong>Description:</strong> {{ task.description || '-' }}</div>
          <div>
            <strong>Status:</strong>
            <span :class="{
              'bg-yellow-200 text-yellow-800': task.status=='pending',
              'bg-blue-200 text-blue-800': task.status=='progress',
              'bg-green-200 text-green-800': task.status=='complete'
            }" class="px-2 py-1 rounded text-xs uppercase">{{ task.status }}</span>
          </div>
          <div><strong>Due Date:</strong> {{ task.due_date ? new Date(task.due_date).toLocaleDateString() : '-' }}</div>
        </div>

        <div class="mt-6 space-x-2">
          <Link href="/simple" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back</Link>
          <Link :href="`/tasks/${task.id}/edit`" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Edit</Link>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
