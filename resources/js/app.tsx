import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import '../../src/index.css';

createInertiaApp({
  resolve: (name) => {
    const pages = import.meta.glob('../../src/Pages/**/*.tsx', { eager: true });
    const page = pages[`../../src/Pages/${name}.tsx`] as
      | { default: React.ComponentType<Record<string, unknown>> }
      | undefined;

    if (!page) {
      throw new Error(`Page Inertia introuvable: ${name}`);
    }

    return page;
  },
  setup({ el, App, props }) {
    createRoot(el).render(<App {...props} />);
  },
});
