import { useCallback, useEffect, useMemo, useState, type ChangeEvent } from 'react';
import { DesignReference } from './DesignReference';
import { EnquiryPanel } from './EnquiryPanel';
import { MouldingCatalogue } from './MouldingCatalogue';
import { PreviewStage, clampPreviewMode, type PreviewMode } from './PreviewStage';
import { ProfileSwitcher } from './ProfileSwitcher';
import {
  featuresForProfile,
  isDemoEnvironment,
  normalizeProfile,
  type FeatureProfile,
} from './featureProfiles';
import { computePreviewLayout, parseDimension, type MountType } from './previewGeometry';
import type { Bootstrap, MouldingSummary } from './types';

type Props = {
  bootstrap: Bootstrap;
};

export function App({ bootstrap }: Props) {
  const stakeholderDemo = Boolean(bootstrap.stakeholderDemo ?? isDemoEnvironment(bootstrap.environment));
  const [demoProfile, setDemoProfile] = useState<FeatureProfile>(
    normalizeProfile(bootstrap.featureProfile)
  );

  const activeProfile = stakeholderDemo ? demoProfile : normalizeProfile(bootstrap.featureProfile);
  const features = stakeholderDemo ? featuresForProfile(activeProfile) : bootstrap.features;

  const [fileName, setFileName] = useState<string>('');
  const [previewUrl, setPreviewUrl] = useState<string>('');
  const [widthMm, setWidthMm] = useState('400');
  const [heightMm, setHeightMm] = useState('500');
  const [mount, setMount] = useState<MountType>('single');
  const [selectedMoulding, setSelectedMoulding] = useState<MouldingSummary | null>(null);
  const [catalogueItems, setCatalogueItems] = useState<MouldingSummary[]>([]);
  const [previewMode, setPreviewMode] = useState<PreviewMode>('plain');

  const handleSelect = useCallback((moulding: MouldingSummary) => {
    setSelectedMoulding(moulding);
  }, []);

  const handleProfileChange = useCallback((profile: FeatureProfile) => {
    setDemoProfile(profile);
    const nextFeatures = featuresForProfile(profile);
    setPreviewMode((current) => {
      const clamped = clampPreviewMode(current, nextFeatures);
      if (profile === 'premium' && clamped === current) {
        return 'compare';
      }
      if (profile === 'essential') {
        return 'plain';
      }
      return clamped;
    });
  }, []);

  useEffect(() => {
    setPreviewMode((current) => clampPreviewMode(current, features));
  }, [features]);

  const demoBootstrap = useMemo(
    () => ({
      ...bootstrap,
      featureProfile: activeProfile,
      features,
    }),
    [bootstrap, activeProfile, features]
  );

  const canDouble = Boolean(features.double_mount);
  const canDesignRef = Boolean(features.design_reference);

  const artworkWidthMm = parseDimension(widthMm);
  const artworkHeightMm = parseDimension(heightMm);
  const mouldingWidthMm = selectedMoulding?.widthMm ?? 20;

  const previewLayout = useMemo(
    () => computePreviewLayout(artworkWidthMm, artworkHeightMm, mouldingWidthMm, mount),
    [artworkWidthMm, artworkHeightMm, mouldingWidthMm, mount]
  );

  const designReference = useMemo(() => {
    const code = selectedMoulding?.code ?? 'DRAFT';
    const w = Math.round(artworkWidthMm) || '—';
    const h = Math.round(artworkHeightMm) || '—';
    return `PHX-${code}-${w}x${h}-${mount.toUpperCase()}`;
  }, [selectedMoulding, artworkWidthMm, artworkHeightMm, mount]);

  const band = useMemo(() => {
    const longSide = Math.max(artworkWidthMm, artworkHeightMm);
    if (longSide <= 0) {
      return { name: 'Unknown', range: 'Enter a size' };
    }
    if (longSide <= 400) {
      return { name: 'Small', range: '£45–£75' };
    }
    if (longSide <= 700) {
      return { name: 'Medium', range: '£80–£140' };
    }
    if (longSide <= 1000) {
      return { name: 'Large', range: '£150–£250' };
    }
    return { name: 'Oversized', range: 'Contact Phoenix' };
  }, [artworkWidthMm, artworkHeightMm]);

  function onFile(event: ChangeEvent<HTMLInputElement>) {
    const file = event.target.files?.[0];
    if (!file) {
      return;
    }
    if (previewUrl) {
      URL.revokeObjectURL(previewUrl);
    }
    setFileName(file.name);
    setPreviewUrl(URL.createObjectURL(file));
  }

  return (
    <div className="pfv-app">
      <header className="pfv-header">
        <p className="pfv-kicker">Phoenix Art &amp; Framing</p>
        <h1 className="pfv-title">Frame Visualiser</h1>
        <p className="pfv-meta">
          {bootstrap.environment} · {activeProfile}
          {stakeholderDemo ? ' (demo switcher)' : ''} · v{bootstrap.pluginVersion}
        </p>
      </header>

      {stakeholderDemo ? (
        <ProfileSwitcher activeProfile={activeProfile} onChange={handleProfileChange} />
      ) : null}

      <div className="pfv-grid">
        <section className="pfv-panel" aria-labelledby="pfv-artwork-heading">
          <h2 id="pfv-artwork-heading">1. Artwork</h2>
          <label className="pfv-field">
            <span>Upload JPG, PNG or WebP</span>
            <input
              type="file"
              accept={bootstrap.limits.accepted_mime.join(',')}
              onChange={onFile}
            />
          </label>
          {fileName ? <p className="pfv-filename">{fileName}</p> : null}
          <div className="pfv-row">
            <label className="pfv-field">
              <span>Width (mm)</span>
              <input
                type="number"
                min={50}
                max={2000}
                value={widthMm}
                onChange={(e) => setWidthMm(e.target.value)}
              />
            </label>
            <label className="pfv-field">
              <span>Height (mm)</span>
              <input
                type="number"
                min={50}
                max={2000}
                value={heightMm}
                onChange={(e) => setHeightMm(e.target.value)}
              />
            </label>
          </div>
        </section>

        <section
          className={`pfv-preview${previewMode === 'compare' ? ' pfv-preview--compare' : ''}`}
          aria-labelledby="pfv-preview-heading"
        >
          <PreviewStage
            features={features}
            previewLayout={previewLayout}
            mount={mount}
            previewUrl={previewUrl}
            selectedMoulding={selectedMoulding}
            mouldings={catalogueItems}
            previewMode={previewMode}
            onPreviewModeChange={setPreviewMode}
            designReference={designReference}
          />
          {previewLayout ? (
            <p className="pfv-selection-summary">
              Artwork: {Math.round(artworkWidthMm)} × {Math.round(artworkHeightMm)} mm
              {selectedMoulding
                ? ` · ${selectedMoulding.title} (${selectedMoulding.code}, ${selectedMoulding.widthMm} mm moulding)`
                : null}
            </p>
          ) : null}
        </section>

        <section className="pfv-panel" aria-labelledby="pfv-design-heading">
          <h2 id="pfv-design-heading">2. Design</h2>
          <MouldingCatalogue
            bootstrap={demoBootstrap}
            selectedId={selectedMoulding?.id ?? null}
            onSelect={handleSelect}
            onItemsLoaded={setCatalogueItems}
          />
          <fieldset className="pfv-fieldset">
            <legend>Mount</legend>
            <label>
              <input
                type="radio"
                name="pfv-mount"
                checked={mount === 'none'}
                onChange={() => setMount('none')}
              />
              No mount
            </label>
            <label>
              <input
                type="radio"
                name="pfv-mount"
                checked={mount === 'single'}
                onChange={() => setMount('single')}
              />
              Single
            </label>
            {canDouble ? (
              <label>
                <input
                  type="radio"
                  name="pfv-mount"
                  checked={mount === 'double'}
                  onChange={() => setMount('double')}
                />
                Double
              </label>
            ) : null}
          </fieldset>
          {canDesignRef ? <DesignReference reference={designReference} /> : null}
        </section>
      </div>

      <section className="pfv-summary" aria-labelledby="pfv-price-heading">
        <div>
          <h2 id="pfv-price-heading">Price guidance</h2>
          <p className="pfv-price">
            {band.name}: {band.range}
          </p>
          <p className="pfv-disclaimer">{bootstrap.labels.price_disclaimer}</p>
        </div>
      </section>

      <EnquiryPanel ctaLabel={bootstrap.labels.cta} designReference={canDesignRef ? designReference : undefined} />
    </div>
  );
}
