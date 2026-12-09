<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    BAlert,
    BButton,
    BCard,
    BCol,
    BContainer,
    BRow,
} from 'bootstrap-vue-next';
import AuthLogo from '@/theme/components/AuthLogo.vue';
import { currentYear, META_DATA } from '@/theme/config/constants';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Verify email" />

    <div class="auth-box overflow-hidden d-flex align-items-center">
        <BContainer>
            <BRow class="justify-content-center">
                <BCol cols="12" sm="8" md="6" xxl="4">
                    <div class="auth-brand text-center mb-4">
                        <AuthLogo />
                        <h4 class="fw-bold mt-3">Verify your email</h4>
                        <p class="text-muted w-lg-75 mx-auto">
                            Thanks for signing up! Please verify your email by
                            clicking the link we sent you.
                        </p>
                    </div>

                    <BCard no-body class="rounded-4 p-4">
                        <BAlert
                            v-if="status === 'verification-link-sent'"
                            show
                            variant="success"
                        >
                            A new verification link has been sent to your email.
                        </BAlert>

                        <Form
                            v-bind="send.form()"
                            #default="{ processing }"
                            class="d-grid mb-3"
                        >
                            <BButton
                                type="submit"
                                variant="primary"
                                class="fw-semibold py-2"
                                :disabled="processing"
                            >
                                Resend verification email
                            </BButton>
                        </Form>

                        <Link
                            :href="logout()"
                            method="post"
                            as="button"
                            class="btn btn-link w-100"
                        >
                            Log out
                        </Link>
                    </BCard>

                    <p class="text-center text-muted mt-4 mb-0">
                        © {{ currentYear }} {{ META_DATA.name }}
                    </p>
                </BCol>
            </BRow>
        </BContainer>
    </div>
</template>
