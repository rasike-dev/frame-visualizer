export type MouldingSummary = {
  id: number;
  title: string;
  code: string;
  widthMm: number;
  thumbnailUrl: string;
  colour: string;
  style: string;
  material: string;
  category: string;
};

export type MouldingDetail = MouldingSummary & {
  textureUrl: string;
};

export type FilterOption = {
  slug: string;
  label: string;
};

export type CatalogueFilters = {
  colours: FilterOption[];
  styles: FilterOption[];
  materials: FilterOption[];
  categories: FilterOption[];
};

export type MouldingsResponse = {
  items: MouldingSummary[];
  total: number;
  page: number;
  perPage: number;
  totalPages: number;
};

export type FeatureFlags = {
  catalogue_filters: boolean;
  double_mount: boolean;
  sample_wall: boolean;
  design_reference: boolean;
  csv: boolean;
  my_room: boolean;
  compare: boolean;
  save_share: boolean;
  analytics_level: 'none' | 'basic' | 'enhanced' | string;
};

export type Bootstrap = {
  pluginVersion: string;
  schemaVersion: number;
  environment: string;
  stakeholderDemo?: boolean;
  featureProfile: 'essential' | 'enhanced' | 'premium' | string;
  features: FeatureFlags;
  limits: {
    max_upload_mb: number;
    preview_long_edge: number;
    accepted_mime: string[];
  };
  labels: {
    price_disclaimer: string;
    cta: string;
    catalogue_demo_note?: string;
  };
  filters?: CatalogueFilters;
};

export const emptyBootstrap: Bootstrap = {
  pluginVersion: '0.2.0',
  schemaVersion: 2,
  environment: 'DEMO/UAT',
  featureProfile: 'enhanced',
  features: {
    catalogue_filters: true,
    double_mount: true,
    sample_wall: true,
    design_reference: true,
    csv: true,
    my_room: false,
    compare: false,
    save_share: false,
    analytics_level: 'basic',
  },
  limits: {
    max_upload_mb: 10,
    preview_long_edge: 2048,
    accepted_mime: ['image/jpeg', 'image/png', 'image/webp'],
  },
  labels: {
    price_disclaimer:
      'Indicative only. Final quotation depends on frame, mount, glazing and final specification.',
    cta: 'Request a final quote',
    catalogue_demo_note:
      'Illustrative demo mouldings for stakeholder review — not Phoenix production stock.',
  },
};
