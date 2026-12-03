<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@noticeboard.com'],
            ['name' => 'Administrator', 'password' => 'Admin@12345']
        );

        $categories = [];
        foreach (['Academic', 'Exam', 'Event', 'Holiday', 'Result', 'General'] as $name) {
            $categories[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        if (Notice::count() > 0) {
            return;
        }

        $notices = [
            ['Exam', 'Final Examination Routine - Fall 2026', "The final examinations for Fall 2026 will begin on 20 December 2026.\n\nStudents must collect their admit cards from the department office at least two days before the first exam. Please carry your university ID card to every exam hall.\n\nNo student will be allowed to enter the hall after the first 15 minutes.", 1, 'published'],
            ['Holiday', 'Winter Vacation Announcement', "The university will remain closed for winter vacation from 25 December 2026 to 2 January 2027.\n\nAll classes will resume on 3 January 2027. Library services will be limited during the vacation.", 2, 'published'],
            ['Event', 'Annual Programming Contest 2026', "The CSE Department is organizing the Annual Programming Contest on 15 December 2026 in the main computer lab.\n\nTeams of three members can register at the department office. Registration closes on 10 December 2026. Exciting prizes and certificates will be awarded to the winners.", 3, 'published'],
            ['Academic', 'Course Registration for Spring 2027', "Course registration for the Spring 2027 semester will open on 5 January 2027.\n\nStudents are advised to clear all pending dues before registering. Contact your academic advisor if you need help choosing courses.", 4, 'published'],
            ['Result', 'Mid-Term Result Publication', "Mid-term results of Fall 2026 have been published on the student portal.\n\nAny discrepancy must be reported to the controller of examinations within three working days.", 5, 'published'],
            ['General', 'Library Opening Hours Updated', "From this week, the central library will remain open from 8:00 AM to 8:00 PM, Sunday to Thursday.\n\nStudents must bring their ID cards to borrow books. Late returns will be fined.", 6, 'published'],
            ['Academic', 'Project Submission Deadline - Web Engineering', "Final projects for the Web Engineering course must be submitted on Google Classroom by 10 December 2026, 11:59 PM.\n\nSubmit a single docx file containing the live hosted link and the GitHub link, along with a separate SQL file.", 7, 'published'],
            ['Event', 'Cultural Program and Annual Picnic', "The annual cultural program will be held on 28 December 2026 at the university auditorium.\n\nAll students and teachers are cordially invited. Participation forms are available at the student affairs office.", 8, 'published'],
            ['Exam', 'Make-up Exam Application Notice', "Students who missed a mid-term exam due to a valid reason can apply for a make-up exam.\n\nSubmit the application with supporting documents to the department head before 12 December 2026.", 9, 'published'],
            ['General', 'Scholarship Application Open', "Applications for the merit and need-based scholarships for Spring 2027 are now open.\n\nApplication forms can be downloaded from the student affairs office. The last date of submission is 20 December 2026.", 10, 'published'],
            ['General', 'Draft: Campus Maintenance Notice', "This is a draft notice and is not visible to students until it is published.", 0, 'draft'],
        ];

        foreach ($notices as [$cat, $title, $body, $daysAgo, $status]) {
            Notice::create([
                'user_id' => $admin->id,
                'category_id' => $categories[$cat]->id,
                'title' => $title,
                'body' => $body,
                'status' => $status,
                'published_at' => $status === 'published' ? now()->subDays($daysAgo) : null,
            ]);
        }
    }
}
