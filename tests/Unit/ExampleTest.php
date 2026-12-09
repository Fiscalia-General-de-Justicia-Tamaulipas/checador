<?php

namespace Tests\Unit;

use App\Helpers\ValidateAccessEmployee;
use App\Models\Employee;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    public function test_level_two_user_can_access_employee_from_same_general_direction(): void
    {
        $user = new User([
            'level_id' => '2',
            'general_direction_id' => '16',
        ]);

        $employee = new Employee([
            'employee_number' => '12345',
            'general_direction_id' => '16',
        ]);

        $this->assertTrue(ValidateAccessEmployee::validateUser($user, $employee));
    }

    public function test_level_two_user_can_access_employee_48853(): void
    {
        $user = new User([
            'level_id' => '2',
            'general_direction_id' => '16',
        ]);

        $employee = new Employee([
            'employee_number' => '48853',
            'general_direction_id' => '18',
        ]);

        $this->assertTrue(ValidateAccessEmployee::validateUser($user, $employee));
    }

    public function test_marisela_can_access_all_employees_in_general_direction_18(): void
    {
        $user = new User([
            'email' => 'marisela.santiago@fgjtam.gob.mx',
            'level_id' => 2,
            'general_direction_id' => 17,
        ]);
        $employee = new Employee([
            'employee_number' => '12345',
            'general_direction_id' => 18,
        ]);

        $this->assertTrue(ValidateAccessEmployee::hasFullGeneralDirection18Access($user));
        $this->assertContains(18, ValidateAccessEmployee::getAllowedGeneralDirectionIds($user));
        $this->assertTrue(ValidateAccessEmployee::validateUser($user, $employee));
    }

    public function test_litigacion_email_can_access_all_employees_in_general_direction_18(): void
    {
        $user = new User([
            'email' => 'litigacion@fgjtam.gob.mx',
            'level_id' => 2,
            'general_direction_id' => 17,
        ]);
        $employee = new Employee([
            'employee_number' => '12345',
            'general_direction_id' => 18,
        ]);

        $this->assertTrue(ValidateAccessEmployee::hasFullGeneralDirection18Access($user));
        $this->assertTrue(ValidateAccessEmployee::validateUser($user, $employee));
    }

    public function test_other_general_direction_17_users_do_not_receive_full_access(): void
    {
        $user = new User([
            'email' => 'otro.usuario@fgjtam.gob.mx',
            'level_id' => 2,
            'general_direction_id' => 17,
        ]);
        $employee = new Employee([
            'employee_number' => '12345',
            'general_direction_id' => 18,
        ]);

        $this->assertFalse(ValidateAccessEmployee::hasFullGeneralDirection18Access($user));
        $this->assertContains(18, ValidateAccessEmployee::getAllowedGeneralDirectionIds($user));
        $this->assertTrue(ValidateAccessEmployee::validateUser($user, $employee));
    }

    public function test_marisela_access_requires_level_two_and_general_direction_17(): void
    {
        foreach ([
            ['level_id' => 3, 'general_direction_id' => 17],
            ['level_id' => 2, 'general_direction_id' => 18],
        ] as $attributes) {
            $user = new User([
                'email' => 'marisela.santiago@fgjtam.gob.mx',
                ...$attributes,
            ]);

            $this->assertFalse(ValidateAccessEmployee::hasFullGeneralDirection18Access($user));
        }
    }
}
