import { FramedPreview } from './FramedPreview';
import type { PreviewLayout, MountType } from './previewGeometry';
import type { MouldingSummary } from './types';

type Props = {
  primaryLayout: PreviewLayout;
  compareLayout: PreviewLayout;
  mount: MountType;
  previewUrl: string;
  primaryMoulding: MouldingSummary | null;
  compareMoulding: MouldingSummary | null;
  mouldings: MouldingSummary[];
  onCompareChange: (id: number | null) => void;
};

export function ComparePreview({
  primaryLayout,
  compareLayout,
  mount,
  previewUrl,
  primaryMoulding,
  compareMoulding,
  mouldings,
  onCompareChange,
}: Props) {
  return (
    <div className="pfv-compare" role="group" aria-label="Compare two frame designs">
      <article className="pfv-compare-card">
        <header className="pfv-compare-card-head">
          <span className="pfv-compare-badge">A</span>
          <div>
            <p className="pfv-compare-title">Current design</p>
            <p className="pfv-compare-moulding">{primaryMoulding?.title ?? 'Selected moulding'}</p>
          </div>
        </header>
        <div className="pfv-compare-canvas">
          <FramedPreview
            layout={primaryLayout}
            mount={mount}
            mouldingThumbnail={primaryMoulding?.thumbnailUrl}
            artworkUrl={previewUrl}
          />
        </div>
        <p className="pfv-compare-code">{primaryMoulding?.code ?? '—'}</p>
      </article>

      <div className="pfv-compare-divider" aria-hidden="true">
        <span>vs</span>
      </div>

      <article className="pfv-compare-card">
        <header className="pfv-compare-card-head">
          <span className="pfv-compare-badge pfv-compare-badge-alt">B</span>
          <div className="pfv-compare-card-controls">
            <p className="pfv-compare-title">Alternative</p>
            <label className="pfv-compare-select">
              <span className="pfv-sr-only">Design B moulding</span>
              <select
                value={compareMoulding?.id ?? ''}
                onChange={(e) => onCompareChange(Number.parseInt(e.target.value, 10) || null)}
              >
                {mouldings.map((item) => (
                  <option key={item.id} value={item.id}>
                    {item.title}
                  </option>
                ))}
              </select>
            </label>
          </div>
        </header>
        <div className="pfv-compare-canvas">
          <FramedPreview
            layout={compareLayout}
            mount={mount}
            mouldingThumbnail={compareMoulding?.thumbnailUrl}
            artworkUrl={previewUrl}
          />
        </div>
        <p className="pfv-compare-code">{compareMoulding?.code ?? '—'}</p>
      </article>
    </div>
  );
}
