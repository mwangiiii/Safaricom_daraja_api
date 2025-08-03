<?php

//we have ther relevant secret key and  secret and weshall put them here.
$consumer_key='qkio1BGGYAXTu2JOfm7XSXNruoZsrqEW';
$consumer_secret='osGQ364R49cXKeOYSpaOnT++rHs='

//we are to use this to generate an access token
$access_token_url= "https://cybqa.pesapal.com/pesapalv3/api/Auth/RequestToken";

//we have to get authenticated so that we can access other daraja api's and 
//that is why we need this access token from the authentication api in daraja


//we should be sending a POST request to the access token url with a username
//which is the consumer key  and a pasword="consmer secret" 
//the two are ussually joined together to create an encoded message that will be sent to therserver a
//using base64



//we now have to convert the credentials  to a bse64_encoding
$credentials=base64_encode($consumer_key.":".$consumer_secret);

$headers = [
    "Authorization: Basic $credentials"
];

//use a curl request to send a GET Request since we want to get an access token
$ch=curl_init();
curl_setopt($ch, CURLOPT_URL,  $access_token_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


$response=curl_exec($ch);
curl_close($ch);

//decode the json response. 
$data = json_decode($response);

echo "Access token: " .$data->access_token;

?>