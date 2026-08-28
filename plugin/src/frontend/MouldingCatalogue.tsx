import { useEffect, useMemo, useState } from 'react';
import { fetchMouldings } from './api';
import type { Bootstrap, MouldingSummary } from './types';

type Props = {
  bootstrap: Bootstrap;
  selectedId: number | null;
  onSelect: (moulding: MouldingSummary) => void;
  onItemsLoaded?: (items: MouldingSummary[]) => void;
};

export function MouldingCatalogue({ bootstrap, selectedId, onSelect, onItemsLoaded }: Props) {
  const [items, setItems] = useState<MouldingSummary[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [search, setSearch] = useState('');
  const [colour, setColour] = useState('');
  const [style, setStyle] = useState('');
  const [material, setMaterial] = useState('');

  const canFilter = Boolean(bootstrap.features.catalogue_filters);
  const filters = bootstrap.filters;

  useEffect(() => {
    let cancelled = false;
    setLoading(true);
    setError(null);
    fetchMouldings({
      perPage: 24,
      search: search.trim() || undefined,
      colour: canFilter && colour ? colour : undefined,
      style: canFilter && style ? style : undefined,
      material: canFilter && material ? material : undefined,
    })
      .then((data) => {
        if (cancelled) return;
        setItems(data.items);
      })
      .catch((err: unknown) => {
        if (cancelled) return;
        setError(err instanceof Error ? err.message : 'Could not load mouldings.');
      })
      .finally(() => {
        if (!cancelled) setLoading(false);
      });
    return () => {
      cancelled = true;
    };
  }, [search, colour, style, material, canFilter]);

  useEffect(() => {
    if (!selectedId && items.length > 0) {
      onSelect(items[0]!);
    }
  }, [items, selectedId, onSelect]);

  useEffect(() => {
    onItemsLoaded?.(items);
  }, [items, onItemsLoaded]);

  const demoNote = useMemo(() => {
    const env = bootstrap.environment.toUpperCase();
    if (env.includes('DEMO') || env.includes('UAT')) {
      return bootstrap.labels.catalogue_demo_note ?? '';
    }
    return '';
  }, [bootstrap]);

  return (
    <div className="pfv-catalogue">
      <div className="pfv-catalogue-head">
        <h3>Moulding catalogue</h3>
        {demoNote ? <p className="pfv-hint">{demoNote}</p> : null}
      </div>

      {canFilter ? (
        <div className="pfv-catalogue-filters">
          <label className="pfv-field pfv-field-compact">
            <span>Search</span>
            <input
              type="search"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              placeholder="Name or code"
            />
          </label>
          <label className="pfv-field pfv-field-compact">
            <span>Colour</span>
            <select value={colour} onChange={(e) => setColour(e.target.value)}>
              <option value="">All</option>
              {filters?.colours.map((opt) => (
                <option key={opt.slug} value={opt.slug}>
                  {opt.label}
                </option>
              ))}
            </select>
          </label>
          <label className="pfv-field pfv-field-compact">
            <span>Style</span>
            <select value={style} onChange={(e) => setStyle(e.target.value)}>
              <option value="">All</option>
              {filters?.styles.map((opt) => (
                <option key={opt.slug} value={opt.slug}>
                  {opt.label}
                </option>
              ))}
            </select>
          </label>
          <label className="pfv-field pfv-field-compact">
            <span>Material</span>
            <select value={material} onChange={(e) => setMaterial(e.target.value)}>
              <option value="">All</option>
              {filters?.materials.map((opt) => (
                <option key={opt.slug} value={opt.slug}>
                  {opt.label}
                </option>
              ))}
            </select>
          </label>
        </div>
      ) : null}

      {loading ? <p className="pfv-hint">Loading mouldings…</p> : null}
      {error ? <p className="pfv-error">{error}</p> : null}

      {!loading && !error && items.length === 0 ? (
        <p className="pfv-hint">No active mouldings in the catalogue yet.</p>
      ) : null}

      <ul className="pfv-moulding-list" role="listbox" aria-label="Mouldings">
        {items.map((item) => {
          const selected = selectedId === item.id;
          return (
            <li key={item.id}>
              <button
                type="button"
                role="option"
                aria-selected={selected}
                className={`pfv-moulding-card${selected ? ' is-selected' : ''}`}
                onClick={() => onSelect(item)}
              >
                <img src={item.thumbnailUrl} alt="" className="pfv-moulding-thumb" />
                <span className="pfv-moulding-meta">
                  <strong>{item.title}</strong>
                  <span>
                    {item.code} · {item.widthMm} mm
                  </span>
                </span>
              </button>
            </li>
          );
        })}
      </ul>
    </div>
  );
}
