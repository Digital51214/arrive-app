<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Journal;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ArriveController extends Controller
{
 public function register(Request $request)
{
    $user = new User();
    $user->name = $request->name; 
    $user->first_name = $request->name; 
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->save();

    return response()->json([
        "status" => "success",
        "message" => "User registered successfully",
        "user" => $user
    ]);
}

    // 2. Login API
    public function login(Request $request): JsonResponse 
    {
        $user = User::where('email', $request->input('email'))->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return response()->json(["status" => "error", "message" => "Invalid credentials"], 401);
        }

        return response()->json([
            "status" => "success",
            "message" => "Login successful!",
            "user_id" => $user->id,
            "user_name" => $user->name
        ]);
    }

    
public function save_journal(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'title' => 'required',
        'content' => 'required'
    ]);

    $journal = new Journal(); 
    $journal->user_id = $request->user_id;
    $journal->title = $request->title;
    $journal->mood = $request->mood ?? '😊';
    $journal->category = 'journal';
    $journal->save();

    return response()->json([
        "status" => "success",
        "message" => "Journal saved successfully",
        "data" => $journal
    ]);
}
 public function save_advanced_mood(Request $request): JsonResponse 
{
    $mood = new Journal();
    $mood->user_id = $request->input('user_id');
    $mood->mood_rate = $request->input('mood_rate'); 
    $mood->color_code = $request->input('color_code'); 
    $mood->mood = $request->input('mood_type'); 
    $mood->category = 'mood';
    $mood->save();

    return response()->json([
        "status" => "success", 
        "message" => "Mood flow completed!",
        "mood_id" => $mood->id 
    ]);
}

