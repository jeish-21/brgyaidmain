<?php

namespace Tests\Feature;

use App\Models\Barangay;
use App\Models\PasswordResetApproval;
use App\Models\User;
use App\Notifications\StudentPortalNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'incorrect-password',
            'role' => 'student',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_student_cannot_choose_an_admin_role_at_login_or_registration(): void
    {
        $student = User::factory()->create();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/register', [
            'name' => 'New Student',
            'email' => 'new-student@example.com',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'superadmin',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'new-student@example.com',
            'role' => 'student',
            'is_active' => 0,
            'registration_status' => User::REGISTRATION_PENDING,
        ]);
    }

    public function test_new_student_must_be_activated_by_superadmin_before_sign_in(): void
    {
        $barangayId = Barangay::where('name', 'San Juan')->value('id');
        $this->post('/register', [
            'name' => 'Pending Student',
            'email' => 'pending-student@example.com',
            'barangay_id' => $barangayId,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Registration submitted. Your account is pending Super Admin approval. You can sign in after it is activated.');

        $student = User::where('email', 'pending-student@example.com')->firstOrFail();
        $this->assertFalse($student->is_active);
        $this->assertSame(User::REGISTRATION_PENDING, $student->registration_status);

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password123',
            'role' => 'student',
        ])->assertSessionHasErrors([
            'email' => 'Your account is pending approval. Please wait for the Super Admin to approve it before signing in.',
        ]);
        $this->assertGuest();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'wrong-password',
            'role' => 'student',
        ])->assertSessionHasErrors(['email' => trans('auth.failed')]);
        $this->assertGuest();

        $this->get(route('student.dashboard'))->assertRedirect(route('login'));

        $superadmin = User::factory()->create(['barangay_id' => null]);
        $superadmin->forceFill(['role' => 'superadmin'])->save();
        $this->actingAs($superadmin)
            ->get(route('superadmin.user.user', ['status' => 'pending']))
            ->assertOk()
            ->assertSee($student->email)
            ->assertSee('Pending approval')
            ->assertSee('Approve')
            ->assertViewHas('pendingStudentApprovals', 1)
            ->assertViewHas('users', fn ($users) => $users->total() === 1
                && $users->first()->id === $student->id);

        $this->patch(route('superadmin.users.role.update', $student), [
            'role' => 'admin',
            'barangay_id' => $barangayId,
        ])->assertSessionHasErrors('role');
        $this->assertSame(User::REGISTRATION_PENDING, $student->fresh()->registration_status);

        $this->patch(route('superadmin.users.status.toggle', $student))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_active' => 1,
            'registration_status' => User::REGISTRATION_APPROVED,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'approved',
            'module' => 'user_management',
            'description' => 'Student registration approved for pending-student@example.com.',
        ]);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password123',
            'role' => 'student',
        ])->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
        $this->get(route('student.dashboard'))->assertOk();
    }

    public function test_deactivated_student_is_not_shown_as_pending_approval(): void
    {
        $student = User::factory()->create();
        $student->forceFill([
            'is_active' => false,
            'registration_status' => User::REGISTRATION_APPROVED,
        ])->save();
        $superadmin = User::factory()->create(['barangay_id' => null]);
        $superadmin->forceFill(['role' => 'superadmin'])->save();

        $this->actingAs($superadmin)
            ->get(route('superadmin.user.user', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('No accounts match this filter.')
            ->assertViewHas('pendingStudentApprovals', 0);

        $this->get(route('superadmin.user.user', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee($student->email)
            ->assertSee('Inactive');
    }

    public function test_pending_student_cannot_sign_in_or_access_student_routes_even_if_marked_active(): void
    {
        $student = User::factory()->create();
        $student->forceFill([
            'is_active' => true,
            'registration_status' => User::REGISTRATION_PENDING,
        ])->save();

        $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
            'role' => 'student',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_uses_the_stored_role_and_authenticates_the_user(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'barangay_id' => Barangay::where('name', 'San Juan')->value('id')])->save();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_unassigned_admin_cannot_sign_in_or_open_admin_routes(): void
    {
        $admin = User::factory()->create(['barangay_id' => null]);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_deactivated_users_cannot_sign_in(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_active' => false])->save();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'role' => 'student',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_routes_require_authentication_and_the_admin_role(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/superadmin/dashboard')->assertRedirect(route('login'));

        $student = User::factory()->create();

        $this->actingAs($student)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'barangay_id' => Barangay::where('name', 'San Juan')->value('id')])->save();

        $this->actingAs($admin)
            ->get('/superadmin/dashboard')
            ->assertForbidden();

        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_approved_user_can_resubmit_same_email_to_set_new_password(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $passwordBeforeApproval = $user->password;

        $this->post('/forgot-password', [
            'email' => $user->email,
        ])->assertSessionHas(
            'status',
            'If an account with that email exists, the request has been recorded. A superadmin must approve it first; after approval, submit this form again with the same email within 60 minutes to set a new password. No email will be sent.'
        );
        $this->post('/forgot-password', ['email' => $user->email]);

        $approval = PasswordResetApproval::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(1, PasswordResetApproval::where('user_id', $user->id)->count());
        $this->assertSame('pending', $approval->status);
        Notification::assertNothingSent();

        $superadmin = User::factory()->create();
        $superadmin->forceFill(['role' => 'superadmin'])->save();

        $this->actingAs($superadmin)
            ->get(route('superadmin.password-reset-requests.index'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('text-bg-danger ms-auto">1</span>', false);

        $this->patch(route('superadmin.password-reset-requests.approve', $approval))
            ->assertSessionHas('success', 'Request approved. Tell the user to submit the forgot-password form again with the same email within 60 minutes to set a new password. No email was sent.')
            ->assertSessionMissing('passwordResetUrl');

        $this->assertDatabaseHas('password_reset_approvals', [
            'id' => $approval->id,
            'status' => 'approved',
            'reviewed_by' => $superadmin->id,
        ]);

        Notification::assertSentTo($user, StudentPortalNotification::class);
        Notification::assertNotSentTo($user, ResetPassword::class);

        // Approval alone must not change the password yet.
        $this->assertSame($passwordBeforeApproval, $user->fresh()->password);

        // The account owner submits the forgot-password form again with the
        // same email and is taken straight to the set-new-password form.
        $this->post(route('logout'));

        $resetResponse = $this->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect();

        $resetUrl = $resetResponse->headers->get('Location');
        $this->assertIsString($resetUrl);
        $this->assertStringContainsString('/reset-password/', $resetUrl);
        $token = basename((string) parse_url($resetUrl, PHP_URL_PATH));

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Choose a new password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'brand-new-password',
            'password_confirmation' => 'brand-new-password',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('brand-new-password', $user->fresh()->password));
        $this->assertDatabaseHas('password_reset_approvals', [
            'id' => $approval->id,
            'status' => 'used',
        ]);

        // The same reset cannot be used twice.
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('brand-new-password', $user->fresh()->password));
    }

    public function test_expired_approved_reset_request_requires_a_new_approval(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email]);
        $approval = PasswordResetApproval::where('user_id', $user->id)->firstOrFail();

        $superadmin = User::factory()->create();
        $superadmin->forceFill(['role' => 'superadmin'])->save();

        $this->actingAs($superadmin)
            ->patch(route('superadmin.password-reset-requests.approve', $approval))
            ->assertSessionHas('success');

        $approval->forceFill(['reviewed_at' => now()->subMinutes(61)])->save();

        $this->post(route('logout'));

        // Resubmitting after the 60-minute window must not open the reset form.
        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas(
                'status',
                'If an account with that email exists, the request has been recorded. A superadmin must approve it first; after approval, submit this form again with the same email within 60 minutes to set a new password. No email will be sent.'
            );

        $this->assertDatabaseHas('password_reset_approvals', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
        $this->assertSame(2, PasswordResetApproval::where('user_id', $user->id)->count());
    }

    public function test_password_reset_requests_are_generic_for_unknown_emails_and_rejectable_by_superadmins(): void
    {
        Notification::fake();

        $this->post('/forgot-password', [
            'email' => 'unknown@example.com',
        ])->assertSessionHas('status');

        $this->assertDatabaseCount('password_reset_approvals', 0);

        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => $user->email]);
        $approval = PasswordResetApproval::where('user_id', $user->id)->firstOrFail();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin)
            ->patch(route('superadmin.password-reset-requests.approve', $approval))
            ->assertForbidden();

        $superadmin = User::factory()->create();
        $superadmin->forceFill(['role' => 'superadmin'])->save();
        $this->actingAs($superadmin)
            ->patch(route('superadmin.password-reset-requests.reject', $approval), [
                'rejection_reason' => 'Please verify your account details first.',
            ])
            ->assertSessionHas('success', 'Password reset request rejected.');

        $this->assertDatabaseHas('password_reset_approvals', [
            'id' => $approval->id,
            'status' => 'rejected',
            'rejection_reason' => 'Please verify your account details first.',
        ]);
        Notification::assertSentTo($user, StudentPortalNotification::class);
        Notification::assertNotSentTo($user, ResetPassword::class);
    }
}
