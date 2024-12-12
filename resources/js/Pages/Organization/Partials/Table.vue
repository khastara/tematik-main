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
const perPage = ref(query.perPage || 10)
const searchText = ref(query.search || '')
const emit = defineEmits(['update']);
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

const orgs = computed(() => {
    return props.lists.data
})

const currentPage = computed(() => {
    return page.value
})

const changePage = (selected) => {
    page.value = selected
    emit('update', { search: searchText.value, perPage: perPage.value, page: selected });
}

const getIndexRow = (index) => {
    if (currentPage.value > 1) {
        return ((currentPage.value - 1 ) * perPage.value) + index + 1 
    } else {
        return index + 1
    }
}

const confirmDelete = (id) => {
    Swal.fire({
        title: "Anda yakin?",
        text: "Organisasi akan dihapus sementara!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Hapus Organisasi!"
    }).then((result) => {
        if (result.isConfirmed) {
            router.get(route('organization.delete',{id: id}))
        }
    });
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
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-col md:flex-row gap-3 md:gap-0 align-items-center justify-content-between">
                <div class="relative d-block w-100 mw-140">
                    <TextInput v-model="searchText" type="search" class="form-control" autocomplete="off" placeholder="Search Name" />
                </div>    
                <select v-model="perPage" class="form-select mw-80">
                    <option :value="10">10</option>
                    <option :value="50">50</option>
                    <option :value="100">100</option>
                </select>                       
            </div>
        </div>
    </div>
    <div class="table-responsive mb-4">
        <table class="table table-hover">
            <thead class="text-xs uppercase">
                <tr>
                    <th scope="col" class="">
                        #
                    </th>
                    <th scope="col" class="">
                        Name
                    </th>
                    <th scope="col" class="">
                        User
                    </th>
                    <th scope="col" class="">
                        Created At
                    </th>
                    <th scope="col" class="">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(item,index) in orgs" :key="index" class="">
                    <th scope="row" class="">
                        {{ getIndexRow(index) }}
                    </th>
                    <td class=" fw-bold">
                        {{ item.title }}
                    </td>
                    <td class="">
                        {{ item.users.length }}
                    </td>
                    <td class="">
                        {{ formatDate(new Date(item.created_at)) }}   
                    </td>
                    <td class="">
                        <div class="d-flex align-items-center justify-content-start">
                            <a :href="route('organization.list.user',{org: item})" class="btn btn-info btn-icon me-1">
                                <i class="bi bi-eye-fill fs-6"></i>
                            </a>
                            <a :href="route('organization.edit',{org: item})" class="btn btn-warning btn-icon me-1">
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
        :itemCount="lists.total"
        :itemsPerPage="perPage"
        :currentPage="currentPage"
        @changePage="changePage"
    />
</template>
