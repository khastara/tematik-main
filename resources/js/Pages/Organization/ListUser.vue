<script setup>
  import Tabledata from './Partials/TableUser.vue';
  import { nextTick, computed, ref, inject } from 'vue';
  import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    users: {
        type: Object
    },
    org: {
      type: Object
    },
    title: String,
    total: Number
})

const users = computed(() => {
    return props.users
})

const handleSearch = (params) => {
    router.get(route('organization.list.user',{org: props.org.id}), params, {
        preserveState: true
    })
  }

</script>

<template>
  <Head title="Organization User List" />

  <AuthenticatedLayout>
      <template #breadcrumb>
        <Breadcrumb :items="[
            {
                label: 'Team Manajemen',
                href: 'organization.list',
                show: false
            },
            {
                label: org.type + ' ' + title,
                active: true
            },
        ]" />
      </template>

      <div class="py-12">
        <div class="card">
          <div class="card-header bg-gray-200">
            <div class="d-flex flex-column flex-md-row gap-5 align-items-center justify-content-between">
                <h6 class="card-title mb-0">Team Manajemen</h6>
                <a :href="route('organization.add.user',{org: org.id})" class="btn-primary btn btn-sm font-bold px-4 shadow fw-bold">
                    Create
                </a>
            </div>
          </div>
          <div class="card-body">
              <tabledata @update="handleSearch" :lists="users" :org="org" :total="total" />
          </div>
        </div>
      </div>
  </AuthenticatedLayout>
</template>