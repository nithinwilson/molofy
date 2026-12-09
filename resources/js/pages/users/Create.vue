<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { BButton, BCard, BCardBody, BCol, BRow } from 'bootstrap-vue-next';
import UserController from '@/actions/App/Modules/User/Http/Controllers/UserController';
import { useTranslations } from '@/composables/useTranslations';
import PageBreadcrumb from '@/theme/components/PageBreadcrumb.vue';
import Icon from '@/theme/components/wrappers/Icon.vue';
import UserForm from '@/pages/users/Form.vue';

const { t } = useTranslations();
</script>

<template>
    <div>
        <Head :title="t('Create user')" />
        <PageBreadcrumb
            :title="t('Create user')"
            :subtitle="t('Users')"
            :subtitle-url="UserController.index.url()"
        />

        <Form
            id="create-user-form"
            v-bind="UserController.store.form()"
            #default="{ errors, processing }"
        >
            <BRow class="justify-content-center">
                <BCol xxl="10">
                    <BRow>
                        <BCol xl="9">
                            <BCard no-body>
                                <BCardBody class="p-4">
                                    <UserForm
                                        :errors="errors"
                                        show-invite-hint
                                    />
                                </BCardBody>
                            </BCard>
                        </BCol>

                        <BCol xl="3" class="d-print-none">
                            <BCard class="card-top-sticky" no-body>
                                <BCardBody>
                                    <div
                                        class="justify-content-center d-flex flex-column gap-2"
                                    >
                                        <Link
                                            :href="UserController.index.url()"
                                            class="btn btn-light"
                                        >
                                            <Icon
                                                icon="arrow-left-line"
                                                class="me-1"
                                            />
                                            {{ t('Back to users') }}
                                        </Link>
                                        <BButton
                                            type="submit"
                                            variant="primary"
                                            class="btn-lg"
                                            :disabled="processing"
                                        >
                                            <Icon
                                                icon="user-add-line"
                                                class="me-1"
                                            />
                                            {{ t('Create user') }}
                                        </BButton>
                                    </div>
                                </BCardBody>
                            </BCard>
                        </BCol>
                    </BRow>
                </BCol>
            </BRow>
        </Form>
    </div>
</template>
