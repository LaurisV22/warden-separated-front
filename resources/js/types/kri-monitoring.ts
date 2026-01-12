export type RiskLevel = 'low' | 'medium' | 'high' | 'critical' | 'very_high' | 'prohibited';

export type CustomerType = 'private' | 'company';

export type CompletionLevel = 'completed' | 'incomplete' | 'not_started';

export interface ChartDataPoint {
    label: string;
    customers?: number;
    private?: number;
    company?: number;
    very_high?: number;
    high?: number;
    medium?: number;
    low?: number;
    prohibited?: number;
}

export interface CustomerData {
    id: string;
    name: string;
    email: string;
    customer_type?: CustomerType;
    risk_level?: RiskLevel;
    expiration_date?: string;
}

export interface ClassificationData {
    id: number;
    classification: string;
    classification_type: string;
    private: number;
    company: number;
    total: number;
}

export interface CompletionData {
    id: string;
    day: string;
    date: string;
    very_high: number;
    high: number;
    medium: number;
    low: number;
    prohibited: number;
    total: number;
}
