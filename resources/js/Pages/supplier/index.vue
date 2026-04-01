<template>
  <Head title="Suppliers" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Suppliers</h2>
        <Link :href="route('supplier.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-medium hover:bg-blue-600">
          New Supplier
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact Info</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"># Products</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="supplier in suppliers.data" :key="supplier.id">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ supplier.name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ supplier.email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ supplier.contact_info }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ supplier.address }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ supplier.products.length }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                      <Link :href="route('supplier.edit', supplier.id)" class="text-blue-600 hover:text-blue-900">
                        Edit
                      </Link>
                      <button
                        @click="deleteSupplier(supplier)"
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
            <div v-if="suppliers?.links" class="mt-4 flex justify-center gap-1">
            <template v-for="(link, index) in suppliers.links" :key="index">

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
                class="px-3 py-1 text-sm text-white bg-blue-500 border border-blue-500 rounded"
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
  suppliers: Object,
});

const deleteSupplier = (supplier) => {
  if (confirm(`Are you sure you want to delete "${supplier.name}"?`)) {
    router.delete(route('supplier.destroy', supplier.id));
  }
};
</script>

