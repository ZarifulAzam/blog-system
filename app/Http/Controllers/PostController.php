<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PostController extends Controller
{
    // ✅ Show all posts with search + filter
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');
        $tag = $request->input('tag');

        $posts = Post::with(['user', 'category', 'tags'])
            ->when($search, function ($query, string $search) {
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('title', 'like', '%'.$search.'%')
                        ->orWhere('content', 'like', '%'.$search.'%');
                });
            })
            // ✅ Filter by category slug
            ->when($category, function ($query) use ($category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
            // ✅ Filter by tag slug
            // whereHas checks if post HAS this tag
            ->when($tag, function ($query) use ($tag) {
                $query->whereHas('tags', function ($q) use ($tag) {
                    $q->where('slug', $tag);
                });
            })
            ->latest()
            ->get()
            ->map(function ($post) {
                $post->human_date = $post->created_at->diffForHumans();

                return $post;
            });

        return Inertia::render('Posts/Index', [
            'posts' => $posts,
            'search' => $search,
            'categories' => Category::all(),
            'tags' => Tag::all(),
            'filters' => [
                'category' => $category,
                'tag' => $tag,
            ],
        ]);
    }

    // ✅ Show create post form
    public function create()
    {
        return Inertia::render('Posts/Create', [
            // ✅ Pass all categories and tags to form
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

    // ✅ Store new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'category_id' => ['nullable', 'exists:categories,id'],
            // ✅ tags is array, each item must exist in tags table
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        }

        $post = Post::create([
            'user_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        // ✅ sync() attaches tags to post in pivot table
        // sync() also removes old tags not in new list!
        if ($request->tags) {
            $post->tags()->sync($request->tags);
        }

        return to_route('posts.index')->with('success', 'Post created successfully!');
    }

    // ✅ Show single post
    public function show(Post $post)
{
    // ✅ Get previous URL, fallback to index
    $backUrl = url()->previous(route('posts.index'));

    return inertia('Posts/Show', [
        'post'    => $post->load(['user', 'tags', 'category']),
        'backUrl' => $backUrl,
    ]);
}

    // ✅ Show edit post form
    public function edit(Post $post)
{
    // ✅ Get previous URL, fallback to index
    $backUrl = url()->previous(route('posts.index'));

    return inertia('Posts/Edit', [
        'post'       => $post->load(['tags', 'category']),
        'categories' => Category::all(),
        'tags'       => Tag::all(),
        'backUrl'    => $backUrl,
    ]);
}

    // ✅ Update post
    public function update(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $imagePath = $post->image;

        if ($request->input('remove_image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
        }

        $post->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        // ✅ sync() updates tags
        // if tags empty sync with empty array to remove all
        $post->tags()->sync($request->tags ?? []);

        return to_route('posts.index')->with('success', 'Post updated successfully!');
    }

    // ✅ Delete post
    public function destroy(Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            abort(403);
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        // ✅ detach() removes all tag connections before delete
        $post->tags()->detach();
        $post->delete();

        return to_route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
