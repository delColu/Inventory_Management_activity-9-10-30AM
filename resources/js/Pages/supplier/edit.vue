<template>
  <Head title="Edit Supplier" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Supplier</h2>
        <Link :href="route('supplier.index')" class="text-sm text-gray-600 hover:text-gray-900">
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
                  <InputLabel for="email" value="Email" />
                  <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                  />
                  <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <div>
                  <InputLabel for="contact_info" value="Contact Info" />
                  <TextInput
                    id="contact_info"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.contact_info"
                  />
                  <InputError class="mt-2" :message="form.errors.contact_info" />
                </div>

                <div>
                  <InputLabel for="address" value="Address" />
                  <TextInput
                    id="address"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.address"
                  />
                  <InputError class="mt-2" :message="form.errors.address" />
                </div>

                <div class="flex items-center gap-4">
                  <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Update Supplier
                  </PrimaryButton>
                  <Link :href="route('supplier.index')">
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
  supplier: Object,
});

const form = useForm({
  name: props.supplier.name,
  email: props.supplier.email || '',
  contact_info: props.supplier.contact_info || '',
  address: props.supplier.address || '',
});

const submit = () => {
  form.put(route('supplier.update', props.supplier.id));
};
</script>

