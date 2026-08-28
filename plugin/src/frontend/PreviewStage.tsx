import { useMemo, useState, type ChangeEvent } from 'react';
import { ComparePreview } from './ComparePreview';
import { FramedPreview } from './FramedPreview';
import { MyRoomPreview } from './MyRoomPreview';
import { SampleWallPreview } from './SampleWallPreview';
import {
  COMPARE_SLOT_BOUNDS,
  WALL_FRAME_BOUNDS,
  computePreviewLayout,
  type MountType,
  type PreviewLayout,
} from './previewGeometry';
import type { FeatureFlags, MouldingSummary } from './types';

export type PreviewMode = 'plain' | 'wall' | 'my_room' | 'compare';

type Props = {
  features: FeatureFlags;
  previewLayout: PreviewLayout | null;
  mount: MountType;
  previewUrl: string;
  selectedMoulding: MouldingSummary | null;
  mouldings: MouldingSummary[];
  previewMode: PreviewMode;
  onPreviewModeChange: (mode: PreviewMode) => void;
  designReference: string;
};

export function availablePreviewModes(features: FeatureFlags): PreviewMode[] {
  const modes: PreviewMode[] = ['plain'];
  if (features.sample_wall) {
    modes.push('wall');
  }
  if (features.my_room) {
    modes.push('my_room');
  }
  if (features.compare) {
    modes.push('compare');
  }
  return modes;
}

export function clampPreviewMode(mode: PreviewMode, features: FeatureFlags): PreviewMode {
  const modes = availablePreviewModes(features);
  return modes.includes(mode) ? mode : (modes[0] ?? 'plain');
}

export function PreviewStage({
  features,
  previewLayout,
  mount,
  previewUrl,
  selectedMoulding,
  mouldings,
  previewMode,
  onPreviewModeChange,
  designReference,
}: Props) {
  const [roomUrl, setRoomUrl] = useState('');
  const [compareId, setCompareId] = useState<number | null>(null);
  const [shareCopied, setShareCopied] = useState(false);

  const modes = useMemo(() => availablePreviewModes(features), [features]);

  const compareMoulding = useMemo(
    () =>
      mouldings.find((item) => item.id === compareId) ??
      mouldings.find((item) => item.id !== selectedMoulding?.id) ??
      mouldings[1] ??
      selectedMoulding,
    [compareId, mouldings, selectedMoulding]
  );

  const artworkWidthMm = previewLayout ? previewLayout.artworkWidthPx / previewLayout.scale : 0;
  const artworkHeightMm = previewLayout ? previewLayout.artworkHeightPx / previewLayout.scale : 0;

  const comparePrimaryLayout = useMemo(
    () =>
      selectedMoulding
        ? computePreviewLayout(
            artworkWidthMm,
            artworkHeightMm,
            selectedMoulding.widthMm,
            mount,
            COMPARE_SLOT_BOUNDS
          )
        : null,
    [artworkWidthMm, artworkHeightMm, selectedMoulding, mount]
  );

  const compareLayout = useMemo(
    () =>
      compareMoulding
        ? computePreviewLayout(
            artworkWidthMm,
            artworkHeightMm,
            compareMoulding.widthMm,
            mount,
            COMPARE_SLOT_BOUNDS
          )
        : null,
    [compareMoulding, artworkWidthMm, artworkHeightMm, mount]
  );

  const wallFrameLayout = useMemo(
    () =>
      selectedMoulding
        ? computePreviewLayout(
            artworkWidthMm,
            artworkHeightMm,
            selectedMoulding.widthMm,
            mount,
            WALL_FRAME_BOUNDS
          )
        : null,
    [artworkWidthMm, artworkHeightMm, selectedMoulding, mount]
  );

  const isSceneMode = previewMode === 'wall' || previewMode === 'my_room';

  function onRoomFile(event: ChangeEvent<HTMLInputElement>) {
    const file = event.target.files?.[0];
    if (!file) {
      return;
    }
    if (roomUrl) {
      URL.revokeObjectURL(roomUrl);
    }
    setRoomUrl(URL.createObjectURL(file));
  }

  async function copyShareLink() {
    const url = `${window.location.href.split('#')[0]}#pfv-design=${encodeURIComponent(designReference)}`;
    try {
      await navigator.clipboard.writeText(url);
      setShareCopied(true);
      window.setTimeout(() => setShareCopied(false), 2500);
    } catch {
      setShareCopied(false);
    }
  }

  const modeLabels: Record<PreviewMode, string> = {
    plain: 'Frame only',
    wall: 'Sample wall',
    my_room: 'Your room',
    compare: 'Compare',
  };

  return (
    <>
      <div className="pfv-preview-head">
        <h2 id="pfv-preview-heading">Preview</h2>
        {previewLayout && modes.length > 1 ? (
          <div className="pfv-preview-toggle" role="group" aria-label="Preview mode">
            {modes.map((mode) => (
              <button
                key={mode}
                type="button"
                className={previewMode === mode ? 'is-active' : ''}
                onClick={() => onPreviewModeChange(mode)}
              >
                {modeLabels[mode]}
              </button>
            ))}
          </div>
        ) : null}
      </div>

      {previewMode === 'my_room' && features.my_room ? (
        <label className="pfv-field pfv-preview-upload">
          <span>Upload your room photo (Premium)</span>
          <input type="file" accept="image/jpeg,image/png,image/webp" onChange={onRoomFile} />
        </label>
      ) : null}

      <div
        className={`pfv-preview-stage${previewMode === 'compare' ? ' pfv-preview-stage--compare' : ''}${isSceneMode ? ' pfv-preview-stage--scene' : ''}`}
      >
        {!previewLayout ? (
          <p className="pfv-hint">Enter valid artwork width and height to scale the preview.</p>
        ) : previewMode === 'wall' && features.sample_wall && wallFrameLayout ? (
          <SampleWallPreview
            layout={wallFrameLayout}
            mount={mount}
            mouldingThumbnail={selectedMoulding?.thumbnailUrl}
            artworkUrl={previewUrl}
          />
        ) : previewMode === 'my_room' && features.my_room && wallFrameLayout ? (
          <MyRoomPreview
            layout={wallFrameLayout}
            mount={mount}
            mouldingThumbnail={selectedMoulding?.thumbnailUrl}
            artworkUrl={previewUrl}
            roomUrl={roomUrl}
          />
        ) : previewMode === 'compare' && features.compare && comparePrimaryLayout && compareLayout ? (
          <ComparePreview
            primaryLayout={comparePrimaryLayout}
            compareLayout={compareLayout}
            mount={mount}
            previewUrl={previewUrl}
            primaryMoulding={selectedMoulding}
            compareMoulding={compareMoulding}
            mouldings={mouldings}
            onCompareChange={setCompareId}
          />
        ) : (
          <FramedPreview
            layout={previewLayout}
            mount={mount}
            mouldingThumbnail={selectedMoulding?.thumbnailUrl}
            artworkUrl={previewUrl}
          />
        )}
      </div>

      {features.save_share ? (
        <div className="pfv-preview-share">
          <button type="button" className="pfv-btn-secondary" onClick={() => void copyShareLink()}>
            {shareCopied ? 'Link copied' : 'Copy share link (Premium)'}
          </button>
          <p className="pfv-hint">Save design {designReference} and send it to Phoenix.</p>
        </div>
      ) : null}
    </>
  );
}
