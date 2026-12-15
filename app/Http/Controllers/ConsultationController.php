<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use App\Models\User;
use App\Models\Tutor;
use App\Http\Requests\ConsultationRequest;
use App\Services\ConsultationService;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $consultations = Consultation::with(['animal.tutor', 'animal.specie', 'veterinarian'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->whereHas('animal', function ($animalQuery) use ($search) {
                        $animalQuery->where('name', 'like', "%{$search}%")
                            ->orWhereHas('tutor', fn($tutorQuery) => $tutorQuery->where('name', 'like', "%{$search}%"));
                    })->orWhereHas('veterinarian', function ($veterinarianQuery) use ($search) {
                        $veterinarianQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('date_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('consultations.index', compact('consultations', 'search', 'status'));
    }

    public function create()
    {
        $tutors = Tutor::orderBy('name', 'asc')->get();
        $veterinarians = User::where('role', 'veterinario')
            ->orderBy('name', 'asc')
            ->get();

        return view('consultations.create', compact('tutors', 'veterinarians'));
    }

    public function store(
        ConsultationRequest $request,
        ConsultationService $service
    ) {
        try {
            $service->create($request->validated());
    
            return redirect()
                ->route('consultations.index')
                ->with('success', 'Pemeriksaan berhasil ditambahkan!');
        } catch (ScheduleConflictException $exception) {
            return back()
                ->withInput()
                ->withErrors(['date_time' => $exception->getMessage()]);
        }
    }

    public function show(Consultation $consultation)
    {
        $consultation->load([
            'animal.tutor',
            'animal.specie',
            'animal.race',
            'veterinarian',
            'prescriptions.items'
        ]);

        return view('consultations.show', compact('consultation'));
    }

public function update(
    ConsultationRequest $request,
    Consultation $consultation,
    ConsultationService $service
) {
    try {
        $service->update($consultation, $request->validated());

        return redirect()
            ->route('consultations.index')
            ->with('success', 'Data pemeriksaan berhasil diperbarui!');
    } catch (ScheduleConflictException $exception) {
        return back()
            ->withInput()
            ->withErrors(['date_time' => $exception->getMessage()]);
    }
}

    public function update(
        ConsultationRequest $request,
        Consultation $consultation,
        ConsultationService $service
    ) {
        $service->update($consultation, $request->validated());
    
        return redirect()
            ->route('consultations.index')
            ->with('success', 'Dados da consulta atualizados com sucesso!');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()
            ->route('consultations.index')
            ->with('success', 'Agendamento de consulta removido do sistema.');
    }
}
