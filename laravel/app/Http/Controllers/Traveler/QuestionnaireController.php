<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Http\Requests\TravelerQuestionnaireRequest;
use App\Support\TravelerQuestionnaire;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    public function edit(Request $request): View
    {
        return view('traveler.questionnaire.edit', [
            'profile' => $request->user()->travelerProfile,
            'travelStyles' => TravelerQuestionnaire::TRAVEL_STYLES,
            'interests' => TravelerQuestionnaire::INTERESTS,
        ]);
    }

    public function update(TravelerQuestionnaireRequest $request): RedirectResponse
    {
        $travelStyle = $request->string('travel_style')->value();
        $interests = array_values($request->validated('interests'));

        $request->user()->travelerProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'personality_type' => TravelerQuestionnaire::personalityFor($travelStyle, $interests),
                'travel_pace' => TravelerQuestionnaire::paceFor($travelStyle),
                'budget_preference' => TravelerQuestionnaire::budgetFor($travelStyle),
                'trip_intensity' => TravelerQuestionnaire::intensityFor($travelStyle),
                'activity_preferences' => $interests,
                'travel_styles' => [$travelStyle],
                'questionnaire_answers' => [
                    'travel_style' => $travelStyle,
                    'interests' => $interests,
                ],
            ]
        );

        $request->user()->forceFill([
            'profile_completed' => true,
        ])->save();

        return redirect()->route('traveler.dashboard')->with('status', 'questionnaire-updated');
    }
}
