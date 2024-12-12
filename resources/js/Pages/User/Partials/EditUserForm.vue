<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Loader from '@/Components/Loader.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm, Link, router } from '@inertiajs/vue3';
import { nextTick, ref, watch, onMounted, computed } from 'vue';

const props = defineProps({
    user: {
        type: Object
    },
    orgr: {
        type: Object
    },
    orgs: {
        type: Object
    }
})

const success = ref(false)

const orgs = computed(() => {
    return props.orgs
})

const form = useForm({
    name: props.user.name,
    org: props.orgr.id
});

const createUser = () => {
    form.processing = true;

    axios.post(route('user.patch',{id: props.user.id}), {
        name: form.name,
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
                Save
            </SecondaryButton>
        </div>
    </div>
</template>
