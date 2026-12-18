<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Promotion;
use App\Models\PushSubscriber;
use App\Notifications\CinemaNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use NotificationChannels\WebPush\PushSubscription;

class NotificationController extends Controller
{
    public function pushSubscription(Request $request){
        logger('test');
        $data = $request->validate([
            'endpoint' => 'required|string|max:2048',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        // Endpoint အရ Subscription ရှိပြီးသားလား စစ်မယ်
        $existing = PushSubscription::findByEndpoint(
            $data['endpoint']
        );

        // ရှိပြီးသား Subscriber ကို ပြန်သုံးမယ်
        $subscriber = $existing?->subscribable;

        // မရှိသေးရင် Subscriber အသစ် ဖန်တီးမယ်
        if (!$subscriber instanceof PushSubscriber) {
            $subscriber = PushSubscriber::create();
        }

        // Subscription Save / Update လုပ်မယ်
        $subscriber->updatePushSubscription(
            $data['endpoint'],
            $data['keys']['p256dh'],
            $data['keys']['auth']
        );

        return response()->json([
            'success' => true,
            'message' => 'Notifications enabled successfully!'
        ]);
    }

    public function notificationPage(){
        $ttl=Carbon::now()->addDay();
        $movie=Cache::remember('movie_active',$ttl, function () {
            return Movie::where('active',1)->orderBy('created_at','desc')->get();
        });
        $promotion=Cache::remember('promotion_active', now()->addMinutes(10), function () {
            return Promotion::where('active',1)->get();
        });
        return view('main.admin.notification.index',compact('movie','promotion'));
    }

    public function sendNotification(Request $request){
        $data=[
            'title'=>$request->title,
            'message'=>$request->description,
            'link'=>'/'
        ];
        if ($request->movie) {
            $movie=Cache::remember("movie{$request->movie}", now()->addMonth(), function () use($request) {
                return Movie::select('movies.*','genres.name as genre_name')
                        ->leftJoin('genres','movies.main_genre','genres.id')
                        ->where('movies.id',$request->movie)
                        ->first();
            });
            $data['link']="/movie/$request->movie";
        }else if($request->promotion){
            $promotion=Cache::remember("promotion{$request->promotion}",now()->addMinutes(30), function () use($request) {
                return Promotion::select('promotions.*','cinemas.name as cinema_name','halls.name as hall_name',
                                'movies.name as movie_name')
                                ->leftJoin('cinemas','promotions.cinema_id','cinemas.id')
                                ->leftJoin('halls','promotions.hall_id','halls.id')
                                ->leftJoin('movies','promotions.movie_id','movies.id')
                                ->where('promotions.id',$request->promotion)
                                ->first();
            });
            $data['link']="/promotion/customer/$request->promotion";
        }
        PushSubscriber::all()->each(function ($subscriber) use ($data) {
            $subscriber->notify(
                new CinemaNotification(
                    $data['title'],
                    $data['message'],
                    $data['link']
                )
            );
        });
        return back()->with(['success'=>'Notification create successful.']);
    }
}