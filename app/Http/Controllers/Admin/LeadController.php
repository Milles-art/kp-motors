<?php

namespace App\Http\Controllers\Admin;

use App\Models\LeadNote;
use App\Models\TestDrive;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadController
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), TestDrive::STATUSES, true) ? $request->query('status') : null;

        $counts = TestDrive::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $leads = TestDrive::query()
            ->with('vehicle')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.leads.index', compact('leads', 'counts', 'status'));
    }

    public function show(TestDrive $lead): View
    {
        $lead->load(['vehicle', 'leadNotes.user']);

        return view('admin.leads.show', compact('lead'));
    }

    public function updateStatus(Request $request, TestDrive $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(TestDrive::STATUSES)],
        ]);

        if ($lead->status !== $data['status']) {
            $old = $lead->status;
            $lead->update(['status' => $data['status']]);
            $lead->leadNotes()->create([
                'user_id' => $request->user()->id,
                'kind' => 'status_change',
                'body' => "Status changed from {$old} to {$data['status']}",
            ]);
        }

        return back()->with('status', 'Marked as '.$data['status']);
    }

    public function storeNote(Request $request, TestDrive $lead): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
        ], [
            'body.required' => 'Write a note first',
            'body.max' => 'Notes must be 1 to 2000 characters',
        ]);

        LeadNote::query()->create([
            'test_drive_id' => $lead->id,
            'user_id' => $request->user()->id,
            'kind' => 'note',
            'body' => trim($data['body']),
        ]);

        return back()->with('status', 'Note added');
    }
}
