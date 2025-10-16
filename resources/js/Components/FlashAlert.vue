<script setup>
import { ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

// Access flash messages shared from Laravel
const page = usePage()
const show = ref(false)
const message = ref('')
const type = ref('success')

// Watch for any change in flash messages
watch(
  () => page.props.flash,
  (flash) => {
    if (flash.success) {
      message.value = flash.success
      type.value = 'success'
      show.value = true
      hideAfterDelay()
    } else if (flash.error) {
      message.value = flash.error
      type.value = 'error'
      show.value = true
      hideAfterDelay()
    }
  },
  { deep: true, immediate: true }
)

// Automatically hide after 3 seconds
function hideAfterDelay() {
  setTimeout(() => {
    show.value = false
  }, 3000)
}
</script>

<template>
  <transition name="fade">
    <div
      v-if="show"
      :class="[
        'fixed top-4 right-4 px-4 py-2 rounded-lg shadow-lg text-white font-medium',
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
      ]"
    >
      {{ message }}
    </div>
  </transition>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
