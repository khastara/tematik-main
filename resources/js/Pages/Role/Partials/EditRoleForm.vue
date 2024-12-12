<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Loader from '@/Components/Loader.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm, Link, router } from '@inertiajs/vue3';
import { nextTick, ref, watch, onMounted, computed } from 'vue';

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

const success = ref(false)
const permission = ref([])
const allChecked = ref(false)

const groupedData = computed(() => {
    return props.permissions.reduce((acc, item) => {
        const lastWord = item.title.split('_').pop().toLowerCase();
        if (!acc[lastWord]) {
          acc[lastWord] = [];
        }
        acc[lastWord].push(item);
        return acc;
    }, {});
})


const form = useForm({
    name: props.role.label,
    permissions: []
});

const updateRole = () => {
    form.processing = true;

    axios.post(route('role.update',{role: props.role.id}), {
        name: form.name,
        permissions: permission.value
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
    router.get(route('role.list'))
}

const toggleAll = () => {
}

const handleChecked = (id) => {
    if (allChecked.value && permission.value.length === props.permissions.length) allChecked.value = false

    if (!permission.value.includes(id)) {
        permission.value = [...permission.value, id];
    } else {
        permission.value = permission.value.filter((item) => {
            return item !== parseInt(id);
        })    
    }
};

watch(allChecked,(newVal, oldVal) => {
    if (newVal) {
        let temp = []
        props.permissions.forEach((item) => {
            temp.push(item.id)
        })
        permission.value = temp
    } else {
        if (permission.value.length === props.permissions.length) permission.value = []
    }
})

onMounted(() => {
    form.processing = false;
    let temp = []
    props.permits?.forEach((item) => {
        temp.push(item.id)
    })
    permission.value = temp
})

</script>

<template>
    <loader v-if="form.processing" />
    <div class="p-3">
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

        <div class="row mt-4">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-12 border-bottom pb-4 mb-4">
                        <div class="form-check form-check-inline align-items-center" @click="toggleAll">
                            <input
                                type="checkbox"
                                :id="'check-all'"
                                v-model="allChecked" 
                                :value="1" 
                                :checked="allChecked" 
                                class="form-check-input"
                            />
                            <label :for="'check-all'" class="form-check-label cursor-pointer fw-bold">
                                All Permission
                            </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-5 col-md-3 pe-0">
                            <div class="nav nav-tabs nav-tabs-vertical" id="v-tab" role="tablist" aria-orientation="vertical">
                                <a class="nav-link border-end-0" :class="{'active': group === 'dashboard'}"  
                                    v-for="(items, group) in groupedData" 
                                    :key="group" 
                                    :id="'v-' + group + '-tab'" 
                                    data-bs-toggle="pill" 
                                    :href="'#v-' + group" 
                                    role="tab" 
                                    :aria-controls="'v-' + group" 
                                    :aria-selected="group === 'dashboard' ? 'true' : 'false'">
                                    {{ group }}
                                </a>
                            </div>
                        </div>
                        <div class="col-7 col-md-9 ps-0 pe-0">
                            <div class="tab-content tab-content-vertical p-2 p-md-4 border h-100" id="v-tabContent">
                                <div class="tab-pane fade"  
                                    v-for="(items, group) in groupedData" :key="group" 
                                    :class="{'show active': group === 'dashboard'}" 
                                :id="'v-' + group" 
                                role="tabpanel" 
                                :aria-labelledby="'v-' + group + '-tab'">
                                    <div class="row">
                                        <div class="col-12" v-for="(item,index) in items" :key="index">
                                            <div @click="handleChecked(item.id)" class="form-check d-flex align-items-center cursor-pointer">
                                                <input type="checkbox" name="permissions[]" :checked="permission.includes(item.id)" :value="item.id" class="form-check-input me-3">
                                                <label class="form-check-label" for="checkInline1">
                                                    {{ item.title.replace('_',' ')  }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <InputError class="mt-2" :message="form.errors?.permissions ? form.errors.permissions[0] : ''" />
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
                @click="updateRole"
            >
                Update
            </SecondaryButton>
        </div>
    </div>
</template>
