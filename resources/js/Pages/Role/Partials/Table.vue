<script setup>
import { ref, computed, inject, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue'

const Swal = inject('$swal')

const props = defineProps({
    lists: Object,
});

const query = usePage()?.props?.query || {};
const page = ref(query.page || 1)
const searchText = ref(query.search || '')
const emit = defineEmits(['update']);

const roles = computed(() => {
    return props.lists.data
})

const currentPage = computed(() => {
    return page.value
})

const changePage = (selected) => {
    page.value = selected
    emit('update', { search: searchText.value, page: selected });
}

const getIndexRow = (index) => {
    if (currentPage.value > 1) {
        return ((currentPage.value - 1 ) * 10) + index + 1 
    } else {
        return index + 1
    }
}

const confirmDelete = (id) => {
    Swal.fire({
        title: "Anda yakin?",
        text: "Hapus role sementara",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Hapus Role!"
    }).then((result) => {
        if (result.isConfirmed) {
            router.get(route('role.delete',{'role': id}))
        }
    });
}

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

const emitFilters = () => {
  emit('update', { search: searchText.value, page: 1 });
};

watch([searchText], () => {
  emitFilters();
});

</script>

<template>
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-col md:flex-row gap-3 md:gap-0 align-items-center justify-content-between">
                <div class="relative d-block w-100 mw-140">
                    <TextInput v-model="searchText" type="search" class="form-control" autocomplete="off" placeholder="Search Role" />
                </div>                     
            </div>
        </div>
    </div>
    <div class="table-responsive mb-4">
        <table class="table table-hover">
            <thead class="">
                <tr>
                    <th class="fw-bold">
                        #
                    </th>
                    <th class="fw-bold">
                        Name
                    </th>
                    <th class="fw-bold">
                        Permission
                    </th>
                    <th class="fw-bold">
                        Created At
                    </th>
                    <th class="fw-bold">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(item,index) in roles" :key="index" class="">
                    <th scope="row" class="">
                        {{ getIndexRow(index) }}
                    </th>
                    <td scope="row" class="fw-bold">
                        {{ item.label }}
                    </td>
                    <td scope="row" class="fw-bold">
                        {{ item.permissions.length }}
                    </td>
                    <th scope="row" class="">
                        {{ formatDate(new Date(item.created_at)) }}   
                    </th>
                    <td class="">
                        <div class="d-flex align-items-center gap-1 justify-content-start">
                            <a :href="route('role.edit',{role: item})" class="btn btn-warning btn-xs">
                                <i class="bi bi-pencil-fill text-black fs-6"></i>
                            </a>
                            <a href="#" @click="confirmDelete(item.id)" class="btn btn-danger btn-xs">
                                <i class="bi bi-trash-fill text-white fs-6"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <pagination 
        :itemCount="lists.total"
        :itemsPerPage="10"
        :currentPage="currentPage"
        @changePage="changePage"
    />
</template>
