export type FilterField =
    | { type: 'search'; key: string; placeholder: string }
    | {
          type: 'select';
          key: string;
          placeholder: string;
          icon?: string;
          options: { value: string; label: string }[];
      };
