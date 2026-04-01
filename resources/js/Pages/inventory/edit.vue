<template>
  <Head title="Edit Inventory" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Inventory</h2>
        <Link :href="route('inventory.index')" class="text-sm text-gray-600 hover:text-gray-900">
          Back
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6">
            <form @submit.prevent="submit">
              <div class="space-y-6">
                <div>
                  <InputLabel for="category" value="Category" />
                  <TextInput
                    id="category"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.category"
                    required
                  />
                  <InputError class="mt-2" :message="form.errors.category" />
                </div>

                <div>
                  <InputLabel for="product_id" value="Product" />
                  <select
                    id="product_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    v-model="form.product_id"
                  >
                    <option value="">No Product</option>
                    <option v-for="product in products" :key="product.id" :value="product.id">
                      {{ product.name }} ({{ product.supplier ? product.supplier.name : 'No Supplier' }})
                    </option>
                  </select>
                  <InputError class="mt-2" :message="form.errors.product_id" />
                </div>

                <div>
                  <InputLabel for="quantity" value="Quantity" />
                  <TextInput
                    id="quantity"
                    type="number"
                    min="0"
                    class="mt-1 block w-full"
                    v-model="form.quantity"
                    required
                  />
                  <InputError class="mt-2" :message="form.errors.quantity" />
                </div>

                <div class="flex items-center gap-4">
                  <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Update Inventory
                  </PrimaryButton>
                  <Link :href="route('inventory.index')">
                    <SecondaryButton>Cancel</SecondaryButton>
                  </Link>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
  inventory: Object,
  products: Array,
});

const form = useForm({
  category: props.inventory.category,
  product_id: props.inventory.product_id,
  quantity: props.inventory.quantity,
});

const submit = () => {
  form.put(route('inventory.update', props.inventory.id));
};
</script>

