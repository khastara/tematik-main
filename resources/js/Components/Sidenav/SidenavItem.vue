<script setup>
import { mapState } from "vuex";
</script>
<template>
  <li class="nav-item">
    <Link class="nav-link" :href="to">
      <vue-feather v-if="miniIcon" class="link-icon mr-3" :type="miniIcon"></vue-feather>
      <span :class="{'link-title': !submenu}" v-if="showSidenav"> {{ text }} </span>
    </Link>
  </li>
</template>
<script>
export default {
  name: "SidenavItem",
  props: {
    to: {
      type: [Object, String],
      required: true,
    },
    path: {
      type: String,
      required: true,
    },
    submenu: {
      type: Boolean,
      default: false
    },
    miniIcon: {
      type: String,
      required: true,
    },
    class: {
      type: String,
      required: false,
    },
    text: {
      type: String,
      required: true,
    },
  },
  computed: {
    ...mapState([ "showSidenav"]),
  }
};
</script>
