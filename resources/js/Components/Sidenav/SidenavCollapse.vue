<template>
  <li class="nav-item my-1">
    <a
      data-bs-toggle="collapse"
      :href="collapse ? `#${collapseRef}` : collapseRef"
      :aria-controls="collapseRef"
      aria-expanded="false" 
      role="button"
      class="nav-link items-center"
      v-bind="$attrs"
    >
      <vue-feather class="link-icon" :type="miniIcon"></vue-feather>
      <span
        class="link-title" v-if="showSidenav"
        >{{ navText }}</span
      ><vue-feather class="link-arrow" v-if="showSidenav" type="chevron-down"></vue-feather>
    </a>
    <div class="collapse" :id="collapseRef">
      <slot name="list"></slot>
    </div>
  </li>
</template>
<script>
import { mapState } from "vuex";
export default {
  name: "SidenavCollapse",
  props: {
    collapseRef: {
      type: String,
      required: true
    },
    miniIcon: {
      type: String,
      required: true,
    },
    navText: {
      type: String,
      required: true
    },
    collapse: {
      type: Boolean,
      default: true
    },
    link: Object
  },
  data() {
    return {
      isExpanded: false,
      setCollapse: false
    };
  },
  computed: {
    ...mapState([ "showSidenav"]),
    isActive() {
      return !this.setCollapse ? props.link.some( item => this.$page.url.startsWith(route(item.path))) : this.isExpanded;
    }
  },
  methods: {
    toggleCollapse () {
      if (!this.setCollapse) this.setCollapse = true
      this.isExpanded = !this.isExpanded
    }
  }
};
</script>
