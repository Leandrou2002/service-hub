<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'tickets_open' => Ticket::where('status', 'open')->count(),
                'tickets_processing' => Ticket::where('status', 'processing')->count(),
                'tickets_done' => Ticket::where('status', 'done')->count(),
            ],
            'recentTickets' => Ticket::query()
                ->with(['project:id,name', 'assignee:id,name'])
                ->latest()
                ->take(5)
                ->get(['id', 'title', 'status', 'project_id', 'assigned_to', 'created_at']),
        ]);
    }
}
