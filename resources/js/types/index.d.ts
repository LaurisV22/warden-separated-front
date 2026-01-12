import { LucideIcon } from 'lucide-react';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavGroup {
    title: string;
    items: NavItem[];
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon | null;
    isActive?: boolean;
    badgeCount?: number;
    items?: {
        title: string;
        href: string;
    }[];
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown; // This allows for additional properties...
}

export interface QuestionnaireField<T = Record<string, unknown>> {
    key: keyof T | string;
    label: string;
    value?: string;
    formatter?: (value: string | number | boolean | string[]) => string | React.JSX.Element;
}

export interface OwnershipEntity {
    type: 'individual' | 'company';
    name?: string;
    ownership_percentage?: number;
    date_of_birth?: string;
    nationality?: string;
    country?: string;
    state?: string;
    city?: string;
    address?: string;
    pep_status?: boolean;
    children?: OwnershipEntity[];
}

export interface PersonDetail {
    name: string;
    ownership_percentage?: number;
    [key: string]: string | number | boolean | undefined;
}

export interface CorporateQuestionnaireGeneralInfo {
    legal_entity_code?: string;
    brand_name?: string;
    legal_form?: string;
    date_of_incorporation?: string;
    vat_code?: string;
    number_of_employees?: string;
    legal_address?: string;
    factual_business_address?: string;
    website?: string;
    main_contact_phone?: string;
    main_contact_email?: string;
}

export interface CorporateQuestionnaireBusinessInfo {
    reason_for_account_opening?: string;
    detailed_business_description?: string;
    business_activities?: string[];
    license_for_activity?: boolean;
    license_proof_url?: string;
    main_source_of_funds?: string;
    incoming_outgoing_transactions?: string;
    payment_types?: string[];
    avg_monthly_incoming_transactions?: string;
    avg_monthly_outgoing_transactions?: string;
    avg_expected_transaction_value?: string;
    last_year_turnover?: number;
    expected_turnover?: number;
    origin_of_deposited_crypto_assets?: string[];
    main_reasons_for_crypto_withdrawals?: string[];
}

export interface CorporateQuestionnaireMajorShareholders {
    major_shareholders_tree?: OwnershipEntity;
    major_shareholders_details?: PersonDetail[];
}

export interface Account {
    id: string;
    type: 'bank' | 'crypto';
    name: string;
    identifier: string;
    currency: string;
    balance: string;
    incoming_total: string;
    outgoing_total: string;
    turnover: string;
    account_type?: string;
    network?: string;
    updated_at: string;
}

export interface BankAccount {
    id: string;
    bank_name: string;
    account_number: string;
    iban: string;
    currency: string;
    account_type: string;
    balance: string;
    incoming_total: string;
    outgoing_total: string;
    turnover: string;
}

export interface BlockchainWallet {
    id: string;
    network: string;
    wallet_address: string;
    currency: string;
    balance: string;
    incoming_total: string;
    outgoing_total: string;
    turnover: string;
}

export interface BankTransaction {
    id: string;
    transaction_id: string;
    amount: string;
    currency: string;
    type: string;
    transaction_date: string;
    balance_after: string;
    reference_number?: string;
    sender_name?: string;
    sender_account?: string;
    sender_bank?: string;
    recipient_name?: string;
    recipient_account?: string;
    recipient_bank?: string;
    fee?: string;
    description?: string;
    status?: string;
    metadata?: Record<string, any>;
}

export interface BlockchainTransaction {
    id: string;
    tx_hash: string;
    amount: string;
    currency: string;
    type: string;
    gas_fee: string;
    confirmations: number;
    transaction_date: string;
    balance_after: string;
    block_number?: string;
    from_address?: string;
    to_address?: string;
    status?: string;
    network?: string;
    metadata?: Record<string, any>;
}

