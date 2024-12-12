<script setup>
    import { Link, useForm, router } from '@inertiajs/vue3';
    import { nextTick, ref, watch, onMounted, computed } from 'vue';
    import MasonryWall from '@yeger/vue-masonry-wall'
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
    
    const tab = ref('photo');
    const imageModal = ref('');
    const items = [
        '/assets/images/tokoh-bung-karno/image-1.jpg',
        '/assets/images/tokoh-bung-karno/image-2.jpg',
        '/assets/images/tokoh-bung-karno/image-3.jpg',
        '/assets/images/tokoh-bung-karno/image-4.jpg',
        '/assets/images/tokoh-bung-karno/image-5.jpg',
        '/assets/images/tokoh-bung-karno/image.jpg'
    ]
    const items2 = [
        '/assets/images/tokoh-bung-karno/image-4.jpg',
        '/assets/images/tokoh-bung-karno/image-4.jpg',
        '/assets/images/tokoh-bung-karno/image-3.jpg',
        '/assets/images/tokoh-bung-karno/image-2.jpg',
        '/assets/images/tokoh-bung-karno/image-1.jpg',
        '/assets/images/tokoh-bung-karno/image-5.jpg',
        '/assets/images/tokoh-bung-karno/image.jpg'
    ]
</script>

<template>
    <Head title="Tokoh Overview" />
    <client-layout>
        <main class="main">
            <section id="hero" class="top-tokoh-overview-section">
                <div class="container text-white">
                    <div class="row">
                        <div class="col-md-6">
                            <figure class="overflow-hidden">                            
                                <img src="/assets/images/tokoh-bung-karno/image-1.jpg" alt="" class="img-fluid w-100 d-block" />
                            </figure>
                            <div class="d-flex row-gap-3 my-4 pt-2 align-items-center justify-content-between flex-column flex-xl-row rozha-one-regular align-items-center meta-title ms-4">
                                <div class="d-flex flex-column">
                                    <p class="fs-6">Lahir</p>
                                    <span class="d-block w-48 text-nowrap">6 Juni 1901</span>
                                </div>
                                <div class="d-flex flex-column set-width">
                                    <span class="separator d-none d-lg-block mx-auto"></span>
                                </div>
                                <div class="d-flex flex-column">
                                    <p class="fs-6">Wafat</p>
                                    <span class="d-block w-48 text-nowrap">21 Juni 1970</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 krub-medium">
                            <h1 class="text-white rozha-one-regular head-line my-5 ms-4">SOEKARNO</h1>
                            <p class="ms-4">Presiden pertama Republik Indonesia, Soekarno yang biasa dipanggil Bung Karno, lahir di Surabaya, Jawa Timur, 6 Juni 1901 dan meninggal di Jakarta, 21 Juni 1970. Ayahnya bernama Raden Soekemi Sosrodihardjo dan ibunya Ida Ayu Nyoman Rai. Semasa hidupnya, beliau mempunyai tiga istri dan dikaruniai delapan anak. Dari istri Fatmawati mempunyai anak Guntur, Megawati, Rachmawati, Sukmawati dan Guruh. Dari istri Hartini mempunyai Taufan dan Bayu, sedangkan dari istri Ratna Sari Dewi, wanita turunan Jepang bernama asli Naoko Nemoto mempunyai anak Kartika. sekaligus memimpinnya. Akibatnya, beliau kembali ditangkap Belanda dan dibuang ke Ende, Flores, tahun 1933. Empat tahun kemudian dipindahkan ke Bengkulu.</p>
                            <div class="social-links d-flex mt-4 mb-5 ms-4">
                                <a href="#" class="btn-icon fb text-white d-flex align-items-center justify-content-center">
                                    <i class="bi bi-facebook"></i>
                                </a>
                                <a href="#" class="mx-3 btn-icon ig text-white d-flex align-items-center justify-content-center">
                                    <i class="bi bi-instagram"></i>
                                </a>
                                <a href="#" class="btn-icon yt text-white d-flex align-items-center justify-content-center">
                                    <i class="bi bi-youtube"></i>
                                </a>
                            </div>
                            
                            <h3 class="section-title rozha-one-regular text-white ms-4 mb-5">Tokoh Terkait</h3>
                            <Carousel class="mb-5 ms-4" v-bind="settings" :breakpoints="breakpoints" :wrap-around="true">
                                <Slide v-for="slide in slidesT" :key="slide">
                                    <div class="carousel__item">
                                        <div class="items position-relative holder d-flex rounded-4 mb-3">
                                            <img :src="slide.path" alt="" />
                                        </div>
                                        <h3 class="fs-5">{{ slide.name }}</h3>
                                    </div>
                                </Slide>
                                <template #addons>
                                <Navigation />
                                </template>
                            </Carousel>
                        </div>
                    </div>
                </div>
            </section>
            <section class="summary-tokoh-overview-section">
                <div class="container py-5">
                    <div class="row">
                        <div class="col-md-6 order-md-2">
                            <img src="/assets/images/tokoh-bung-karno/tokoh-bung-karno.jpg" alt="" class="img-fluid w-100" />
                        </div>
                        <div class="col-md-6">
                            <div class="content pb-5 mb-2">
                                <h3 class="rozha-one-regular w-48">Riwayat Hidup</h3>
                                <p>Setelah melalui perjuangan yang cukup panjang, Bung Karno dan Bung Hatta memproklamasikan kemerdekaan RI pada 17 Agustus 1945. Dalam sidang BPUPKI tanggal 1 Juni 1945, Ir.Soekarno mengemukakan gagasan tentang dasar negara yang disebutnya Pancasila. Tanggal 17 Agustus 1945, Ir Soekarno dan Drs. Mohammad Hatta memproklamasikan kemerdekaan Indonesia. Dalam sidang PPKI, 18 Agustus 1945 Ir.Soekarno terpilih secara aklamasi sebagai Presiden Republik Indonesia yang pertama.</p>
                            <p>Sebelumnya, beliau juga berhasil merumuskan Pancasila yang kemudian menjadi dasar (ideologi) Negara Kesatuan Republik Indonesia. Beliau berupaya mempersatukan nusantara. Bahkan Soekarno berusaha menghimpun bangsa-bangsa di Asia, Afrika, dan Amerika Latin dengan Konferensi Asia Afrika di Bandung pada 1955 yang kemudian berkembang menjadi Gerakan Non Blok.</p>
                            <p>Pemberontakan G-30-S/PKI melahirkan krisis politik hebat yang menyebabkan penolakan MPR atas pertanggungjawabannya. Sebaliknya MPR mengangkat Soeharto sebagai Pejabat Presiden. Kesehatannya terus memburuk, yang pada hari Minggu, 21 Juni 1970 ia meninggal dunia di RSPAD. Ia disemayamkan di Wisma Yaso, Jakarta dan dimakamkan di Blitar, Jatim di dekat makam ibundanya, Ida Ayu Nyoman Rai. Pemerintah menganugerahkannya sebagai "Pahlawan Proklamasi". (Dari Berbagai Sumber)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="gallery-tokoh-overview-section py-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12 mb-5">
                            <h4 class="w-48 text-white rozha-one-regular text-center">Galleri</h4>
                        </div>
                        <div class="col-12">
                            <ul class="nav nav-pills w-100 flex-md-row flex-md-nowrap justify-content-between rozha-one-regular fs-4" id="myTab" role="tablist">
                                <li class="nav-item w-100 text-center" >
                                    <a class="nav-link rounded-0 active" 
                                    data-bs-toggle="tab" 
                                    href="#photo" 
                                    @click="tab = 'photo'"
                                    role="tab" 
                                    aria-controls="photo" 
                                    aria-selected="true">Photo</a>
                                </li>
                                <li class="nav-item w-100 text-center" >
                                    <a class="nav-link rounded-0" 
                                    data-bs-toggle="tab" 
                                    href="#video" 
                                    @click="tab = 'video'"
                                    role="tab" 
                                    aria-controls="video" 
                                    aria-selected="false">Video</a>
                                </li>
                            </ul>
                            <div class="tab-content p-3" id="myTabContent">
                                <div class="tab-pane position-relative clearfix fade mt-5 grid" 
                                :class="{ 'show active': tab === 'photo' }" 
                                id="#photo" 
                                role="tabpanel" aria-labelledby="photo-tab">
                                    <MasonryWall :items="items" :column-width="300" :gap="16">
                                        <template #default="{ item, index }">
                                            <a href="#" class="grid-item" @click="imageModal = item" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                <img :src="item" class="img-fluid" alt="" />
                                            </a>
                                        </template>
                                    </MasonryWall>
                                </div>
                                <div class="tab-pane position-relative clearfix fade mt-5" 
                                :class="{ 'show active': tab === 'video' }" 
                                id="#video" role="tabpanel" aria-labelledby="video-tab">
                                    <MasonryWall :items="items2" :column-width="300" :gap="16">
                                        <template #default="{ item, index }">
                                            <a href="#" class="grid-item" @click="imageModal = item" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                <img :src="item" class="img-fluid" alt="" />
                                            </a>
                                        </template>
                                    </MasonryWall>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="list-tokoh-overview-section pt-5 pb-3 border-bottom">
                <div class="container">
                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row row-gap-4 justify-content-between">
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center column-gap-4">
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
                    <div class="row mb-4">
                        <div class="col-12 mb-4">
                            <h4 class="rozha-one-regular title-section w-48 pb-3 position-relative">Koleksi Terkait</h4>
                        </div>
                        <div class="col-12 col-md-4" v-for="i in 3" :key="i">
                            <a href="#">
                                <img src="/assets/images/tokoh-bung-karno/buku.jpg" class="img-fluid w-100 d-block rounded-3 overflow-hidden" alt="" />
                                <h4 class="text-graypurple rozha-one-regular fs-1 text-center">Buku</h4>
                            </a>
                        </div>
                        <div class="col-12 text-center">
                            <a href="#" class="btn btn-light my-5 px-4 py-3">LEBIH BANYAK</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-4">
                            <h4 class="rozha-one-regular title-section w-48 pb-3 position-relative">Latest Stories</h4>
                        </div>
                        <div class="col-12 col-md-4" v-for="i in 3" :key="i">
                            <div class="card h-100 shadow-sm rounded-4 overflow-hidden">
                                <img src="/assets/images/tokoh-bung-karno/list.jpg" class="card-img-top object-fit-cover" alt="" />
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3 text-graypurple">
                                        <div class="flex-shrink-0 avatar avatar-sm rounded-circle me-2">
                                            <img src="/assets/images/tokoh-sample.jpg" class="img-fluid rounded-circle" alt="" />
                                        </div>
                                        <span class="text-gray-purple f-12">Muhayar</span>
                                        <span class="text-gray-200 mx-3">—</span>
                                        <span class="text-gray-purple f-12">Jan 24, 2024 &nbsp;|&nbsp; 4min read</span>
                                    </div>
                                    <h5 class="card-title fs-4">Pelestarian Naskah Kuno Daerah Maluku Tahun 2023</h5>
                                    <p class="card-text text-graypurple">Maluku, 8 – 11 Agustus 2023, Indonesia memiliki lebih dari 300 kelompok etnik atau suku bangsa, lebih tepatnya </p>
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
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body position-relative">
                <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal" aria-label="Close"></button>
                <img :src="imageModal" alt="" class="img-fluid w-100" />
            </div>
        </div>
    </div>
    </div>

</template>
