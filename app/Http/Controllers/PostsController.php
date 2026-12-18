<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Make request to the Web Service JSON with Get Request.
     *
     * @return view(HTML)
     */
    public function getRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/public/posts';
        $headers = ['Accept: application/json'];

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Execute
        $result = curl_exec($ch);
        $error = curl_error($ch);
        // Closing
        curl_close($ch);

        // parse json response from request to be php object
        $response = json_decode($result, true);

        // daftar post ada di key "data"
        $posts = isset($response['data']) ? $response['data'] : [];

        return view('posts/getRequestJson', ['results' => $posts, 'error' => $error]);
    }

    /**
     * Make request to the Web Service JSON with Post Request.
     *
     * @return view(HTML)
     */
    public function postRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            // token editor dari file .env milik client
            'Authorization: Bearer ' . env('SERVICE_API_TOKEN'),
        ];
        $data = array(
            "title" => "Ini adalah Title",
            "content" => "Ini adalah Content",
            "status" => "published",
        );

        // convert to JSON string
        // this because we use content-type application/json with raw body
        // if you use Post Data, dont convert to JSON string
        $dataJSON = json_encode($data);

        // Initiate curl
        $ch = curl_init();
        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        // Set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // Set post data
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);
        // Execute
        $result = curl_exec($ch);
        $error = curl_error($ch);
        // Closing
        curl_close($ch);

        // parse json response from request to be php object
        $response = json_decode($result, true);

        return view('posts/postRequestJson', ['result' => $response, 'error' => $error]);
    }
}