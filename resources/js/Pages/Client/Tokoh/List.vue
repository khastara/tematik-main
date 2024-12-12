<script setup>
    import { nextTick, computed, onMounted, ref, onUnmounted } from 'vue';
    import { Carousel, Navigation, Slide } from 'vue3-carousel'

    import 'vue3-carousel/dist/carousel.css'

    const startIndices = computed(() => {
        let index = 0;
        const indices = {};
        for (const [key, count] of Object.entries(tokoh)) {
            indices[key] = index;
            index += count;
        }
        return indices;
    });

    // Function to check if a header should be shown at a given index
    const shouldShowHeader = (index) => {
    return Object.values(startIndices.value).includes(index);
    }

    // Function to get the header for a given index
    const getHeaderForIndex = (index) => {
        return Object.keys(startIndices.value).find(key => startIndices.value[key] === index);
    }

    const slidesT = ref([
        {
            path: '/assets/images/tokoh/tokoh 1.jpg',
            name: 'Mohammad Hatta'
        },{
            path: '/assets/images/tokoh/tokoh 2.jpg',
            name: 'Burhanuddin Harahap'
        },{
            path: '/assets/images/tokoh/tokoh 3.jpg',
            name: 'Abikoesno Tjokrosoejoso'
        }])
    const settings = ref({
      itemsToShow: 1,
      snapAlign: 'center',
    })

    const breakpoints = ref({
      700: {
        itemsToShow: 1.5,
        snapAlign: 'center',
      },
      1024: {
        itemsToShow: 3.5,
        snapAlign: 'start',
      },
    })

    const tokoh = {
        'A': 6,
        'B': 4,
        'C': 3,
        'D': 8
    }

    const tokohlist = ref(new Array(20).fill(''));
</script>

<template>
    <Head title="Tokoh" />
    <client-layout>
        <main class="main">
            <section id="hero" class="top-tokoh-section py-5">
                <div class="container my-5 mx-auto">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="text-white rozha-one-regular head-line mt-5 mt-lg-0 mb-5 text-uppercase">Tokoh</h1>
                            <div class="d-block content text-white krub-medium f-14">
                                <p class="">Entri ini membahas sosok yang berperan penting dalam perkembangan sejarah Indonesia dengan perhatian terhadap terhadap gagasan, corak kepemimpinan, dan kontribusinya dalam sejarah Indonesia.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="section-tokoh-list">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="section-title rozha-one-regular text-white mb-5">Tokoh Populer</h3>
                            <Carousel class="mb-5" v-bind="settings" :breakpoints="breakpoints" :wrap-around="true">
                                <Slide v-for="slide in slidesT" :key="slide">
                                    <div class="carousel__item">
                                        <div class="items position-relative holder d-flex rounded-4">
                                            <img :src="slide.path" alt="" />
                                            <div class="caption text-white d-flex w-100 justify-content-end align-items-start position-absolute flex-column bottom-0 left-0">
                                                <h3 class="h4 inter-600">{{ slide.name }}</h3>
                                                <small class="inter-300">15 JUNI 1897</small>
                                            </div>
                                        </div>
                                    </div>
                                </Slide>
                                <template #addons>
                                <Navigation />
                                </template>
                            </Carousel>
                            <div class="d-flex justify-content-end">
                                <p class="col-md-6 text-white krub-regular">Lorem ipsum dolor sit amet consectetur. Vel aliquam feugiat proin tincidunt feugiat viverra. Commodo etiam vestibulum quam tristique non venenatis sed. Lorem ipsum dolor sit amet consectetur.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="section-tokoh-search py-5">
                <div class="container krub-regular">
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row row-gap-4">
                                        <div class="col-md-7">
                                            <div class="d-flex align-items-center column-gap-4">
                                                <a href="#" class="btn btn-link fs-4 w-30 p-0  text-nowrap text-black border-bottom border-top-0 border-start-0 border-end-0  rounded-0 border-warning-subtle">
                                                    A-z
                                                </a>
                                                <a href="#" class="btn btn-link fs-4 w-30 p-0  text-nowrap text-black border-bottom-0 border-top-0 border-start-0 border-end-0  rounded-0 border-warning-subtle">
                                                    Z-a
                                                </a>
                                                <select class="form-select" aria-label="Default select example">
                                                    <option selected>Semua</option>
                                                    <option value="1">Nama</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="input-group mb-md-0 mb-3">
                                                <input type="text" class="form-control rounded-0 border-top-0 border-start-0 border-end-0" placeholder="Cari Tokoh" aria-label="Recipient's username" aria-describedby="basic-addon2">
                                                <span class="input-group-text bg-transparent text-black border-0">
                                                    <i class="bi bi-search" />
                                                </span>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="row row-cols-lg-6 row-cols-md-3">
                                <div 
                                v-for="(i,x) in tokohlist" :key="x" 
                                class="col d-flex align-items-center column-gap-4 position-relative tokoh-card">
                                    <span v-if="shouldShowHeader(x)" class="d-block position-absolute top-0 left-0 text-uppercase text-black w-48 z-2">
                                        {{ getHeaderForIndex(x) }}
                                    </span>
                                    <a href="#" class="d-flex flex-column justify-content-center text-black">
                                        <figure class="rounded-5 overflow-hidden position-relative">
                                            <img src="/assets/images/tokoh-sample.jpg" alt="" class="object-fit-cover" />
                                            <figcaption v-if="x === 19" class="position-absolute top-0 left-0 text-white bg-black bg-opacity-75 w-100 h-100 d-flex align-items-center justify-content-center w-64">+20</figcaption>
                                        </figure>
                                        <h3 class="fs-5 text-center">Nama</h3>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <a href="#" class="btn btn-light my-5 px-4 py-3">LEBIH BANYAK</a>
                        </div>
                    </div>
                </div>
            </section>
        </main>  
    </client-layout>
</template>
