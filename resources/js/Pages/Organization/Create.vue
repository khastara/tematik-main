<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CreateOrganizationForm from './Partials/CreateOrganizationForm.vue'
import { nextTick, computed, ref, onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    provinces: {
        type: Object
    }
})

onMounted(() => {
    
})

</script>

<template>
    <Head title="Create Organization" />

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
                            label: 'Buat Organisasi',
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
                            <h6 class="card-title mb-0">Buat Organisasi</h6>
                        </div>
                        <div class="card-body">
                            <create-organization-form :provinces="provinces" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
