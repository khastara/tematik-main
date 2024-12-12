<script setup>
import { Link } from '@inertiajs/vue3';
const props = defineProps({
    items: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item" :class="{active: item.active}"
                v-for="(item, key) in props.items" :key="key">
                <Link :href="item.href && item.parameter ? route(item.href, item.parameter) : route(item.href)" v-if="item.href">
                    {{ item.label }}
                </Link>
                <span :aria-current="item.active ? 'page' : ''" v-else>
                    {{ item.label }}
                </span>
            </li>
        </ol>
        <div class="d-flex align-items-center">
            <Link class="text-dark d-flex" :href="items[0].href && items[0].parameter ? route(items[0].href, items[0].parameter) : route(items[0].href)" v-if="items[1].label !== 'Data'">
                <vue-feather size="24" type="arrow-left"></vue-feather>
            </Link>
            <span class="fs-4 fw-bold text-primary" :class="items[1].label !== 'Data' ? 'ms-2' : 'ms-0'">
                {{ items[0].show != false ? items[0].label : '' }} {{ items[1].show != false ? items[1].label : '' }}
            </span>
        </div>
    </nav>
</template>
