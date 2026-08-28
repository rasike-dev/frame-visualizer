import { useLayoutEffect, useRef, useState, type ReactNode } from 'react';

type Props = {
  children: ReactNode;
  width: number;
  height: number;
  className?: string;
};

/** Scales fixed-size preview content down to fit its container without layout overflow. */
export function ScaleToFit({ children, width, height, className = '' }: Props) {
  const hostRef = useRef<HTMLDivElement>(null);
  const [scale, setScale] = useState(1);

  useLayoutEffect(() => {
    const host = hostRef.current;
    if (!host) {
      return;
    }

    const update = () => {
      const available = host.getBoundingClientRect().width;
      if (available <= 0 || width <= 0) {
        return;
      }
      setScale(Math.min(1, available / width));
    };

    update();
    const observer = new ResizeObserver(update);
    observer.observe(host);
    return () => observer.disconnect();
  }, [width]);

  const scaledWidth = width * scale;
  const scaledHeight = height * scale;

  return (
    <div ref={hostRef} className={`pfv-scale-host ${className}`.trim()}>
      <div className="pfv-scale-box" style={{ width: scaledWidth, height: scaledHeight }}>
        <div
          className="pfv-scale-inner"
          style={{
            width,
            height,
            transform: `scale(${scale})`,
          }}
        >
          {children}
        </div>
      </div>
    </div>
  );
}
