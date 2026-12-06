export type CertificationType = 'Bio' | 'Local' | 'Équitable';

export interface CarbonBreakdown {
  agriculture: number;
  transformation: number;
  transport: number;
  emballage: number;
}

export interface JourneyStageInfo {
  actor: string;
  location: string;
  date: string;
  summary: string;
  verificationCode: string;
}

export interface ProductPassport {
  id: string;
  code: string;
  name: string;
  category: string;
  producer: string;
  region: string;
  distanceKm: number;
  carbonKg: number;
  carbonUnit: string;
  scoreLetter: 'A' | 'B';
  scoreNumeric: number;
  agrement: string;
  auditYear: number;
  auditOrg: string;
  certifications: CertificationType[];
  parcelCoords: string;
  harvestDate: string;
  producerSharePercent: number;
  vagueClaimContrast: string;
  carbonBreakdown: CarbonBreakdown;
  journey: {
    producteur: JourneyStageInfo;
    transformateur: JourneyStageInfo;
    distributeur: JourneyStageInfo;
    consommateur: JourneyStageInfo;
  };
}

export interface UserSession {
  name: string;
  email: string;
  role: 'consommateur' | 'producteur';
  organization?: string;
}
