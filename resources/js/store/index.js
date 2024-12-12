import { createStore } from "vuex";

export default createStore({
  state: {
    hideConfigButton: false,
    isPinned: true,
    showConfig: false,
    isRTL: false,
    color: "",
    sidebarType: "bg-sidebar text-white",
    darkMode: false,
    isNavFixed: false,
    isAbsolute: false,
    isShowLogo: true,
    showNavs: false,
    showSidenav: true,
    showNavbar: true,
    showFooter: true,
    showMain: true,
    imageurl: '/storage/',
    layout: "default",
    notification: null,
  },
  mutations: {
    toggleConfigurator(state) {
      state.showConfig = !state.showConfig;
    },
    navbarMinimize(state) {
      const sidenav_show = document.querySelector("#main");
      const body = document.body;
      if (!body.classList.contains('sidebar-open')) {
      
        state.showSidenav = !state.showSidenav;
        if (sidenav_show.classList.contains("g-sidenav-show") && sidenav_show.classList.contains("g-sidenav-hidden")) {
          sidenav_show.classList.add("g-sidenav-pinned");
          sidenav_show.classList.remove("g-sidenav-hidden");
          state.isShowLogo = true
          state.isPinned = true;
        } else if (sidenav_show.classList.contains("g-sidenav-show") && sidenav_show.classList.contains("g-sidenav-pinned")) {
          sidenav_show.classList.add("g-sidenav-hidden");
          sidenav_show.classList.remove("g-sidenav-pinned");
          state.isShowLogo = false
          state.isPinned = false;
        } else if (sidenav_show.classList.contains("g-sidenav-show") && window.innerWidth < 1200 ) {
          sidenav_show.classList.add("g-sidenav-hidden");
          state.isPinned = true;
          state.isShowLogo = true
        } else {
          sidenav_show.classList.add("g-sidenav-hidden");
          state.isShowLogo = false
          state.isPinned = true;
        }
      } else {
        body.classList.remove('sidebar-open')
        state.showNavs = false;
      }
    },
    setSidebarType(state, payload) {
      state.sidebarType = payload;
    },
    navbarFixed(state) {
      if (state.isNavFixed === false) {
        state.isNavFixed = true;
      } else {
        state.isNavFixed = false;
      }
    },
    toggleDefaultLayout(state) {
      const body = document.body;
      if (!body.classList.contains('sidebar-open')) {
        body.classList.add('sidebar-open')
        state.showNavs = true;
      }
    },
    notify (state, payload) {
      state.notification = payload
    }
  },
  actions: {
    toggleSidebarColor({ commit }, payload) {
      commit("setSidebarType", payload);
    },
    showNotification({commit}, payload) {
      commit("notify", payload)
    }
  },
  getters: {}
});