public function save_mood(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'mood' => 'required' 
    ]);
    \DB::table('moods')->insert([
        'user_id' => $request->user_id,
        'mood_value' => $request->mood,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return response()->json([
        "status" => "success",
        "message" => "Mood saved successfully"
    ]);
}

   public function save_detailed_entry(Request $request): JsonResponse 
{
    $journal = new Journal();
    $journal->user_id = $request->input('user_id');
    $journal->title = $request->input('day_name'); 
    $journal->tags = json_encode($request->input('tags')); 
    $journal->difficulties = $request->input('difficulties'); 
    $journal->category = 'journal';

    if ($request->hasFile('images')) {
        $paths = [];
        foreach ($request->file('images') as $image) {
            $paths[] = $image->store('journal_photos', 'public');
        }
        $journal->images = json_encode($paths);
    }

    $journal->save();

    return response()->json([
        "status" => "success", 
        "message" => "Your entry is saved!" 
    ]);
}

public function save_detailed_journal(Request $request)
{
    $journalId = \DB::table('journals')->insertGetId([
        'user_id' => $request->user_id,
        'title' => $request->title, 
        'content' => $request->Content,
        'mood' => $request->mood,
        'tags' => json_encode($request->tags),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return response()->json(["status" => "success", "id" => $journalId]);
}

    public function get_tags(Request $request): JsonResponse 
    {
        $tags = ['Happy', 'Party', 'Walking', 'Sad', 'Excited', 'Relaxed', 'Focused'];
        return response()->json(["status" => "success", "tags" => $tags]);
    }

    public function get_home_data(Request $request): JsonResponse 
    {
        $user_id = $request->input('user_id');
        $user = User::find($user_id);
        $history = Journal::where('user_id', $user_id)
            ->where('category', 'journal')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($entry) {
                $images = json_decode($entry->images);
                $entry->image_urls = $images ? array_map(fn($path) => asset('storage/' . $path), $images) : [];
                $entry->tags = json_decode($entry->tags);
                return $entry;
            });

        $latest_mood = Journal::where('user_id', $user_id)
            ->where('category', 'mood')
            ->latest()
            ->first();

        return response()->json([
            "status" => "success",
            "data" => [
                "user_name" => $user ? $user->name : "User",
                "current_mood" => $latest_mood ? $latest_mood->mood : "Neutral",
                "mood_rate" => $latest_mood ? $latest_mood->mood_rate : null,
                "history" => $history,
                "recommendations" => [
                    ["title" => "Focus", "subtitle" => "Daily tack", "time" => "5-7 min"],
                    ["title" => "Happiness", "subtitle" => "Daily tack", "time" => "5-7 min"]
                ]
            ]
        ]);
    }

    public function get_mood_colors(): JsonResponse 
{
    $colors = [
        ["id" => 1, "color_code" => "#B2D8D8"], 
        ["id" => 2, "color_code" => "#FFD966"], 
        ["id" => 3, "color_code" => "#FFA07A"], 
        ["id" => 4, "color_code" => "#AED6F1"],
        ["id" => 5, "color_code" => "#C3F0C3"], 
        ["id" => 6, "color_code" => "#E67E22"], 
        ["id" => 7, "color_code" => "#D2B4DE"], 
        ["id" => 8, "color_code" => "#3498DB"] 
    ];

    return response()->json([
        "status" => "success",
        "colors" => ["#B2D8D8", "#FFD966", "#FFA07A", "#AED6F1", "#C3F0C3", "#E67E22"]
    ]);

    
}

public function get_mood_analytics(Request $request): JsonResponse 
{
    $user_id = $request->input('user_id');

    $total_entries = Journal::where('user_id', $user_id)->where('category', 'journal')->count();
    $often_mood = Journal::where('user_id', $user_id)->where('category', 'mood')
                         ->select('mood', \DB::raw('count(*) as total'))
                         ->groupBy('mood')->orderBy('total', 'desc')->first();

    return response()->json([
        "status" => "success",
        "analytics" => [
            "current_streak" => "1 day",
            "longest_streak" => "7 day",
            "total_entries" => $total_entries . " day",
            "often_mood" => $often_mood ? $often_mood->mood : "Neutral",
            "mood_flow_graph" => [
                ["date" => "10/1", "mood" => "happy"],
                ["date" => "10/6", "mood" => "neutral"],
            ]
        ]
    ]);
}
public function get_user_stats(Request $request): JsonResponse 
{
        return response()->json([
        "status" => "success",
        "stats" => [
            "week_streak" => 4,
            "days_active" => 22,
            "lessons_completed" => 36,
            "quizzes_taken" => 18,
            "minutes_spent" => 231
        ],
        "weekly_calendar" => [
            ["day" => "M", "status" => "completed"],
            ["day" => "T", "status" => "completed"],
            ["day" => "W", "date" => "01", "status" => "pending"],
        ]
    ]);
}
   public function get_home_page(Request $request): JsonResponse 
{
    $user_id = $request->input('user_id');
    $latest_journal = Journal::where('user_id', $user_id)->where('category', 'journal')->latest()->first();

    return response()->json([
        "status" => "success",
        "data" => [
            "greeting" => "Hi, Anna!",
            "latest_entry" => [
                "title" => $latest_journal->title ?? "No entry",
                "preview" => \Str::limit($latest_journal->content, 60),
                "mood" => $latest_journal->mood ?? "😊"
            ],
            "recommendations" => [
                ["title" => "Focus", "time" => "5-7 min"],
                ["title" => "Happiness", "time" => "5-7 min"]
            ],
            "lifehacks" => [
                "title" => "Take care of yourself during pregnancy",
                "time" => "4 hours ago"
            ]
        ]
    ]);
} 

public function get_inspiration_feed(Request $request): JsonResponse 
{
    $categories = ['Mindfulness', 'Motivation', 'Self-Care', 'Creative'];
    $top_stories = \DB::table('articles')->limit(5)->get();

    return response()->json([
        "status" => "success",
        "categories" => $categories,
        "top_stories" => $top_stories
    ]);
}

public function get_community_feed(): JsonResponse 
{
    $feed = \DB::table('community_posts')
        ->join('users', 'community_posts.user_id', '=', 'users.id')
        ->select('users.name', 'community_posts.*')
        ->whereNull('parent_id') 
        ->get();

    return response()->json([
        "status" => "success",
        "feed" => $feed
    ]);
}

public function get_article_details(Request $request): JsonResponse 
{
    $article = \DB::table('articles')->where('id', $request->input('id'))->first();

    return response()->json([
        "status" => "success",
        "article" => $article 
    ]);
}


public function toggle_bookmark(Request $request): JsonResponse 
{
    return response()->json(["status" => "success", "message" => "Article saved to bookshelf"]);
}

public function get_therapy_data(Request $request): JsonResponse 
{
    $categories = ['Anxiety', 'Trauma', 'Mental', 'CBT', 'Phobia'];
    
    $doctors = \DB::table('doctors')->get();

    return response()->json([
        "status" => "success",
        "categories" => $categories,
        "doctors" => $doctors
    ]);
}

public function search_doctors(Request $request): JsonResponse 
{
    $search = $request->input('query'); 
    
    $results = \DB::table('doctors')
                ->where('name', 'LIKE', "%{$search}%")
                ->orWhere('type', 'LIKE', "%{$search}%")
                ->get();

    return response()->json([
        "status" => "success",
        "results" => $results
    ]);
}

public function book_appointment(Request $request): JsonResponse 
{
    return response()->json([
        "status" => "success",
        "message" => "Appointment booked successfully with " . $request->input('doctor_name')
    ]);
}

public function get_doctor_profile(Request $request): JsonResponse 
{
    $doctor = \DB::table('doctors')->where('id', $request->input('doctor_id'))->first();
    
    $schedules = [
        "10:30am - 11:30am", "11:30am - 12:30pm", 
        "12:30pm - 1:30pm", "2:30am - 3:30pm",
        "3:30am - 4:30pm", "4:30am - 5:30pm"
    ];

    return response()->json([
        "status" => "success",
        "doctor" => $doctor,
        "experience" => "15yr",
        "treated" => "50+",
        "hourly_rate" => "$25.00",
        "available_slots" => $schedules
    ]);
}

public function get_chat_list(Request $request): JsonResponse 
{
    $chats = [
        ["name" => "David H. Brown", "type" => "Psychologists"],
        ["name" => "Robert Johnson", "type" => "Therapist"],
        ["name" => "Laura White", "type" => "Psychologists"],
        ["name" => "Jennifer Miller", "type" => "Psychologists"]
    ];

    return response()->json([
        "status" => "success",
        "chats" => $chats
    ]);
}

public function confirm_appointment(Request $request): JsonResponse 
{
    
    return response()->json([
        "status" => "success",
        "message" => "Your appointment is confirmed for " . $request->input('date')
    ]);
}
public function get_profile(Request $request) 
{
    $user = \DB::table('users')->where('id', $request->input('user_id'))->first();

    return response()->json([
        "status" => "success",
        "user" => $user 
    ]);
}


public function update_profile(Request $request): JsonResponse 
{
    \DB::table('users')->where('id', $request->user_id)->update([
        'first_name' => $request->name,
        'phone_number' => $request->phone, 
        'age' => $request->age
    ]);
    return response()->json(["status" => "success", "message" => "Profile updated"]);
}

public function update_settings(Request $request): JsonResponse 
{
    \DB::table('users')->where('id', $request->user_id)->update([
        'language' => $request->language, //
        'postpartum_mode' => $request->postpartum_mode //
    ]);
    return response()->json(["status" => "success", "message" => "Settings updated"]);
}

public function get_faqs(): JsonResponse 
{
    $faqs = [
        ["question" => "What is Arrive?", "answer" => "Lorem ipsum dolor sit amet..."],
        ["question" => "Is the Arrive App free?", "answer" => "Yes, with premium features."]
    ];
    return response()->json(["status" => "success", "faqs" => $faqs]);
}
public function logout(Request $request): JsonResponse 
{
  
    return response()->json([
        "status" => "success",
        "message" => "Logged out successfully"
    ]);
}
public function get_contact_links(): JsonResponse 
{
    return response()->json([
        "status" => "success",
        "data" => [
            "instagram" => "https://instagram.com/arrive",
            "facebook" => "https://facebook.com/arrive",
            "twitter" => "https://twitter.com/arrive",
            "website" => "https://www.arriveapp.com"
        ]
    ]);
}
}