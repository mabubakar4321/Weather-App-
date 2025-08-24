<?php

namespace App\Http\Controllers;

use Http;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function index()
    {
        return view('weather');
    }
    public function getWeather(Request $request){

        $city=$request->input('city');
        $apikey=env('OPENWEATHER_API_KEY');

        $response=Http::withOptions(['verify' => false])->get('https://api.openweathermap.org/data/2.5/weather',[
        'q'=>$city,
        'appid'=> $apikey,
        'units'=>'metric'
        ]);

        if($response->successful()){
            $data=$response->json();
            return view('weather',['weather'=>$data]);
        }else{
            return view('weather',['error'=>'some error in the code']);
        }
    }
}
