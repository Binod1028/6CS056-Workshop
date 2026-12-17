<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkshopFiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_respects_course_owner_isolation(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner-search@example.test',
            'password' => 'Password123!',
        ]);
        $other = User::create([
            'name' => 'Other',
            'email' => 'other-search@example.test',
            'password' => 'Password123!',
        ]);

        $owner->courses()->create([
            'name' => 'Laravel Fundamentals',
            'description' => 'Laravel course',
            'duration' => 6,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $other->courses()->create([
            'name' => 'Laravel Advanced',
            'description' => 'Other course',
            'duration' => 8,
            'fee' => 200,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Fundamentals']);

        $this->actingAs($other)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Advanced']);
    }

    public function test_admin_course_search_returns_all_matching_courses(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-search@example.test',
            'password' => 'Password123!',
            'role' => 'admin',
        ]);
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner-admin-search@example.test',
            'password' => 'Password123!',
        ]);

        $owner->courses()->create([
            'name' => 'Laravel Alpha',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $owner->courses()->create([
            'name' => 'PHP Alpha',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Alpha']);
    }

    public function test_student_index_returns_view_without_student_records_and_data_is_paginated(): void
    {
        $user = User::create([
            'name' => 'Student Viewer',
            'email' => 'student-viewer@example.test',
            'password' => 'Password123!',
        ]);

        for ($index = 1; $index <= 12; $index++) {
            Student::create([
                'name' => 'Student '.$index,
                'email' => 'student'.$index.'-'.Str::uuid().'@example.test',
                'phone' => '07000000'.$index,
                'address' => 'Address '.$index,
                'date_of_birth' => '2000-01-01',
            ]);
        }

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Student 1')
            ->assertSee('id="student-results"', false);

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonCount(2, 'students');
    }

    public function test_student_search_filters_results_and_starts_at_first_page(): void
    {
        $user = User::create([
            'name' => 'Search Viewer',
            'email' => 'search-viewer@example.test',
            'password' => 'Password123!',
        ]);

        Student::create([
            'name' => 'John Smith',
            'email' => 'john@example.test',
            'phone' => '0711111111',
            'address' => 'London',
            'date_of_birth' => '2000-01-01',
        ]);
        Student::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.test',
            'phone' => '0722222222',
            'address' => 'London',
            'date_of_birth' => '2001-01-01',
        ]);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'john', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'John Smith']);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'missing', 'page' => 1]))
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }
}
