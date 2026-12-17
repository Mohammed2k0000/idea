<?php

namespace App\Http\Controllers;
use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Storage;

class IdeaImagaController extends Controller
{
    public function deleteImage($id)
    {
        $idea = Idea::findOrFail($id);
        Gate::authorize('workWith', $idea);
        Storage::disk('public')->delete($idea->image_path);
        $idea->update(['image_path' => null]);
        return redirect()->back()->with('success', 'Image deleted successfully.');
    }
}
