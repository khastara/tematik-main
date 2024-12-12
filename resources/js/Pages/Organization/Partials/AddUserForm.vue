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
    org: {
        type: Object
    },
    update: Number,
    user: Object,
    title: String
})

const success = ref(false)

const form = useForm({
    name: props.update ? props.user.name : '',
    email: '',
    role: props.update ? props.user.role : ''
});

const roles = computed(() => {
    return props.roles
});

const update = computed(() => {
    return parseInt(props.update)
})

const org = props.org

const createUser = () => {
    form.processing = true;

    axios.post(route('organization.post.user',{org: org.id}), {
        name: form.name,
        email: !update.value ? form.email : null,
        role: form.role,
        update: update.value
    }).then(() => {
        form.processing = false;
        success.value = true
        nextTick().then(() => goBack());

    }).catch(error => {
        form.processing = false;
        form.errors = error.response.data.errors;
    });
};

const goBack = () => {
    router.get(route('organization.list.user',{org: org.id}))
}

onMounted(() => {
    form.processing = false;
})

</script>

<template>
    <loader v-if="form.processing" />
    <div class="row">
        <InputLabel for="name" value="Name" class="col-12 col-form-label" />
        <div class="col-12">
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

    <div class="row mt-4" v-if="!update">
        <InputLabel for="email" value="Email" class="col-12 col-form-label" />

        <div class="col-12">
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
        <InputLabel for="role" value="Posisi" class="col-12 col-form-label" />
        <div class="col-12">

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

    <div class="row mt-4">
        <InputLabel for="org" value="Organisasi" class="col-12 col-form-label" />
        <div class="col-12">
            <span class="d-block border rounded px-3 py-2 bg-secondary-subtle">{{ org.type }} {{ title }}</span>
        </div>
    </div>

    <div class="mt-5 d-flex justify-content-end" v-if="!success">
        <SecondaryButton class="text-xs bg-danger text-white border border-gray-200"
            :disabled="form.processing" 
            @click="goBack"> Cancel </SecondaryButton>

        <SecondaryButton
            class="ms-3 btn btn-primary text-white text-xs"
            :class="{ 'opacity-25': form.processing }"
            :disabled="form.processing"
            @click="createUser"
        >
            {{ update ? 'Update' : 'Create' }}
        </SecondaryButton>
    </div>
</template>
