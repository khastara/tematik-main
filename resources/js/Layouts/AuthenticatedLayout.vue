<script setup>
import { useStore } from "vuex";
import { computed } from 'vue';

const store = useStore()

const mapState = (stateKeys) => {
  return stateKeys.reduce((result, key) => {
    result[key] = computed(() => store.state[key]);
    return result;
  }, {});
}
const { showSidenav } = mapState(['showSidenav']);
const toggleDefaultLayout = () => {
    store.commit('toggleDefaultLayout')
}

</script>

<template>
	<div class="main-wrapper g-sidenav-show" :class="{'g-sidenav-hidden': !showSidenav}" id="main">
		<sidenav />
        <div class="page-wrapper">
				
            <!-- partial:../../partials/_navbar.html -->
            <nav class="navbar">
                <a href="#" class="sidebar-toggler" :class="{'not-active': showSidenav, 'active': !showSidenav}" @click="toggleDefaultLayout">
                    <vue-feather size="15" type="menu"></vue-feather>
                </a>
                <div class="navbar-content align-items-center">
					<ul class="navbar-nav">
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<img class="wd-30 ht-30 rounded-circle" src="/assets/images/profile.jpeg" alt="profile">
							</a>
							<div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
								<div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
									<div class="mb-3">
										<img class="wd-80 ht-80 rounded-circle" src="/assets/images/profile.jpeg" alt="">
									</div>
									<div class="text-center">
										<p class="tx-16 fw-bolder">
                                            {{ $page.props.auth.user.name }}
                                        </p>
										<p class="tx-12 text-muted">{{ $page.props.auth.user.email }}</p>
									</div>
								</div>
                                <ul class="list-unstyled p-1">
                                    <li class="dropdown-item py-2">
                                        <ResponsiveNavLink class="border-0 bg-transparent d-flex align-items-center" :href="route('logout')" method="post" as="button">
                                            <vue-feather class="me-2" size="16" type="log-out"></vue-feather>
                                            <span>Log Out</span>
                                        </ResponsiveNavLink>
                                    </li>
                                </ul>
							</div>
						</li>
                    </ul>
                </div>
            </nav>

            <div class="page-content">
                <div v-if="$slots.breadcrumb">
                    <slot name="breadcrumb" />
                </div>
                <div v-if="$slots.header">
                    <slot name="header" />
                </div>
                <slot />
            </div>

            <footer class="footer d-flex flex-column flex-md-row align-items-center justify-content-between px-4 py-3 border-top small">
                <p class="text-muted">Handcrafted With <vue-feather class="text-primary ms-1 icon-sm" size="14" type="heart"></vue-feather></p>
            </footer>
        </div>
    </div>
</template>

<style lang="scss">
  @media (min-width: 996px) {
    $widthHidden: 70px;
    .g-sidenav-hidden {
        .page-wrapper {
            width: calc(100% - $widthHidden);
            margin-left: $widthHidden;

            & > nav.navbar {
                width: calc(100% - $widthHidden);
                left: $widthHidden;
            }
        }
        .sidebar {
            width: $widthHidden;
            
            .sidebar-header {
                width: $widthHidden;
            }
        }
    }
  }

  .mw-80 {
    max-width: 80px;
  }

  .mw-140 {
    max-width: 240px;
  }
</style>