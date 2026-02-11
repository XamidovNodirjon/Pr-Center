<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'vacancy_id' => 'required|exists:vacancies,id',
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB
            'message' => 'nullable|string',
        ]);

        if ($request->hasFile('resume')) {
            $validated['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        $application = \App\Models\Application::create($validated);

        // Send Notification to Admins
        try {
            $admins = \App\Models\User::all();
            if ($admins->count() > 0) {
                \Filament\Notifications\Notification::make()
                    ->title('Новая заявка на вакансию')
                    ->body("Вакансия: {$application->vacancy->getTranslation('title', 'ru')}\nКандидат: {$application->full_name}")
                    ->success()
                    ->actions([
                        \Filament\Notifications\Actions\Action::make('view')
                            ->button()
                            ->url(\App\Filament\Resources\ApplicationResource::getUrl('index')),
                    ])
                    ->sendToDatabase($admins);
            }
        } catch (\Exception $e) {
            // Log error but don't stop execution
            \Illuminate\Support\Facades\Log::error('Failed to send notification: ' . $e->getMessage());
        }

        return back()->with('success', 'Ваша заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.');
    }
}
