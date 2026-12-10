export type FilterColProps = {
    sm?: number | string;
    md?: number | string;
    lg?: number | string;
};

export type FilterField =
    | {
          type: 'search';
          key: string;
          label?: string;
          placeholder: string;
          cols?: FilterColProps;
      }
    | {
          type: 'select';
          key: string;
          label?: string;
          placeholder: string;
          icon?: string;
          cols?: FilterColProps;
          options: { value: string; label: string }[];
      };
