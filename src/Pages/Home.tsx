import App from '../App';
import type { ProductPassport, UserSession } from '../types/traceability';

interface HomeProps {
  initialProducts: ProductPassport[];
  initialSession: UserSession | null;
}

export default function Home({ initialProducts, initialSession }: HomeProps) {
  return <App initialProducts={initialProducts} initialSession={initialSession} />;
}
