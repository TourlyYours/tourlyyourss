<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Controller;
use App\Http\Requests\TravelerQuestionnaireRequest;
use App\Support\TravelerQuestionnaire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'profile' => $request->user()->travelerProfile,
            'travel_styles' => TravelerQuestionnaire::TRAVEL_STYLES,
            'interests' => TravelerQuestionnaire::INTERESTS,
        ]);
    }

    public function update(TravelerQuestionnaireRequest $request): JsonResponse
    {
        $travelStyle = $request->string('travel_style')->value();
        $interests = array_values($request->validated('interests'));

        $profile = $request->user()->travelerProfile()->updateOrCreate(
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

        return response()->json([
            'message' => 'Questionnaire updated successfully.',
            'profile' => $profile->fresh(),
            'user' => $request->user()->fresh(),
        ]);
    }
}
