<template>
  <div id="simple-user-dropdown" class="topbar-item nav-user">
    
      <BDropdown toggle-class="topbar-link" no-caret placement="bottom-end" offset="5">
        <template #button-content>
          <img src="/images/users/user-1.jpg" width="32" class="rounded-circle me-lg-2 d-flex" alt="user-image" />
          <div class="d-lg-flex align-items-center gap-1 d-none">
            <h5 class="my-0">{{ META_DATA.username }}</h5>
            <Icon icon="arrow-down-s-line" class="align-middle" />
          </div>
        </template>
        <BDropdownHeader class="noti-title">
          <h6 class="text-overflow m-0">Welcome back!</h6>
        </BDropdownHeader>

        <template v-for="(item, idx) in userProfileMenuData" :key="idx">
          <Link :href="item.href" :class="['dropdown-item', item.className]">
            <Icon :icon="item.icon" class="me-1 fs-lg align-middle" />
            <span class="align-middle">{{ item.label }}</span>
          </Link>

          <BDropdownDivider v-if="item.isDivider" />
        </template>
      </BDropdown>
    
  </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

import { BDropdown } from 'bootstrap-vue-next'
import Icon from '@/theme/components/wrappers/Icon.vue'
import { META_DATA } from '@/theme/config/constants'

type UserProfileMenuType = {
  icon: string
  label: string
  href: string
  className?: string
  isDivider?: boolean
}

const userProfileMenuData: UserProfileMenuType[] = [
  {
    icon: 'user-line',
    label: 'Profile',
    href: '',
  },
  {
    icon: 'notification-3-line',
    label: 'Notifications',
    href: '',
  },
  {
    icon: 'bank-card-line',
    label: 'Balance: $985.25',
    href: '',
  },
  {
    icon: 'settings-line',
    label: 'Account Settings',
    href: '',
  },
  {
    icon: 'customer-service-line',
    label: 'Support Center',
    href: '',
    isDivider: true,
  },
  {
    icon: 'lock-line',
    label: 'Lock Screen',
    href: '/auth/lock-screen',
  },
  {
    icon: 'logout-box-line',
    label: 'Log Out',
    href: '',
    className: 'fw-semibold text-danger',
  },
]
</script>
