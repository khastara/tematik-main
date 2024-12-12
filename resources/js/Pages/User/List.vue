<script setup>
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import Tabledata from './Partials/Table.vue';
  import { nextTick, computed, ref, inject } from 'vue';
  import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    users: {
        type: Object
    }
})

const searchText = ref('')
const searchEmail = ref('')

const users = computed(() => {
    return props.users
})

const filteredUsers = computed(() => {
  let temp = users.value
  if (searchText.value.length){
    temp = temp.filter(item => {
      return item.name ? item.name.toLowerCase().includes(searchText.value) : false;
    })
  }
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
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">User List</h2>
      </template>

      <div class="py-12">
        <div class="card">
          <div class="card-header">
            <div class="d-flex flex-column flex-md-row gap-5 align-items-center justify-content-between py-3">
                <div class="d-flex flex-column flex-md-row gap-3 md:gap-0 align-items-center">
                    <label for="default-search" class="me-2 text-sm fw-semibold">Search</label>
                    <div class="relative d-flex align-items-center">
                        <input v-model="searchText" type="search" class="form-control me-2" placeholder="Search Name" required />
                        <input v-model="searchEmail" type="search" class="form-control" placeholder="Search Email" required />
                    </div>                           
                </div>
                <a :href="route('user.create')" class="bg-primary d-flex align-items-center justify-content-center text-white rounded px-5 py-2 max-w-[140px] cursor-pointer font-bold shadow fw-bold text-">
                    Create
                </a>
            </div>
          </div>
          <div class="card-body">
              <tabledata :lists="filteredUsers" />
          </div>
        </div>
      </div>
  </AuthenticatedLayout>
</template>