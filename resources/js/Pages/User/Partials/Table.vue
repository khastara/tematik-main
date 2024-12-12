<script setup>
import { ref, computed, inject, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue'

const Swal = inject('$swal')

const props = defineProps({
    lists: Object,
});

const page = ref(1)
const perPage = ref(10)

const users = computed(() => {
    return props.lists
})

const currentPage = computed(() => {
    return page.value
})

const pad = (n) => { return n<10 ? '0'+n : n}
const formatDate = (setDate) => {  
  const day = pad(setDate.getDate());
  const month = pad(setDate.getMonth() + 1);
  const year = pad(setDate.getFullYear());
  const h = pad(setDate.getHours());
  const m = pad(setDate.getMinutes());
  const s = pad(setDate.getSeconds());
  return year + '/' + month + '/' + day + ' ' + h + ":" + m + ":" + s
}

const changePage = (selected) => {
    page.value = selected
}

const confirmDelete = (id) => {
    Swal.fire({
        title: "Anda yakin?",
        text: "User tidak akan bisa dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Hapus User!"
    }).then((result) => {
        if (result.isConfirmed) {
            router.get(route('user.delete',{id: id}))
        }
    });
}

watch(users, (newVal, oldVal) => {
    page.value = 1
})

watch(perPage, (newVal, oldVal) => {
    page.value = 1
})

</script>

<template>
    <div class="row mb-3">
        <div class="col-12 col-md-1 offset-md-11">
            <select v-model="perPage" class="form-select">
                <option :value="10">10</option>
                <option :value="50">50</option>
                <option :value="100">100</option>
            </select>
        </div>
    </div>
    <div class="table-responsive mb-4 border-top">
        <table class="table">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        #
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Name
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Role
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Email
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Organisasi
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Created
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(item,index) in users.slice((currentPage - 1) * perPage, currentPage * perPage)" :key="index" class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4">
                        
                    </th>
                    <td class="px-6 py-4 font-bold">
                        {{ item.name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ item.roles[0].label }}
                    </td>
                    <td class="px-6 py-4">
                        {{ item.email }}
                    </td>
                    <td class="px-6 py-4">
                        {{ item.organization ? item.organizations[0].type : '' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ formatDate(new Date(item.created_at)) }}   
                    </td>
                    <td class="px-6 py-4">
                        <div class="d-flex align-items-center justify-content-start">
                            <a :href="route('user.edit',{user: item})" class="fw-medium text-blue-600 dark:text-blue-500 hover:underline mx-2">Edit</a>
                            <a href="#" @click="confirmDelete(item.id)" class="fw-medium text-blue-600 dark:text-blue-500 hover:underline mx-2">Delete</a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <pagination 
        :itemCount="users.length"
        :itemsPerPage="perPage"
        :currentPage="currentPage"
        @changePage="changePage"
    />
</template>
