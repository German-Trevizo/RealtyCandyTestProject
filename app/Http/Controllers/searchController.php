<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Validator;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use App\Models\User;

use function Laravel\Prompts\search;

class searchController extends Controller
{

    public function index(): View
    {
        return view('landing');
    }

    public function autocomplete(Request $request): JsonResponse
    {

        $data = Http::withHeaders([
            'Authorization' => config('services.parcl_labs.key'),
            'Accept' => 'application/json',
        ])->get("https://api.parcllabs.com/v1/search/markets?query=" .  $request->get('search'));


        $data = $data->json();

        $names = collect($data['items'] ?? [])->map(fn($i) => [
            'label' => $i['name'],
            'value' => $i['parcl_id'],
        ])->values();



        return response()->json($names);
    }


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

            $response = Http::withHeaders([
                'Authorization' => config('services.parcl_labs.key'),
                'Accept' => 'application/json',
            ])->get("https://api.parcllabs.com/v1/search/markets?query=" . $peticion);


            $markets = $response->json();

            return view('search')->with('consulta', $markets);
        }
    }

    public function detail($id, $name)
    {
      //  $response1 = Http::withHeaders([
      //      'Authorization' => config('services.parcl_labs.key'),
      //      'Accept' => 'application/json',
      //  ])->get("https://api.parcllabs.com/v1/for_sale_market_metrics/$id/for_sale_inventory_price_changes");

      //  $inventori = $response1->json();

        $response2 = Http::withHeaders([
            'Authorization' => config('services.parcl_labs.key'),
            'Accept' => 'application/json',
        ])->get("https://api.parcllabs.com/v1/market_metrics/$id/housing_event_prices");

        $prices = $response2->json();

         $response3 = Http::withHeaders([
            'Authorization' => config('services.parcl_labs.key'),
            'Accept' => 'application/json',
        ])->get("https://api.parcllabs.com/v1/for_sale_market_metrics/$id/for_sale_inventory");

        $sales = $response3->json();



        return view('detailMarket', [
        //'inventario' => $inventori,
           'ventas' => $sales,
           'nombre' => $name,
            'marketLabel' => $id,
            'precios' => $prices
        ]);
    }





    public function detailporsifalla(Request $request)
    {
        $id = $request->id;


        $response = Http::withHeaders([
            'Authorization' => config('services.parcl_labs.key'),
            'Accept' => 'application/json',
        ])->get("https://api.parcllabs.com/v1/market_metrics/$id/housing_stock");

        $details = $response->json();


        return view('detailMarket')->with('consulta', $details);
    }
}

//Housing Event Prices
//get
//https://api.parcllabs.com/v1/market_metrics/{parcl_id}/housing_event_prices
//Housing Event Counts
//get
//https://api.parcllabs.com/v1/market_metrics/{parcl_id}/housing_event_counts
//Housing Event Property Attributes
//get
//https://api.parcllabs.com/v1/market_metrics/{parcl_id}/housing_event_property_attributes
//Housing Stock
//get
//https://api.parcllabs.com/v1/market_metrics/{parcl_id}/housing_stock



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