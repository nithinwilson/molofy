<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import {
    BButton,
    BCard,
    BCardBody,
    BCardHeader,
    BFormInput,
} from 'bootstrap-vue-next';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Modules/Auth/Http/Controllers/Settings/ProfileController';
import { useTranslations } from '@/composables/useTranslations';
import InputError from '@/theme/components/InputError.vue';
import DeleteUser from '@/theme/features/DeleteUser.vue';
import { send } from '@/routes/verification';

const page = usePage();
const { t } = useTranslations();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head :title="t('Profile settings')" />

    <BCard no-body class="rounded-4 mb-4">
        <BCardHeader class="border-0">
            <h4 class="card-title mb-1">{{ t('Profile information') }}</h4>
            <p class="text-muted mb-0 fs-sm">
                {{ t('Update your name and email address') }}
            </p>
        </BCardHeader>
        <BCardBody>
            <Form
                v-bind="ProfileController.update.form()"
                #default="{ errors, processing }"
            >
                <div class="mb-3">
                    <label for="name" class="form-label">{{ t('Name') }}</label>
                    <BFormInput
                        id="name"
                        name="name"
                        :default-value="user?.name"
                        required
                        autocomplete="name"
                    />
                    <InputError :message="errors.name" />
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">{{
                        t('Email')
                    }}</label>
                    <BFormInput
                        id="email"
                        type="email"
                        name="email"
                        :default-value="user?.email"
                        required
                        autocomplete="username"
                    />
                    <InputError :message="errors.email" />
                </div>

                <div
                    v-if="
                        page.props.mustVerifyEmail && !user?.email_verified_at
                    "
                    class="alert alert-warning"
                >
                    {{ t('Your email is unverified.') }}
                    <Link
                        :href="send()"
                        method="post"
                        as="button"
                        class="btn btn-link p-0"
                    >
                        {{ t('Resend verification email') }}
                    </Link>
                </div>

                <BButton
                    type="submit"
                    variant="primary"
                    :disabled="processing"
                    data-test="update-profile-button"
                >
                    {{ t('Save') }}
                </BButton>
            </Form>
        </BCardBody>
    </BCard>

    <DeleteUser />
</template>
