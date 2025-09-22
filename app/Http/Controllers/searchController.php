<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Validator;



class searchController extends Controller
{
    public function market(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'lsearch' => 'required'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('Error', 'Favor de ingresar un mercado para buscar');
        } else {

            $peticion = $request->lsearch;

            // $response = Http::withHeaders([
            //     'Authorization' => 'otjGyl6STqdTaE4eO1YRajwdMZHHzw_gmZkAGPXaEzA',
            //     'Accept' => 'application/json',
            // ])->get('https://api.parcllabs.com/v1/market_metrics/2887280/housing_event_prices?property_type=SINGLE_FAMILY&limit=3');


            // $response = Http::withHeaders([
            //     'Authorization' => 'otjGyl6STqdTaE4eO1YRajwdMZHHzw_gmZkAGPXaEzA',
            //     'Accept' => 'application/json',
            // ])->get('https://api.parcllabs.com/v1/market_metrics/2887280/housing_event_prices?property_type=SINGLE_FAMILY&limit=3');

            $response = Http::withHeaders([
                'Authorization' => config('services.parcl_labs.key'),
                'Accept' => 'application/json',
            ])->get("https://api.parcllabs.com/v1/search/markets?query=" . $peticion);

                        
            $markets = $response->json();

            $list = data_get($markets, 'data', $markets);     // muchas APIs meten la lista en "data"

            $items = collect($list)
                ->filter(fn($r) => is_array($r))     // quita enteros/strings/nulos
                ->values();                           // reindexa 0..n

            return view('search', ['items' => $items])->with('consulta', $markets);
           // return view('search')->with('consulta', $markets);
        }
    }

    public function detail(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'lsearch' => 'required'
        ]);

        if ($validator->fails()) {
            return back()
                ->with('Error', 'Favor de ingresar un mercado para buscar');
        } else {

            $peticion = $request->lsearch;
            $response = Http::withHeaders([
                'Authorization' => config('services.parcl_labs.key'),
                'Accept' => 'application/json',
            ])->get("https://api.parcllabs.com/v1/search/markets?query=" . $peticion);

            $markets = $response->json();


            return view('search')->with('consulta', $markets);
        }
    }

    public function index(Request $request)
    {
        $productosConRam16GBAnidada = Producto::where('atributos->especificaciones->ram', '16 GB')->get();
        $peticion = $request->lsearch;
        dd("Hola desde el controlador");
    }
}


//"parcl_id" => 2900078
 //     "country" => "USA"
 //     "geoid" => "31080"
  //    "state_fips_code" => "06"
  //    "name" => "Los Angeles-Long Beach-Anaheim, Ca"
  //    "state_abbreviation" => "CA"
  //    "region" => "PACIFIC"
  //    "location_type" => "CBSA"
  //    "total_population" => 13111917
 //     "median_income" => 89105
  //    "parcl_exchange_market" => 0
 //     "pricefeed_market" => 1
  //    "case_shiller_10_market" => 1
  //    "case_shiller_20_market" => 1