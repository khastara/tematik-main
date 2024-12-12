<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import EditOrganizationForm from './Partials/EditOrganizationForm.vue'
import { nextTick, computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    org: {
        type: Object
    },
    prov: {
        type: Number
    },
    provinces: {
        type: Object
    }
})
</script>

<template>
    <Head title="Edit Organization" />

    <AuthenticatedLayout>
      <template #breadcrumb>
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <Breadcrumb :items="[
                        {
                            label: 'Manajemen Organisasi',
                            show: false,
                            href: 'organization.list'
                        },
                        {
                            label: 'Edit Organisasi',
                            active: true
                        },
                    ]" />
                </div>
            </div>
      </template>

        <div class="py-12">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card">
                        <div class="card-header bg-gray-200 d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0">Edit Organisasi</h6>
                        </div>
                        <div class="card-body">
                            <edit-organization-form :org="org" :provinces="provinces" :prov="prov" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
