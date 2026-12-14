<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StudentPortalNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $title,
        private readonly string $message,
        private readonly string $actionLabel,
        private readonly string $actionUrl,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'action_label' => $this->actionLabel,
            'action_url' => $this->actionUrl,
        ];
    }

    public static function applicationStatusChanged(Application $application, string $previousStatus): self
    {
        $status = $application->status;
        $deficiency = $application->document_deficiency
            ? Application::DOCUMENT_DEFICIENCIES[$application->document_deficiency] ?? null
            : null;
        $statusChange = $previousStatus === $status
            ? 'Your application #'.$application->id.' still needs a follow-up.'
            : 'Your application #'.$application->id.' status changed from '.$previousStatus.' to '.$status.'.';

        if ($status === 'Incomplete Docs') {
            $message = $statusChange.' '.($deficiency ? 'Issue: '.$deficiency.'. ' : '')
                .'Open your application and submit the requested correction.';
            $actionLabel = 'Review application';
            $actionUrl = route('student.applications.show', $application, false);
        } elseif (in_array($status, ['Verified', 'Shortlisted'], true)) {
            $message = $statusChange.' Your documents passed review. The admin team will schedule an interview if needed; check your portal for updates.';
            $actionLabel = 'View interview schedule';
            $actionUrl = route('student.applications.editsched', [], false);
        } elseif ($status === 'Approved') {
            $message = $statusChange.' Check your portal for award and payment updates.';
            $actionLabel = 'View application';
            $actionUrl = route('student.applications.show', $application, false);
        } elseif ($status === 'Rejected') {
            $message = $statusChange.' Review the decision and contact your barangay office if you need clarification.';
            $actionLabel = 'View decision';
            $actionUrl = route('student.applications.show', $application, false);
        } else {
            $message = $statusChange.' No action is needed right now; check your portal for further updates.';
            $actionLabel = 'View application';
            $actionUrl = route('student.applications.show', $application, false);
        }

        return new self('Application update', $message, $actionLabel, $actionUrl);
    }

    public static function documentCorrectionRequested(Application $application, string $deficiency): self
    {
        $label = Application::DOCUMENT_DEFICIENCIES[$deficiency] ?? 'Document correction requested';

        return new self(
            'Document correction needed',
            'Application #'.$application->id.' needs a document correction: '.$label.'. Open your application and upload the requested correction.',
            'Review application',
            route('student.applications.show', $application, false),
        );
    }

    public static function complianceReminder(Application $application): self
    {
        $deficiency = $application->document_deficiency
            ? Application::DOCUMENT_DEFICIENCIES[$application->document_deficiency] ?? null
            : null;

        return new self(
            'Compliance follow-up needed',
            'Application #'.$application->id.' still has outstanding compliance documents.'
                .($deficiency ? ' Required correction: '.$deficiency.'.' : '')
                .' Open your application and upload the missing or corrected document.',
            'Review application',
            route('student.applications.show', $application, false),
        );
    }

    public static function interviewScheduled(Application $application, Interview $interview, bool $rescheduled = false): self
    {
        $verb = $rescheduled ? 'rescheduled' : 'scheduled';
        $message = 'Your interview for application #'.$application->id.' is '.$verb.' for '
            .$interview->starts_at->format('M j, Y \a\t g:i A').'. '
            .'Please note the date and venue'.($interview->venue ? ' ('.$interview->venue.')' : '').'.';

        return new self(
            $rescheduled ? 'Interview rescheduled' : 'Interview scheduled',
            $message,
            'Review interview schedule',
            route('student.applications.editsched', [], false),
        );
    }

    public static function interviewNoShow(Application $application): self
    {
        return new self(
            'Interview follow-up needed',
            'You were marked absent for the interview on application #'.$application->id.'. Contact your barangay office to ask about the next step.',
            'View application status',
            route('student.applications.status', [], false),
        );
    }

    public static function passwordResetDecision(bool $approved): self
    {
        return $approved
            ? new self(
                'Password reset request approved',
                'Your request was approved. Submit the forgot-password form again with the same email within 60 minutes to set a new password. Approval alone does not change your password.',
                'Set new password',
                route('password.request', [], false),
            )
            : new self(
                'Password reset request not approved',
                'Your request was not approved. Contact the superadmin if you still need help accessing your account.',
                'Request help',
                route('password.request', [], false),
            );
    }
}
