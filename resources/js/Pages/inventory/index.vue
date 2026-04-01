<template>
  <Head title="Inventory" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory</h2>
        <Link :href="route('inventory.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-medium hover:bg-blue-600">
          New Inventory
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="inventory in inventories?.data || []" :key="inventory.id">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ inventory.category }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ inventory.product ? inventory.product.name : '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ inventory.product && inventory.product.supplier ? inventory.product.supplier.name : '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ inventory.quantity }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                      <Link :href="route('inventory.edit', inventory.id)" class="text-blue-600 hover:text-blue-900">
                        Edit
                      </Link>
                      <button
                        @click="deleteInventory(inventory)"
                        class="text-red-600 hover:text-red-900 font-medium"
                      >
                        Delete
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- Pagination -->
            <div class="flex flex-wrap items-center justify-center gap-1 mt-4">
              <template v-for="(link, index) in inventories.links" :key="index">
                <!-- Disabled (no URL) -->
                <span
                  v-if="!link.url"
                  v-html="link.label"
                  class="px-3 py-1 text-sm text-gray-400 border rounded cursor-not-allowed"
                />

                <!-- Active Page -->
                <span
                  v-else-if="link.active"
                  v-html="link.label"
                  class="px-3 py-1 text-sm text-white bg-blue-500 border border-blue-500 rounded font-semibold"
                />

                <!-- Clickable Link -->
                <Link
                  v-else
                  :href="link.url"
                  v-html="link.label"
                  class="px-3 py-1 text-sm border rounded hover:bg-gray-100 transition"
                />
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
defineProps({
  inventories: Object,
});

const deleteInventory = (inventory) => {
  if (confirm(`Are you sure you want to delete "${inventory.category}"?`)) {
    router.delete(route('inventory.destroy', inventory.id));
  }
};
</script>

