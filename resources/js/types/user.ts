export type UserListItem = {
    id: number;
    first_name: string;
    last_name: string;
    name: string;
    email: string;
    phone: string | null;
    is_active: boolean;
    roles: string[];
    created_at: string | null;
};

export type UserFormData = Omit<UserListItem, 'name' | 'created_at'>;

export type UserListFilters = {
    search?: string | null;
    status?: string | null;
    sort_by?: string | null;
    sort_order?: string | null;
    per_page?: number | null;
};

export type UserPaginator = {
    data: UserListItem[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
};

export type UserIndexPageProps = {
    users?: UserPaginator;
    filters: UserListFilters;
};

export type UserEditPageProps = {
    user: UserFormData;
};
