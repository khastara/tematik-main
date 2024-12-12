<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Loader from '@/Components/Loader.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm, Link, router } from '@inertiajs/vue3';
import { nextTick, ref, watch, onMounted, computed } from 'vue';

const props = defineProps({
    roles: {
        type: Object
    },
    orgs: {
        type: Object
    }
})

const success = ref(false)

const form = useForm({
    name: '',
    email: '',
    role: '',
    org: null
});

const roles = computed(() => {
    return props.roles
});

const orgs = computed(() => {
    return props.orgs
})

const createUser = () => {
    form.processing = true;

    axios.post(route('user.store'), {
        name: form.name,
        email: form.email,
        role: form.role,
        org: form.org
    }).then(() => {
        form.processing = false;
        success.value = true
        nextTick().then(() => goBack());

    }).catch(error => {
        form.processing = false;
        form.errors = error.response.data.errors;
    });
};

const checkRole = (id, type) => {
    return roles.value.find((role) => role.id === id && role.name === type)
}

const goBack = () => {
    router.get(route('user.list'))
}

onMounted(() => {
    form.processing = false;
})

</script>

<template>
    <loader v-if="form.processing" />
    <div class="p-3">
        <div class="row">
            <InputLabel for="name" value="Name" class="col-sm-3 col-form-label" />
            <div class="col-sm-9">
                <TextInput
                    id="title"
                    ref="titleInput"
                    v-model="form.name"
                    type="text"
                    class="form-control"
                    placeholder=""
                />
                <InputError :message="form.errors?.name ? form.errors.name[0] : ''" class="mt-2" />
            </div>
        </div>

        <div class="row mt-4">
            <InputLabel for="email" value="Email" class="col-sm-3 col-form-label" />

            <div class="col-sm-9">
                <TextInput
                    id="email"
                    type="email"
                    class="form-control"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors?.email ? form.errors.email[0] : ''" />
            </div>
        </div>

        <div class="row mt-4">
            <InputLabel for="role" value="Posisi" class="col-sm-3 col-form-label" />
            <div class="col-sm-9">

                <select v-model="form.role" 
                class="form-select">
                    <option value=""></option>
                    <option v-for="option in roles" :value="option.id" :key="option.id">
                        {{ option.label }}
                    </option>
                </select>
                <InputError class="mt-2" :message="form.errors?.role ? form.errors.role[0] : ''" />
            </div>
        </div>

        <div class="mt-5 d-flex justify-content-end" v-if="!success">
            <SecondaryButton class="text-xs border border-gray-200"
                :disabled="form.processing" 
                @click="goBack"> Cancel </SecondaryButton>

            <SecondaryButton
                class="ms-3 bg-primary text-white text-xs"
                :class="{ 'opacity-25': form.processing }"
                :disabled="form.processing"
                @click="createUser"
            >
                Create
            </SecondaryButton>
        </div>
    </div>
</template>
