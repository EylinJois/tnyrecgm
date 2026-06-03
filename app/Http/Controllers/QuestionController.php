<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Category;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Question::with('category');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $questions = $query
            ->orderBy('date', 'desc')
            ->get();

        $groupedQuestions = $questions->groupBy(function ($question) {
            return $question->category->name;
        });

        $categories = Category::orderBy('name')->get();

        return view('questions.index', compact(
            'groupedQuestions',
            'categories'
        ));
    }

    public function searchSuggestions(Request $request)
    {
        $search = $request->get('search');

        $questions = Question::where('judul', 'like', "%{$search}%")
            ->select('id', 'judul')
            ->limit(5)
            ->get();

        return response()->json($questions);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        $category = Category::find($question->category_id);
        return view('questions.show', compact('question', 'category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
