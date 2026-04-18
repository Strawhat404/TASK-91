<?php

namespace App\Http\Controllers\Traits;

use App\Models\Approval;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\FieldPlacement;
use App\Models\Learner;
use App\Models\RoutePackage;
use App\Models\WaitlistEntry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Provides object-level authorization helpers for controllers.
 *
 * Admin and planner roles have unrestricted access. Reviewer and field_agent
 * roles are scoped: they can only access records they created, are assigned to,
 * or are explicitly linked to via a verified ownership chain.
 *
 * Authorization is model-aware: each model type has explicit ownership and
 * access rules rather than relying on generic column-name inference.
 */
trait AuthorizesRecordAccess
{
    /**
     * Ensure the authenticated user may access (read) the given record.
     * Throws 403 if the user lacks sufficient scope.
     */
    protected function authorizeRecord(Request $request, Model $record): void
    {
        $user = $request->user();

        if (!$user) {
            throw new AccessDeniedHttpException('Authentication required.');
        }

        // Admin and planner have unrestricted object access
        if ($user->hasRole('admin') || $user->hasRole('planner')) {
            return;
        }

        if ($this->userCanAccess($user, $record)) {
            return;
        }

        throw new AccessDeniedHttpException('You do not have access to this record.');
    }

    /**
     * Ensure the authenticated user may mutate (update/delete/cancel) the given record.
     * More restrictive than read access — requires direct ownership.
     */
    protected function authorizeMutation(Request $request, Model $record): void
    {
        $user = $request->user();

        if (!$user) {
            throw new AccessDeniedHttpException('Authentication required.');
        }

        if ($user->hasRole('admin') || $user->hasRole('planner')) {
            return;
        }

        if ($this->userIsDirectOwner($user, $record)) {
            return;
        }

        throw new AccessDeniedHttpException('You do not have permission to modify this record.');
    }

    /**
     * Determine if a user can read a record via explicit model-aware rules.
     *
     * Each model type defines its own ownership and access semantics:
     * - Direct ownership (the user created/booked/assigned the record)
     * - Learner-linked access (the user has an operational link to the learner)
     * - Assignment-based access (approvals assigned to the user)
     */
    private function userCanAccess($user, Model $record): bool
    {
        // 1. Check direct ownership first (fast path)
        if ($this->userIsDirectOwner($user, $record)) {
            return true;
        }

        // 2. Model-specific access rules
        return match (true) {
            $record instanceof Learner => $this->userHasOperationalLinkToLearner($user, $record->id),
            $record instanceof Booking => $this->userHasOperationalLinkToLearner($user, $record->learner_id),
            $record instanceof Enrollment => $this->userHasOperationalLinkToLearner($user, $record->learner_id),
            $record instanceof FieldPlacement => $this->userHasOperationalLinkToLearner($user, $record->learner_id),
            $record instanceof WaitlistEntry => $this->userHasOperationalLinkToLearner($user, $record->learner_id),
            $record instanceof Approval => $this->userCanAccessApproval($user, $record),
            $record instanceof RoutePackage => true, // Org-wide resource; permission middleware is sufficient
            default => false,
        };
    }

    /**
     * Determine if a user is the direct creator/owner of a record.
     *
     * Each model has explicit ownership columns rather than generic column scanning.
     */
    private function userIsDirectOwner($user, Model $record): bool
    {
        $userId = (int) $user->id;

        return match (true) {
            $record instanceof Booking => isset($record->booked_by) && (int) $record->booked_by === $userId,
            $record instanceof Enrollment => isset($record->last_actor_id) && (int) $record->last_actor_id === $userId,
            $record instanceof FieldPlacement => isset($record->assigned_by) && (int) $record->assigned_by === $userId,
            $record instanceof Approval => isset($record->reviewer_id) && (int) $record->reviewer_id === $userId,
            $record instanceof Learner => isset($record->created_by) && (int) $record->created_by === $userId,
            $record instanceof RoutePackage => $this->userIsRoutePackageOwner($user, $record),
            default => $this->checkGenericOwnership($userId, $record),
        };
    }

    /**
     * Check RoutePackage ownership via created_by or published_by.
     */
    private function userIsRoutePackageOwner($user, RoutePackage $record): bool
    {
        $userId = (int) $user->id;

        if (isset($record->created_by) && (int) $record->created_by === $userId) {
            return true;
        }

        return isset($record->published_by) && (int) $record->published_by === $userId;
    }

    /**
     * Fallback ownership check for models not explicitly handled.
     */
    private function checkGenericOwnership(int $userId, Model $record): bool
    {
        foreach (['user_id', 'created_by'] as $col) {
            if (isset($record->{$col}) && (int) $record->{$col} === $userId) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if a reviewer can access an approval.
     *
     * Reviewers can access approvals that are:
     * - Assigned to them (reviewer_id matches)
     * - Unassigned and pending (available to claim)
     */
    private function userCanAccessApproval($user, Approval $approval): bool
    {
        // Assigned to this user
        if ($approval->reviewer_id && (int) $approval->reviewer_id === (int) $user->id) {
            return true;
        }

        // Unassigned pending approvals are visible to all reviewers
        if (!$approval->reviewer_id && $approval->status === 'pending') {
            return true;
        }

        return false;
    }

    /**
     * Check if the user has a concrete operational link to a learner through
     * bookings, enrollments, or field placements they created/manage.
     */
    private function userHasOperationalLinkToLearner($user, int $learnerId): bool
    {
        $userId = $user->id;

        // User booked something for this learner
        if (Booking::where('learner_id', $learnerId)->where('booked_by', $userId)->exists()) {
            return true;
        }

        // User was the last actor on an enrollment for this learner
        if (Enrollment::where('learner_id', $learnerId)->where('last_actor_id', $userId)->exists()) {
            return true;
        }

        // User assigned a field placement for this learner
        return FieldPlacement::where('learner_id', $learnerId)->where('assigned_by', $userId)->exists();
    }
}
