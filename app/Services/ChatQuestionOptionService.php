<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChatQuestionOptionService
{
    public function questions(string $audience = 'player'): Collection
    {
        if (!Schema::hasTable('chat_questions')) {
            return collect();
        }

        $query = DB::table('chat_questions')
            ->select(['id', 'question', 'sort_order'])
            ->orderBy('sort_order')
            ->orderBy('id');

        if (Schema::hasColumn('chat_questions', 'image_path')) {
            $query->addSelect('image_path');
        }

        if (Schema::hasColumn('chat_questions', 'show_as_quick')) {
            $query->addSelect('show_as_quick');
        }

        if (Schema::hasColumn('chat_questions', 'display_scope')) {
            $query->whereIn('display_scope', ['both', $audience]);
            $query->addSelect('display_scope');
        }

        return $query->get()->map(function ($question) {
            return $this->format($question, 'chat_question');
        });
    }

    /**
     * Return all items that can be used as compact quick badges.
     *
     * Chat questions are included here as well as standalone quick questions,
     * so one question can be used in both the player and admin interfaces.
     */
    public function quickQuestions(bool $includeInactive = false, string $audience = 'all'): Collection
    {
        $items = collect();

        if (Schema::hasTable('chat_questions')) {
            $query = DB::table('chat_questions')
                ->select(['id', 'question', 'sort_order'])
                ->orderBy('sort_order')
                ->orderBy('id');

            if (Schema::hasColumn('chat_questions', 'image_path')) {
                $query->addSelect('image_path');
            }

            if (Schema::hasColumn('chat_questions', 'show_as_quick')) {
                $query->addSelect('show_as_quick');
            }

            if (Schema::hasColumn('chat_questions', 'display_scope')) {
                $query->addSelect('display_scope');
            }

            if ($audience !== 'all' && Schema::hasColumn('chat_questions', 'display_scope')) {
                $query->whereIn('display_scope', ['both', $audience]);
            }

            $items = $query->get()->map(function ($question) {
                return $this->format($question, 'chat_question');
            });
        }

        if (Schema::hasTable('chat_quick_questions')) {
            $query = DB::table('chat_quick_questions')
                ->select(['id', 'question', 'sort_order'])
                ->orderBy('sort_order')
                ->orderBy('id');

            if (!$includeInactive) {
                $query->where('is_active', true);
            }

            if ($audience !== 'all' && Schema::hasColumn('chat_quick_questions', 'display_scope')) {
                $query->whereIn('display_scope', ['both', $audience]);
            }

            if (Schema::hasColumn('chat_quick_questions', 'image_path')) {
                $query->addSelect('image_path');
            }

            if (Schema::hasColumn('chat_quick_questions', 'is_active')) {
                $query->addSelect('is_active');
            }

            if (Schema::hasColumn('chat_quick_questions', 'display_scope')) {
                $query->addSelect('display_scope');
            }

            $items = $items->concat($query->get()->map(function ($question) {
                return $this->format($question, 'quick_question');
            }));
        }

        $items = $items
            ->sortBy(function ($item) {
                return sprintf(
                    '%010d-%d-%010d',
                    (int) $item->sort_order,
                    (int) $item->source_priority,
                    (int) $item->id
                );
            })
            ->values();

        if (!$includeInactive) {
            $items = $items->unique(function ($item) {
                return mb_strtolower(trim((string) $item->question));
            })->values();
        }

        return $items;
    }

    private function format($question, string $source): object
    {
        $imagePath = trim((string) ($question->image_path ?? ''));

        return (object) [
            'id' => (int) $question->id,
            'question' => trim((string) $question->question),
            // This asset is attached to the player's automatic reply. Keep it
            // separate from the question/tag display fields.
            'reply_image_url' => $imagePath !== '' ? asset('public/' . ltrim($imagePath, '/')) : null,
            'sort_order' => (int) ($question->sort_order ?? 0),
            'source' => $source,
            'source_priority' => $source === 'chat_question' ? 0 : 1,
            'chat_question_id' => $source === 'chat_question' ? (int) $question->id : null,
            'is_active' => $source === 'quick_question'
                ? (bool) ($question->is_active ?? true)
                : true,
            'show_as_quick' => true,
            'display_scope' => in_array(($question->display_scope ?? 'both'), ['player', 'admin', 'both'], true)
                ? $question->display_scope
                : 'both',
        ];
    }
}
