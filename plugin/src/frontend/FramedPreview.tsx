import { ScaleToFit } from './ScaleToFit';
import type { PreviewLayout, MountType } from './previewGeometry';

type Props = {
  layout: PreviewLayout;
  mount: MountType;
  mouldingThumbnail?: string;
  artworkUrl?: string;
  className?: string;
  fitToContainer?: boolean;
};

export function FramedPreview({
  layout,
  mount,
  mouldingThumbnail,
  artworkUrl,
  className = '',
  fitToContainer = true,
}: Props) {
  const { outerWidthPx, outerHeightPx } = layout;

  const frame = (
    <div
      className="pfv-framed-design"
      style={{
        width: `${outerWidthPx}px`,
        height: `${outerHeightPx}px`,
      }}
    >
        <div
          className="pfv-frame-band"
          data-mount={mount}
          style={{
            padding: `${layout.framePaddingPx}px`,
            backgroundImage: mouldingThumbnail ? `url(${mouldingThumbnail})` : undefined,
          }}
        >
          <div className="pfv-mount-band" style={{ padding: `${layout.mountPaddingPx}px` }}>
            <div
              className="pfv-artwork-window"
              style={{
                width: `${layout.artworkWidthPx}px`,
                height: `${layout.artworkHeightPx}px`,
              }}
            >
              {artworkUrl ? (
                <img src={artworkUrl} alt="Uploaded artwork preview" />
              ) : (
                <div className="pfv-artwork-placeholder" aria-hidden="true" />
              )}
            </div>
          </div>
        </div>
    </div>
  );

  if (!fitToContainer) {
    return frame;
  }

  return (
    <ScaleToFit width={outerWidthPx} height={outerHeightPx} className={className}>
      {frame}
    </ScaleToFit>
  );
}
