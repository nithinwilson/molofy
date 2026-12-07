import type { MenuItemType } from '@/theme/types'

export const menuItems: MenuItemType[] = [
  {
    'icon': 'dashboard-2-line',
    'slug': 'main',
    'label': 'Main',
    'isTitle': true,
    'children': [
      {
        'url': '/dashboard/dhonu',
        'icon': 'dashboard-2-line',
        'slug': 'pages:dashboard-dhonu',
        'label': 'Dashboard',
      },
      {
        'icon': 'mail-ai-line',
        'slug': 'email',
        'badge': {
          'text': 'New',
          'className': 'bg-danger text-white',
        },
        'label': 'Email',
        'children': [
          {
            'url': '/apps/email/inbox',
            'slug': 'pages:apps-email-inbox',
            'label': 'Inbox',
          },
          {
            'url': '/apps/email/details',
            'slug': 'pages:apps-email-details',
            'label': 'Details',
          },
          {
            'url': '/apps/email/compose',
            'slug': 'pages:apps-email-compose',
            'label': 'Compose',
          },
        ],
      },
      {
        'url': '/apps/team-board',
        'icon': 'group-2-line',
        'slug': 'pages:apps-team-board',
        'label': 'Team Board',
      },
      {
        'url': '/apps/chat',
        'icon': 'message-2-line',
        'slug': 'pages:apps-chat',
        'label': 'Chat',
      },
      {
        'url': '/apps/calendar',
        'icon': 'calendar-line',
        'slug': 'pages:apps-calendar',
        'label': 'Calendar',
      },
      {
        'icon': 'receipt-line',
        'slug': 'invoice',
        'label': 'Invoice',
        'children': [
          {
            'url': '/apps/invoice/list',
            'slug': 'pages:apps-invoice-list',
            'label': 'Invoices',
          },
          {
            'url': '/apps/invoice/details',
            'slug': 'pages:apps-invoice-details',
            'label': 'Single Invoice',
          },
          {
            'url': '/apps/invoice/create',
            'slug': 'pages:apps-invoice-create',
            'label': 'New Invoice',
          },
        ],
      },
      {
        'url': '/apps/outlook',
        'icon': 'collage-line',
        'slug': 'pages:apps-outlook',
        'label': 'Outlook View',
      },
      {
        'url': '/apps/issue-tracker',
        'icon': 'bug-line',
        'slug': 'pages:apps-issue-tracker',
        'label': 'Issue Tracker',
      },
      {
        'url': '/apps/manage',
        'icon': 'apps-2-ai-line',
        'slug': 'pages:apps-manage',
        'label': 'Manage Apps',
      },
    ],
  },
  {
    'icon': 'pages-line',
    'slug': 'custom-pages',
    'label': 'Custom Pages',
    'isTitle': true,
    'children': [
      {
        'icon': 'pages-line',
        'slug': 'pages',
        'label': 'Pages',
        'children': [
          {
            'url': '/pages/faq',
            'slug': 'pages:pages-faq',
            'label': 'FAQ',
          },
          {
            'url': '/pages/pricing',
            'slug': 'pages:pages-pricing',
            'label': 'Pricing',
          },
          {
            'url': '/pages/empty',
            'slug': 'pages:pages-empty',
            'label': 'Empty Page',
          },
          {
            'url': '/pages/timeline',
            'slug': 'pages:pages-timeline',
            'label': 'Timeline',
          },
          {
            'url': '/pages/search-results',
            'slug': 'pages:pages-search-results',
            'label': 'Search Results',
          },
        ],
      },
      {
        'icon': 'cpu-line',
        'slug': 'plugins',
        'label': 'Plugins',
        'children': [
          {
            'url': '/plugins/sweet-alerts',
            'slug': 'pages:plugins-sweet-alerts',
            'label': 'Sweet Alerts',
          },
          {
            'url': '/plugins/clipboard',
            'slug': 'pages:plugins-clipboard',
            'label': 'Clipboard',
          },
          {
            'url': '/plugins/tour',
            'slug': 'pages:plugins-tour',
            'label': 'Tour',
          },
        ],
      },
      {
        'icon': 'shield-user-line',
        'slug': 'authentication',
        'label': 'Authentication',
        'children': [
          {
            'url': '/auth/sign-in',
            'slug': 'pages:auth-sign-in',
            'label': 'Sign In',
          },
          {
            'url': '/auth/sign-up',
            'slug': 'pages:auth-sign-up',
            'label': 'Sign Up',
          },
          {
            'url': '/auth/reset-pass',
            'slug': 'pages:auth-reset-pass',
            'label': 'Reset Password',
          },
          {
            'url': '/auth/two-factor',
            'slug': 'pages:auth-two-factor',
            'label': 'Two Factor',
          },
          {
            'url': '/auth/lock-screen',
            'slug': 'pages:auth-lock-screen',
            'label': 'Lock Screen',
          },
          {
            'url': '/auth/login-pin',
            'slug': 'pages:auth-login-pin',
            'label': 'Login with PIN',
          },
          {
            'url': '/auth/delete-account',
            'slug': 'pages:auth-delete-account',
            'label': 'Delete Account',
          },
        ],
      },
      {
        'icon': 'error-warning-line',
        'slug': 'error-pages',
        'label': 'Error Pages',
        'children': [
          {
            'url': '/error/400',
            'slug': 'pages:error-400',
            'label': '400 Bad Request',
          },
          {
            'url': '/error/404',
            'slug': 'pages:error-404',
            'label': '404 Not Found',
          },
          {
            'url': '/error/maintenance',
            'slug': 'pages:error-maintenance',
            'label': 'Maintenance',
          },
        ],
      },
    ],
  },
  {
    'icon': 'table-line',
    'slug': 'layouts',
    'label': 'Layouts',
    'isTitle': true,
    'children': [
      {
        'icon': 'layout-line',
        'slug': 'layout-options',
        'label': 'Layout Options',
        'children': [
          {
            'url': '/layouts/scrollable',
            'slug': 'pages:layouts-scrollable',
            'label': 'Scrollable',
            'target': '_blank',
          },
          {
            'url': '/layouts/compact',
            'slug': 'pages:layouts-compact',
            'label': 'Compact',
            'target': '_blank',
          },
          {
            'url': '/layouts/boxed',
            'slug': 'pages:layouts-boxed',
            'label': 'Boxed',
            'target': '_blank',
          },
          {
            'url': '/layouts/horizontal',
            'slug': 'pages:layouts-horizontal',
            'label': 'Horizontal',
            'target': '_blank',
          },
          {
            'url': '/layouts/preloader',
            'slug': 'pages:layouts-preloader',
            'label': 'Preloader',
            'target': '_blank',
          },
        ],
      },
      {
        'icon': 'side-bar-line',
        'slug': 'sidebars',
        'label': 'Sidebars',
        'children': [
          {
            'url': '/layouts/sidebar-dark',
            'slug': 'pages:layouts-sidebar-dark',
            'label': 'Dark Menu',
            'target': '_blank',
          },
          {
            'url': '/layouts/sidebar-gray',
            'slug': 'pages:layouts-sidebar-gray',
            'label': 'Gray Menu',
            'target': '_blank',
          },
          {
            'url': '/layouts/sidebar-on-hover',
            'slug': 'pages:layouts-sidebar-on-hover',
            'label': 'On Hover Menu',
            'target': '_blank',
          },
        ],
      },
      {
        'icon': 'layout-top-2-line',
        'slug': 'topbar',
        'label': 'Topbar',
        'children': [
          {
            'url': '/layouts/topbar-dark',
            'slug': 'pages:layouts-topbar-dark',
            'label': 'Dark Topbar',
            'target': '_blank',
          },
        ],
      },
    ],
  },
  {
    'icon': 'color-filter-ai-line',
    'slug': 'components',
    'label': 'Components',
    'isTitle': true,
    'children': [
      {
        'icon': 'color-filter-ai-line',
        'slug': 'base-ui',
        'label': 'Base UI',
        'children': [
          {
            'url': '/ui/accordions',
            'slug': 'pages:ui-accordions',
            'label': 'Accordions',
          },
          {
            'url': '/ui/alerts',
            'slug': 'pages:ui-alerts',
            'label': 'Alerts',
          },
          {
            'url': '/ui/images',
            'slug': 'pages:ui-images',
            'label': 'Images',
          },
          {
            'url': '/ui/badges',
            'slug': 'pages:ui-badges',
            'label': 'Badges',
          },
          {
            'url': '/ui/breadcrumb',
            'slug': 'pages:ui-breadcrumb',
            'label': 'Breadcrumb',
          },
          {
            'url': '/ui/buttons',
            'slug': 'pages:ui-buttons',
            'label': 'Buttons',
          },
          {
            'url': '/ui/cards',
            'slug': 'pages:ui-cards',
            'label': 'Cards',
          },
          {
            'url': '/ui/carousel',
            'slug': 'pages:ui-carousel',
            'label': 'Carousel',
          },
          {
            'url': '/ui/collapse',
            'slug': 'pages:ui-collapse',
            'label': 'Collapse',
          },
          {
            'url': '/ui/colors',
            'slug': 'pages:ui-colors',
            'label': 'Colors',
          },
          {
            'url': '/ui/dropdowns',
            'slug': 'pages:ui-dropdowns',
            'label': 'Dropdowns',
          },
          {
            'url': '/ui/videos',
            'slug': 'pages:ui-videos',
            'label': 'Videos',
          },
          {
            'url': '/ui/grid',
            'slug': 'pages:ui-grid',
            'label': 'Grid Options',
          },
          {
            'url': '/ui/links',
            'slug': 'pages:ui-links',
            'label': 'Links',
          },
          {
            'url': '/ui/list-group',
            'slug': 'pages:ui-list-group',
            'label': 'List Group',
          },
          {
            'url': '/ui/modals',
            'slug': 'pages:ui-modals',
            'label': 'Modals',
          },
          {
            'url': '/ui/notifications',
            'slug': 'pages:ui-notifications',
            'label': 'Notifications',
          },
          {
            'url': '/ui/offcanvas',
            'slug': 'pages:ui-offcanvas',
            'label': 'Offcanvas',
          },
          {
            'url': '/ui/placeholders',
            'slug': 'pages:ui-placeholders',
            'label': 'Placeholders',
          },
          {
            'url': '/ui/pagination',
            'slug': 'pages:ui-pagination',
            'label': 'Pagination',
          },
          {
            'url': '/ui/popovers',
            'slug': 'pages:ui-popovers',
            'label': 'Popovers',
          },
          {
            'url': '/ui/progress',
            'slug': 'pages:ui-progress',
            'label': 'Progress',
          },
          {
            'url': '/ui/spinners',
            'slug': 'pages:ui-spinners',
            'label': 'Spinners',
          },
          {
            'url': '/ui/tabs',
            'slug': 'pages:ui-tabs',
            'label': 'Tabs',
          },
          {
            'url': '/ui/tooltips',
            'slug': 'pages:ui-tooltips',
            'label': 'Tooltips',
          },
          {
            'url': '/ui/typography',
            'slug': 'pages:ui-typography',
            'label': 'Typography',
          },
          {
            'url': '/ui/utilities',
            'slug': 'pages:ui-utilities',
            'label': 'Utilities',
          },
        ],
      },
      {
        'icon': 'donut-chart-line',
        'slug': 'charts',
        'label': 'Charts',
        'children': [
          {
            'slug': 'apex-charts',
            'label': 'Apex Charts',
            'children': [
              {
                'url': '/charts/apex/area',
                'slug': 'pages:charts-apex-area',
                'label': 'Area',
              },
              {
                'url': '/charts/apex/bar',
                'slug': 'pages:charts-apex-bar',
                'label': 'Bar',
              },
              {
                'url': '/charts/apex/bubble',
                'slug': 'pages:charts-apex-bubble',
                'label': 'Bubble',
              },
              {
                'url': '/charts/apex/candlestick',
                'slug': 'pages:charts-apex-candlestick',
                'label': 'Candlestick',
              },
              {
                'url': '/charts/apex/column',
                'slug': 'pages:charts-apex-column',
                'label': 'Column',
              },
              {
                'url': '/charts/apex/heatmap',
                'slug': 'pages:charts-apex-heatmap',
                'label': 'Heatmap',
              },
              {
                'url': '/charts/apex/line',
                'slug': 'pages:charts-apex-line',
                'label': 'Line',
              },
              {
                'url': '/charts/apex/mixed',
                'slug': 'pages:charts-apex-mixed',
                'label': 'Mixed',
              },
              {
                'url': '/charts/apex/timeline',
                'slug': 'pages:charts-apex-timeline',
                'label': 'Timeline',
              },
              {
                'url': '/charts/apex/boxplot',
                'slug': 'pages:charts-apex-boxplot',
                'label': 'Boxplot',
              },
              {
                'url': '/charts/apex/treemap',
                'slug': 'pages:charts-apex-treemap',
                'label': 'Treemap',
              },
              {
                'url': '/charts/apex/pie',
                'slug': 'pages:charts-apex-pie',
                'label': 'Pie',
              },
              {
                'url': '/charts/apex/radar',
                'slug': 'pages:charts-apex-radar',
                'label': 'Radar',
              },
              {
                'url': '/charts/apex/radialbar',
                'slug': 'pages:charts-apex-radialbar',
                'label': 'RadialBar',
              },
              {
                'url': '/charts/apex/scatter',
                'slug': 'pages:charts-apex-scatter',
                'label': 'Scatter',
              },
              {
                'url': '/charts/apex/polar-area',
                'slug': 'pages:charts-apex-polar-area',
                'label': 'Polar Area',
              },
              {
                'url': '/charts/apex/sparklines',
                'slug': 'pages:charts-apex-sparklines',
                'label': 'Sparklines',
              },
              {
                'url': '/charts/apex/range',
                'slug': 'pages:charts-apex-range',
                'label': 'Range',
              },
              {
                'url': '/charts/apex/funnel',
                'slug': 'pages:charts-apex-funnel',
                'label': 'Funnel',
              },
              {
                'url': '/charts/apex/slope',
                'slug': 'pages:charts-apex-slope',
                'label': 'Slope',
              },
            ],
          },
          {
            'slug': 'chartjs',
            'label': 'Chart Js',
            'children': [
              {
                'url': '/charts/chartjs/area',
                'slug': 'pages:charts-chartjs-area',
                'label': 'Area',
              },
              {
                'url': '/charts/chartjs/bar',
                'slug': 'pages:charts-chartjs-bar',
                'label': 'Bar',
              },
              {
                'url': '/charts/chartjs/line',
                'slug': 'pages:charts-chartjs-line',
                'label': 'Line',
              },
              {
                'url': '/charts/chartjs/other',
                'slug': 'pages:charts-chartjs-other',
                'label': 'Other',
              },
            ],
          },
        ],
      },
      {
        'icon': 'survey-line',
        'slug': 'forms',
        'label': 'Forms',
        'children': [
          {
            'url': '/form/elements',
            'slug': 'pages:form-elements',
            'label': 'Basic Elements',
          },
          {
            'url': '/form/pickers',
            'slug': 'pages:form-pickers',
            'label': 'Pickers',
          },
          {
            'url': '/form/select',
            'slug': 'pages:form-select',
            'label': 'Select',
          },
          {
            'url': '/form/validation',
            'slug': 'pages:form-validation',
            'label': 'Validation',
          },
          {
            'url': '/form/wizard',
            'slug': 'pages:form-wizard',
            'label': 'Wizard',
          },
          {
            'url': '/form/fileuploads',
            'slug': 'pages:form-fileuploads',
            'label': 'File Uploads',
          },
          {
            'url': '/form/text-editors',
            'slug': 'pages:form-text-editors',
            'label': 'Text Editors',
          },
          {
            'url': '/form/range-slider',
            'slug': 'pages:form-range-slider',
            'label': 'Range Slider',
          },
          {
            'url': '/form/layout',
            'slug': 'pages:form-layout',
            'label': 'Layouts',
          },
          {
            'url': '/form/other-plugin',
            'slug': 'pages:form-other-plugin',
            'label': 'Other Plugins',
          },
        ],
      },
      {
        'icon': 'table-line',
        'slug': 'tables',
        'label': 'Tables',
        'children': [
          {
            'url': '/tables/static',
            'slug': 'pages:tables-static',
            'label': 'Static Tables',
          },
          {
            'url': '/tables/custom',
            'slug': 'pages:tables-custom',
            'label': 'Custom Tables',
          },
          {
            'slug': 'datatables',
            'badge': {
              'text': '15',
              'className': 'bg-success text-white',
            },
            'label': 'DataTables',
            'children': [
              {
                'url': '/tables/datatables/basic',
                'slug': 'pages:tables-datatables-basic',
                'label': 'Basic',
              },
              {
                'url': '/tables/datatables/export-data',
                'slug': 'pages:tables-datatables-export-data',
                'label': 'Export Data',
              },
              {
                'url': '/tables/datatables/select',
                'slug': 'pages:tables-datatables-select',
                'label': 'Select',
              },
              {
                'url': '/tables/datatables/ajax',
                'slug': 'pages:tables-datatables-ajax',
                'label': 'Ajax',
              },
              {
                'url': '/tables/datatables/javascript',
                'slug': 'pages:tables-datatables-javascript',
                'label': 'Javascript Source',
              },
              {
                'url': '/tables/datatables/rendering',
                'slug': 'pages:tables-datatables-rendering',
                'label': 'Data Rendering',
              },
              {
                'url': '/tables/datatables/scroll',
                'slug': 'pages:tables-datatables-scroll',
                'label': 'Scroll',
              },
              {
                'url': '/tables/datatables/fixed-columns',
                'slug': 'pages:tables-datatables-fixed-columns',
                'label': 'Fixed Columns',
              },
              {
                'url': '/tables/datatables/fixed-header',
                'slug': 'pages:tables-datatables-fixed-header',
                'label': 'Fixed Header',
              },
              {
                'url': '/tables/datatables/columns',
                'slug': 'pages:tables-datatables-columns',
                'label': 'Show & Hide Column',
              },
              {
                'url': '/tables/datatables/column-searching',
                'slug': 'pages:tables-datatables-column-searching',
                'label': 'Column Searching',
              },
              {
                'url': '/tables/datatables/rows-add',
                'slug': 'pages:tables-datatables-rows-add',
                'label': 'Add Rows',
              },
              {
                'url': '/tables/datatables/checkbox-select',
                'slug': 'pages:tables-datatables-checkbox-select',
                'label': 'Checkbox Select',
              },
            ],
          },
        ],
      },
      {
        'icon': 'swap-2-line',
        'slug': 'icons',
        'label': 'Icons',
        'children': [
          {
            'url': '/icons/tabler',
            'slug': 'pages:icons-tabler',
            'label': 'Tabler',
          },
          {
            'url': '/icons/lucide',
            'slug': 'pages:icons-lucide',
            'label': 'Lucide',
          },
          {
            'url': '/icons/remix',
            'slug': 'pages:icons-remix',
            'label': 'Remix',
          },
          {
            'url': '/icons/flags',
            'slug': 'pages:icons-flags',
            'label': 'Flags',
          },
        ],
      },
      {
        'icon': 'map-2-line',
        'slug': 'maps',
        'label': 'Maps',
        'children': [
          {
            'url': '/maps/google',
            'slug': 'pages:maps-google',
            'label': 'Google Maps',
          },
          {
            'url': '/maps/vector',
            'slug': 'pages:maps-vector',
            'label': 'Vector Maps',
          },
        ],
      },
    ],
  },
  {
    'icon': 'list-radio',
    'slug': 'menu-items',
    'label': 'Menu Items',
    'isTitle': true,
    'children': [
      {
        'icon': 'list-radio',
        'slug': 'menu-levels',
        'label': 'Menu Levels',
        'children': [
          {
            'slug': 'second-level',
            'label': 'Second Level',
            'children': [
              {
                'slug': 'menu-item-1',
                'label': 'Item 2.1',
              },
              {
                'slug': 'menu-item-2',
                'label': 'Item 2.2',
              },
            ],
          },
          {
            'slug': 'second-level-2',
            'label': 'Second Level',
            'children': [
              {
                'slug': 'menu-item-3',
                'label': 'Item 2.1',
              },
              {
                'slug': 'menu-item-4',
                'label': 'Item 2.2',
                'children': [
                  {
                    'slug': 'menu-item-5',
                    'label': 'Item 3.1',
                  },
                  {
                    'slug': 'menu-item-6',
                    'label': 'Item 3.2',
                  },
                ],
              },
            ],
          },
        ],
      },
      {
        'icon': 'prohibited-line',
        'slug': 'disabled-menu',
        'label': 'Disabled Menu',
        'isDisabled': true,
      },
    ],
  },
]
