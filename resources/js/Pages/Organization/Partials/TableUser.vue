<script setup>
import { ref, computed, inject, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue'

const Swal = inject('$swal')

const props = defineProps({
    lists: Object,
    org: Object,
    total: Number
});

const query = usePage()?.props?.query || {};
const page = ref(query.page || 1)
const perPage = ref(query.perPage || 10)
const searchText = ref(query.search || '')
const emit = defineEmits(['update']);

const users = computed(() => {
    return props.lists.data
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
    emit('update', { search: searchText.value, perPage: perPage.value, page: selected });
}

const confirmDelete = (id) => {
    Swal.fire({
        title: "Anda yakin?",
        text: "Hapus User!",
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

const getIndexRow = (index) => {
    if (currentPage.value > 1) {
        return ((currentPage.value - 1 ) * perPage.value) + index + 1 
    } else {
        return index + 1
    }
}

const emitFilters = () => {
  emit('update', { search: searchText.value, perPage: perPage.value, page: 1 });
};

watch([searchText, perPage], () => {
  emitFilters();
});

watch(perPage, (newVal, oldVal) => {
    page.value = 1
})

</script>

<template>
    <div class="row mb-3 row-gap-3">
        <div class="col-12 col-md-10 col-lg-11">
            <div class="d-flex align-items-center flex-nowrap column-gap-3 col-md-5 col-lg-4">
                <TextInput v-model="searchText" type="search" class="form-control me-2" placeholder="Search Name/Email" />
            </div>
        </div>
        <div class="col-6 col-md-2 col-lg-1">
            <select v-model="perPage" class="form-select">
                <option :value="10">10</option>
                <option :value="50">50</option>
                <option :value="100">100</option>
            </select>
        </div>
    </div>
    <div class="table-responsive mb-4 border-top">
        <table class="table table-hover">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="text-center">
                        #
                    </th>
                    <th scope="col" class="">
                        Name
                    </th>
                    <th scope="col" class="">
                        Email
                    </th>
                    <th scope="col" class="">
                        Role
                    </th>
                    <th scope="col" class="">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(item,index) in users" :key="index" class="bg-white border-b hover:bg-gray-50">
                    <th scope="row" class=" text-center">
                        {{ getIndexRow(index) }}
                    </th>
                    <td class=" fw-bold">
                        {{ item.name }}
                    </td>
                    <td class="">
                        {{ item.email }}
                    </td>
                    <td class="">
                        {{ item.roles.length ? item.roles[0].label : '' }}
                    </td>
                    <td class="">
                        <div class="d-flex align-items-center justify-content-start">
                            <a :href="route('organization.edit.user',{id: item.id, org: org.id})" class="btn btn-warning btn-icon me-1">
                                <i class="bi bi-pencil-fill text-black fs-6"></i>
                            </a>
                            <a href="#" @click="confirmDelete(item.id)" class="btn btn-danger btn-icon">
                                <i class="bi bi-trash-fill text-white fs-6"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <pagination 
        :itemCount="total"
        :itemsPerPage="perPage"
        :currentPage="currentPage"
        @changePage="changePage"
    />
</template>
