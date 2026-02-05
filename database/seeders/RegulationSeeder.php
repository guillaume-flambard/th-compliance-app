<?php

namespace Database\Seeders;

use App\Models\Regulation;
use Illuminate\Database\Seeder;

class RegulationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regulations = [
            // Hotel Act B.E. 2566 (2023)
            [
                'title' => 'Hotel Act B.E. 2566 (2023)',
                'category' => 'licensing',
                'content' => "Comprehensive hotel licensing law that reformed accommodation licensing in Thailand. Introduces new categories including non-hotel accommodation for properties with ≤8 rooms and ≤30 guests.\n\nKey provisions:\n- Hotel Type 1: Up to 50 rooms\n- Hotel Type 2: 51-100 rooms\n- Hotel Type 3: 101-200 rooms\n- Hotel Type 4: 201+ rooms\n- Non-hotel accommodation: ≤8 rooms, ≤30 guests (simplified licensing)\n- Licensing authority: Provincial Governor\n- Annual renewal requirements\n- Safety and health standards mandatory\n\nPenalties for operating without license: up to 1 year imprisonment or 100,000 THB fine.",
                'summary' => 'Reformed hotel licensing law introducing non-hotel accommodation category for properties with ≤8 rooms and ≤30 guests, with simplified licensing requirements.',
                'source_url' => 'https://www.ratchakitcha.soc.go.th/',
                'effective_from' => '2023-09-09',
                'tags' => ['hotel', 'licensing', 'accommodation', 'tourism', '2023 reform'],
            ],

            // Foreign Business Act B.E. 2542 (1999)
            [
                'title' => 'Foreign Business Act B.E. 2542 (1999)',
                'category' => 'general',
                'content' => "Regulates foreign ownership and operation of businesses in Thailand. Restricts certain business categories to Thai nationals or requires special licenses for foreign participation.\n\nForeign business restrictions:\n- List 1: Prohibited (e.g., land trading, agriculture)\n- List 2: Requires Cabinet approval (e.g., domestic transport)\n- List 3: Requires Foreign Business License (e.g., hotels, restaurants)\n\nHotels and guesthouses fall under List 3:\n- Thai shareholding ≥51% required, OR\n- Foreign Business License from Ministry of Commerce\n- 4:1 Thai:Foreign employee ratio mandatory\n- 2:1 ratio allowed if foreign employee married to Thai national\n- Minimum 2M THB paid-up capital per foreign employee\n- Work permits required for all foreign employees",
                'summary' => 'Regulates foreign business ownership in Thailand. Hotels require 51% Thai ownership OR Foreign Business License, plus 4:1 Thai:Foreign employee ratio.',
                'source_url' => 'https://www.dbd.go.th/',
                'effective_from' => '1999-12-04',
                'tags' => ['foreign business', 'ownership', 'employee ratio', 'work permit', 'capital requirements'],
            ],

            // Labor Protection Act B.E. 2541 (1998)
            [
                'title' => 'Labor Protection Act B.E. 2541 (1998)',
                'category' => 'labor',
                'content' => "Fundamental labor law establishing employee rights, working conditions, wages, and employer obligations in Thailand.\n\nEmployee protections:\n- Maximum 8 hours/day, 48 hours/week\n- Minimum wage varies by province (2025: Bangkok 400 THB/day)\n- Overtime pay: 1.5x for weekdays, 2x for holidays\n- Annual leave: 6 days after 1 year\n- Sick leave: 30 days/year with medical certificate\n- Maternity leave: 98 days\n- Severance pay based on years of service\n\nKey requirements:\n- Maximum working hours: 8/day, 48/week\n- Overtime rates: 1.5x regular, 2x holidays, 3x public holidays\n- Severance pay: 30 days for 1-3 years, up to 400 days for 20+ years\n- Probation period: max 119 days\n- Employment contracts must be in writing",
                'summary' => 'Fundamental labor law establishing maximum working hours (8/day, 48/week), minimum wage, overtime pay, annual leave, and severance requirements.',
                'source_url' => 'https://www.labour.go.th/',
                'effective_from' => '1998-05-27',
                'tags' => ['labor', 'working hours', 'minimum wage', 'employee rights', 'severance'],
            ],

            // Minimum Wage Order 2025
            [
                'title' => 'Minimum Wage Order B.E. 2568 (2025)',
                'category' => 'labor',
                'content' => "Current minimum wage rates for all provinces in Thailand, updated annually by the National Wage Committee.\n\nMinimum daily wage by province (2025):\n- Bangkok: 400 THB/day\n- Phuket: 390 THB/day\n- Chiang Mai: 375 THB/day\n- Average: 370 THB/day\n\nMonthly equivalent (29 work days):\n- Bangkok: ~11,600 THB/month\n- Phuket: ~11,310 THB/month\n- Chiang Mai: ~10,875 THB/month\n\nKey points:\n- National average: ~370 THB/day\n- Updated annually by National Wage Committee\n- Employers must pay at least minimum wage\n- Penalties for non-compliance: up to 100,000 THB fine",
                'summary' => 'Current minimum wage rates by province. Bangkok: 400 THB/day (~11,600 THB/month). Updated annually.',
                'source_url' => 'https://www.labour.go.th/',
                'effective_from' => '2025-01-01',
                'tags' => ['minimum wage', 'labor', 'salary', 'provincial rates', '2025'],
            ],

            // Foreign Workers Minimum Wage
            [
                'title' => 'Foreign Workers Minimum Wage Requirements',
                'category' => 'immigration',
                'content' => "Minimum salary requirements for foreign workers to qualify for work permits in Thailand, varies by position level and nationality.\n\nMinimum monthly salary for work permit eligibility:\n- Manager/Executive: 60,000 THB+\n- Specialist: 45,000 THB+\n- Skilled worker: 35,000 THB+\n- ASEAN nationals: May qualify for lower minimums\n- Married to Thai: May qualify for lower minimums\n\nAdditional requirements:\n- 4:1 Thai:Foreign employee ratio\n- 2M THB paid-up capital per foreign employee\n\nKey points:\n- Standard minimum: 35,000 THB/month for skilled workers\n- Manager level: 60,000-80,000 THB/month\n- Executive level: 80,000+ THB/month\n- Lower minimums for ASEAN nationals\n- Lower minimums if married to Thai national\n- Must maintain 4:1 Thai:Foreign ratio\n- Company must have 2M THB capital per foreign employee",
                'summary' => 'Minimum salary requirements for foreign work permits: 35,000 THB (skilled), 60,000 THB (manager), 80,000 THB (executive). Requires 4:1 ratio.',
                'source_url' => 'https://www.doe.go.th/',
                'effective_from' => '2023-01-01',
                'tags' => ['foreign workers', 'work permit', 'minimum salary', 'immigration', 'employee ratio'],
            ],

            // Work Permit Act B.E. 2551 (2008)
            [
                'title' => 'Work Permit Act B.E. 2551 (2008)',
                'category' => 'immigration',
                'content' => "Governs work authorization for foreign nationals in Thailand. Establishes work permit requirements, prohibited occupations, and penalties.\n\nWork permit requirements:\n- All foreign workers must have valid work permit\n- 39 occupations reserved for Thai nationals only\n- Work permit validity: up to 2 years\n- Must have valid visa (Non-Immigrant B)\n- Employer must maintain 4:1 Thai:Foreign ratio\n- Annual renewal required\n\nProhibited occupations include:\n- Manual labor\n- Agricultural work\n- Certain retail and service jobs\n\nKey penalties:\n- Working without permit: up to 5 years imprisonment or 100,000 THB fine\n- Employing without permit: up to 1 year imprisonment or 100,000 THB fine\n\nRequirements:\n- Work permit mandatory for all foreign workers\n- 39 occupations prohibited for foreigners\n- Validity: up to 2 years, renewable\n- Requires Non-Immigrant B visa\n- Cannot change employer without new permit",
                'summary' => 'Governs work permits for foreign workers. 39 prohibited occupations, validity up to 2 years, requires Non-B visa. Severe penalties for violations.',
                'source_url' => 'https://www.doe.go.th/',
                'effective_from' => '2008-02-24',
                'tags' => ['work permit', 'foreign workers', 'immigration', 'prohibited occupations', 'penalties'],
            ],

            // Social Security Act B.E. 2533 (1990)
            [
                'title' => 'Social Security Act B.E. 2533 (1990)',
                'category' => 'labor',
                'content' => "Establishes social security system providing benefits for sickness, maternity, disability, death, child allowance, old age, and unemployment.\n\nSocial security coverage:\n- Mandatory for employees age 15-60\n- Both Thai and foreign workers must enroll\n- Contribution: 5% of salary (max 750 THB/month)\n- Employer: 5%, Employee: 5%, Government: 2.75%\n- Maximum contribution base: 15,000 THB/month\n\nBenefits:\n- Medical care at designated hospitals\n- Maternity benefits\n- Disability compensation\n- Old age pension (from age 60)\n- Unemployment benefits (up to 180 days)\n\nKey points:\n- Mandatory for all employees including foreigners\n- Employee contribution: 5% of salary, max 750 THB/month\n- Employer contribution: 5% of salary, max 750 THB/month\n- Contribution base capped at 15,000 THB/month\n- Free medical care at SSO hospitals\n- Old age pension from age 60\n- Unemployment benefits up to 180 days",
                'summary' => 'Mandatory social security for all employees. 5% contribution each from employer and employee (max 750 THB/month). Covers medical, maternity, disability, old age, unemployment.',
                'source_url' => 'https://www.sso.go.th/',
                'effective_from' => '1990-09-07',
                'tags' => ['social security', 'SSO', 'medical benefits', 'pension', 'unemployment', 'mandatory'],
            ],

            // Revenue Code (Tax Requirements)
            [
                'title' => 'Revenue Code - Corporate Income Tax',
                'category' => 'taxation',
                'content' => "Tax obligations for companies operating in Thailand, including corporate income tax, VAT, and withholding tax.\n\nCorporate tax obligations:\n- Corporate Income Tax (CIT): 20% standard rate\n- Small companies (capital ≤5M THB, revenue ≤30M THB):\n  - First 300,000 THB: Exempt\n  - Next 300,000 THB: 15%\n  - Over 600,000 THB: 20%\n- VAT: 7% on goods and services\n- VAT registration mandatory if revenue >1.8M THB/year\n- Monthly VAT filing (PND.30, PND.36)\n- Annual income tax filing (CIT form)\n\nFiling requirements:\n- Monthly tax filings: 15th of following month\n- Half-year CIT filing: August (for Jan-Jun)\n- Annual CIT filing: 150 days after fiscal year end\n\nKey points:\n- Standard CIT rate: 20%\n- SME rates: 0% up to 300k, 15% for 300k-600k\n- VAT: 7% standard rate\n- VAT registration threshold: 1.8M THB annual revenue",
                'summary' => 'Corporate Income Tax: 20% standard (SME rates lower). VAT: 7%. Monthly and annual filing requirements. VAT mandatory if revenue >1.8M THB.',
                'source_url' => 'https://www.rd.go.th/',
                'effective_from' => '1938-10-02',
                'tags' => ['tax', 'CIT', 'VAT', 'corporate income tax', 'SME', 'filing requirements'],
            ],
        ];

        foreach ($regulations as $regulation) {
            Regulation::create($regulation);
        }
    }
}
