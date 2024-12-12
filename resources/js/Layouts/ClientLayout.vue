<script setup>
    import { nextTick, computed, onMounted, ref, onUnmounted } from 'vue';
    import { Head, Link, router } from '@inertiajs/vue3';

    defineProps({
        canLogin: {
            type: Boolean,
        },
        canRegister: {
            type: Boolean,
        },
    });

    const headMenu = ref([
        {
            to: route('homepage'),
            text: 'Home',
            path: null
        },
        {
            to: route('tentang-kami'),
            text: 'Tentang Kami',
            path: '/tentang-kami'
        },
        {
            to: route('tokoh'),
            text: 'Tokoh',
            path: '/tokoh'
        },
        {
            to: route('homepage'),
            text: 'Film',
            path: '/film'
        },
    ])

    const showBackToTop = ref(false)
    const scrollToTop = () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    const handleScroll = () => {
      showBackToTop.value = window.scrollY > 200; // Show button when scrolled 200px down
    }

    onMounted(() => {
        window.addEventListener('scroll', handleScroll);
    })

    onUnmounted(() => {
        window.removeEventListener('scroll', handleScroll);
    })
</script>

<template>
    <header id="header" class="header d-flex align-items-center bg-header">
        <div class="container-fluid container-xl position-relative d-md-flex align-items-center justify-content-between">

            <a href="index.html" class="logo d-inline-flex link-body-emphasis text-decoration-none">
                <img src="/assets/images/logo-perpusnas.png" alt="Tematik"/>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul class="nav">
                    <li v-for="(item, ix) in headMenu" 
                    :key="ix" 
                    class="nav-item position-relative py-3" 
                    :class="{'active-link': $page.url.startsWith(item.path) || (ix < 1 && $page.url === '/')}">
                        <a :href="item.to" class="nav-link link-light py-0 px-3 fw-semibold border-end border-opacity-25 krub-semibold" >
                            {{ item.text }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <div class="cursor-pointer d-flex align-items-center h-100 mx-3">
                            <vue-feather class="link-icon link-light" type="search"></vue-feather>
                        </div>
                    </li>
                </ul>
            </nav>

        </div>
    </header>
    <slot />
    <footer id="footer" class="footer">
        <div v-if="showBackToTop" @click="scrollToTop" class="back-to-top cursor-pointer position-fixed d-flex align-items-center justify-content-center">
            <vue-feather class="link-icon link-light" type="arrow-up" />
        </div>
        <div class="container text-center inter-500 text-graypurple">
            <div class="row">
                <div class="col-12">
                    <h3 class="sitename inter-700 mt-5 mb-3">Tematik</h3>
                    <p class="mw-788 mx-auto">Kontak kami<br/>
Direktorat Pengembangan dan Pemanfaatan Kebudayaan Komplek Kemendikbud Gedung E, Lt 9 Jl. Jenderal Sudirman, Senayan, Jakarta 10270
Email: Admin@tematik.go.id 021-5725542
                    </p>
                    <div class="social-links d-flex justify-content-center mt-4 mb-3">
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
            </div>
            <div class="container mt-5">
                <div class="copyright d-flex flex-column flex-md-row gap-2 align-items-center justify-content-center border-top py-3">
                    <span class="d-block px-2 opacity-50 b-foot">Copyright &copy; {{ $page.props.year }} TEMATIK</span> 
                    <span class="d-block px-2 opacity-50 b-foot">All Rights Reserved</span>
                    <a href="#" class="nav-link d-block px-2 text-decoration-underline b-foot">Terms and Conditions</a>
                    <a href="#" class="nav-link d-block px-2 text-decoration-underline">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>
</template>
