<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import UpdateSettingForm from './Partials/UpdateSettingForm.vue';
import { Head } from '@inertiajs/vue3';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { nextTick, ref, watch, onMounted, computed } from 'vue';

defineProps({
    settings: Object
});

</script>

<template>
    <Head title="Setting Page" />

    <AuthenticatedLayout>
        <template #breadcrumb>
            <Breadcrumb :items="[
                {
                    label: 'Setting',
                    href: 'setting.edit'
                },
                {
                    label: 'Data',
                    active: true
                },
            ]" />
        </template>
        <div class="py-12">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <update-setting-form
                                :settings="settings"
                                class="max-w-xl"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
