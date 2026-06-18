<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class DetailedJobPostsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@htu.edu.gh')->first();
        $alumni = User::where('email', 'alumni@htu.edu.gh')->first();

        if (! $admin || ! $alumni) {
            $this->command?->warn('Admin or alumni user not found — run DatabaseSeeder first.');

            return;
        }

        JobPost::where('title', 'Test Job Auto')->delete();

        $jobs = [
            [
                'user_id' => $alumni->id,
                'title' => 'Electrical Engineering Intern — VRA Ho',
                'company' => 'Volta River Authority (VRA)',
                'type' => 'internship',
                'location' => 'Ho, Volta Region',
                'description' => 'Join the VRA Ho regional office for a 3-month industrial attachment. You will assist with power distribution monitoring, substation maintenance logs, and safety compliance reporting alongside experienced engineers.',
                'requirements' => "• BTEC/HND Electrical Engineering student (Level 300+)\n• Strong understanding of circuit theory and power systems\n• Willingness to work on-site at substations\n• Valid national ID and medical fitness certificate",
                'application_email' => 'internships@vra.com.gh',
                'application_url' => null,
                'application_instructions' => 'Email your CV, latest transcript, and a brief cover letter stating your availability period. Subject line: "HTU Intern — Electrical — [Your Name]".',
                'contact_name' => 'Ing. Grace Adom',
                'contact_phone' => '0244123456',
                'deadline' => now()->addDays(28),
                'status' => 'active',
            ],
            [
                'user_id' => $alumni->id,
                'title' => 'Junior Full-Stack Developer',
                'company' => 'PayStack Ghana (Partner Firm)',
                'type' => 'job',
                'location' => 'Accra (Hybrid)',
                'description' => 'Accra-based fintech team building payment integrations for SMEs across Ghana. You will work on Laravel APIs, Vue frontends, and Paystack webhook handlers in a small agile squad.',
                'requirements' => "• BSc/BTech in IT, Computer Science, or equivalent\n• 1+ year experience with PHP/Laravel or Node.js\n• Familiarity with REST APIs and Git\n• Bonus: experience with Paystack or mobile money integrations",
                'application_email' => null,
                'application_url' => 'https://careers.example-fintech.com.gh/junior-developer',
                'application_instructions' => 'Apply via the online portal. Shortlisted candidates will complete a take-home API exercise within 5 days.',
                'contact_name' => 'David Osei',
                'contact_phone' => '0557891234',
                'deadline' => now()->addDays(21),
                'status' => 'active',
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Graduate Trainee — Metallurgy & Materials',
                'company' => 'VALCO (Volta Aluminium Company)',
                'type' => 'job',
                'location' => 'Tema, Greater Accra',
                'description' => 'VALCO\'s graduate trainee programme offers structured rotations through smelting operations, quality control, and environmental health & safety. Ideal for HTU Applied Sciences and Engineering graduates.',
                'requirements' => "• First degree in Metallurgy, Materials Engineering, Chemical Engineering, or related field\n• Completed national service (or exemption letter)\n• Strong analytical and report-writing skills\n• Willingness to relocate to Tema",
                'application_email' => 'graduate.hr@valco.com.gh',
                'application_url' => null,
                'application_instructions' => 'Send CV, cover letter, and NYSC discharge certificate to the HR email. Include "Graduate Trainee 2026" in the subject.',
                'contact_name' => 'HR — Recruitment Unit',
                'contact_phone' => '0302123456',
                'deadline' => now()->addDays(35),
                'status' => 'active',
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Alumni Office Volunteer Coordinator',
                'company' => 'HTU Alumni Relations Office',
                'type' => 'volunteer',
                'location' => 'HTU Main Campus, Ho',
                'description' => 'Support the HTU Alumni Relations Office with event coordination, graduate outreach calls, and database updates. Flexible 8–10 hours per week; ideal for recent graduates building professional experience.',
                'requirements' => "• HTU graduate or final-year student\n• Good communication in English and local languages\n• Basic computer skills (Excel, email)\n• Passion for community building",
                'application_email' => 'alumni@htu.edu.gh',
                'application_url' => null,
                'application_instructions' => 'Email a short statement of interest (max 300 words) explaining why you want to volunteer and your availability schedule.',
                'contact_name' => 'Jane Alumni',
                'contact_phone' => '0244000001',
                'deadline' => now()->addDays(14),
                'status' => 'active',
            ],
            [
                'user_id' => $alumni->id,
                'title' => 'Business Analyst Intern',
                'company' => 'Ecobank Ghana',
                'type' => 'internship',
                'location' => 'Accra',
                'description' => 'Six-month internship in Ecobank\'s retail banking division. Assist with customer insights reports, process mapping, and digital banking product research.',
                'requirements' => "• BSc Business Administration, Accounting, or IT student\n• Proficiency in Microsoft Excel and PowerPoint\n• Strong numeracy and attention to detail\n• Professional appearance and communication",
                'application_email' => 'campus.recruitment@ecobank.com',
                'application_url' => 'https://ecobank.com/group/careers',
                'application_instructions' => 'Apply through the careers portal and CC campus.recruitment@ecobank.com with your HTU student ID.',
                'contact_name' => 'Campus Recruitment Team',
                'contact_phone' => null,
                'deadline' => now()->addDays(18),
                'status' => 'active',
            ],
            [
                'user_id' => $alumni->id,
                'title' => 'Civil Engineering Site Supervisor (Entry Level)',
                'company' => 'Mensah Construction Ltd',
                'type' => 'job',
                'location' => 'Kumasi & Ho projects',
                'description' => 'Growing Ghanaian contractor seeking an entry-level site supervisor to support road and building projects. HTU Civil Engineering graduates preferred.',
                'requirements' => "• HND/BTech Civil Engineering\n• 0–2 years site experience (National Service counts)\n• Ability to read drawings and write daily site reports\n• Own safety boots and willingness to travel",
                'application_email' => 'jobs@mensahconstruction.com.gh',
                'application_url' => null,
                'application_instructions' => 'Send CV and references to the email above. Include project photos or reports if available.',
                'contact_name' => 'Kwame Mensah',
                'contact_phone' => '0244000002',
                'deadline' => now()->addDays(30),
                'status' => 'active',
            ],
        ];

        foreach ($jobs as $job) {
            JobPost::updateOrCreate(
                ['title' => $job['title']],
                $job
            );
        }

        JobPost::where('title', 'Graduate Software Developer')
            ->where('company', 'HTU Partner Corp')
            ->delete();
    }
}
