<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CreateRoleForm from './Partials/CreateRoleForm.vue'
import { nextTick, computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    permissions: {
        type: Object
    }
})
</script>

<template>
    <Head title="Create Role" />

    <AuthenticatedLayout>
      <template #breadcrumb>
        <Breadcrumb :items="[
            {
                label: 'Manajemen Role',
                show: false,
                href: 'role.list'
            },
            {
                label: 'Buat Role',
                active: true
            },
        ]" />
      </template>

        <div class="py-12">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-body">
                            <create-role-form :permissions="permissions" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
