<script setup>
import { computed } from 'vue';

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    active: {
        type: Boolean,
    },
});

const classes = computed(() =>
    props.active
        ? 'w-100 ps-3 pe-4 py-2 fw-bold'
        : 'w-100 ps-3 pe-4 py-2'
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
