<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['range' => 'nullable|in:7,14,30', 'queue' => 'nullable|string|in:due,soon,frozen']);
        $asOf = today()->toImmutable();
        $queue = $request->input('queue') ?? 'due';
        $preview = Subscription::stateIs($queue, $asOf)->with('member')
            ->orderBy($queue === 'frozen' ? 'frozen_until' : 'ends_on')
            ->orderBy('id')->limit(3)->get();
        $range = (int) ($request->input('range') ?? 14);
        $from = $asOf->subDays($range - 1);
        $byDate = Payment::whereBetween('created_at', [$from, $asOf->endOfDay()])->selectRaw('date(created_at) as day, sum(amount) as total')->groupBy('day')->pluck('total', 'day');
        $series = [];
        for ($i = 0; $i < $range; $i++) {
            $day = $from->copy()->addDays($i);
            $series[$day->format('d/m')] = (int) ($byDate[$day->toDateString()] ?? 0);
        }
        $counts = [];
        foreach (['active', 'frozen', 'expired'] as $state) {
            $counts[$state] = Subscription::stateIs($state, $asOf)->count();
        }

        return view('dashboard', compact('asOf', 'queue', 'preview', 'counts', 'series', 'range') + [
            'total' => Member::count(), 'debt' => Subscription::sum('balance'), 'due' => Subscription::stateIs('due', $asOf)->count(),
            'soon' => Subscription::stateIs('soon', $asOf)->count(),
            'income' => Payment::whereBetween('created_at', [$asOf->startOfMonth(), $asOf->endOfDay()])->sum('amount'),
            'latest' => Payment::with('cycle.subscription.member')->latest('created_at')->latest('id')->limit(6)->get(),
        ]);
    }
}
