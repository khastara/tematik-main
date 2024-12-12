<script setup>
  import { mapState } from "vuex";
</script>
<template>
   
  <aside
    id="sidenav-main"
    class="sidebar"
  >
    <div class="sidebar-header">
      <div class="d-flex align-items-center justify-content-between w-100">
        <Link class="m-0 navbar-brand" v-if="showSidenav" href="/">
          <img src="/assets/images/logo-perpusnas.png" alt="" />
        </Link>
        <div class="sidebar-toggler" v-if="!showNavs" :class="{'not-active': showSidenav, 'active': !showSidenav}" @click="navbarMinimize">
          <span></span>
          <span></span>
          <span></span>
        </div>
        <div class="sidebar-toggler active" v-else @click="navbarMinimize">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div>
    <sidenav-list />
  </aside>
</template>
<script>
import SidenavList from "./SidenavList.vue";

import { mapState, mapMutations } from "vuex";
export default {
  name: "Index",
  components: {
    SidenavList
  },
  data() {
    return {
    };
  },
  computed: {
    ...mapState([ "showSidenav" ,"showNavs"]),
  },
  beforeUnmount() {
    this.$store.state.image;
  },
  methods: {
    ...mapMutations(['navbarMinimize']),
  }
};
</script>
