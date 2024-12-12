<script setup>
</script>

<template>
    <Head title="Kontak" />
    <client-layout>
        <main class="main">
            <section id="hero" class="top-kontak-section">
                <div class="container mw-lg mx-auto">
                    <div class="row py-4">
                        <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb text-light krub-medium">
                                    <li class="breadcrumb-item">
                                        <a href="#" class="text-light">Beranda</a>
                                    </li>
                                    <li class="breadcrumb-item text-light active" aria-current="page">Kontak</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="col-12">
                            <h4 class="text-light w-48 rozha-one-regular lh-1 d-block text-center mb-5">Kontak</h4>
                        </div>
                    </div>
                </div>
            </section>
            <section class="body-kontak-section krub-medium">
                <div class="container mw-920 py-5">
                    <div class="row">
                        <div class="col-12 text-center mb-5">
                            <p class="w-48 rozha-one-regular fw-bolder mw-418 mx-auto lh-1 mb-2">Let us know what you think!</p>
                            <p class="mx-auto mw-418">Lorem ipsum dolor sit amet consectetur adipiscing eli mattis sit phasellus mollis sit aliquam sit nullam.</p>
                        </div>
                        <div class="col-md-5">
                            <strong class="fs-4 d-block">Want to reach out directly?</strong>
                            <p>Lorem ipsum dolor sit amet consectetur adipiscing eli mattis sit phasellus.</p>

                            <div v-for="i in 3" :key="i" class="row align-items-center my-4">
                                <div class="col-3">
                                    <i v-if="i === 1" class="bi bi-envelope text-primary lh-1 fs-64"/>
                                    <i v-else-if="i === 2" class="bi bi-telephone text-primary lh-1 fs-64"/>
                                    <i v-else class="bi bi-geo-alt text-primary lh-1 fs-64"/>
                                </div>
                                <div class="col-9" v-if="i === 1">
                                    <p>Email:</p>
                                    <strong class="d-block">Admin@tematik.go.id</strong>
                                </div>
                                <div class="col-9" v-if="i === 2">
                                    <p>Phone:</p>
                                    <strong class="d-block">(021) 572 554 2</strong>
                                </div>
                                <div class="col-9" v-if="i === 3">
                                    <p>Location:</p>
                                    <strong class="d-block">Lorem ipsum dolor sit amet consectetur. Suspendisse curabitur semper interdum ac venenatis vulputate urna.</strong>
                                </div>
                            </div>

                            <strong class="fs-4 mb-2 d-block">Follow us on social media</strong>
                            <div class="social-links d-flex justify-content-start mb-3">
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
                        </div>
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row row-gap-3 inter-400">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bolder">Name</label>
                                            <input type="text" class="form-control"  placeholder="" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bolder">Email</label>
                                            <input type="email" class="form-control"  placeholder="" />
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bolder">Phone</label>
                                            <input type="text" class="form-control"  placeholder="" />
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bolder">Message</label>
                                            <textarea class="form-control resize-none" rows="3" placeholder=""></textarea>
                                        </div>
                                        <div class="col-auto">
                                            <button type="submit" class="btn btn-dark align-items-center column-gap-1 d-flex">
                                                <span>Send Message</span> 
                                                <i class="bi bi-arrow-right" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="map-kontak-section krub-medium">
                <div class="container mw-920 py-5">
                    <div class="row">
                        <div class="col-12 text-center">
                            <img src="/assets/images/google-maps.jpg" alt="" class="w-100 img-fluid" />
                        </div>
                    </div>
                </div>
            </section>
        </main>   
    </client-layout>
</template>
