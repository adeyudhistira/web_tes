<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\RequestOptions;
use App\Http\Requests;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $url = env('API_BASE_URL') . "produk";
        $client = new Client();
        $data = []; // Initialize $data to an empty array

        try {
            $result = $client->get($url, [
                'verify' => false
            ]);

            $param1 = (string) $result->getBody();
            $data1 = json_decode($param1, true);
            $data = $data1;

        } catch (BadResponseException $e) {
            $response = json_decode($e->getResponse()->getBody(), true); // Pass 'true' for array
            $data = $response; // Set $data to the error response
        }

        return view('welcome', compact('data')); // Pass the $data variable to the view
    }

     public function detail($id)
    {
        $url = env('API_BASE_URL') . "produk/".$id;
        $client = new Client();
        $data = []; // Initialize $data to an empty array

        try {
            $result = $client->get($url, [
                'verify' => false
            ]);

            $param1 = (string) $result->getBody();
            $data1 = json_decode($param1, true);
            $data1['harga_formatted'] = "Rp." . number_format($data1['harga'], 0, ',', '.');
            $data = $data1;

        } catch (BadResponseException $e) {
            $response = json_decode($e->getResponse()->getBody(), true); // Pass 'true' for array
            $data = $response; // Set $data to the error response
        }
        return json_encode(["data"=>$data]);
    }


}
