<?php
/**
 * College Internship Enquiry: the one place for its options and fees.
 * Used by /college-internship-enquiry/ (the form), inc/form-handler.php (server validation;
 * the fee is always taken from here, never from the browser) and admin/internships.php.
 * Saved in form_submissions as form_type "internship" (no schema change, see SETUP-ADMIN.md).
 */

/** mode slug => label, monthly fee (INR), short description */
function ck_intern_modes(): array
{
    return [
        'online'  => ['label' => 'Online Internship',  'fee' => 2000, 'desc' => 'Do your internship from home or your hostel, with online mentor sessions and project reviews. Fits around your classes.'],
        'offline' => ['label' => 'Offline Internship', 'fee' => 2500, 'desc' => 'Work at our Rajkot office, side by side with mentors and the team. Best if you live in or near Rajkot.'],
    ];
}

function ck_intern_domains(): array
{
    return [
        'Full Stack Development', 'Frontend Development', 'Backend Development', 'Digital Marketing',
        'SEO & AI Search', 'Social Media Marketing', 'WordPress Development',
        'AI Automation & AI Agents', 'UI/UX Design', 'Graphic Design',
    ];
}

function ck_intern_semesters(): array
{
    return ['1st Semester', '2nd Semester', '3rd Semester', '4th Semester', '5th Semester',
            '6th Semester', '7th Semester', '8th Semester', '9th Semester', '10th Semester'];
}

/** College starting years offered: 7 years back to next year. */
function ck_intern_start_years(): array
{
    $y = (int) date('Y');
    return range($y - 7, $y + 1);
}

/** College ending years offered: last year to 6 years ahead (must also be later than the starting year). */
function ck_intern_end_years(): array
{
    $y = (int) date('Y');
    return range($y - 1, $y + 6);
}

/** "₹2,000" */
function ck_intern_money(int $amount): string
{
    return "\u{20B9}" . number_format($amount);
}
