<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Clinic;
use App\Models\Section;
use App\Models\Heading;
use App\Models\ClinicContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clinics
        $solna = Clinic::create([
            'name' => 'Solna Health Center',
            'slug' => 'solna-health',
            'org_number' => '556123-4567',
            'email' => 'info@solna-health.se',
            'phone' => '+46 8 555 1234',
            'address' => 'Storgatan 12',
            'city' => 'Solna',
        ]);

        $uppsala = Clinic::create([
            'name' => 'Uppsala Care Clinic',
            'slug' => 'uppsala-care',
            'org_number' => '556789-0123',
            'email' => 'info@uppsala-care.se',
            'phone' => '+46 18 123 456',
            'address' => 'Akademigatan 5',
            'city' => 'Uppsala',
        ]);

        $malmo = Clinic::create([
            'name' => 'Malmö Medical Practice',
            'slug' => 'malmo-medical',
            'org_number' => '556456-7890',
            'email' => 'reception@malmo-medical.se',
            'phone' => '+46 40 678 900',
            'address' => 'Triangeln 8',
            'city' => 'Malmö',
        ]);

        // Users
        User::create([
            'name' => 'Erik Lindström',
            'email' => 'admin@clinicportal.se',
            'password' => Hash::make('demo123'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Anna Bergström',
            'email' => 'info@solna-health.se',
            'password' => Hash::make('demo123'),
            'role' => 'clinic',
            'clinic_id' => $solna->id,
        ]);

        User::create([
            'name' => 'Lars Johansson',
            'email' => 'info@uppsala-care.se',
            'password' => Hash::make('demo123'),
            'role' => 'clinic',
            'clinic_id' => $uppsala->id,
        ]);

        User::create([
            'name' => 'Maria Nilsson',
            'email' => 'reception@malmo-medical.se',
            'password' => Hash::make('demo123'),
            'role' => 'clinic',
            'clinic_id' => $malmo->id,
        ]);

        // Sections & Headings (predefined structure)
        $s1 = Section::create(['title' => 'General Information', 'slug' => 'general', 'description' => 'Basic clinic information and overview', 'icon' => 'info', 'sort_order' => 1]);
        Heading::create(['section_id' => $s1->id, 'title' => 'Clinic Overview', 'slug' => 'overview', 'help_text' => 'A brief description of your clinic, services, and mission', 'field_type' => 'textarea', 'sort_order' => 1, 'is_required' => true]);
        Heading::create(['section_id' => $s1->id, 'title' => 'Opening Hours', 'slug' => 'opening-hours', 'help_text' => 'List your regular opening hours', 'field_type' => 'textarea', 'sort_order' => 2, 'is_required' => true]);
        Heading::create(['section_id' => $s1->id, 'title' => 'Emergency Contact', 'slug' => 'emergency-contact', 'help_text' => 'Phone number or instructions for emergencies', 'field_type' => 'text', 'sort_order' => 3]);

        $s2 = Section::create(['title' => 'Medical Services', 'slug' => 'services', 'description' => 'Services offered by the clinic', 'icon' => 'medical', 'sort_order' => 2]);
        Heading::create(['section_id' => $s2->id, 'title' => 'Primary Care Services', 'slug' => 'primary-care', 'help_text' => 'Describe primary care services you offer', 'field_type' => 'textarea', 'sort_order' => 1, 'is_required' => true]);
        Heading::create(['section_id' => $s2->id, 'title' => 'Specialist Services', 'slug' => 'specialist', 'help_text' => 'List any specialist services available', 'field_type' => 'textarea', 'sort_order' => 2]);
        Heading::create(['section_id' => $s2->id, 'title' => 'Lab & Diagnostics', 'slug' => 'lab', 'help_text' => 'Lab testing, imaging, or diagnostic services', 'field_type' => 'textarea', 'sort_order' => 3]);
        Heading::create(['section_id' => $s2->id, 'title' => 'Vaccination Program', 'slug' => 'vaccination', 'help_text' => 'Vaccination services offered (flu, COVID, travel, etc.)', 'field_type' => 'textarea', 'sort_order' => 4]);

        $s3 = Section::create(['title' => 'Staff & Practitioners', 'slug' => 'staff', 'description' => 'Information about medical and support staff', 'icon' => 'people', 'sort_order' => 3]);
        Heading::create(['section_id' => $s3->id, 'title' => 'Physicians', 'slug' => 'physicians', 'help_text' => 'List physicians with their specializations', 'field_type' => 'textarea', 'sort_order' => 1, 'is_required' => true]);
        Heading::create(['section_id' => $s3->id, 'title' => 'Nurses & Support Staff', 'slug' => 'nurses', 'help_text' => 'List nursing and support staff', 'field_type' => 'textarea', 'sort_order' => 2]);
        Heading::create(['section_id' => $s3->id, 'title' => 'Languages Spoken', 'slug' => 'languages', 'help_text' => 'Languages available for patient communication', 'field_type' => 'text', 'sort_order' => 3]);

        $s4 = Section::create(['title' => 'Patient Information', 'slug' => 'patient-info', 'description' => 'Important information for patients', 'icon' => 'clipboard', 'sort_order' => 4]);
        Heading::create(['section_id' => $s4->id, 'title' => 'Registration Process', 'slug' => 'registration', 'help_text' => 'How new patients can register', 'field_type' => 'textarea', 'sort_order' => 1, 'is_required' => true]);
        Heading::create(['section_id' => $s4->id, 'title' => 'Booking Appointments', 'slug' => 'booking', 'help_text' => 'How to book appointments (online, phone, etc.)', 'field_type' => 'textarea', 'sort_order' => 2]);
        Heading::create(['section_id' => $s4->id, 'title' => 'Cancellation Policy', 'slug' => 'cancellation', 'help_text' => 'Policy for cancelling or rescheduling appointments', 'field_type' => 'textarea', 'sort_order' => 3]);
        Heading::create(['section_id' => $s4->id, 'title' => 'Patient Fees', 'slug' => 'fees', 'help_text' => 'Standard fees, high-cost protection info, free card details', 'field_type' => 'textarea', 'sort_order' => 4]);

        $s5 = Section::create(['title' => 'Quality & Compliance', 'slug' => 'quality', 'description' => 'Quality assurance and regulatory compliance', 'icon' => 'shield', 'sort_order' => 5]);
        Heading::create(['section_id' => $s5->id, 'title' => 'Quality Assurance', 'slug' => 'qa', 'help_text' => 'Quality management processes and certifications', 'field_type' => 'textarea', 'sort_order' => 1]);
        Heading::create(['section_id' => $s5->id, 'title' => 'Patient Safety', 'slug' => 'safety', 'help_text' => 'Patient safety routines and incident reporting', 'field_type' => 'textarea', 'sort_order' => 2]);
        Heading::create(['section_id' => $s5->id, 'title' => 'GDPR & Data Handling', 'slug' => 'gdpr', 'help_text' => 'How patient data is stored and protected', 'field_type' => 'textarea', 'sort_order' => 3]);

        // Pre-fill Solna (most complete)
        $headings = Heading::all();
        $solnaContent = [
            'overview' => 'Solna Health Center is a modern primary care clinic serving the Solna municipality since 2010. We offer comprehensive healthcare services including general practice, preventive care, chronic disease management, and mental health support. Our team of experienced physicians and nurses is committed to providing patient-centered care in a welcoming environment.',
            'opening-hours' => "Monday–Thursday: 08:00–17:00\nFriday: 08:00–15:00\nSaturday–Sunday: Closed\nDrop-in hours: Mon–Fri 08:00–10:00",
            'emergency-contact' => '+46 8 555 1234 (press 1 for urgent care) or call 1177 Vårdguiden',
            'primary-care' => "We provide full primary care services including:\n- General health consultations\n- Chronic disease management (diabetes, hypertension, asthma)\n- Mental health screening and counselling\n- Women's health and prenatal care\n- Childhood vaccinations and health checks\n- Health certificates and referrals",
            'specialist' => "In-house specialists:\n- Dermatology (Dr. Andersson, Tuesdays)\n- Physiotherapy (daily)\n- Diabetes nurse specialist (Mon, Wed, Fri)",
            'lab' => 'Full laboratory services available on-site. Blood tests, urine analysis, ECG, spirometry. Results typically available within 24–48 hours via 1177.se.',
            'vaccination' => "We offer:\n- Seasonal flu vaccination (Oct–Dec)\n- COVID-19 boosters\n- Travel vaccinations (book separately)\n- Childhood vaccination programme (BVC)",
            'physicians' => "Dr. Karin Ek — General Practitioner (Lead Physician)\nDr. Johan Lindberg — General Practitioner\nDr. Sara Andersson — Dermatology (part-time)\nDr. Fredrik Nilsson — General Practitioner",
            'nurses' => "Eva Magnusson — District Nurse (Lead)\nLisa Pettersson — Registered Nurse\nAhmed Hassan — Registered Nurse\nBirgit Larsson — Assistant Nurse",
            'languages' => 'Swedish, English, Arabic, Farsi',
            'registration' => "New patients can register by:\n1. Visiting 1177.se and selecting Solna Health Center\n2. Calling our reception at +46 8 555 1234\n3. Visiting in person with your personnummer\n\nRegistration is processed within 1–2 business days.",
            'booking' => "Appointments can be booked via:\n- 1177.se e-services (24/7)\n- Phone: +46 8 555 1234 (Mon–Fri 08:00–16:00)\n- Drop-in available Mon–Fri 08:00–10:00 for acute matters",
            'cancellation' => 'Please cancel at least 24 hours before your appointment. Cancellation can be done via 1177.se or by calling reception. A fee of 200 SEK may apply for missed appointments without cancellation.',
            'fees' => "Standard visit: 250 SEK\nSpecialist visit: 350 SEK\nHigh-cost protection: After 1,300 SEK within 12 months, you receive a free card.\nChildren under 18: Free of charge.",
            'qa' => 'We follow IVO (Inspektionen för vård och omsorg) guidelines and conduct annual quality reviews. All staff participate in continuous professional development. Patient satisfaction surveys are conducted quarterly.',
            'safety' => 'All incidents are reported in our internal system and reviewed monthly. We follow Lex Maria reporting requirements. Hand hygiene audits are conducted weekly.',
            'gdpr' => 'Patient records are stored in our certified EHR system compliant with Patientdatalagen (PDL). Data is encrypted at rest and in transit. Patients can request their records via 1177.se.',
        ];

        foreach ($headings as $heading) {
            if (isset($solnaContent[$heading->slug])) {
                ClinicContent::create([
                    'clinic_id' => $solna->id,
                    'heading_id' => $heading->id,
                    'content' => $solnaContent[$heading->slug],
                    'last_edited_by' => 2, // Anna
                ]);
            }
        }

        // Pre-fill Uppsala (partially)
        $uppsalaContent = [
            'overview' => 'Uppsala Care Clinic is a family-friendly healthcare practice located in central Uppsala. We specialize in general practice and preventive medicine, serving both students and families in the region.',
            'opening-hours' => "Monday–Friday: 08:30–16:30\nSaturday–Sunday: Closed",
            'primary-care' => "General consultations, health screenings, chronic disease follow-up, mental health support, and referrals to specialists at Akademiska sjukhuset.",
            'physicians' => "Dr. Maria Svensson — General Practitioner (Lead)\nDr. Olof Berg — General Practitioner",
            'registration' => "Register online at 1177.se or call us at +46 18 123 456.",
        ];

        foreach ($headings as $heading) {
            if (isset($uppsalaContent[$heading->slug])) {
                ClinicContent::create([
                    'clinic_id' => $uppsala->id,
                    'heading_id' => $heading->id,
                    'content' => $uppsalaContent[$heading->slug],
                    'last_edited_by' => 3, // Lars
                ]);
            }
        }

        // Malmö left empty (new clinic, nothing filled in yet)
    }
}
