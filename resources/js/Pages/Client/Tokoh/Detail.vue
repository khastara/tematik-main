<script setup>

</script>

<template>
    <Head title="Tokoh Detail" />
    <client-layout>
        <main class="main">
            <section id="hero" class="top-tokoh-detail-section pt-4">
                <div class="container">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb text-light krub-medium">
                                    <li class="breadcrumb-item">
                                        <a href="#" class="text-light">Soekarno</a>
                                    </li>
                                    <li class="breadcrumb-item text-light active" aria-current="page">Detail Artikel</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="container contain">
                    <div class="row mb-5">
                        <div class="col-12 mb-4">
                            <h1 class="text-white rozha-one-regular w-48 text-center mw-754 mx-auto">Nasib Pilu Soekarno saat Pensiun, Hidup Miskin-Tanpa Harta</h1>
                        </div>
                        <div class="col-12 image-holder">
                            <img src="/assets/images/tokoh-bung-karno/detail.jpg" alt="" class="img-fluid w-100 block"/>
                        </div>
                    </div>
                </div>
            </section>
            <section class="body-tokoh-detail-section">
                <div class="container">
                    <div class="row">
                        <div class="col-md-9">
                            <div class="meta d-flex align-items-center column-gap-3 mb-4">
                                <span>12 hours ago</span>
                                <span class="text-body-tertiary">By Carolina Cassey | 4min read</span>
                            </div>
                            <div class="content pb-5 mb-2">
                                <h3>Riwayat Hidup</h3>
                                <p v-for="i in 8" :key="i">Lorem ipsum dolor sit amet consectetur. Quisque venenatis gravida commodo in condimentum sit velit. Velit tempus pretium sit ut sit. Eu felis vel sagittis elementum leo tellus ligula diam quisque. Scelerisque facilisi tristique urna iaculis amet sem. Elementum quam urna pharetra non tellus in in enim. Massa sit vitae tempor viverra placerat. Pharetra posuere libero risus aliquam eu facilisis at sociis. Adipiscing mattis elementum donec rutrum mi. Scelerisque hendrerit dapibus aenean elementum ullamcorper.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <strong class="d-block mb-2">Artikel Terkait</strong>
                            <div class="card mb-4">
                                <img src="/assets/images/tokoh-bung-karno/list.jpg" alt="" class="card-img-top" />
                                <div class="card-body">
                                    <strong>Lorem ipsum dolor sit amet consectetur. Suspendisse curabitur semper interdum ac venenatis vulputate urna.</strong>
                                </div>
                            </div>
                            <strong class="d-block mb-2">Pilihan Editor</strong>
                            <div class="card">
                                <img src="/assets/images/tokoh-bung-karno/list.jpg" alt="" class="card-img-top" />
                                <div class="card-body">
                                    <strong>Lorem ipsum dolor sit amet consectetur. Suspendisse curabitur semper interdum ac venenatis vulputate urna.</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="list-tokoh-detail-section pt-5 pb-3">
                <div class="container">
                    <div class="row">
                        <div class="col-12 mb-5">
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
</template>
