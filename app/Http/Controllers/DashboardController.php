<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Display the authenticated member dashboard.
     */
    public function index(Request $request): View
    {
        $member = $request->user();

        $dashboardData = [
            /*
            |--------------------------------------------------------------------------
            | Authenticated Members Platform user
            |--------------------------------------------------------------------------
            |
            | This information comes from the existing MariaDB/MySQL connection.
            |
            */
            'member' => $member,

            /*
            |--------------------------------------------------------------------------
            | PostgreSQL integration state
            |--------------------------------------------------------------------------
            */
             'operationalConnectionAvailable' => true,
             'operationalUserConnected' => false,
             'driverProfileConnected' => false,
             'coopMembershipConnected' => false,
             'operationalProfileConnected' => false,
             'operationalMessage' => null,
             
             /*
            |--------------------------------------------------------------------------
            | PostgreSQL member and driver information
            |--------------------------------------------------------------------------
            */
            'operationalUser' => null,
            'coopMembership' => null,
            'driverProfile' => null,
            'driverStatus' => null,

            /*
            |--------------------------------------------------------------------------
            | Individual operational analytics
            |--------------------------------------------------------------------------
            */
            'memberAnalytics' => $this->emptyMemberAnalytics(),

            /*
            |--------------------------------------------------------------------------
            | Recent individual activity
            |--------------------------------------------------------------------------
            */
            'recentTrips' => collect(),
            'recentEarnings' => collect(),
            'recentPayouts' => collect(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Protect the existing Members Platform
        |--------------------------------------------------------------------------
        |
        | The authenticated Laravel user exists in MariaDB/MySQL. The PostgreSQL
        | operational account is matched using the authenticated email address.
        |
        | No PostgreSQL query should be made without a usable member email.
        |
        */
        $email = trim((string) $member->email);

        if ($email === '') {
            $dashboardData['operationalUserConnected'] = false;
            $dashboardData['operationalProfileConnected'] = false;
            $dashboardData['operationalMessage'] =
                'Your account does not currently have an email address that can be used to connect your operational account.';

            return view('dashboard', $dashboardData);
        }

        try {
            /*
            |--------------------------------------------------------------------------
            | Locate the corresponding PostgreSQL operational user
            |--------------------------------------------------------------------------
            |
            | PostgreSQL table names and column names are case-sensitive because
            | they were created by Prisma using quoted identifiers.
            |
            */
            $operationalUser = DB::connection('analytics')
                ->table('User')
                ->whereRaw('LOWER("email") = ?', [mb_strtolower($email)])
                ->first();

            if (! $operationalUser) {
                $dashboardData['operationalUserConnected'] = false;
                $dashboardData['operationalProfileConnected'] = false;
                $dashboardData['operationalMessage'] =
                    'Your operational account is not yet connected. Your individual driver activity will appear here when your Drivers United operational account becomes available.';

                return view('dashboard', $dashboardData);
            }

            $dashboardData['operationalUserConnected'] = true;
            $dashboardData['operationalUser'] = $operationalUser;

            $driverId = (int) $operationalUser->id;

            /*
            |--------------------------------------------------------------------------
            | Member and driver records
            |--------------------------------------------------------------------------
            */
            $coopMembership = DB::connection('analytics')
                ->table('CoopMember')
                ->where('userId', $driverId)
                ->first();

            $driverProfile = DB::connection('analytics')
                ->table('DriverProfile')
                ->where('userId', $driverId)
                ->first();

            $driverStatus = DB::connection('analytics')
                ->table('DriverStatus')
                ->where('driverId', $driverId)
                ->first();

            $dashboardData['coopMembership'] = $coopMembership;
            $dashboardData['driverProfile'] = $driverProfile;
            $dashboardData['driverStatus'] = $driverStatus;

            $dashboardData['driverProfileConnected'] = $driverProfile !== null;
            $dashboardData['coopMembershipConnected'] = $coopMembership !== null;

/*
|--------------------------------------------------------------------------
| Compatibility state
|--------------------------------------------------------------------------
|
| The operational account itself is sufficient for individual analytics,
| because Trip, DriverEarning and Payout all reference User.id.
|
*/
$dashboardData['operationalProfileConnected'] = true;

if (! $driverProfile) {
    $dashboardData['operationalMessage'] =
        'Your operational account is connected, but your driver profile is still pending.';
} elseif (! $coopMembership) {
    $dashboardData['operationalMessage'] =
        'Your driver profile is connected. Your cooperative membership record is still pending.';
} else {
    $dashboardData['operationalMessage'] = null;
}
            /*
            |--------------------------------------------------------------------------
            | Trip analytics
            |--------------------------------------------------------------------------
            |
            | A completed trip is identified by completedAt being populated.
            | This avoids guessing the exact PostgreSQL enum value used for the
            | Trip.status column.
            |
            */
            $tripQuery = DB::connection('analytics')
                ->table('Trip')
                ->where('driverId', $driverId);

            $totalTrips = (clone $tripQuery)->count();

            $completedTrips = (clone $tripQuery)
                ->whereNotNull('completedAt')
                ->count();

            $totalDistanceKm = (float) (
                (clone $tripQuery)
                    ->whereNotNull('completedAt')
                    ->sum('distanceKm') ?? 0
            );

            $totalDurationMinutes = (int) (
                (clone $tripQuery)
                    ->whereNotNull('completedAt')
                    ->sum('durationMinutes') ?? 0
            );

            /*
            |--------------------------------------------------------------------------
            | Earnings analytics
            |--------------------------------------------------------------------------
            */
            $earningsQuery = DB::connection('analytics')
                ->table('DriverEarning')
                ->where('driverId', $driverId);

            $totalEarnings = (float) (
                (clone $earningsQuery)->sum('amount') ?? 0
            );

            /*
            |--------------------------------------------------------------------------
            | Payout analytics
            |--------------------------------------------------------------------------
            |
            | completedAt is used to distinguish completed payouts without
            | guessing the value stored in the PostgreSQL payout status enum.
            |
            */
            $payoutQuery = DB::connection('analytics')
                ->table('Payout')
                ->where('driverId', $driverId);

            $totalPayouts = (float) (
                (clone $payoutQuery)
                    ->whereNotNull('completedAt')
                    ->sum('amount') ?? 0
            );

            $pendingPayouts = (float) (
                (clone $payoutQuery)
                    ->whereNull('completedAt')
                    ->sum('amount') ?? 0
            );

            $cooperativeFees = (float) (
                (clone $payoutQuery)->sum('cooperativeFee') ?? 0
            );

            /*
            |--------------------------------------------------------------------------
            | Recent member activity
            |--------------------------------------------------------------------------
            */
            $recentTrips = (clone $tripQuery)
                ->select([
                    'id',
                    'distanceKm',
                    'durationMinutes',
                    'requestedAt',
                    'startedAt',
                    'completedAt',
                    'status',
                ])
                ->orderByDesc('requestedAt')
                ->limit(5)
                ->get();

            $recentEarnings = (clone $earningsQuery)
                ->select([
                    'id',
                    'tripId',
                    'amount',
                    'createdAt',
                ])
                ->orderByDesc('createdAt')
                ->limit(5)
                ->get();

            $recentPayouts = (clone $payoutQuery)
                ->select([
                    'id',
                    'tripId',
                    'amount',
                    'cooperativeFee',
                    'currency',
                    'scheduledAt',
                    'completedAt',
                    'status',
                ])
                ->orderByDesc('scheduledAt')
                ->limit(5)
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Send member-specific information to the dashboard
            |--------------------------------------------------------------------------
            */
            $dashboardData['memberAnalytics'] = [
                'totalTrips' => $totalTrips,
                'completedTrips' => $completedTrips,
                'totalDistanceKm' => round($totalDistanceKm, 2),
                'totalDurationMinutes' => $totalDurationMinutes,
                'totalEarnings' => round($totalEarnings, 2),
                'totalPayouts' => round($totalPayouts, 2),
                'pendingPayouts' => round($pendingPayouts, 2),
                'cooperativeFees' => round($cooperativeFees, 2),
            ];

            $dashboardData['recentTrips'] = $recentTrips;
            $dashboardData['recentEarnings'] = $recentEarnings;
            $dashboardData['recentPayouts'] = $recentPayouts;
        } catch (QueryException $exception) {
            /*
            |--------------------------------------------------------------------------
            | Database query or connection problem
            |--------------------------------------------------------------------------
            |
            | Do not break the entire Members Platform when PostgreSQL is
            | unavailable. The dashboard can still display member resources,
            | training and other MariaDB-backed information.
            |
            */
            Log::error('Member dashboard analytics query failed.', [
                'member_id' => $member->id,
                'connection' => 'analytics',
                'error' => $exception->getMessage(),
            ]);

            $dashboardData['operationalConnectionAvailable'] = false;
            $dashboardData['operationalProfileConnected'] = false;
            $dashboardData['operationalMessage'] =
                'Your operational information is temporarily unavailable. Please try again later.';
        } catch (Throwable $exception) {
            /*
            |--------------------------------------------------------------------------
            | Unexpected analytics problem
            |--------------------------------------------------------------------------
            */
            Log::error('Unexpected member dashboard analytics error.', [
                'member_id' => $member->id,
                'connection' => 'analytics',
                'error' => $exception->getMessage(),
            ]);

            $dashboardData['operationalConnectionAvailable'] = false;
            $dashboardData['operationalProfileConnected'] = false;
            $dashboardData['operationalMessage'] =
                'Your operational information is temporarily unavailable. Please try again later.';
        }

        return view('dashboard', $dashboardData);
    }

    /**
     * Return a consistent empty analytics structure.
     *
     * These values are used before an operational profile is found. The Blade
     * view should check operationalProfileConnected before presenting them as
     * genuine member activity.
     *
     * @return array<string, int|float>
     */
    private function emptyMemberAnalytics(): array
    {
        return [
            'totalTrips' => 0,
            'completedTrips' => 0,
            'totalDistanceKm' => 0.0,
            'totalDurationMinutes' => 0,
            'totalEarnings' => 0.0,
            'totalPayouts' => 0.0,
            'pendingPayouts' => 0.0,
            'cooperativeFees' => 0.0,
        ];
    }
}