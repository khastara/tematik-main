<script setup>
    import { nextTick, computed, onMounted, ref, onUnmounted } from 'vue';
    import { Carousel, Navigation, Slide } from 'vue3-carousel'

    import 'vue3-carousel/dist/carousel.css'

    const slides = ref([0,0,0])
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
    const slidesF = ref([
        {
            path: '/assets/images/film/film 1.jpg',
            name: 'Film 1991'
        },
        {
            path: '/assets/images/film/film 2.jpg',
            name: '1998 Tragedy'
        },
        {
            path: '/assets/images/film/film 4.jpg',
            name: '2012'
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

</script>

<template>
    <Head title="Welcome" />
    <div class="home-wrapper">
        <client-layout>
            <main class="main">
                <section id="hero" class="top-section pt-5">
                    <div class="container">
                        <div class="row mb-5">
                            <div class="col-lg-5 mb-4 mb-lg-0">
                                <h1 class="text-white rozha-one-regular head-line">TEMATIK</h1>
                            </div>
                            <div class="col-lg-7">
                                <p class="text-white krub-medium f-14">Ensiklopedia Sejarah Indonesia menyajikan informasi sejarah terpercaya dan mendapatkan tinjauan kritis dari para sejarawan yang kompeten di bidangnya masing-masing. Entri-entri dalam ESI mencakup topik terkait tokoh, peristiwa, istilah, dan tempat yang masih dibatasi dalam rentang waktu 1900 sampai 1970, dan akan terus berkembang cakupannya sesuai dengan keluasan sejarah Indonesia.</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-5">
                                <!-- slider -->
                                <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <div class="carousel-item position-relative" :class="{'active': x < 1}" data-bs-interval="10000" v-for="(i,x) in slides" :key="x">
                                            <div class="img-container d-block">
                                                <img src="/assets/images/slide.jpg" class="d-block w-100" alt="...">
                                            </div>
                                            <div class="img-caption position-absolute text-white d-flex flex-column justify-content-end w-100 h-100">
                                                <h3 class="text-uppercase rozha-one-regular mb-3">Soekarno</h3>
                                                <h4 class="krub-medium">The first president indonesia</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card-holder h-100 w-100 position-relative rounded-4">
                                    <img src="/assets/images/tokoh.jpg" alt="" />
                                    <div class="position-absolute caption w-100 h-100 left-0 bottom-0 d-flex p-4 align-items-end justify-content-center">
                                        <h3 class="text-white rozha-one-regular">Tokoh</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card-holder h-100 w-100 position-relative rounded-4">
                                    <img src="/assets/images/film.jpg" alt="" />
                                    <div class="position-absolute caption w-100 h-100 left-0 bottom-0 d-flex p-4 align-items-end justify-content-center">
                                        <h3 class="text-white rozha-one-regular">Film</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 pt-4 pb-5 mb-2">
                                <p class="h2 krub-regular">Lorem ipsum dolor sit amet consectetur. Vel aliquam feugiat proin tincidunt feugiat viverra. Commodo etiam vestibulum quam tristique non venenatis sed. Lorem ipsum dolor sit amet consectetur.</p>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="section-tokoh">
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
                <section class="section-film">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <h3 class="section-title rozha-one-regular text-white mb-5">Film Populer</h3>
                                <Carousel class="mb-5" v-bind="settings" :breakpoints="breakpoints" :wrap-around="true">
                                    <Slide v-for="slide in slidesF" :key="slide">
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
            </main>
                
            <div class="top-footer">
                <div class="container">
                    <div class="col-12 text-center mb-5">
                        <h3 class="h1 rozha-one-regular">Perpusnas</h3>
                        <p class="text-black-50">Gabungan</p>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center flex-column flex-wrap flex-md-row gap-5 justify-content-center">
                            <img src="/assets/images/affiliate/ipusnas.png" alt="" />
                            <img src="/assets/images/affiliate/isbn.png" alt="" />
                            <img src="/assets/images/affiliate/onesearch.png" alt="" />
                            <img src="/assets/images/affiliate/opac.png" alt="" />
                            <img src="/assets/images/affiliate/perpusnas.png" alt="" />
                            <img src="/assets/images/affiliate/pusdiklat.png" alt="" />
                        </div>
                    </div>
                </div>
            </div>
        </client-layout>
    </div>
</template>
