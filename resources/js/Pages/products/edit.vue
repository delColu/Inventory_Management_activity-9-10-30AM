<template>
  <Head title="Edit Product" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
        <Link :href="route('products.index')" class="text-sm text-gray-600 hover:text-gray-900">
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
                  <InputLabel for="name" value="Name" />
                  <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                  />
                  <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <div>
                  <InputLabel for="description" value="Description" />
                  <TextInput
                    id="description"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.description"
                  />
                  <InputError class="mt-2" :message="form.errors.description" />
                </div>

                <div>
                  <InputLabel for="price" value="Price" />
                  <TextInput
                    id="price"
                    type="number"
                    step="0.01"
                    min="0"
                    class="mt-1 block w-full"
                    v-model="form.price"
                    required
                  />
                  <InputError class="mt-2" :message="form.errors.price" />
                </div>

                <div>
                  <InputLabel for="supplier_id" value="Supplier" />
                  <select
                    id="supplier_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    v-model="form.supplier_id"
                  >
                    <option value="">No Supplier</option>
                    <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                      {{ supplier.name }}
                    </option>
                  </select>
                  <InputError class="mt-2" :message="form.errors.supplier_id" />
                </div>

                <div class="flex items-center gap-4">
                  <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Update Product
                  </PrimaryButton>
                  <Link :href="route('products.index')">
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
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
  product: Object,
  suppliers: Array,
});

const form = useForm({
  name: props.product.name,
  description: props.product.description || '',
  price: props.product.price,
  supplier_id: props.product.supplier_id,
});

const submit = () => {
  form.put(route('products.update', props.product.id));
};
</script>

