<?php

namespace App\Actions;

use App\Models\User;
use App\Models\Idea;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpdateIdea
{
    public function handle(array $attributes, User $user, Idea $idea)
    {
        /** @var User $user */
        $user ??= Auth::user();
        $data = collect($attributes)->only(['title', 'description', 'status', 'links'])->toArray();

        if ($attributes['image'] ?? false) {
            $data['image_path'] = $attributes['image']->store('ideas-images', 'public');
        }
        DB::transaction(function () use ($data, $attributes, $idea) {
            $idea->update($data);

            $stepIds = [];

            foreach ($attributes['steps'] ?? [] as $step) {

                // إذا كانت الخطوة موجودة مسبقاً
                if (!empty($step['id'])) {

                    $existingStep = $idea->steps()->find($step['id']);

                    if ($existingStep) {

                        $existingStep->update([
                            'description' => $step['description'],
                            'completed'   => $step['completed'],
                        ]);

                        $stepIds[] = $existingStep->id;
                    }
                } else {

                    // إنشاء خطوة جديدة
                    $newStep = $idea->steps()->create([
                        'description' => $step['description'],
                        'completed'   => $step['completed'],
                    ]);

                    $stepIds[] = $newStep->id;
                }
            }

            // حذف الخطوات التي حذفها المستخدم من الـ Modal
            $idea->steps()
                ->whereNotIn('id', $stepIds)
                ->delete();
        });
    }
}
