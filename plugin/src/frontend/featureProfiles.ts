import type { FeatureFlags } from './types';

export type FeatureProfile = 'essential' | 'enhanced' | 'premium';

export type ProfileMeta = {
  id: FeatureProfile;
  label: string;
  tagline: string;
  highlights: string[];
};

export const PROFILE_OPTIONS: ProfileMeta[] = [
  {
    id: 'essential',
    label: 'Essential',
    tagline: 'Core visualiser and quote enquiry',
    highlights: [
      'Artwork upload and sizing',
      'Moulding catalogue',
      'Live preview and price guidance',
      'Quote enquiry',
    ],
  },
  {
    id: 'enhanced',
    label: 'Enhanced',
    tagline: 'Recommended — richer catalogue and wall preview',
    highlights: [
      'Everything in Essential',
      'Search and filter mouldings',
      'Double mount and design reference',
      'Sample wall preview',
    ],
  },
  {
    id: 'premium',
    label: 'Premium',
    tagline: 'Full customer journey with room and sharing',
    highlights: [
      'Everything in Enhanced',
      'Upload your own room photo',
      'Compare two designs side by side',
      'Save and share a design link',
    ],
  },
];

export function featuresForProfile(profile: FeatureProfile): FeatureFlags {
  const enhanced = profile === 'enhanced' || profile === 'premium';
  const premium = profile === 'premium';

  return {
    catalogue_filters: enhanced,
    double_mount: enhanced,
    sample_wall: enhanced,
    design_reference: enhanced,
    csv: enhanced,
    my_room: premium,
    compare: premium,
    save_share: premium,
    analytics_level: premium ? 'enhanced' : enhanced ? 'basic' : 'none',
  };
}

export function normalizeProfile(value: string): FeatureProfile {
  const profile = value.toLowerCase();
  if (profile === 'essential' || profile === 'enhanced' || profile === 'premium') {
    return profile;
  }
  return 'enhanced';
}

export function isDemoEnvironment(environment: string): boolean {
  const label = environment.toUpperCase();
  return label.includes('DEMO') || label.includes('UAT');
}
