<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import CreateUserForm from './Partials/AddUserForm.vue'
import { nextTick, computed, ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    roles: {
        type: Object
    },
    org: {
        type: Object
    },
    title: String,
    update: Number,
    user: Object
})

const update = computed(() => {
    return parseInt(props.update)
})
</script>

<template>
    <Head title="Create User" />

    <AuthenticatedLayout>
      <template #breadcrumb>
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <Breadcrumb :items="[
                        {
                            label: 'Team Manajemen ' + org.type + ' ' + title,
                            href: 'organization.list.user',
                            show: false,
                            parameter: {
                                org: org.id
                            }
                        },
                        {
                            label: update ? 'Update User' : 'Create User',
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
                        <div class="card-header bg-gray-200">
                            <h6 class="card-title mb-0">{{ update ? 'Update' : 'Create'}} User</h6>
                        </div>
                        <div class="card-body">
                            <create-user-form :roles="roles" :org="org" :title="title" :update="update" :user="user" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
