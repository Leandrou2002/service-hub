<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreTicketRequest;
use App\Jobs\ProcessTicketAttachmentJob;
use App\Models\Project;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class TicketController extends Controller
{
public function index(): Response
    {
        $tickets = Ticket::query()
            ->with(['project.company', 'detail', 'creator', 'assignee'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('tickets/Index', [
            'tickets' => $tickets,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('tickets/Create', [
            'projects' => Project::query()
                ->with('company')
                ->orderBy('name')
                ->get(['id', 'company_id', 'name']),
            'users' => \App\Models\User::query()
                ->orderBy('name')
                ->get(['id', 'name', 'email']),
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $user = $request->user();

        $ticket = Ticket::create([
            'project_id' => (int) $request->input('project_id'),
            'created_by' => $user->id,
            'assigned_to' => $request->input('assigned_to') ? (int) $request->input('assigned_to') : null,
            'title' => $request->string('title'),
            'description' => $request->input('description'),
            'status' => 'open',
        ]);

        $ticket->detail()->create([]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $path = $file->storeAs(
                "tickets/{$ticket->id}",
                'attachment.' . $file->getClientOriginalExtension()
            );

            $ticket->update(['attachment_path' => $path]);

            ProcessTicketAttachmentJob::dispatch($ticket->id);
        }

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket criado com sucesso.');
    }

    public function show(Ticket $ticket): Response
    {
        $ticket->load(['project.company', 'detail', 'creator', 'assignee']);

        return Inertia::render('tickets/Show', [
            'ticket' => $ticket,
        ]);
    }}
