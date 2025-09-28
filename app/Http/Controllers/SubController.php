<?php

namespace App\Http\Controllers;

use App\Models\Plans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\PaymentMethod;
use Stripe\Stripe;
use Stripe\Subscription;
use Stripe\SubscriptionItem;
use Stripe\SetupIntent;

class SubController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function sub(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $user = auth()->user();
        if ($user->stripe_id == null) {
            $options = [
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
                'source' => $request->stripeToken,
            ];
            $user->createAsStripeCustomer($options);
        }
        $price = $request->price;
        $defaultPaymentMethod = $user->defaultPaymentMethod()->id;

        
        $paymentMethodId = $defaultPaymentMethod;
    

        $subscription = $user->subscription('default');

        if ($subscription && $subscription->active()) {
            $subscription->swap($price, [
                'proration_behavior' => 'always_invoice',
            ]);
        } elseif (!$subscription) {
            $user->newSubscription('default', $price)->create($paymentMethodId, [
                'email' => $user->email,
                
            ]);
        }
        
        
        

        if ($paymentMethodId == null) {
            exit('No payment method provided');
        }
        if ($user->stripe_id == null) {
            $options = [
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
                'source' => $paymentMethodId,
            ];
            $user->createAsStripeCustomer($options);
            
        } 
        
        
        return redirect('/dashboard');
    }

    public function subshow($name) {

        $name = Plans::where('name', $name)->first();

        if (auth()->user()->subscribed('default') && auth()->user()->pm_last_four != null) {
            return redirect('/changeplan');
        }

        if (!Auth::check()) {
            return redirect('/register');
        }


        return view('sub', compact('name'));
    }

    public function cancel() {
        $user = auth()->user();
        $subscription = $user->subscription('default');
        $subscription->cancel();
        return redirect('/profile');
    }

    public function changemethod() {
        return view('changemethod');
    }

    public function changeplan() {
        return view('changeplan');
    }

    public function changeplanaction(Request $request) {
        $user = auth()->user();
        Stripe::setApiKey(env('STRIPE_SECRET'));
        if ($user->stripe_id == null) {
            $options = [
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ];
            $user->createAsStripeCustomer($options);
        }
        $plan = $request->input('plan');
        $subscription = $user->subscription('default');
        $paymentMethod = $user->defaultPaymentMethod()->id;
        if (!$subscription) {
            $user->newSubscription('default', $plan)->create($paymentMethod, [
                'email' => $user->email,
            ]);
            
        } else {
            $subscription->swap($plan , [
                'proration_behavior' => 'always_invoice',
            ]);
        }
        return redirect('/profile');
    }

    public function changemethodchange(Request $request) {
        $user = auth()->user();
        Stripe::setApiKey(env('STRIPE_SECRET'));
        if ($user->stripe_id == null) {
            $options = [
                'email' => $user->email,
                'name' => $user->name,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ];
            $user->createAsStripeCustomer($options);
        }
        $paymentMethod = PaymentMethod::create([
            'type' => 'card',
            'card' => [
                'token' => $request->stripeToken,
            ],
        ]);
        $user->updateDefaultPaymentMethod($paymentMethod);
        return redirect('/profile');
    }

    public function deletepm() {
        $user = auth()->user();
        $user->deletePaymentMethods();
        return redirect('/profile');
    }


}
