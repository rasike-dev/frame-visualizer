import { ScaleToFit } from './ScaleToFit';
import { FramedPreview } from './FramedPreview';
import { WALL_SCENE_SIZE, type MountType, type PreviewLayout } from './previewGeometry';

type Props = {
  layout: PreviewLayout;
  mount: MountType;
  mouldingThumbnail?: string;
  artworkUrl?: string;
  roomUrl?: string;
};

export function MyRoomPreview({
  layout,
  mount,
  mouldingThumbnail,
  artworkUrl,
  roomUrl,
}: Props) {
  const { width, height } = WALL_SCENE_SIZE;

  return (
    <div className="pfv-scene pfv-room-scene" aria-label="Your room preview">
      <ScaleToFit width={width} height={height} className="pfv-scene-fit">
        <div
          className={`pfv-room-canvas${roomUrl ? ' has-photo' : ''}`}
          style={{
            width,
            height,
            backgroundImage: roomUrl ? `url(${roomUrl})` : undefined,
          }}
        >
          <div className="pfv-room-art">
            <FramedPreview
              layout={layout}
              mount={mount}
              mouldingThumbnail={mouldingThumbnail}
              artworkUrl={artworkUrl}
              fitToContainer={false}
            />
          </div>
          {!roomUrl ? (
            <p className="pfv-room-placeholder">Upload a room photo above to preview on your wall.</p>
          ) : null}
        </div>
      </ScaleToFit>
      <p className="pfv-hint pfv-scene-caption">
        Premium — place your framed design on your own room photo.
      </p>
    </div>
  );
}
