import { ScaleToFit } from './ScaleToFit';
import { FramedPreview } from './FramedPreview';
import { WALL_SCENE_SIZE, type MountType, type PreviewLayout } from './previewGeometry';

type Props = {
  layout: PreviewLayout;
  mount: MountType;
  mouldingThumbnail?: string;
  artworkUrl?: string;
};

export function SampleWallPreview({ layout, mount, mouldingThumbnail, artworkUrl }: Props) {
  const { width, height } = WALL_SCENE_SIZE;

  return (
    <div className="pfv-scene pfv-wall-scene" aria-label="Sample wall preview">
      <ScaleToFit width={width} height={height} className="pfv-scene-fit">
        <div className="pfv-wall-room" style={{ width, height }}>
          <div className="pfv-wall-sofa" aria-hidden="true" />
          <div className="pfv-wall-art">
            <FramedPreview
              layout={layout}
              mount={mount}
              mouldingThumbnail={mouldingThumbnail}
              artworkUrl={artworkUrl}
              fitToContainer={false}
            />
          </div>
        </div>
      </ScaleToFit>
      <p className="pfv-hint pfv-scene-caption">
        Sample living-room scene — Enhanced and Premium include wall preview.
      </p>
    </div>
  );
}
