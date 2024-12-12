<template>
  <div id="sidenav-collapse-main"
    class="sidebar-body">
    <ul class="nav">
      <component v-for="(item, index) in permissions" 
      :key="index" 
      :is="item.componentName" 
      :link="item.childrens ? item.childrens : []"
      v-bind="item.props">
      <template #list v-if="item.childrens">
          <ul class="nav sub-menu">
            <sidenav-item v-for="(child, ix) in item.childrens" 
              :key="ix"
              :to="child.to" 
              :path="child.path" 
              :mini-icon="child.miniIcon"
              :text="child.text" 
              :submenu="true"
            />
          </ul>
        </template>
      </component>
    </ul>
  </div>
</template>
<script>
import SidenavCollapse from './SidenavCollapse.vue';
import SidenavItem from "./SidenavItem.vue";

export default {
  name: "SidenavList",
  components: {
    SidenavItem,
    SidenavCollapse
  },
  computed: {
    permissions () {
      return this.links.filter(link => {
          if (link.childrens) {
              link.childrens = link.childrens.filter(child => this.$page.props.auth.permissions.includes(child.permission));
              return link.childrens.length > 0;
          }
          return this.$page.props.auth.permissions.includes(link.permission);
      });
    }
  },
  data(){
    return {
      hidemenu: false,
      links: [
        {
            props: {
              to: route('dashboard'),
              miniIcon:"box",
              text: 'Dashboard',
              path: '/dashboard'
            },
            permission: 'view_dashboard',
            componentName: 'sidenav-item',
        },
        {
            componentName: 'sidenav-collapse',
            permission: 'list_organization | list_role',
            props: {
              navText: 'Team Management',
              collapseRef: 'team-management',
              miniIcon: 'users'
            },
            childrens: [
                {
                  to: route('role.list'),
                  text: 'Roles',
                  path: '/users/roles',
                  permission: 'list_role'
                },
                {
                  to: route('organization.list'),
                  text: 'Organizations',
                  path: '/organization',
                  permission: 'list_organization'
                },
            ]
        },
        {
            props: {
              to: route('setting.edit'),
              miniIcon:"settings",
              text: 'Setting',
              path: '/setting'
            },
            componentName: 'sidenav-item',
            permission: 'list_setting'
        },
      ]
    }
  },
  methods: {
    getRoute() {
      const routeArr = this.$page.url.split("/");
      return routeArr[1];
    },
    addActiveClass(element) {
      const href = element.getAttribute('href');
      const current = this.getRoute(); // Get current route segment

      if (href.indexOf(current) !== -1) {
        // Add 'active' class to the closest parent with class 'nav-item'
        const navItem = element.closest('.nav-item');
        if (navItem) {
          navItem.classList.add('active');
        }

        const collapse = element.closest('.collapse');
        if (collapse) {
          collapse.classList.add('show');
          collapse.closest('.nav-item').classList.add('active');
        }

        // Add 'active' class to the element itself
        element.classList.add('active');
      }
    }
  },
  mounted () {
    document.querySelectorAll('.sidebar .nav li a').forEach(link => {
      this.addActiveClass(link);
    });
  }
};
</script>
