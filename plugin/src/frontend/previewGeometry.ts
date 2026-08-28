export type MountType = 'none' | 'single' | 'double';

export type PreviewLayout = {
  scale: number;
  artworkWidthPx: number;
  artworkHeightPx: number;
  mountPaddingPx: number;
  framePaddingPx: number;
  outerWidthPx: number;
  outerHeightPx: number;
};

const SINGLE_MOUNT_MM = 50;
const DOUBLE_MOUNT_MM = 50;
const DEFAULT_MOULDING_MM = 20;
const PREVIEW_MAX_WIDTH = 420;
const PREVIEW_MAX_HEIGHT = 360;
export const COMPARE_SLOT_BOUNDS = { maxWidth: 260, maxHeight: 300 };
export const WALL_SCENE_SIZE = { width: 420, height: 280 };
/** Frame size when composited onto a wall / room scene. */
export const WALL_FRAME_BOUNDS = { maxWidth: 190, maxHeight: 130 };

export type PreviewBounds = {
  maxWidth?: number;
  maxHeight?: number;
};

/**
 * Fit outer framed artwork into the preview viewport using mm → px scale.
 */
export function computePreviewLayout(
  artworkWidthMm: number,
  artworkHeightMm: number,
  mouldingWidthMm: number,
  mount: MountType,
  bounds: PreviewBounds = {}
): PreviewLayout | null {
  const aw = artworkWidthMm;
  const ah = artworkHeightMm;
  if (aw <= 0 || ah <= 0) {
    return null;
  }

  const mw = mount === 'none' ? 0 : mount === 'single' ? SINGLE_MOUNT_MM : DOUBLE_MOUNT_MM;
  const fw = mouldingWidthMm > 0 ? mouldingWidthMm : DEFAULT_MOULDING_MM;
  const outerW = aw + 2 * mw + 2 * fw;
  const outerH = ah + 2 * mw + 2 * fw;

  const maxW = bounds.maxWidth ?? PREVIEW_MAX_WIDTH;
  const maxH = bounds.maxHeight ?? PREVIEW_MAX_HEIGHT;
  const scale = Math.min(maxW / outerW, maxH / outerH);

  const artworkWidthPx = aw * scale;
  const artworkHeightPx = ah * scale;
  const mountPaddingPx = mw * scale;
  const framePaddingPx = fw * scale;

  return {
    scale,
    artworkWidthPx,
    artworkHeightPx,
    mountPaddingPx,
    framePaddingPx,
    outerWidthPx: outerW * scale,
    outerHeightPx: outerH * scale,
  };
}

export function parseDimension(value: string): number {
  const parsed = Number.parseFloat(value);
  return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
}
