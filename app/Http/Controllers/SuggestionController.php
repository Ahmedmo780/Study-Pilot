<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SuggestionController extends Controller
{
    /**
     * Get smart suggestions based on user performance.
     */
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Get recent progress (last 7 days)
        $recentProgress = $user->progress()
            ->where('date', '>=', $today->subDays(7))
            ->orderBy('date', 'desc')
            ->get();

        // Calculate average completion rate
        $avgCompletion = $recentProgress->avg('completion_percentage') ?? 0;

        $suggestions = [];

        // Generate suggestions based on performance
        if ($avgCompletion < 50) {
            $suggestions[] = [
                'type' => 'reduce_hours',
                'title' => 'Consider Reducing Daily Hours',
                'message' => 'Your completion rate is low. Try reducing your daily study hours to make tasks more manageable.',
                'icon' => 'clock'
            ];
        }

        if ($avgCompletion < 30) {
            $suggestions[] = [
                'type' => 'break_tasks',
                'title' => 'Break Tasks Into Smaller Parts',
                'message' => 'Your tasks seem overwhelming. Try splitting study sessions into 25-minute chunks.',
                'icon' => 'puzzle'
            ];
        }

        // Check for upcoming exams
        $urgentSubjects = $user->subjects()
            ->where('exam_date', '<=', $today->addDays(3))
            ->where('exam_date', '>=', $today)
            ->get();

        if ($urgentSubjects->isNotEmpty()) {
            $subjectNames = $urgentSubjects->pluck('name')->implode(', ');
            $suggestions[] = [
                'type' => 'urgent_exam',
                'title' => 'Urgent: Exams Coming Up!',
                'message' => "You have exams in the next 3 days: {$subjectNames}. Focus on these subjects!",
                'icon' => 'alert'
            ];
        }

        // Add motivational suggestions
        $motivationalQuotes = [
            'Keep going! Every study session brings you closer to your goals.',
            'Consistency is key. Small steps lead to big achievements.',
            'You\'re doing great! Stay focused and keep pushing forward.',
            'Progress, not perfection. Every effort counts!',
            'Your future self will thank you for studying today.',
        ];

        $suggestions[] = [
            'type' => 'motivation',
            'title' => 'Stay Motivated',
            'message' => $motivationalQuotes[array_rand($motivationalQuotes)],
            'icon' => 'heart'
        ];

        return view('suggestions', compact('suggestions', 'avgCompletion', 'recentProgress'));
    }

    /**
     * Get stress relief tips.
     */
    public function stressTips()
    {
        $tips = [
            [
                'title' => '4-7-8 Breathing',
                'description' => 'Inhale for 4 seconds, hold for 7, exhale for 8. Repeat 3 times.',
                'category' => 'breathing'
            ],
            [
                'title' => 'Box Breathing',
                'description' => 'Inhale, hold, exhale, hold - each for 4 seconds. Great for instant calm.',
                'category' => 'breathing'
            ],
            [
                'title' => 'Quick Stretch',
                'description' => 'Stand up, stretch your arms, roll your shoulders, and shake out your hands.',
                'category' => 'physical'
            ],
            [
                'title' => 'Mindful Break',
                'description' => 'Close your eyes and focus on your breath for 2 minutes. Clear your mind.',
                'category' => 'mindfulness'
            ],
            [
                'title' => 'Power Pose',
                'description' => 'Stand tall with hands on hips for 2 minutes to boost confidence.',
                'category' => 'physical'
            ],
            [
                'title' => 'Quick Walk',
                'description' => 'Take a 5-minute walk to refresh your mind and body.',
                'category' => 'physical'
            ],
        ];

        // motivational quotes reused from suggestions
        $motivationalQuotes = [
            'Keep going! Every study session brings you closer to your goals.',
            'Consistency is key. Small steps lead to big achievements.',
            'You\'re doing great! Stay focused and keep pushing forward.',
            'Progress, not perfection. Every effort counts!',
            'Your future self will thank you for studying today.',
        ];

        return view('stress-tips', compact('tips', 'motivationalQuotes'));
    }
}
