export type DepositTargetOption = {
    value: string;
    label: string;
    labels?: Record<string, string>;
    group: string;
};

export type DepositSettingPayload = {
    rule_type: string;
    value: string | null;
};

export type DepositSettingsPageProps = {
    targets: DepositTargetOption[];
    selectedTarget: string;
    settingsByTarget: Record<string, DepositSettingPayload>;
};
