<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Loader from '@/Components/Loader.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm, Link, router } from '@inertiajs/vue3';
import { nextTick, ref, watch, onMounted, computed } from 'vue';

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

const success = ref(false)
const province_id = ref(props.prov)
const regions = ref([])
const types = ref([
    'Perpusnas RI', 
    'Dispusida'
])
const subtypes = ref([
    'PUSDATIN', 
    'PUJASINTARA', 
    'PUSBIOLA'
])
const provinces = computed (() => {
    return props.provinces
})

const form = useForm({
    type: props.org.type,
    subtype: props.org.subtype,
    region_id: props.org.region_id
});

const province = computed(() => {
    let temp = []
    for(let i = 0; i < provinces.value.length; i++) {
        temp.push(provinces.value[i]);
    }
    return temp
})

const createUser = () => {
    form.processing = true;

    axios.post(route('organization.patch',{id: props.org.id}), {
        type: form.type,
        subtype: form.subtype,
        region_id: form.region_id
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
    router.get(route('organization.list'))
}

onMounted(() => {
    form.processing = false;
    if (props.org.type === 'Dispusida') {
        let selected = province.value.filter((item) => item.id === props.prov)
        regions.value = selected[0].regions.sort((a, b) => {
            if (a.name < b.name) {
                return -1;
            }
            if (a.name > b.name) {
                return 1;
            }
            return 0; // names must be equal
        })
    }
})

watch(() => form.type, (newVal, oldVal) => {
    if (newVal !== oldVal) {
        form.subtype = null
        form.region_id = null
        province_id.value = ''
    }
})

watch(province_id, (newVal, oldVal) => {
    form.region_id = null
    let temp = []
    if (newVal) {
        let selected = province.value.filter((item) => item.id === newVal)
        regions.value = selected ? selected[0].regions.sort((a, b) => {
                if (a.name < b.name) {
                    return -1;
                }
                if (a.name > b.name) {
                    return 1;
                }
                return 0; // names must be equal
            }) : temp
    } else {
        regions.value = temp
    }
})
</script>

<template>
    <loader v-if="form.processing" />
    <div class="row">
        <InputLabel for="tipe" value="Tipe Organisasi" class="col-12 col-form-label" />
        <div class="col-12">

            <select v-model="form.type" 
            class="form-select">
                <option value=""></option>
                <option v-for="option in types" :value="option" :key="option">
                    {{ option }}
                </option>
            </select>
            <InputError class="mt-2" :message="form.errors?.type ? form.errors.type[0] : ''" />
        </div>
    </div>
    <div class="row mt-4" v-if="form.type === 'Perpusnas RI'">
        <InputLabel for="subtipe" value="Pilih Bidang" class="col-12 col-form-label" />
        <div class="col-12">

            <select v-model="form.subtype" 
            class="form-select">
                <option value=""></option>
                <option v-for="option in subtypes" :value="option" :key="option">
                    {{ option }}
                </option>
            </select>
            <InputError class="mt-2" :message="form.errors?.subtype ? form.errors.subtype[0] : ''" />
        </div>
    </div>
    <div class="row mt-4" v-if="form.type === 'Dispusida'">
        <InputLabel for="provinsi" value="Pilih Provinsi" class="col-12 col-form-label" />
        <div class="col-12">

            <select v-model="province_id" 
            class="form-select">
                <option value=""></option>
                <option v-for="option in province" :value="option.id" :key="option.id">
                    {{ option.name }}
                </option>
            </select>
            <InputError class="mt-2" :message="form.errors?.region_id ? form.errors.region_id[0] : ''" />
        </div>
    </div>
    <div class="row mt-4" v-if="form.type === 'Dispusida' && regions.length">
        <InputLabel for="region" value="Pilih Kabupaten" class="col-12 col-form-label" />
        <div class="col-12">

            <select v-model="form.region_id" 
            class="form-select">
                <option value=""></option>
                <option v-for="option in regions" :value="option.id" :key="option.id">
                    {{ option.name }}
                </option>
            </select>
            <InputError class="mt-2" :message="form.errors?.region_id ? form.errors.region_id[0] : ''" />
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
            Update
        </SecondaryButton>
    </div>
</template>
