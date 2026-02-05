export interface Company {
    id: number;
    name: string;
    tax_id: string | null;
    registration_number: string | null;
    registered_capital: number;
    thai_shareholders: number;
    foreign_shareholders: number;
    thai_employees: number;
    foreign_employees: number;
    structure_type: 'thai_limited' | 'boi_promoted' | 'fbl' | 'treaty_of_amity';
    ratio_compliant: boolean;
    metadata: {
        married_to_thai?: boolean;
        [key: string]: unknown;
    } | null;
    licenses_count?: number;
    employees_count?: number;
    compliance_status?: ComplianceStatus;
    created_at: string;
    updated_at: string;
}

export interface ComplianceStatus {
    ratio_compliant: boolean;
    capital_compliant: boolean;
    hotel_license_valid: boolean;
    work_permits_valid: boolean;
    risk_score: number;
    status: 'compliant' | 'needs_attention' | 'critical';
}

export interface License {
    id: number;
    company_id: number;
    type: string;
    license_number: string | null;
    issue_date: string | null;
    expiry_date: string;
    status: 'valid' | 'expiring_soon' | 'expired';
    rooms: number | null;
    metadata: Record<string, unknown> | null;
    created_at: string;
    updated_at: string;
}

export interface Employee {
    id: number;
    company_id: number;
    name: string;
    position: string;
    is_thai_national: boolean;
    hire_date: string;
    work_permit_expires_at: string | null;
    monthly_salary: number;
    social_security_enrolled: boolean;
    metadata: Record<string, unknown> | null;
    created_at: string;
    updated_at: string;
}

export interface Deadline {
    id: number;
    deadlineable_type: string;
    deadlineable_id: number;
    title: string;
    deadline_date: string;
    priority: 'low' | 'medium' | 'high' | 'critical';
    status: 'pending' | 'completed' | 'overdue';
    description: string | null;
    created_at: string;
    updated_at: string;
}
