<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudySessionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $period = $request->input('period', 'week');
        $subjectId = $request->input('subject');

        $query = $user->studySessions()
            ->whereNotNull('ended_at')
            ->with('subject:id,name,color');

        // Period filter
        match ($period) {
            'today' => $query->whereDate('started_at', today()),
            'week' => $query->where('started_at', '>=', now()->startOfWeek()),
            'month' => $query->where('started_at', '>=', now()->startOfMonth()),
            default => null, // 'all' — no filter
        };

        // Subject filter
        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }

        $totalMinutes = (clone $query)->sum('duration_minutes');
        $sessions = $query->latest('started_at')->paginate(20)->withQueryString();
        $subjects = $user->subjects()->orderBy('name')->get();

        return view('study-sessions.index', compact('sessions', 'subjects', 'totalMinutes', 'period', 'subjectId'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'started_at' => ['required', 'date'],
        ]);

        $user = $request->user();
        if (!$user->subjects()->where('id', $validated['subject_id'])->exists()) {
            return response()->json(['message' => '해당 과목에 접근할 수 없습니다.'], 403);
        }

        $session = $user->studySessions()->create([
            'subject_id' => $validated['subject_id'],
            'started_at' => $validated['started_at'],
            'ended_at' => null,
            'duration_minutes' => 0,
        ]);

        return response()->json([
            'message' => '학습 세션이 시작되었습니다.',
            'session' => $session,
        ], 201);
    }

    public function update(Request $request, StudySession $studySession): JsonResponse
    {
        if ($studySession->user_id !== $request->user()->id) {
            return response()->json(['message' => '권한이 없습니다.'], 403);
        }

        $validated = $request->validate([
            'ended_at' => ['required', 'date'],
        ]);

        $startedAt = Carbon::parse($studySession->started_at);
        $endedAt = Carbon::parse($validated['ended_at']);
        $durationMinutes = max(1, (int) round($startedAt->diffInSeconds($endedAt) / 60));

        $studySession->update([
            'ended_at' => $validated['ended_at'],
            'duration_minutes' => $durationMinutes,
        ]);

        return response()->json([
            'message' => '학습 세션이 저장되었습니다. (' . $durationMinutes . '분)',
            'session' => $studySession->fresh(),
        ]);
    }

    public function destroyApi(Request $request, StudySession $studySession): JsonResponse
    {
        if ($studySession->user_id !== $request->user()->id) {
            return response()->json(['message' => '권한이 없습니다.'], 403);
        }

        $studySession->delete();

        return response()->json([
            'message' => '학습 세션이 삭제되었습니다.',
        ]);
    }

    public function destroy(Request $request, StudySession $studySession)
    {
        if ($studySession->user_id !== $request->user()->id) {
            abort(403);
        }

        $studySession->delete();

        return redirect()->route('study-sessions.index', $request->only(['period', 'subject']))
            ->with('success', '학습 기록이 삭제되었습니다.');
    }
}
