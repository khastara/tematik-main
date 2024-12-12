<script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import Tabledata from './Partials/Table.vue';
  import { nextTick, computed, onMounted } from 'vue';
  import { Head, Link, router } from '@inertiajs/vue3';

  const props = defineProps({
    orgPage: {
        type: Object
    }
  })

  const handleSearch = (params) => {
    router.get(route('organization.list'), params, {
        preserveState: true
    })
  }

  onMounted(() => {})

</script>

<template>
  <Head title="Organization List" />

  <AuthenticatedLayout>
      <template #breadcrumb>
        <Breadcrumb :items="[
            {
                label: 'Organization',
                href: 'organization.list'
            },
            {
                label: 'Data',
                active: true
            },
        ]" />
      </template>

      <div class="py-12">
        <div class="card">
          <div class="card-header bg-gray-200">
            <div class="d-flex flex-col md:flex-row gap-5 align-items-center justify-content-between">
                <h6 class="card-title mb-0">Organization</h6>
                <a :href="route('organization.create')" class="btn-primary btn btn-sm font-bold px-4 shadow fw-bold">
                    Create
                </a>
            </div>
          </div>
          <div class="card-body">
              <tabledata @update="handleSearch" :lists="orgPage" />
          </div>
        </div>
      </div>
  </AuthenticatedLayout>
</template>