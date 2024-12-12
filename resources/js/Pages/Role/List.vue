<script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import Tabledata from './Partials/Table.vue';
  import { nextTick, computed, onMounted } from 'vue';
  import { router } from '@inertiajs/vue3';

  const props = defineProps({
    roles: {
        type: Object
    }
  })

  const handleSearch = (params) => {
    router.get(route('role.list'), params, {
        preserveState: true
    })
  }

  onMounted(() => {
    
  })
</script>

<template>
  <Head title="Role List" />

  <AuthenticatedLayout>
      <template #breadcrumb>
        <Breadcrumb :items="[
            {
                label: 'Roles',
                href: 'role.list'
            },
            {
                label: 'Data',
                active: true
            },
        ]" />
      </template>

      <div class="py-12">
        <div class="card">
          <div class="card-header bg-gray-200 d-flex justify-content-between align-items-center">
              <h6 class="card-title mb-0">Role</h6>
              <a :href="route('role.create')" class="btn-primary btn btn-sm font-bold px-4 shadow fw-bold">
                  Create
              </a>
          </div>
          <div class="card-body">
              <tabledata @update="handleSearch" :lists="roles" />
          </div>
        </div>
      </div>
  </AuthenticatedLayout>
</template>