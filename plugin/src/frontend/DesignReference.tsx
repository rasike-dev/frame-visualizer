type Props = {
  reference: string;
};

export function DesignReference({ reference }: Props) {
  return (
    <div className="pfv-design-ref">
      <p className="pfv-design-ref-label">Design reference</p>
      <code className="pfv-design-ref-code">{reference}</code>
      <p className="pfv-hint">Quote this reference when you contact Phoenix about this design.</p>
    </div>
  );
}
