import type { MouldingDetail, MouldingsResponse } from './types';

function restBase(): string {
  const root = document.getElementById('pfv-root');
  const link = root?.closest('body')?.querySelector('link[rel="https://api.w.org/"]');
  if (link instanceof HTMLLinkElement && link.href) {
    return link.href.replace(/\/$/, '') + '/pfv/v1';
  }
  return '/wp-json/pfv/v1';
}

export async function fetchMouldings(params: {
  page?: number;
  perPage?: number;
  search?: string;
  colour?: string;
  style?: string;
  material?: string;
}): Promise<MouldingsResponse> {
  const url = new URL(`${restBase()}/mouldings`, window.location.origin);
  if (params.page) url.searchParams.set('page', String(params.page));
  if (params.perPage) url.searchParams.set('per_page', String(params.perPage));
  if (params.search) url.searchParams.set('pfv_search', params.search);
  if (params.colour) url.searchParams.set('pfv_colour', params.colour);
  if (params.style) url.searchParams.set('pfv_style', params.style);
  if (params.material) url.searchParams.set('pfv_material', params.material);

  const res = await fetch(url.toString(), { credentials: 'same-origin' });
  if (!res.ok) {
    throw new Error(`Failed to load mouldings (${res.status})`);
  }
  return (await res.json()) as MouldingsResponse;
}

export async function fetchMoulding(id: number): Promise<MouldingDetail> {
  const res = await fetch(`${restBase()}/mouldings/${id}`, { credentials: 'same-origin' });
  if (!res.ok) {
    throw new Error(`Failed to load moulding (${res.status})`);
  }
  return (await res.json()) as MouldingDetail;
}
