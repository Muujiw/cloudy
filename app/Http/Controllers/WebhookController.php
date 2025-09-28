<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Product;
use Stripe\Stripe;

class WebhookController extends Controller
{
    public function handlewebhook() {

        require base_path('vendor/autoload.php');

// The library needs to be configured with your account's secret key.
// Ensure the key is kept out of any version control system you might be using.
$stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

// This is your Stripe CLI webhook secret for testing your endpoint locally.
$endpoint_secret = env('WEBHOOK_SECRET');

$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
$event = null;

try {
  $event = \Stripe\Webhook::constructEvent(
    $payload, $sig_header, $endpoint_secret
  );
} catch(\UnexpectedValueException $e) {
  // Invalid payload
  http_response_code(400);
  exit();
} catch(\Stripe\Exception\SignatureVerificationException $e) {
  // Invalid signature
  http_response_code(400);
  exit();
}

// Handle the event
switch ($event->type) {
  case 'customer.subscription.updated':
    Stripe::setApiKey(env('STRIPE_SECRET'));


    $paymentIntent = $event->data->object;
    if ($paymentIntent->canceled_at != null) {
        $user = \App\Models\User::where('stripe_id', $paymentIntent->customer)->first();
        $user->max_storage = 100000000;
        $user->save();
        $user->subscription('default')->delete();
        if ($user->used_storage > $user->max_storage) {
          $user->warned_at = now();
          $user->save();
          $user->notify(new \App\Notifications\OverStorage($user));
      }
        
        return 'ok';
    }
    $user = \App\Models\User::where('stripe_id', $paymentIntent->customer)->first();
    $product = $paymentIntent->items->data[0]->plan->product;
    $retrievemeta = Product::retrieve($product);

    $newstorage = $retrievemeta->metadata->newstorage;

    if ($newstorage == null) {
        $newstorage = 100000000;
    }

    $user->max_storage = $newstorage;
    $user->subscription = $retrievemeta->name;
    $user->save();
    if ($user->used_storage > $user->max_storage) {
      $user->warned_at = now();
      $user->save();
      $user->notify(new \App\Notifications\OverStorage($user));
  }

    break;
    case 'customer.subscription.created':
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $paymentIntent = $event->data->object;
        $user = \App\Models\User::where('stripe_id', $paymentIntent->customer)->first();
        $product = $paymentIntent->items->data[0]->plan->product;
        
        $retrievemeta = Product::retrieve($product);
        $newstorage = null;
        $newstorage = $retrievemeta->metadata->newstorage;


        if ($newstorage == null) {
            $newstorage = 100000000;
        }
    
        $user->max_storage = $newstorage;
        $user->subscription = $retrievemeta->name;
        $user->save();

        if ($user->used_storage > $user->max_storage) {
          $user->notify(new \App\Notifications\OverStorage($user));
          $user->warned_at = now();
          $user->save();
      }
        break;
    case 'invoice.payment_succeeded':
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = $event->data->object;
        $user = \App\Models\User::where('stripe_id', $session->customer)->first();
        $receipt = $session->invoice_pdf;
        $product = $session->lines->data[0]->plan->product;
        $retriveproduct = Product::retrieve($product);

        $user->notify(new \App\Notifications\PaymentReceived($receipt, $session, $user, $retriveproduct));

  default:
    echo 'Received unknown event type ' . $event->type;
}

http_response_code(200);
    }
}
