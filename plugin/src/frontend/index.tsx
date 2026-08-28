import { createRoot } from 'react-dom/client';
import { App } from './App';
import { emptyBootstrap, type Bootstrap } from './types';
import './styles.css';

function readBootstrap(root: HTMLElement): Bootstrap {
  const raw = root.dataset.bootstrap;
  if (!raw) {
    return emptyBootstrap;
  }
  try {
    return { ...emptyBootstrap, ...(JSON.parse(raw) as Partial<Bootstrap>) };
  } catch {
    return emptyBootstrap;
  }
}

const el = document.getElementById('pfv-root');
if (el) {
  const bootstrap = readBootstrap(el);
  createRoot(el).render(<App bootstrap={bootstrap} />);
}