export interface IndividualQuestionnaire {
    gender?: string;
    date_of_birth?: string;
    marital_status?: string;
    nationality?: string;
    country?: string;
    state?: string;
    city?: string;
    address_line_1?: string;
    address_line_2?: string;
    postcode?: string;
    answers?: Record<string, { label: string; value: string }>;
}

export interface Individual {
    id: string;
    customer_id: string;
    name: string;
    middle_name?: string;
    surname?: string;
    username?: string;
    email?: string;
    phone?: string;
}

export interface Corporate {
    id: string;
    customer_id: string;
    name: string;
    legal_name?: string;
    registration_number: string;
    tax_id?: string;
    email?: string;
    phone?: string;
    industry?: string;
    country_of_incorporation?: string;
}

export interface Representative extends PersonDetail {
    acting_as?: string;
    phone?: string;
    email?: string;
}

export interface CorporateQuestionnaireUBO {
    ubo_tree?: OwnershipEntity;
    ubo_details?: PersonDetail[];
}

export interface CorporateQuestionnaireRepresentatives {
    representatives?: Representative[];
}

export interface PersonDetailField {
    key: string;
    label: string;
    formatter?: (value: string | number | boolean) => string | React.JSX.Element;
}

export interface OwnershipTreeNodeProps {
    entity: OwnershipEntity;
    isRoot?: boolean;
    rootName?: string;
}

export interface PersonDetailCardProps {
    person: PersonDetail;
    fields: PersonDetailField[];
}

export interface ChartBarHorizontalStackedProps {
    data: Array<Record<string, unknown>>;
    dataKeys?: string[];
    dataLabels?: Record<string, string>;
    categoryKey?: string;
    colorConfig?: Record<string, { label?: string; color?: string }>;
    className?: string;
    maxBarSize?: number;
}

export interface BarShapeProps {
    x?: number;
    y?: number;
    width?: number;
    height?: number;
    index?: number;
    fill?: string;
    radius?: number | [number, number, number, number];
    [key: string]: unknown;
}

export interface CustomBarLabelProps {
    x?: number | string;
    y?: number | string;
    width?: number | string;
    height?: number | string;
    value?: number | string;
    index?: number;
    [key: string]: unknown;
}

export interface ChartBarStackedProps {
    data: Array<Record<string, unknown>>;
    dataKeys?: string[];
    dataLabels?: Record<string, string>;
    categoryKey?: string;
    colorConfig?: Record<string, { label?: string; color?: string }>;
    className?: string;
    maxBarSize?: number;
}

export interface ChartLineMultipleProps {
    data: Array<Record<string, unknown>>;
    dataKeys?: string[];
    dataLabels?: Record<string, string>;
    categoryKey?: string;
    colorConfig?: Record<string, { label?: string; color?: string }>;
    className?: string;
    lineType?: 'monotone' | 'linear' | 'step' | 'stepBefore' | 'stepAfter';
    strokeWidth?: number;
    showDots?: boolean;
}

export interface ChartAreaInteractiveProps {
    data: Array<Record<string, unknown>>;
    dataKeys?: string[];
    dataLabels?: Record<string, string>;
    categoryKey?: string;
    colorConfig?: Record<string, { label?: string; color?: string }>;
    className?: string;
    areaType?: 'monotone' | 'linear' | 'natural' | 'step' | 'stepBefore' | 'stepAfter';
    strokeWidth?: number;
    stacked?: boolean;
    gradientOpacity?: { start: number; end: number };
}

export interface RangeColor {
    startColor: string;
    endColor: string;
}

export interface ChartGaugeProps {
    value: number;
    title?: string;
    subtitle?: string;
    className?: string;
    thresholds?: { low: number; medium: number };
    colorConfig?: { low: RangeColor; medium: RangeColor; high: RangeColor };
    rangeLabels?: { low: string; medium: string; high: string };
    legendLabels?: { low: string; medium: string; high: string };
    innerRadius?: number;
    outerRadius?: number;
}
