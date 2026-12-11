export type CancellationSettingPayload = {
    free_cancellation_hours: number;
    updated_by_name: string | null;
    updated_at: string | null;
};

export type CancellationSettingsPageProps = {
    setting: CancellationSettingPayload | null;
};
