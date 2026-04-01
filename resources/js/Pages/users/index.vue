<script setup>
import { router } from '@inertiajs/vue3'
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
  users: Object,
})

const deleteUser = (user) => {
  if (confirm(`Are you sure you want to delete "${user.name}"?`)) {
    router.delete(route('users.destroy', user.id));
  }
};
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Users" />

<div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Users</h2>
        <Link :href="route('users.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-medium hover:bg-blue-600">
          New User
        </Link>
      </div>

      <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full border">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-2 text-left">Name</th>
              <th class="p-2 text-left">Email</th>
              <th class="p-2 text-left">Created</th>
              <th class="p-2 text-left">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="user in users?.data || []"
              :key="user.id"
              class="border-t"
            >
              <td class="p-2">{{ user.name }}</td>
              <td class="p-2">{{ user.email }}</td>
              <td class="p-2">
                {{ user.created_at
                  ? new Date(user.created_at).toLocaleDateString()
                  : '' }}
              </td>
              <td class="p-2 space-x-2">
                <Link :href="route('users.edit', user.id)" class="text-blue-600 hover:text-blue-900">
                  Edit
                </Link>
                <button
                  @click="deleteUser(user)"
                  class="text-red-600 hover:text-red-900 font-medium"
                >
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <div class="flex flex-wrap justify-center gap-1 mt-4">
        <template v-for="(link, index) in users?.links || []" :key="index">

          <!-- Disabled -->
          <span
            v-if="!link.url"
            v-html="link.label"
            class="px-3 py-1 text-sm text-gray-400 border rounded cursor-not-allowed"
          />

          <!-- Active -->
          <span
            v-else-if="link.active"
            v-html="link.label"
            class="px-3 py-1 text-sm text-white bg-blue-500 border border-blue-500 rounded font-semibold"
          />

          <!-- Clickable -->
          <Link
            v-else
            :href="link.url"
            v-html="link.label"
            class="px-3 py-1 text-sm border rounded hover:bg-gray-100"
          />

        </template>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
