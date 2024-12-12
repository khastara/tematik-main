<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { nextTick, ref, watch, onMounted, computed } from 'vue';

const props = defineProps({
    settings: Object
});

const success = ref(false)
const baseUrl = ref(route('homepage'))
const previewImage = ref(null);
const tabs = [
    {
        title: 'Common Setting',
        id: 'common'
    },
    {
        title: 'Advance Setting',
        id: 'advance'
    },
    {
        title: 'Social Media',
        id: 'sosmed'
    }
];

const settings = computed(() => {
    return props.settings
})

const form = useForm({
    logo: ''
});

const tabsContent = computed(() => {
    let temp = tabs
    tabs.forEach((item,i) => {
        temp[i]['settings'] = []
        settings.value.forEach((it,ix) => {
            if (i === 0 && ix < 2) { temp[i].settings.push(it)
            } else if (i === 1 && ix === 2) { temp[i].settings.push(it) 
            } else if (i === 2 && ix > 2) { temp[i].settings.push(it) }
        })
    })
    return temp
})

const updateSetting = async () => {
    form.processing = true;
    let params = {}
    
    for (let i = 0; settings.value.length > i; i++) {
        params[settings.value[i].key] = form[settings.value[i].key]
    }

    await axios.post(route('setting.update'), params,{
        headers: {
        'Content-Type': 'multipart/form-data'
        }
    }).then(() => {
        form.processing = false;
        success.value = true
        nextTick().then(() => {
            router.get(route('setting.edit'))
            setTimeout(() => success.value = false, 1000)
        });

    }).catch(error => {
        form.processing = false;
        form.errors = error.response.data.errors;
    });
};

const pickFile = async (e) => {
  const input = e.target;
  const file = input.files[0];
    form.logo = e.target.files[0]
  if (file) {
    const reader = new FileReader();
    reader.onload = (e) => {
      previewImage.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

onMounted(() => {
    for (let i = 0; settings.value.length > i; i++) {
        form[settings.value[i].key] = settings.value[i].value
    }
    form.processing = false;
    console.log(tabsContent)
})

</script>

<template>
    <form @submit.prevent="updateSetting" class="space-y-6" v-if="!success">
        <ul class="nav nav-pills w-100 flex-md-row flex-md-nowrap justify-content-between" id="myTab" role="tablist">
            <li class="nav-item w-100 text-center" v-for="(item,index) in tabsContent" :key="index">
                <a class="nav-link" 
                :class="{'active': index < 1}" 
                :id="item.id + '-tab'" 
                data-bs-toggle="tab" 
                :href="'#' + item.id" 
                role="tab" 
                :aria-controls="item.id" 
                :aria-selected=" i < 1 ? 'true' : 'false'">{{ item.title }}</a>
            </li>
        </ul>
        <div class="tab-content p-3" id="myTabContent">
            <div v-for="(it,ix) in tabsContent" :key="ix" 
            class="tab-pane fade mt-5" :class="{'active show': ix < 1}" :id="it.id" role="tabpanel" :aria-labelledby="it.id + '-tab'">
                <div class="col-md-8 mx-auto">
                    <div v-for="(item, index) in it.settings" :key="index" class="row align-items-center mb-4">
                        <InputLabel for="name" :value="item.key.replace('_', ' ')" class="col-md-2 col-form-label" />
                        <div class="col-md-10" v-if="item.key !== 'logo' && item.key !== 'description'">
                            <TextInput
                                id="title"
                                ref="titleInput"
                                v-model="form[item.key]" 
                                type="text"
                                class="form-control"
                                placeholder=""
                            />
                        </div>
                        <div class="col-md-10" v-else-if="item.key === 'description'">
                            <textarea
                                id="desc" 
                                rows="5" 
                                ref="descInput"
                                v-model="form[item.key]" 
                                class="form-control"
                                placeholder=""
                            />
                        </div>
                        <div class="col-md-10" v-else>
                            <img v-if="(typeof(form.logo) === 'string' && form.logo) || previewImage" :src="previewImage ?? (baseUrl + '/storage/' + form.logo)" class="img-thumbnail mb-3" alt="logo" />
                            <input type="file" @input="pickFile" accept="image/png, image/jpeg" />
                            <progress v-if="form.progress" :value="form.progress.percentage" max="100">
                            {{ form.progress.percentage }}%
                            </progress>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-end gap-4">
            <PrimaryButton :disabled="form.processing">Save</PrimaryButton>

            <Transition
                enter-active-class="transition ease-in-out"
                enter-from-class="opacity-0"
                leave-active-class="transition ease-in-out"
                leave-to-class="opacity-0"
            >
                <p v-if="form.recentlySuccessful" class="text-sm text-gray-600">Saved.</p>
            </Transition>
        </div>
    </form>
</template>
