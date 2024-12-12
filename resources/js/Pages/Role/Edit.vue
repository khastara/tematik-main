<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EditRoleForm from './Partials/EditRoleForm.vue'
import { nextTick, computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    permissions: {
        type: Object
    },
    role: {
        type: Object
    },
    permits: {
        type: Object
    }
})
</script>

<template>
    <Head title="Edit Role" />

    <AuthenticatedLayout>
      <template #breadcrumb>
        <Breadcrumb :items="[
            {
                label: 'Manajemen Role',
                show: false,
                href: 'role.list'
            },
            {
                label: `Edit Role '${props.role.label}'`,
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
                            <edit-role-form :permissions="permissions" :role="role" :permits="permits" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
