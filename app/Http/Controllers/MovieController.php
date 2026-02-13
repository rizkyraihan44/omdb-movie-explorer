<?php

namespace App\Http\Controllers;

use App\Favorite;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $apiKey = env('API_KEY');

        $search = $request->get('s');
        $page   = $request->get('page', 1);

        if ($search) {

            $url = "https://www.omdbapi.com/?apikey={$apiKey}&s="
                . urlencode($search)
                . "&page={$page}";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($ch);
            curl_close($ch);

            return response($response)->header('Content-Type', 'application/json');
        }

        return view('movies.index');
    }

    public function detail($id)
    {
        $apiKey = env('API_KEY');

        $url = "https://www.omdbapi.com/?apikey={$apiKey}&i={$id}&plot=full";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        $movie = json_decode($response);

        $isFavorite = Favorite::where('imdb_id', $id)->exists();

        return view('movies.detail', compact('movie', 'isFavorite'));
    }
}
