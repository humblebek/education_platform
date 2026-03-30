<?php

namespace Database\Seeders;

use App\Enums\MaterialType;
use App\Models\Course;
use App\Models\Material;
use App\Models\Module;
use App\Models\Test;
use App\Models\TestAnswer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LmsDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $courses = [
                [
                    'title' => 'Frontend Asoslari',
                    'description' => 'HTML, CSS va Vue kirish kursi.',
                ],
                [
                    'title' => 'Backend Laravel',
                    'description' => 'Laravel bilan API va servislar yaratish.',
                ],
                [
                    'title' => 'Maʼlumotlar bazasi va SQL',
                    'description' => 'SQL, optimallashtirish va amaliy misollar.',
                ],
            ];

            foreach ($courses as $courseIndex => $courseData) {
                $course = Course::updateOrCreate(
                    ['title' => $courseData['title']],
                    [
                        'description' => $courseData['description'],
                        'pass_percentage' => 70,
                        'order' => $courseIndex + 1,
                        'is_active' => true,
                    ],
                );

                for ($moduleIndex = 1; $moduleIndex <= 10; $moduleIndex++) {
                    $module = Module::updateOrCreate(
                        [
                            'course_id' => $course->id,
                            'order' => $moduleIndex,
                        ],
                        [
                            'title' => sprintf('Modul %02d', $moduleIndex),
                            'description' => sprintf('%s uchun modul %d', $course->title, $moduleIndex),
                            'video_url' => sprintf('https://youtu.be/%s', Str::random(8)),
                            'presentation_path' => sprintf('presentations/course_%d_module_%d.pdf', $courseIndex + 1, $moduleIndex),
                            'pass_percentage' => 70,
                            'is_active' => true,
                        ],
                    );

                    Material::updateOrCreate(
                        [
                            'module_id' => $module->id,
                            'type' => MaterialType::Video,
                        ],
                        [
                            'title' => $module->title . ' video',
                            'path' => $module->video_url,
                            'meta' => ['duration' => '12 min'],
                            'order' => 1,
                        ],
                    );

                    Material::updateOrCreate(
                        [
                            'module_id' => $module->id,
                            'type' => MaterialType::Presentation,
                        ],
                        [
                            'title' => $module->title . ' slaydlar',
                            'path' => $module->presentation_path,
                            'meta' => ['pages' => 20],
                            'order' => 2,
                        ],
                    );

                    for ($question = 1; $question <= 10; $question++) {
                        $test = Test::updateOrCreate(
                            [
                                'module_id' => $module->id,
                                'order' => $question,
                            ],
                            [
                                'question' => sprintf('%s savol #%02d', $module->title, $question),
                            ],
                        );

                        for ($answerOrder = 1; $answerOrder <= 4; $answerOrder++) {
                            TestAnswer::updateOrCreate(
                                [
                                    'test_id' => $test->id,
                                    'order' => $answerOrder,
                                ],
                                [
                                    'answer_text' => sprintf('Variant %s', chr(64 + $answerOrder)),
                                    'is_correct' => $answerOrder === 1,
                                ],
                            );
                        }
                    }
                }
            }

            $users = [
                [
                    'username' => 'student_ali',
                    'first_name' => 'Ali',
                    'last_name' => 'Karimov',
                ],
                [
                    'username' => 'student_dilshod',
                    'first_name' => 'Dilshod',
                    'last_name' => 'Rasulov',
                ],
                [
                    'username' => 'student_madina',
                    'first_name' => 'Madina',
                    'last_name' => 'Rahmonova',
                ],
                [
                    'username' => 'student_nodir',
                    'first_name' => 'Nodir',
                    'last_name' => 'Abdullaev',
                ],
                [
                    'username' => 'student_soliha',
                    'first_name' => 'Soliha',
                    'last_name' => 'Yuldosheva',
                ],
            ];

            foreach ($users as $index => $userData) {
                User::updateOrCreate(
                    ['username' => $userData['username']],
                    [
                        'first_name' => $userData['first_name'],
                        'last_name' => $userData['last_name'],
                        'email' => $userData['username'] . '@example.com',
                        'gender' => $index % 2 === 0 ? 'erkak' : 'ayol',
                        'group' => 'Guruh ' . (($index % 3) + 1),
                        'course_level' => 'Boshlangʻich',
                        'password' => Hash::make('password'),
                    ],
                );
            }
        });
    }
}

