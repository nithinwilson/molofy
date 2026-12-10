<template>
  <div class="sidenav-user">
    
      <BDropdown :variant="null" no-caret class="text-center" toggle-class="dropdown-toggle link-reset sidenav-user-set-icon border-0 p-0" offset="7">
        <template #button-content>
          <span class="d-flex align-items-center gap-2">
            <img src="/images/users/user-1.jpg" alt="user-image" class="rounded-circle avatar-md" />
            <span>
              <span class="sidenav-user-name fw-bold">{{ META_DATA.username }}</span>
              <span class="fs-12 fw-semibold">Admin Head</span>
            </span>
            <Icon icon="arrow-down-s-line" class="align-middle ms-auto" />
          </span>
        </template>

        <BDropdownHeader class="noti-title">
          <h6 class="text-overflow m-0">Welcome back!</h6>
        </BDropdownHeader>

        <Link href="" class="dropdown-item">
          <Icon icon="user-line" class="me-1 fs-lg align-middle" />
          <span class="align-middle">Profile</span>
        </Link>

        <Link href="" class="dropdown-item">
          <Icon icon="settings-line" class="me-1 fs-lg align-middle" />
          <span class="align-middle">Account Settings</span>
        </Link>

        <Link href="/auth/lock-screen" class="dropdown-item">
          <Icon icon="lock-line" class="me-1 fs-lg align-middle" />
          <span class="align-middle">Lock Screen</span>
        </Link>

        <Link href="" class="dropdown-item text-danger fw-semibold">
          <Icon icon="logout-box-line" class="me-1 fs-lg align-middle" />
          <span class="align-middle">Log Out</span>
        </Link>
      </BDropdown>
    
  </div>
</template>

<script setup lang="ts">
import Icon from '@/theme/components/wrappers/Icon.vue'
import { META_DATA } from '@/theme/config/constants'
</script>
