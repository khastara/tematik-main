<script setup>
import { computed } from 'vue';

const props = defineProps({
    itemCount: {
        type: Number,
        required: true
    },
    itemsPerPage: {
        type: Number,
        default: 10
    },
    currentPage: {
        type: Number,
        required: true
    }
});
const emit = defineEmits(['changePage']);
const pageCount = computed(() =>
    Math.ceil(props.itemCount / props.itemsPerPage)
);

const startPage = computed(() => {
    // When on the first page
    if (currentPage.value === 1) {
    return 1;
    }

    // When on the last page
    if (currentPage.valuee === pageCount.value) {
    return pageCount.value - 6;
    }

    // When inbetween
    return currentPage.value - 1;
})

const pages = computed(() => {
    const range = [];
    for (
        let i = startPage.value;
        i <= Math.min(startPage.value + 5, pageCount.value);
        i++
      ) {
        range.push(i);
      }
    return range
});

const currentPage = computed(() => {
    return props.currentPage
})

const itemCount = computed(() => {
    return props.itemCount
})

const itemsPerPage = computed(() => {
    return props.itemsPerPage
})

const onClickPreviousPage = () => {
    if (currentPage.value > 1) emit('changePage', currentPage.value - 1)
}

const onClickNextPage = () => {
    if (currentPage.value < pageCount.value) emit('changePage', currentPage.value + 1)
}

const selectPage = (current) => {
    if (currentPage.value !== current) emit('changePage', current)
}
</script>

<template>
    <nav class="pagination navigation align-items-center justify-content-end" aria-label="Table navigation">
        <span class="d-inline me-3 fs-6" v-if="itemCount">
            Showing 
            <span class="font-semibold text-gray-900">{{ currentPage > 1 ? (((currentPage - 1) * itemsPerPage) + 1) : currentPage }}-{{itemCount < (itemsPerPage + 1) ? itemCount : ((currentPage * itemsPerPage) < itemCount ? (currentPage * itemsPerPage) : itemCount ) }}</span> 
            of 
            <span class="font-semibold text-gray-900">{{ itemCount }}</span>
        </span>
        <ul class="pagination pagination-sm mb-0 fs-6 align-items-stretch" v-if="pageCount > 1">
            <li class="page-item">
                <a href="#" @click="onClickPreviousPage" :class="{'disabled': currentPage === 1, 'text-gray-400': currentPage > pages}" class="page-link d-flex align-items-center h-100">
                    <i class="bi bi-chevron-double-left font-9"></i>
                </a>
            </li>
            <li class="page-item" v-for="page in pages"
                :key="page">
                <a href="#" @click="selectPage(page)" :class="{'text-gray-400': currentPage !== page,'active': currentPage === page}" class="page-link d-flex align-items-center">{{ page }}</a>
            </li>
            <li class="page-item">
                <a href="#" @click="onClickNextPage" :class="{'disabled': currentPage === pageCount, 'text-gray-400': currentPage >= pages}" class="page-link d-flex align-items-center h-100">
                    <i class="bi bi-chevron-double-right font-9"></i>
                </a>
            </li>
        </ul>
    </nav>
</template>
