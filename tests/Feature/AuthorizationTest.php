<?php

use App\Enums\V1\UserType;
use App\Enums\V1\WorkOrderStatus;
use App\Models\User;
use App\Models\V1\Asset;
use App\Models\V1\WorkOrder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Carbon;

test('work order overdue state is based on due_at and terminal status', function (): void {
    $active = new WorkOrder([
        'due_at' => Carbon::now()->subDay(),
        'status' => WorkOrderStatus::IN_PROGRESS,
    ]);
    $completed = new WorkOrder([
        'due_at' => Carbon::now()->subDay(),
        'status' => WorkOrderStatus::COMPLETED,
    ]);

    expect($active->is_overdue)->toBeTrue()
        ->and($completed->is_overdue)->toBeFalse();
});

test('administrator can perform destructive operations', function (): void {
    $admin = new User(['type' => UserType::ADMIN]);

    expect(Gate::forUser($admin)->allows('forceDelete', new Asset()))->toBeTrue();
});

test('manager can manage records but cannot force delete them', function (): void {
    $manager = new User(['type' => UserType::MANAGER]);

    expect(Gate::forUser($manager)->allows('update', new Asset()))->toBeTrue()
        ->and(Gate::forUser($manager)->denies('forceDelete', new Asset()))->toBeTrue();
});

test('manager can view users but cannot manage user accounts', function (): void {
    $manager = new User(['type' => UserType::MANAGER]);
    $target = new User(['type' => UserType::TECHNICIAN]);

    expect(Gate::forUser($manager)->allows('view', $target))->toBeTrue()
        ->and(Gate::forUser($manager)->denies('create', User::class))->toBeTrue()
        ->and(Gate::forUser($manager)->denies('update', $target))->toBeTrue();
});

test('technician can update operational records but cannot delete them', function (): void {
    $technician = new User(['type' => UserType::TECHNICIAN]);

    expect(Gate::forUser($technician)->allows('update', new Asset()))->toBeTrue()
        ->and(Gate::forUser($technician)->denies('delete', new Asset()))->toBeTrue();
});

test('viewer has read-only access', function (): void {
    $viewer = new User(['type' => UserType::VIEWER]);

    expect(Gate::forUser($viewer)->allows('view', new Asset()))->toBeTrue()
        ->and(Gate::forUser($viewer)->denies('update', new Asset()))->toBeTrue();
});
