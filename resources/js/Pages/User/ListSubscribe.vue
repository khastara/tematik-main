<script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import Tabledata from './Partials/TableSubscribe.vue';
  import { nextTick, computed, ref, inject } from 'vue';
  import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    users: {
        type: Object
    }
})

const searchEmail = ref('')

const users = computed(() => {
    return props.users
})

const filteredUsers = computed(() => {
  let temp = users.value
  if (searchEmail.value.length){
    temp = temp.filter(item => {
      return item.email ? item.email.toLowerCase().includes(searchEmail.value) : false;
    })
  }

  return temp
})

</script>

<template>
  <Head title="User List" />

  <AuthenticatedLayout>
      <template #header>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">Email Subscribe List</h2>
      </template>

      <div class="py-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex flex-column flex-md-row gap-5 align-items-center justify-content-between py-3">
                <div class="d-flex flex-column flex-md-row gap-3 md:gap-0 align-items-center">
                    <label for="default-search" class="me-2 text-sm fw-semibold">Search</label>
                    <div class="relative d-flex align-items-center">
                        <input v-model="searchEmail" type="search" class="form-control" placeholder="Search Email" required />
                    </div>                           
                </div>
            </div>
          </div>
          <div class="card-body">
              <tabledata :lists="filteredUsers" />
          </div>
        </div>
      </div>
  </AuthenticatedLayout>
</template>